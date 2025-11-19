<?php 
	include('../db/decon.php');
	session_start();
	unset($_SESSION['kpadminserssession']);
	session_destroy();
	header('location:../index.php');

?>