<?php
include '../db/dbcon.php';
session_start();
$user = $_SESSION['kpadminserssession'];
$query1 = mysqli_query($dbcon, "select * from assetusers where asstusername='$user'");
$rec1 = mysqli_fetch_array($query1);
$org = $rec1['org'];
## Read value
$draw = $_POST['draw'];
$row = $_POST['start'];
$rowperpage = $_POST['length']; // Rows display per page
$columnIndex = $_POST['order'][0]['column']; // Column index
$columnName = $_POST['columns'][$columnIndex]['data']; // Column name
$columnSortOrder = $_POST['order'][0]['dir']; // asc or desc
$searchValue = $_POST['search']['value']; // Search value
## Date search value
//$searchByFromdate = mysqli_real_escape_string($dbcon,$_POST['searchByFromdate']);
$assettype = mysqli_real_escape_string($dbcon, $_POST['searchtype']);

## Search 
$searchQuery = " ";
if ($searchValue != '') {
    $searchQuery = " and ( AssetUName like '%" . $searchValue . "%' or position like '%" . $searchValue . "%' ) ";
}
// Date filter
if ($assettype != '') {
    $searchQuery .= " and (phoneno = '" . $assettype . "')";
}
## Total number of records without filtering
$sel = mysqli_query($dbcon, "select count(*) as allcount from assetusers where userroletype !='syadmin' and userroletype !='orgadmins'");
$records = mysqli_fetch_assoc($sel);
$totalRecords = $records['allcount'];
## Total number of records with filtering
$sel = mysqli_query($dbcon, "select count(*) as allcount from assetusers where userroletype !='syadmin' and userroletype !='orgadmins'" . $searchQuery);
$records = mysqli_fetch_assoc($sel);
$totalRecordwithFilter = $records['allcount'];
## Fetch records
$empQuery = "select * from assetusers where userroletype !='syadmin' and userroletype !='orgadmins'" . $searchQuery . " order by " . $columnName . " " . $columnSortOrder . " limit " . $row . "," . $rowperpage;
$empRecords = mysqli_query($dbcon, $empQuery);
$data = array();

while ($row = mysqli_fetch_assoc($empRecords)) {
    $data[] = array(
        "AssetUName" => $row['AssetUName'],
        "position" => $row['position'],
        "phoneno" => $row['phoneno'],
        "status" => $row['status'],
        "AssetUList" => '<a href=usernameupdate.php?AssetUList=' . urlencode(base64_encode($row['AssetUList'])) . '><span class="glyphicon glyphicon-edit"></span>  Edit </a>',
        "b" => '<a href=userreset.php?AssetUList=' . urlencode(base64_encode($row['AssetUList'])) . '><span class="fa fa-undo"></span>  Reset</a>',
        "c" => '<a href=userdeny.php?AssetUList=' . urlencode(base64_encode($row['AssetUList'])) . '><span class="fa fa-lock"></span>  Deny </a>',
        "d" => '<a href=userallow.php?AssetUList=' . urlencode(base64_encode($row['AssetUList'])) . '><span class="fa fa-unlock"></span>  Allow </a>'


        //"status"=>(strtotime($row['exdate']) - strtotime(date('Y-m-d'))) / (86400)

    );
}
## Response
$response = array(
    "draw" => intval($draw),
    "iTotalRecords" => $totalRecords,
    "iTotalDisplayRecords" => $totalRecordwithFilter,
    "aaData" => $data
);
echo json_encode($response);
die;
