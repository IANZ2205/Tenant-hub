<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'apartment_rental');
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);
?>