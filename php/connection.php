<?php
//$mysqli = new mysqli("localhost", "jats8537_jats_wabe", "dina-111996-1192023", "jats8537_jats_wabe");
$mysqli = new mysqli("localhost", "root", "", "training");

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}
$mysqli->set_charset("utf8mb4");
?>



