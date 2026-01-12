<?php

error_reporting(0);
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "facebook";

   $conn =  mysqli_connect($servername, $username, $password, $dbname);
    if($conn){

        // echo "Connection Successfully Done";
    }
    else
    {
        echo "Connection Failed, Try again".mysqli_connect_error();

    }

?>


