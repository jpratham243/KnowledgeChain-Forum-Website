<?php

$server = "localhost";
$name = "root";
$password = "7808@Pratham";
$db = "forum";

$con = mysqli_connect($server,$name,$password,$db);

if(!$con){
    die("unable to coonect");
}

?>