<?php
// DB connection
$conn = new mysqli("localhost", "root", "", "tender");
$result = $conn->query("SELECT * FROM franchises ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4 text-center">Admin Dashboard - Franchise Submissions</h2>
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Business</th>
                <th>Owner</th>
                <th>Email</th>
                <th>Investment</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['business_name'] ?></td>
                <td><?= $row['owner_name'] ?></td>
                <td><?= $row['email'] ?></td>
                <td><?= $row['investment_required'] ?></td>
                <td><?= $row['location'] ?></td>
                <td><?= $row['google_review_link'] ?></td>
                <td>
                    <?php if ($row['status'] === 'approved'): ?>
                        <span class="badge bg-success">Approved</span>
                    <?php elseif ($row['status'] === 'rejected'): ?>
                        <span class="badge bg-danger">Rejected</span>
                    <?php else: ?>
                        <span class="badge bg-warning text-dark">Pending</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($row['status'] === 'pending'): ?>
                        <a href="approve_franchise.php?id=<?= $row['id'] ?>" class="btn btn-success btn-sm">Approve</a>
                        <a href="reject_franchise.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm">Reject</a>
                    <?php else: ?>
                        <em>No Actions</em>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>
