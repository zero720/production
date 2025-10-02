<?php
$dsn = 'mysql:dbname=dbname;host=localhost';
$user = 'username';
$password = 'password';
$pdo = new PDO($dsn, $user, $password, array(PDO::ATTR_ERRMODE => PDO::ERRMODE_WARNING));
$sql = "CREATE TABLE IF NOT EXISTS keiji"
        ." ("
        . "id INT AUTO_INCREMENT PRIMARY KEY,"
        . "name CHAR(32),"
        . "comment TEXT,"
        ."time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,"
        ."password VARCHAR(255)"
        .");";
$stmt = $pdo->query($sql);?>