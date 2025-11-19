<?php
include("../db/dbcon.php");

if (isset($_POST['id'])) {
  $id = intval($_POST['id']);
  $sql = "UPDATE afesasem_re SET commentt_status = 1 WHERE id = $id";
  $dbcon->query($sql);
}
?>
