<?php 

	$conn = new mysqli("localhost", "root", "", "desginer_clothes_webshop_sql");

	if($conn->connect_error){
		die("Sikertelen kapcsolódás! ".$conn->connect_error);
	}

?>