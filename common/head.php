<?php

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443)
    ? "https://"
    : "http://";

$host = $_SERVER['HTTP_HOST'];

$baseUrl = $protocol . $host . "/garage-app/";
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Evoto Limited</title>
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
        <!-- DataTables -->
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
        <link rel="stylesheet" href="<?php echo $baseUrl; ?>/css/style.css">
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            $(document).ready(function(){
                $('#table').DataTable();
            });

          
              function toggleMenu(){
                const sidebar = document.querySelector('.sidebar');

                if(sidebar){
                  sidebar.classList.toggle('active');
                }
              }

        </script>
    </head>