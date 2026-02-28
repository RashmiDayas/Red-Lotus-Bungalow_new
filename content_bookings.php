<h2>Manage Bookings</h2>
<div class="card mt-4 p-4 overflow-auto">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>Guest Name</th>
                <th>Room</th>
                <th>Dates</th>
                <th>Phone</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $stmt = $pdo->query("SELECT * FROM bookings ORDER BY created_at DESC");
            while ($row = $stmt->fetch()) {
                // Color code status
                $badge = $row['status'] == 'Pending' ? 'bg-warning text-dark' : 
                         ($row['status'] == 'Confirmed' ? 'bg-success' : 'bg-danger');
            ?>
            <tr>
                <td>#<?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['full_name']) ?></td>
                <td><?= htmlspecialchars($row['room_name']) ?></td>
                <td>
                    <small>In: <?= $row['check_in'] ?><br>Out: <?= $row['check_out'] ?></small>
                </td>
                <td><?= htmlspecialchars($row['phone']) ?></td>
                <td><span class="badge <?= $badge ?>"><?= $row['status'] ?></span></td>
                <td>
                    <?php if($row['status'] == 'Pending'): ?>
                        <a href="?action=confirm&id=<?= $row['id'] ?>&page=bookings" class="btn btn-sm btn-success"><i class="fas fa-check"></i></a>
                        <a href="?action=cancel&id=<?= $row['id'] ?>&page=bookings" class="btn btn-sm btn-danger"><i class="fas fa-times"></i></a>
                    <?php else: ?>
                        <span class="text-muted small">Processed</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php
// Handle Quick Actions
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $status = $_GET['action'] == 'confirm' ? 'Confirmed' : 'Cancelled';
    $stmt = $pdo->prepare("UPDATE bookings SET status = ? WHERE id = ?");
    $stmt->execute([$status, $id]);
    echo "<script>window.location='index.php?page=bookings';</script>";
}
?>