<?php 
include 'db.php';
$requests = $requestsCollection->find();
?>
<div class="container">
    <h2 style="color: var(--primary-red); text-align: center;">Warden Control Panel</h2>
    <table class="custom-table">
        <tr>
            <th>Student</th>
            <th>Hall</th>
            <th>Room Preference</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php foreach ($requests as $row): ?>
        <tr>
            <td><?php echo $row['student_name']; ?></td>
            <td><?php echo $row['hall_name']; ?></td>
            <td><?php echo $row['room_pref']; ?></td>
            <td><strong><?php echo $row['status'] ?? 'Pending'; ?></strong></td>
            <td>
                <a href="update_status.php?id=<?php echo $row['_id']; ?>&st=Accepted" class="btn-accept">Accept</a>
                <a href="update_status.php?id=<?php echo $row['_id']; ?>&st=Rejected" class="btn-reject">Reject</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>