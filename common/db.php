<?php
$pdo = new PDO("mysql:host=localhost;dbname=garage","root","");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>