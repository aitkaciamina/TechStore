<?php
session_start();
require_once 'auth_check.php'; // Ensure only you (admin) are here
require_once '../config/db.php';

// Handle Role Toggle (Promote/Demote)
if (isset($_GET['toggle_role'])) {
    $id = (int)$_GET['toggle_role'];
    // Prevent the admin from demoting themselves accidentally
    if ($id !== $_SESSION['user_id']) {
        $stmt = $pdo->prepare("UPDATE users SET role = IF(role='admin', 'user', 'admin') WHERE id = ?");
        $stmt->execute([$id]);
    }
    header("Location: manage_users.php");
    exit();
}

// Handle User Deletion
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if ($id !== $_SESSION['user_id']) {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$id]);
    }
    header("Location: manage_users.php");
    exit();
}

// Fetch all users
$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users | TechStore Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .user-avatar { width: 40px; height: 40px; background: #e9ecef; display: flex; align-items: center; justify-content: center; border-radius: 50%; }
    </style>
</head>
<body class="bg-light">

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="fa-solid fa-users-gear me-2 text-primary"></i>User Management</h2>
        <a href="index.php" class="btn btn-outline-secondary">Back to Dashboard</a>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">User</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center">
                                <div class="user-avatar me-3 text-primary fw-bold">
                                    <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                                </div>
                                <div class="fw-bold"><?php echo htmlspecialchars($user['name']); ?></div>
                            </div>
                        </td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td>
                            <span class="badge <?php echo ($user['role'] === 'admin') ? 'bg-primary' : 'bg-secondary'; ?>">
                                <?php echo strtoupper($user['role']); ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($user['is_verified']): ?>
                                <span class="badge bg-success-subtle text-success border border-success-subtle">Verified</span>
                            <?php else: ?>
                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle">Pending</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-muted small"><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                        <td class="text-end pe-4">
                            <!-- Toggle Role Button -->
                            <a href="manage_users.php?toggle_role=<?php echo $user['id']; ?>" 
                               class="btn btn-sm btn-outline-dark me-2 <?php echo ($user['id'] == $_SESSION['user_id']) ? 'disabled' : ''; ?>"
                               title="Change Role">
                                <i class="fa-solid fa-arrows-rotate"></i>
                            </a>
                            
                            <!-- Delete Button -->
                            <a href="manage_users.php?delete=<?php echo $user['id']; ?>" 
                               class="btn btn-sm btn-outline-danger <?php echo ($user['id'] == $_SESSION['user_id']) ? 'disabled' : ''; ?>"
                               onclick="return confirm('Permanently delete this user?');">
                                <i class="fa-solid fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>