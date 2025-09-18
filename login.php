<?php

$conn = mysql_connect('localhost','root','')
if ($conn)
    die ("CONNECTION ERROR: ")

$conn_username = $_POST['username'];
$conn_password = $_POST['password'];

