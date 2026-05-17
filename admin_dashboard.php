<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

require_login();
require_admin();

// Get stats
$stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'");
$total_users = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'recruiter'");
$total_recruiters = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM jobs");
$total_jobs = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM applications");
$total_applications = $stmt->fetchColumn();

// Handle deletion of users or jobs
if (isset($_GET['delete_job']) && is_numeric($_GET['delete_job'])) {
    $stmt = $pdo->prepare("DELETE FROM jobs WHERE job_id = ?");
    $stmt->execute([$_GET['delete_job']]);
    redirect('admin_dashboard.php');
}

if (isset($_GET['delete_user']) && is_numeric($_GET['delete_user'])) {
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND role != 'admin'");
    $stmt->execute([$_GET['delete_user']]);
    redirect('admin_dashboard.php');
}

// Get recent jobs
$stmt = $pdo->query("SELECT j.*, u.name as recruiter_name FROM jobs j JOIN users u ON j.recruiter_id = u.id ORDER BY j.created_at DESC LIMIT 5");
$recent_jobs = $stmt->fetchAll();

// Get recent users
$stmt = $pdo->query("SELECT * FROM users WHERE role != 'admin' ORDER BY created_at DESC LIMIT 5");
$recent_users = $stmt->fetchAll();

require_once 'includes/header.php';
?>

<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold">Admin <span class="text-gradient">Dashboard</span></h2>
            <p class="text-muted">Platform overview and management.</p>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-5">
        <div class="col-md-3 col-sm-6">
            <div class="glass-card p-4 text-center h-100">
                <i class="fa-solid fa-users fa-2x text-primary mb-3"></i>
                <h3 class="fw-bold mb-1"><?= $total_users ?></h3>
                <p class="text-muted mb-0">Job Seekers</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="glass-card p-4 text-center h-100">
                <i class="fa-solid fa-user-tie fa-2x text-info mb-3"></i>
                <h3 class="fw-bold mb-1"><?= $total_recruiters ?></h3>
                <p class="text-muted mb-0">Recruiters</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="glass-card p-4 text-center h-100">
                <i class="fa-solid fa-briefcase fa-2x text-success mb-3"></i>
                <h3 class="fw-bold mb-1"><?= $total_jobs ?></h3>
                <p class="text-muted mb-0">Total Jobs</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="glass-card p-4 text-center h-100">
                <i class="fa-solid fa-file-alt fa-2x text-warning mb-3"></i>
                <h3 class="fw-bold mb-1"><?= $total_applications ?></h3>
                <p class="text-muted mb-0">Applications</p>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Manage Jobs -->
        <div class="col-lg-6">
            <div class="glass-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0">Recent Jobs</h5>
                    <a href="view_jobs.php" class="btn btn-sm btn-outline-light">View All</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-dark table-hover align-middle mb-0" style="background-color: transparent;">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Recruiter</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($recent_jobs as $job): ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold"><?= htmlspecialchars($job['title']) ?></div>
                                        <div class="small text-muted"><?= htmlspecialchars($job['company']) ?></div>
                                    </td>
                                    <td><?= htmlspecialchars($job['recruiter_name']) ?></td>
                                    <td>
                                        <a href="admin_dashboard.php?delete_job=<?= $job['job_id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this job?');"><i class="fa-solid fa-trash"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Manage Users -->
        <div class="col-lg-6">
            <div class="glass-card p-4 h-100">
                <h5 class="fw-bold mb-4">Recent Users</h5>
                <div class="table-responsive">
                    <table class="table table-dark table-hover align-middle mb-0" style="background-color: transparent;">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Role</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($recent_users as $usr): ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold"><?= htmlspecialchars($usr['name']) ?></div>
                                        <div class="small text-muted"><?= htmlspecialchars($usr['email']) ?></div>
                                    </td>
                                    <td>
                                        <span class="badge <?= $usr['role'] == 'recruiter' ? 'bg-info text-dark' : 'bg-secondary' ?> rounded-pill text-capitalize">
                                            <?= htmlspecialchars($usr['role']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="admin_dashboard.php?delete_user=<?= $usr['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this user?');"><i class="fa-solid fa-trash"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
