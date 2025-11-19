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
$searchQuery = " and ( appontlist like '%".$searchValue."%') ";
}
// Date filter
if($assettype != ''){
$searchQuery .= " and (appontlist = '".$assettype."')";
}
## Total number of records without filtering
$sel = mysqli_query($dbcon,"select count(*) as allcount from appointment where 1");
$records = mysqli_fetch_assoc($sel);
$totalRecords = $records['allcount'];
## Total number of records with filtering
$sel = mysqli_query($dbcon,"select count(*) as allcount from appointment where 1".$searchQuery);
$records = mysqli_fetch_assoc($sel);
$totalRecordwithFilter = $records['allcount'];
## Fetch records
$empQuery = "select * from appointment a join assetsonhand t where t.patientlist = a.patientlist".$searchQuery." order by ".$columnName." ".$columnSortOrder." limit ".$row.",".$rowperpage;
$empRecords = mysqli_query($dbcon, $empQuery);
$data = array();

while ($row = mysqli_fetch_assoc($empRecords)) {
$data[] = array(
 "name"=>$row['name'],
 "mnumber"=>$row['mnumber'],
 "gender"=>$row['gender'],
"appontdate"=>$row['appontdate'],	
"apponttime"=>$row['apponttime'],
"date"=>$row['date'],
"appontlist"=> '<a href=updateappoint.php?appontlist='.urlencode(htmlspecialchars(base64_encode($row['appontlist']))).'><span class="glyphicon glyphicon-edit"></span>  Edit </a>',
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
