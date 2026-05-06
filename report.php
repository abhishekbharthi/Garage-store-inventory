<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'common/auth.php';
include_once('common/db.php');

$where = "WHERE type='OUT'";

if(!empty($_GET['from']) && !empty($_GET['to'])){
    $where .= " AND created_at BETWEEN '{$_GET['from']}' AND '{$_GET['to']}'";
}
$data = $pdo->query("SELECT * FROM transactions WHERE action_type='OUT'")->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include_once('common/head.php'); ?>
<div class="menu-toggle" onclick="toggleMenu()">☰</div>
<?php include_once('common/sidebar.php'); ?>

<div class="main">

    <div class="card">
        <h3>Usage Report</h3>

        <form method="GET" style="padding:1% 0% 3% 0%;">
        From: <input type="date" name="from">
        To: <input type="date" name="to">
        <button type="submit">Filter</button>
        <a href="export.php?type=usage"><button>Export to Excel</button></a>
        </form>

        
		<div class="table-responsive">
        <table border="1" id="table" class="display">
            <thead>
                <tr>
                    <th>Action</th>
                    <th>Old Qty</th>
                    <th>New Qty</th>
                    <th>Change</th>
                    <th>Note</th>
                    <th>User</th>
                </tr>
            </thead>

            <?php foreach($data as $r): ?>
            <tr>
                <td><?= $r['action_type'] ?></td>
                <td><?= $r['old_qty'] ?></td>
                <td><?= $r['new_qty'] ?></td>
                <td><?= $r['qty'] ?></td>
                <td><?= $r['note'] ?></td>
                <td><?= $r['user'] ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
      </div>  
    </div>
</div>
<script>
$(document).ready(function(){
    $('#table').DataTable();
});
</script>
            </body>
</html>