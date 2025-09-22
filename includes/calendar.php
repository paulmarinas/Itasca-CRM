<?php
	include("mysql_connect.php");
	include("functions.php");

	echo draw_calendar($_GET['month'],$_GET['year'],$conn,$_GET['type'],$_GET['week'],@$_GET['caltype'],@$_GET['order']);
?>