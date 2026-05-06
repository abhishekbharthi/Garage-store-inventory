<?php
error_reporting(1);

session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}