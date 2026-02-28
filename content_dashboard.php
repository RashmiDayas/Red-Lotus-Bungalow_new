<?php
// Fetch Stats
 $total_rooms = $pdo->query("SELECT COUNT(*) FROM rooms")->fetchColumn();
 $pending_bookings = $pdo->query("SELECT COUNT(*) FROM bookings WHERE status='Pending'")->fetchColumn();
 $total_bookings = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
?>
<h2>Dashboard</h2>
<div class="row mt-4">
    <div class="col-md-4">
        <div class="card p-4 stat-card" style ="color: #f4f7f8;">
            <h4>Total Rooms</h4>
            <h2><?= $total_rooms ?></h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-4 stat-card" style="border-color: #ffc107; color: #f4f7f8;">
            <h4>Pending Bookings</h4>
            <h2><?= $pending_bookings ?></h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-4 stat-card" style="border-color: #28a745; color: #f4f7f8;">
            <h4>Total Bookings</h4>
            <h2><?= $total_bookings ?></h2>
        </div>
    </div>
</div>