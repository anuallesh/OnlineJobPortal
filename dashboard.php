<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

require_login();

if (is_recruiter()) redirect('recruiter_dashboard.php');
if (is_admin()) redirect('admin_dashboard.php');

$user_id = $_SESSION['user_id'];

// Get user info
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Get applications
$stmt = $pdo->prepare("
    SELECT a.*, j.title, j.company, j.location 
    FROM applications a 
    JOIN jobs j ON a.job_id = j.job_id 
    WHERE a.user_id = ? 
    ORDER BY a.applied_at DESC
");
$stmt->execute([$user_id]);
$applications = $stmt->fetchAll();

require_once 'includes/header.php';
?>

<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold">Candidate <span class="text-gradient">Dashboard</span></h2>
            <p class="text-muted">Welcome back, <?= htmlspecialchars($user['name']) ?>!</p>
        </div>
    </div>

    <div class="row g-4">
        <!-- Sidebar -->
        <div class="col-lg-4">
            <div class="glass-card p-4 text-center">
                <img src="uploads/resumes/default.png" alt="Profile" class="rounded-circle mb-3 border border-3 border-primary" style="width: 120px; height: 120px; object-fit: cover;">
                <h4 class="fw-bold"><?= htmlspecialchars($user['name']) ?></h4>
                <p class="text-muted mb-4"><?= htmlspecialchars($user['email']) ?></p>
                <div class="d-grid gap-2">
                    <a href="profile.php" class="btn btn-outline-light"><i class="fa-solid fa-user-edit me-2"></i>Edit Profile</a>
                    <a href="view_jobs.php" class="btn btn-primary"><i class="fa-solid fa-search me-2"></i>Find Jobs</a>
                </div>
            </div>
            
            <div class="glass-card p-4 mt-4">
                <h5 class="fw-bold mb-3">Statistics</h5>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted">Jobs Applied</span>
                    <span class="badge bg-primary rounded-pill"><?= count($applications) ?></span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted">Profile Views</span>
                    <span class="badge bg-secondary rounded-pill">14</span>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-lg-8">
            <div class="glass-card p-4">
                <h4 class="fw-bold mb-4">My Applications</h4>
                <?php if (count($applications) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-dark table-hover align-middle mb-0" style="background-color: transparent;">
                            <thead>
                                <tr>
                                    <th>Job Title</th>
                                    <th>Company</th>
                                    <th>Applied Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($applications as $app): ?>
                                    <tr>
                                        <td class="fw-bold"><?= htmlspecialchars($app['title']) ?></td>
                                        <td><?= htmlspecialchars($app['company']) ?></td>
                                        <td><?= date('M d, Y', strtotime($app['applied_at'])) ?></td>
                                        <td>
                                            <?php
                                            $badge_class = 'bg-warning text-dark';
                                            if ($app['status'] == 'accepted') $badge_class = 'bg-success';
                                            if ($app['status'] == 'rejected') $badge_class = 'bg-danger';
                                            if ($app['status'] == 'reviewed') $badge_class = 'bg-info text-dark';
                                            ?>
                                            <span class="badge <?= $badge_class ?> rounded-pill text-capitalize">
                                                <?= htmlspecialchars($app['status']) ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fa-regular fa-folder-open fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">You haven't applied to any jobs yet.</h5>
                        <a href="view_jobs.php" class="btn btn-primary mt-3">Browse Jobs</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
