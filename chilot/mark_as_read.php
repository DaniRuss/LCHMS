<?php
include("../db/dbcon.php");

if (isset($_POST['id'])) {
  $id = intval($_POST['id']);
  $sql = "UPDATE abatuta SET commentt_status = 1 WHERE id = $id";
  $dbcon->query($sql);
}
?>
