<?php
    require 'common/auth.php';
    include_once('common/db.php');
    $top = $pdo->query("SELECT part_name, SUM(qty) total FROM parts GROUP BY part_name ORDER BY total DESC LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);

    include_once('common/head.php');

    include_once('common/sidebar.php');
    

 // ================== DATA ==================

// Total inventory value
$totalValue = $pdo->query("
SELECT SUM(qty * cost) as total 
FROM parts WHERE is_deleted=0
")->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

// Total parts
$totalParts = $pdo->query("
SELECT COUNT(*) as total 
FROM parts WHERE is_deleted=0
")->fetch(PDO::FETCH_ASSOC)['total'];

// Low stock
$lowStock = $pdo->query("
SELECT COUNT(*) as total 
FROM parts 
WHERE qty <= threshold AND is_deleted=0
")->fetch(PDO::FETCH_ASSOC)['total'];

// Used today
$usedToday = $pdo->query("
SELECT SUM(ABS(qty)) as total 
FROM transactions 
WHERE action_type='OUT' AND DATE(created_at)=CURDATE()
")->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

// Top used parts
$topParts = $pdo->query("
SELECT part_name, SUM(ABS(qty)) as total 
FROM transactions 
WHERE action_type='OUT'
GROUP BY part_name
ORDER BY total DESC
LIMIT 10
")->fetchAll(PDO::FETCH_ASSOC);

// Low stock list
$lowParts = $pdo->query("
SELECT * FROM parts 
WHERE qty <= threshold AND is_deleted=0
")->fetchAll(PDO::FETCH_ASSOC);

// Recent activity
$activity = $pdo->query("
SELECT * FROM transactions 
ORDER BY created_at DESC 
LIMIT 10
")->fetchAll(PDO::FETCH_ASSOC);

?>
  
<body>
<div class="menu-toggle" onclick="toggleMenu()">☰</div>
<?php include_once('common/sidebar.php'); ?>

<div class="main">

<h2>Dashboard</h2>

<!-- CARDS -->
<div class="cards">
  <div class="card-box">
    <h4>Total Value</h4>
    <p>£<?= number_format($totalValue,2) ?></p>
  </div>

  <div class="card-box">
    <h4>Total Parts</h4>
    <p><?= $totalParts ?></p>
  </div>

  <div class="card-box">
    <h4>Low Stock</h4>
    <p><?= $lowStock ?></p>
  </div>

  <div class="card-box">
    <h4>Used Today</h4>
    <p><?= $usedToday ?></p>
  </div>
</div>

<!-- TOP PARTS CHART -->
<div class="card">
  <h3>Top Used Parts</h3>
  <canvas id="topPartsChart"></canvas>
</div>

<!-- LOW STOCK -->
<div class="card">
  <h3>Low Stock</h3>
  <table>
    <tr>
      <th>Part</th>
      <th>Qty</th>
      <th>Threshold</th>
    </tr>

    <?php foreach($lowParts as $p): ?>
    <tr style="background:#7f1d1d">
      <td><?= $p['part_name'] ?></td>
      <td><?= $p['qty'] ?></td>
      <td><?= $p['threshold'] ?></td>
    </tr>
    <?php endforeach; ?>
  </table>
</div>

<!-- ACTIVITY -->
<div class="card">
  <h3>Recent Activity</h3>
  <div class="table-responsive">
  <table>
    <tr>
      <th>Part</th>
      <th>Action</th>
      <th>Note</th>
      <th>Qty</th>
      <th>User</th>
      <th>Date</th>
    </tr>

    <?php foreach($activity as $a): ?>
    <tr>
      <td><?= $a['part_name'] ?></td>
      <td><?= $a['action_type'] ?></td>
      <td><?= $a['note'] ?></td>
      <td><?= $a['qty'] ?></td>
      <td><?= $a['user'] ?></td>
      <td><?= $a['created_at'] ?></td>
    </tr>
    <?php endforeach; ?>
  </table>
  </div>
</div>

</div>

<script>
    new Chart(document.getElementById('topPartsChart'),{
    type:'bar',
    data:{
    labels: <?= json_encode(array_column($topParts,'part_name')) ?>,
    datasets:[{
        label:'Top Used Parts',
        data: <?= json_encode(array_column($topParts,'total')) ?>
    }]
    }
    });
</script>

</body>
</html>