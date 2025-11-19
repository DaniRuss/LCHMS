<?php 
	include('../db/decon.php');
	session_start();
	unset($_SESSION['storesession']);
	session_destroy();
	header('location:../index.php');

?>