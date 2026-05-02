<?php
$bill = null;
$breakdown = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['units'])) {
    $units = (float)$_POST['units'];
    $bill = 0;
    
    // Slab 1: 0-50 units @ ₹3.50
    if ($units > 0) {
        $slab1_units = min($units, 50);
        $slab1_charge = $slab1_units * 3.50;
        $breakdown[] = ['slab' => '0-50', 'units' => $slab1_units, 'rate' => 3.50, 'charge' => $slab1_charge];
        $bill += $slab1_charge;
    }
    
    // Slab 2: 51-150 units @ ₹4.00
    if ($units > 50) {
        $slab2_units = min($units - 50, 100);
        $slab2_charge = $slab2_units * 4.00;
        $breakdown[] = ['slab' => '51-150', 'units' => $slab2_units, 'rate' => 4.00, 'charge' => $slab2_charge];
        $bill += $slab2_charge;
    }
    
    // Slab 3: 151-250 units @ ₹5.20
    if ($units > 150) {
        $slab3_units = min($units - 150, 100);
        $slab3_charge = $slab3_units * 5.20;
        $breakdown[] = ['slab' => '151-250', 'units' => $slab3_units, 'rate' => 5.20, 'charge' => $slab3_charge];
        $bill += $slab3_charge;
    }
    
    // Slab 4: Above 250 units @ ₹6.50
    if ($units > 250) {
        $slab4_units = $units - 250;
        $slab4_charge = $slab4_units * 6.50;
        $breakdown[] = ['slab' => 'Above 250', 'units' => $slab4_units, 'rate' => 6.50, 'charge' => $slab4_charge];
        $bill += $slab4_charge;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Electricity Bill</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
<div class="container" style="max-width:500px">
  <h2>Electricity Bill Calculator</h2>
  <form method="POST">
    <div class="mb-3">
      <label class="form-label">Units Consumed</label>
      <input type="number" name="units" class="form-control" min="0" step="0.1" required>
    </div>
    <button class="btn btn-primary">Calculate</button>
  </form>
  <?php if ($bill !== null): ?>
  <div class="alert alert-success mt-3">
    <strong>Total Bill: ₹<?= number_format($bill, 2) ?></strong>
  </div>
  <h5 class="mt-4">Unit-wise Breakdown</h5>
  <table class="table table-bordered table-sm">
    <thead class="table-dark">
      <tr><th>Slab</th><th>Units</th><th>Rate/Unit</th><th>Charge</th></tr>
    </thead>
    <tbody>
      <?php foreach ($breakdown as $row): ?>
      <tr>
        <td><?= $row['slab'] ?></td>
        <td><?= number_format($row['units'], 2) ?></td>
        <td>₹<?= number_format($row['rate'], 2) ?></td>
        <td>₹<?= number_format($row['charge'], 2) ?></td>
      </tr>
      <?php endforeach; ?>
      <tr class="table-success"><td colspan="3"><strong>Total</strong></td><td><strong>₹<?= number_format($bill, 2) ?></strong></td></tr>
    </tbody>
  </table>
  <h5 class="mt-3">Tariff Rates</h5>
  <table class="table table-sm">
    <tr><th>Slab</th><th>Rate</th></tr>
    <tr><td>0–50 units</td><td>₹3.50/unit</td></tr>
    <tr><td>51–150 units</td><td>₹4.00/unit</td></tr>
    <tr><td>151–250 units</td><td>₹5.20/unit</td></tr>
    <tr><td>Above 250</td><td>₹6.50/unit</td></tr>
  </table>
  <?php endif; ?>
</div>
</body>
</html>
