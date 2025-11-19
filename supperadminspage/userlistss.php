<?php
include '../db/dbcon.php';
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
$assettype = mysqli_real_escape_string($dbcon,$_POST['searchtype']);

## Search 
$searchQuery = " ";
if($searchValue != ''){
$searchQuery = " and ( AssetUName like '%".$searchValue."%' or phoneno like '%".$searchValue."%' ) ";
}
// Date filter
if($assettype != ''){
$searchQuery .= " and (org = '".$assettype."')";
}
## Total number of records without filtering
$sel = mysqli_query($dbcon,"select count(*) as allcount from assetusers where  (userroletype = 'orgadmins' or userroletype = 'reportvewier') ");
$records = mysqli_fetch_assoc($sel);
$totalRecords = $records['allcount'];
## Total number of records with filtering
$sel = mysqli_query($dbcon,"select count(*) as allcount from assetusers where (userroletype = 'orgadmins' or userroletype = 'reportvewier') ".$searchQuery);
$records = mysqli_fetch_assoc($sel);
$totalRecordwithFilter = $records['allcount'];
## Fetch records
$empQuery = "select * from assetusers where (userroletype = 'orgadmins' or userroletype = 'reportvewier')".$searchQuery." order by ".$columnName." ".$columnSortOrder." limit ".$row.",".$rowperpage;
$empRecords = mysqli_query($dbcon, $empQuery);
$data = array();

while ($row = mysqli_fetch_assoc($empRecords)) {
$data[] = array(
"AssetUName"=>$row['AssetUName'],
"position"=>$row['position'],  	
"phoneno"=>$row['phoneno'],  	
"status"=>$row['status'],  	
"AssetUList"=> '<a href=usernameupdate.php?AssetUList='.rawurlencode(htmlspecialchars(base64_encode($row['AssetUList']))).'><span class="glyphicon glyphicon-edit"></span>  Edit </a>',
"b"=> '<a href=userreset.php?AssetUList='.rawurlencode(htmlspecialchars(base64_encode($row['AssetUList']))).'><span class="fa fa-undo"></span>  Rest</a>',
"c"=> '<a href=userdeny.php?AssetUList='.rawurlencode(htmlspecialchars(base64_encode($row['AssetUList']))).'><span class="fa fa-lock"></span>  Deny </a>',
"d"=> '<a href=userallow.php?AssetUList='.rawurlencode(htmlspecialchars(base64_encode($row['AssetUList']))).'><span class="fa fa-unlock"></span>  Allow </a>'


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
