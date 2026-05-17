<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

$search = isset($_GET['q']) ? sanitize_input($_GET['q']) : '';
$location = isset($_GET['location']) ? sanitize_input($_GET['location']) : '';

$query = "SELECT j.*, u.profile_image FROM jobs j JOIN users u ON j.recruiter_id = u.id WHERE 1=1";
$params = [];

if ($search) {
    $query .= " AND (j.title LIKE ? OR j.company LIKE ? OR j.skills LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($location) {
    $query .= " AND j.location LIKE ?";
    $params[] = "%$location%";
}

$query .= " ORDER BY j.created_at DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$jobs = $stmt->fetchAll();

require_once 'includes/header.php';
?>

<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12 text-center">
            <h2 class="fw-bold">Browse <span class="text-gradient">Jobs</span></h2>
            <p class="text-muted">Find the perfect role from our latest listings.</p>
        </div>
    </div>

    <!-- Search Filters -->
    <div class="glass-card p-4 mb-5">
        <form method="GET" action="view_jobs.php" class="row g-3">
            <div class="col-md-5">
                <input type="text" name="q" class="form-control" placeholder="Job title, keywords, or company" value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-md-5">
                <input type="text" name="location" class="form-control" placeholder="Location" value="<?= htmlspecialchars($location) ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100 h-100">Filter</button>
            </div>
        </form>
    </div>

    <!-- Job Listings -->
    <div class="row g-4">
        <?php if(count($jobs) > 0): ?>
            <?php foreach($jobs as $job): ?>
            <div class="col-12">
                <div class="glass-card p-4 transition-hover">
                    <div class="row align-items-center">
                        <div class="col-md-2 text-center mb-3 mb-md-0">
                            <div class="bg-secondary rounded mx-auto" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                                <i class="fa-solid fa-building text-white fa-2x"></i>
                            </div>
                        </div>
                        <div class="col-md-7">
                            <h4 class="fw-bold mb-1"><?= htmlspecialchars($job['title']) ?></h4>
                            <p class="text-muted mb-2"><?= htmlspecialchars($job['company']) ?> &bull; <i class="fa-solid fa-location-dot ms-1 me-1"></i> <?= htmlspecialchars($job['location']) ?></p>
                            <div class="d-flex gap-2 flex-wrap mb-3 mb-md-0">
                                <?php 
                                $skills = explode(',', $job['skills']);
                                foreach($skills as $skill): ?>
                                    <span class="badge badge-soft-primary rounded-pill"><?= htmlspecialchars(trim($skill)) ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="col-md-3 text-md-end">
                            <h5 class="fw-bold text-primary mb-3"><?= htmlspecialchars($job['salary']) ?></h5>
                            <a href="apply_job.php?id=<?= $job['job_id'] ?>" class="btn btn-outline-light rounded-pill px-4 w-100">Apply Now</a>
                            <div class="text-muted small mt-2"><i class="fa-regular fa-clock me-1"></i> Posted <?= date('M d', strtotime($job['created_at'])) ?></div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5 glass-card">
                <i class="fa-solid fa-search fa-3x text-muted mb-3"></i>
                <h4 class="text-muted">No jobs found matching your criteria.</h4>
                <a href="view_jobs.php" class="btn btn-outline-primary mt-3">Clear Filters</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
