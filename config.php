<?php 

	$conn = new mysqli("localhost", "root", "", "lumière");

	if($conn->connect_error){
		die("Sikertelen kapcsolódás! ".$conn->connect_error);
	}

?>