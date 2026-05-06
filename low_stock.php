<?php
require 'common/auth.php';
include_once('common/db.php');
$data = $pdo->query("SELECT * FROM parts WHERE qty <= threshold")->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include_once('common/head.php') ?>
<body>
<div class="menu-toggle" onclick="toggleMenu()">☰</div>
<?php include_once('common/sidebar.php'); ?>

<div class="main">

    <div class="card">
        
        <h3>Low Stock Report</h3>

        <div style="padding:1% 0% 3% 0%;"><a href="export.php?type=lowstock"><button>Export to Excel</button></a></div>
		<div class="table-responsive">
        <table border="1" id="table" class="display">
            <thead>
            <tr>
            <th>Part</th>
            <th>Qty</th>
            <th>Threshold</th>
            <th>Status</th>
            </tr>
            </thead>

        <?php foreach($data as $p): ?>
        <tr style="background:#f87171">
        <td><?= $p['part_name'] ?></td>
        <td><?= $p['qty'] ?></td>
        <td><?= $p['threshold'] ?></td>
        <td>Reorder Needed</td>
        </tr>
        <?php endforeach; ?>

        </table>
      </div>

    </div>
</div>    
</html>