<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'patient') {
    header('Location: login.php');
    exit();
}
$page_title = 'Billing - iCare Hospital';
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title><?php echo $page_title; ?></title><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
<style>
*{margin:0;padding:0;box-sizing:border-box}body{font-family:'Segoe UI',sans-serif;background:#f0f0f0}.container{max-width:1000px;margin:0 auto;padding:20px}.header{background:linear-gradient(135deg,#1a1a2e,#16213e);color:#fff;padding:20px 25px;border-radius:12px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:15px}.btn-back{padding:8px 20px;background:#6c757d;color:#fff;text-decoration:none;border-radius:6px}.btn-back:hover{background:#5a6268}.content{background:#fff;padding:25px;border-radius:12px;margin-top:20px;box-shadow:0 2px 10px rgba(0,0,0,0.08)}.table{width:100%;border-collapse:collapse}.table th{background:#f8f9fa;text-align:left;padding:12px;border-bottom:2px solid #e0e0e0}.table td{padding:12px;border-bottom:1px solid #f0f0f0}.badge{padding:4px 12px;border-radius:20px;font-size:.75rem;font-weight:600}.badge-paid{background:#d4edda;color:#155724}.badge-unpaid{background:#f8d7da;color:#721c24}.badge-pending{background:#fff3cd;color:#856404}
</style></head><body><div class="container"><div class="header"><div><h1>💰 Billing History</h1></div><div><a href="patient-dashboard.php" class="btn-back"><i class="fas fa-arrow-left"></i> Back</a></div></div><div class="content"><table class="table"><thead><tr><th>Invoice #</th><th>Date</th><th>Description</th><th>Amount</th><th>Status</th></tr></thead><tbody>
<tr><td>#INV-001</td><td>2026-07-08</td><td>Cardiology Consultation</td><td>$250.00</td><td><span class="badge badge-paid">Paid</span></td></tr>
<tr><td>#INV-002</td><td>2026-06-28</td><td>Lab Tests - CBC</td><td>$150.00</td><td><span class="badge badge-unpaid">Unpaid</span></td></tr>
<tr><td>#INV-003</td><td>2026-06-15</td><td>X-Ray - Chest</td><td>$350.00</td><td><span class="badge badge-pending">Pending</span></td></tr>
</tbody></table></div></div></body></html>
