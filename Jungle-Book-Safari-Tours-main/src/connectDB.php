<?php

	$con = new mysqli("localhost", "root", "", "jungle book safari tours");
	
	if(!$con){
		die(mysqli_error($con));
	}
?>