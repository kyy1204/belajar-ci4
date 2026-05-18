<?php
$mysqli = new mysqli('localhost', 'root', '', 'db_praktikum');
$res = $mysqli->query("SELECT * FROM users WHERE username='petugas1'");
$row = $res->fetch_assoc();
var_dump($row);
if ($row) {
    var_dump(password_verify('Petugas@perpus.id', $row['password']));
}
