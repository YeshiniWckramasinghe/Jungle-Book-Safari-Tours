<?php

    $con = mysqli_connect("localhost", "root", "", "jungle book safari tours");
    if($con == false){
        die("Connection error".mysqli_connect_error());
    }

?>