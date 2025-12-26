<?php
$host = "db";
$user = "root";
$pass = "root";
$db   = "ctf_sqli";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Erreur BDD");
}
?>
