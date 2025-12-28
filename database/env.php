<?php

$databaseHost = "localhost";
$dataUserName = "root";
$dataPassword = "";
$databaseName = "fdl_crud";

$conn = mysqli_connect(hostname: $databaseHost,username: $dataUserName,password: $dataPassword,database: $databaseName);

if(!$conn){
    echo "something went wrong";
}