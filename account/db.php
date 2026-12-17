<?php

    $hostname = "localhost";
    $username = "root";
    $password = "";
    $dbname = "pets";

    $connection = mysqli_connect($hostname, $username, $password, $dbname) or die("Database connection not established.");

?>