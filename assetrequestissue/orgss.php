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
$searchQuery = " and ( labname like '%".$searchValue."%') ";
}
// Date filter
if($assettype != ''){
$searchQuery .= " and (labtypelist = '".$assettype."')";
}
## Total number of records without filtering
$sel = mysqli_query($dbcon,"select count(*) as allcount from labtype where 1");
$records = mysqli_fetch_assoc($sel);
$totalRecords = $records['allcount'];
## Total number of records with filtering
$sel = mysqli_query($dbcon,"select count(*) as allcount from labtype where 1".$searchQuery);
$records = mysqli_fetch_assoc($sel);
$totalRecordwithFilter = $records['allcount'];
## Fetch records
$empQuery = "select * from  labtype where 1".$searchQuery." order by ".$columnName." ".$columnSortOrder." limit ".$row.",".$rowperpage;
$empRecords = mysqli_query($dbcon, $empQuery);
$data = array();

while ($row = mysqli_fetch_assoc($empRecords)) {
$data[] = array(
"labname"=>$row['labname'],	
"date"=>$row['date'],
"labtypelist"=> '<a href=updateorg.php?labtypelist='.urlencode(htmlspecialchars(base64_encode($row['labtypelist']))).'><span class="glyphicon glyphicon-edit"></span>  Edit </a>',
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
