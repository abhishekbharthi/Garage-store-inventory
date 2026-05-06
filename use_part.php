<?php
session_start();
require 'common/auth.php';
require 'common/db.php';

$data = json_decode(file_get_contents("php://input"), true);

// 1. Get current stock
$stmt = $pdo->prepare("SELECT qty, part_name FROM parts WHERE id=?");
$stmt->execute([$data['id']]);
$part = $stmt->fetch(PDO::FETCH_ASSOC);

$oldQty = $part['qty'];
$usedQty = (int)$data['qty'];
$newQty = $oldQty - $usedQty;

//  Validation (IMPORTANT)
if($usedQty <= 0){
    echo json_encode(['error'=>'Invalid quantity']);
    exit;
}

if($newQty < 0){
    echo json_encode(['error'=>'Not enough stock']);
    exit;
}

// 2. Update stock
$pdo->prepare("UPDATE parts SET qty=? WHERE id=?")
    ->execute([$newQty, $data['id']]);

// 3. Insert transaction
$pdo->prepare("
INSERT INTO transactions 
(part_id, part_name, qty, note, action_type, old_qty, new_qty, created_at, user)
VALUES (?, ?, ?, ?, 'OUT', ?, ?, ?, ?)
")->execute([
    $data['id'],
    $part['part_name'],
    -$usedQty,                      // negative value
    $data['note'],                  // car/job
    $oldQty,
    $newQty,
    $data['date'] ?? date('Y-m-d'),
    $_SESSION['fullname']
]);

$parts = $pdo->query("SELECT * FROM parts WHERE qty <= threshold AND alert_sent=0")->fetchAll(PDO::FETCH_ASSOC);

if(count($parts) > 0){

    $to = "abhishekbharthi@evoto.co.uk";
    $subject = "Evoto: Low Stock Alert";
  
   $message = "
<html>
<body style='font-family:Arial;background:#f4f4f4;padding:10px;'>

<div style='background:#ffffff;padding:15px;border-radius:6px;'>

<h3 style='color:#dc2626;'>⚠️ Low Stock Alert</h3>

<p>The following parts are below threshold:</p>

<table style='width:100%;border-collapse:collapse;font-size:14px;'>

<tr>
  <th style='border:1px solid #ccc;padding:8px;background:#f1f5f9;'>Part</th>
  <th style='border:1px solid #ccc;padding:8px;background:#f1f5f9;'>Qty</th>
  <th style='border:1px solid #ccc;padding:8px;background:#f1f5f9;'>Threshold</th>
</tr>
";

foreach($parts as $p){
  $message .= "
  <tr>
    <td style='border:1px solid #ccc;padding:8px;'>{$p['part_name']}</td>
    <td style='border:1px solid #ccc;padding:8px;'>{$p['qty']}</td>
    <td style='border:1px solid #ccc;padding:8px;'>{$p['threshold']}</td>
  </tr>
  ";
}

$message .= "
</table>

<p style='margin-top:15px;'>Please reorder parts as needed.</p>

<p>Regards,<br><b>Evoto Inventory System</b></p>

</div>

</body>
</html>
";
  
  
$headers  = "MIME-Version: 1.0\r\n";
$headers .= "Content-type:text/html;charset=UTF-8\r\n";
$headers .= "From: Evoto Inventory System <info@evoto.co.uk>\r\n";
$headers .= "X-Mailer: PHP/" . phpversion();

mail($to, $subject, $message, $headers);

    foreach($parts as $p){
        $pdo->prepare("UPDATE parts SET alert_sent=1 WHERE id=?")
            ->execute([$p['id']]);
    }
}

echo json_encode(['ok'=>true]);