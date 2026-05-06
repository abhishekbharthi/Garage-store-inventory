<?php
require 'common/auth.php';
include_once('common/db.php');

header("Content-Type: application/vnd.ms-excel");



if($_REQUEST['type'] == 'usage'){
   
    header("Content-Disposition: attachment; filename=usage_report.xls");
    $data = $pdo->query("SELECT * FROM transactions WHERE type='OUT'")->fetchAll(PDO::FETCH_ASSOC);

    echo "Part\tQty\tNote\tDate\n";

    foreach($data as $r){
        echo "{$r['part_name']}\t{$r['qty']}\t{$r['note']}\t{$r['created_at']}\n";
    }
}

if($_REQUEST['type'] == 'lowstock'){
    header("Content-Disposition: attachment; filename=lowstock_report.xls");
    $data = $pdo->query("SELECT * FROM parts WHERE qty <= threshold")->fetchAll(PDO::FETCH_ASSOC);

    echo "Part\tQty\tThreshold\tStatus\n";

    foreach($data as $r){
        echo "{$r['part_name']}\t{$r['qty']}\t{$r['threshold']}\tReorder Needed\n";
    }
}
?>