<?php 
$page = basename($_SERVER['PHP_SELF']); 
?>

<div class="sidebar">

  <div class="inner-logo">
    <img src="asset/evoto_logo_white.png" width="60%" />
  </div>

  <div class="user">
    <span class="icon">👤</span>
    <span><?= $_SESSION['fullname'] ?></span>
  </div>

  <nav class="menu">
    <a class="<?= $page=='index.php'?'active':'' ?>" href="index.php">
      📦 <span>Inventory</span>
    </a>

    <a class="<?= $page=='dashboard.php'?'active':'' ?>" href="dashboard.php">
      📊 <span>Dashboard</span>
    </a>

    <a href="logout.php">
      🚪 <span>Logout</span>
    </a>
  </nav>

  <div class="section-title">REPORTS</div>

  <nav class="menu">
    <a class="<?= $page=='report.php'?'active':'' ?>" href="report.php">
      📄 <span>Usage Report</span>
    </a>

    <a class="<?= $page=='low_stock.php'?'active':'' ?>" href="low_stock.php">
      ⚠️ <span>Low Stock</span>
    </a>
  </nav>

</div>