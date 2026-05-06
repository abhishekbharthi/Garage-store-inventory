<?php
session_start();
require 'common/auth.php';
require 'common/db.php';


$make_id = $_GET['make_id'];

$data = $pdo->query("SELECT * FROM car_models WHERE make_id=$make_id")->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($data);