<?php
$Server="localhost";
$User="root";
$Password="";
$Database="db_ilahiaproject";

$conn=mysqli_connect($Server,$User,$Password,$Database);

if(!$conn)
{
	echo "Connection Failed";
}
?>