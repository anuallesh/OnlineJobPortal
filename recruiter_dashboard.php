<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

require_login();
require_recruiter(); // Also allows admins

$user_id = $_SESSION['user_id'];

// Get jobs posted by this recruiter
$stmt = $pdo->prepare("SELECT j.*, COUNT(a.app_id) as applicant_count FROM jobs j LEFT JOIN applications a ON j.job_id = a.job_id WHERE j.recruiter_id = ? GROUP BY j.job_id ORDER BY j.created_at DESC");
$stmt->execute([$user_id]);
$jobs = $stmt->fetchAll();

// Handle deletion
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM jobs WHERE job_id = ? AND recruiter_id = ?");
    if ($stmt->execute([$delete_id, $user_id])) {
        redirect('recruiter_dashboard.php');
    }
}

require_once 'includes/header.php';
?>

<div class="container py-5">
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h2 class="fw-bold">Employer <span class="text-gradient">Dashboard</span></h2>
            <p class="text-muted">Manage your job listings and applicants.</p>
        </div>
        <div class="col-md-6 text-md-end mt-3 mt-md-0">
            <a href="post_job.php" class="btn btn-primary rounded-pill px-4"><i class="fa-solid fa-plus me-2"></i>Post New Job</a>
        </div>
    </div>

    <div class="row g-4">
        <!-- Stats -->
        <div class="col-md-4">
            <div class="glass-card p-4 text-center h-100">
                <i class="fa-solid fa-briefcase fa-2x text-primary mb-3"></i>
                <h3 class="fw-bold mb-1"><?= count($jobs) ?></h3>
                <p class="text-muted mb-0">Active Jobs</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-card p-4 text-center h-100">
                <i class="fa-solid fa-users fa-2x text-success mb-3"></i>
                <h3 class="fw-bold mb-1">
                    <?php 
                    $total_applicants = 0;
                    foreach($jobs as $j) $total_applicants += $j['applicant_count'];
                    echo $total_applicants;
                    ?>
                </h3>
                <p class="text-muted mb-0">Total Applicants</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-card p-4 text-center h-100">
                <i class="fa-solid fa-chart-line fa-2x text-info mb-3"></i>
                <h3 class="fw-bold mb-1">100%</h3>
                <p class="text-muted mb-0">Profile Completion</p>
            </div>
        </div>

        <!-- Job Listings -->
        <div class="col-12 mt-5">
            <div class="glass-card p-4">
                <h4 class="fw-bold mb-4">My Posted Jobs</h4>
                <?php if (count($jobs) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-dark table-hover align-middle mb-0" style="background-color: transparent;">
                            <thead>
                                <tr>
                                    <th>Job Title</th>
                                    <th>Posted Date</th>
                                    <th>Applicants</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($jobs as $job): ?>
                                    <tr>
                                        <td class="fw-bold">
                                            <?= htmlspecialchars($job['title']) ?>
                                            <div class="small text-muted"><?= htmlspecialchars($job['location']) ?></div>
                                        </td>
                                        <td><?= date('M d, Y', strtotime($job['created_at'])) ?></td>
                                        <td>
                                            <span class="badge bg-primary rounded-pill"><?= $job['applicant_count'] ?></span>
                                        </td>
                                        <td><span class="badge bg-success rounded-pill">Active</span></td>
                                        <td>
                                            <a href="#" class="btn btn-sm btn-outline-info me-1" title="View Applicants"><i class="fa-solid fa-users"></i></a>
                                            <a href="recruiter_dashboard.php?delete=<?= $job['job_id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this job?');" title="Delete"><i class="fa-solid fa-trash"></i></a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fa-solid fa-box-open fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">You haven't posted any jobs yet.</h5>
                        <a href="post_job.php" class="btn btn-primary mt-3">Post a Job</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
