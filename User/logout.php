<?php 

	session_start();

	unset($_SESSION['check_login']);
	session_destroy();

	header('location:../index.php');

 ?>