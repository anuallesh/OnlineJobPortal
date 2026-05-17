<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

// Fetch recent jobs
$stmt = $pdo->query("SELECT j.*, u.profile_image FROM jobs j JOIN users u ON j.recruiter_id = u.id ORDER BY j.created_at DESC LIMIT 6");
$jobs = $stmt->fetchAll();

require_once 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section text-center">
    <div class="container position-relative z-1">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold mb-4">Find Your <span class="text-gradient">Dream Job</span> Today</h1>
                <p class="lead text-muted mb-5">Discover thousands of job opportunities with top companies. Your next career move starts here.</p>
                
                <!-- Search Box -->
                <div class="glass-card p-3 rounded-pill mx-auto" style="max-width: 700px;">
                    <form action="view_jobs.php" method="GET" class="d-flex align-items-center">
                        <i class="fa-solid fa-search text-muted ms-3 me-2"></i>
                        <input type="text" name="q" class="form-control bg-transparent border-0 text-white shadow-none" placeholder="Job title, keywords, or company" style="box-shadow: none !important;">
                        <span class="mx-2 text-muted">|</span>
                        <i class="fa-solid fa-location-dot text-muted ms-2 me-2"></i>
                        <input type="text" name="location" class="form-control bg-transparent border-0 text-white shadow-none" placeholder="Location" style="box-shadow: none !important;">
                        <button type="submit" class="btn btn-primary rounded-pill px-4 ms-2">Search</button>
                    </form>
                </div>
                
                <div class="mt-5 text-muted">
                    <p class="mb-2">Popular Searches:</p>
                    <div class="d-flex justify-content-center gap-2 flex-wrap">
                        <a href="view_jobs.php?q=Frontend" class="badge rounded-pill badge-soft-primary text-decoration-none">Frontend Developer</a>
                        <a href="view_jobs.php?q=Backend" class="badge rounded-pill badge-soft-primary text-decoration-none">Backend Developer</a>
                        <a href="view_jobs.php?q=Designer" class="badge rounded-pill badge-soft-primary text-decoration-none">UI/UX Designer</a>
                        <a href="view_jobs.php?q=Data" class="badge rounded-pill badge-soft-primary text-decoration-none">Data Scientist</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Jobs -->
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <div>
                <h2 class="fw-bold mb-2">Featured <span class="text-gradient">Jobs</span></h2>
                <p class="text-muted mb-0">Explore our latest job openings.</p>
            </div>
            <a href="view_jobs.php" class="btn btn-outline-primary rounded-pill">View All Jobs <i class="fa-solid fa-arrow-right ms-2"></i></a>
        </div>
        
        <div class="row g-4">
            <?php if(count($jobs) > 0): ?>
                <?php foreach($jobs as $job): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="glass-card h-100 p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-secondary rounded p-2 me-3" style="width: 48px; height: 48px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fa-solid fa-building text-white fa-lg"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold"><?= htmlspecialchars($job['title']) ?></h5>
                                    <small class="text-muted"><?= htmlspecialchars($job['company']) ?></small>
                                </div>
                            </div>
                            <span class="badge bg-primary rounded-pill px-3 py-2"><i class="fa-solid fa-dollar-sign me-1"></i><?= htmlspecialchars($job['salary']) ?></span>
                        </div>
                        <div class="d-flex gap-3 text-muted small mb-4">
                            <span><i class="fa-solid fa-location-dot me-1"></i> <?= htmlspecialchars($job['location']) ?></span>
                            <span><i class="fa-regular fa-clock me-1"></i> <?= date('M d, Y', strtotime($job['created_at'])) ?></span>
                        </div>
                        <p class="text-muted mb-4 line-clamp-2" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                            <?= htmlspecialchars($job['description']) ?>
                        </p>
                        <div class="d-flex gap-2 mb-4 flex-wrap">
                            <?php 
                            $skills = explode(',', $job['skills']);
                            foreach(array_slice($skills, 0, 3) as $skill): ?>
                                <span class="badge badge-soft-primary rounded-pill"><?= htmlspecialchars(trim($skill)) ?></span>
                            <?php endforeach; ?>
                            <?php if(count($skills) > 3): ?>
                                <span class="badge badge-soft-primary rounded-pill">+<?= count($skills) - 3 ?></span>
                            <?php endif; ?>
                        </div>
                        <a href="apply_job.php?id=<?= $job['job_id'] ?>" class="btn btn-outline-light w-100 rounded-pill">Apply Now</a>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5 text-muted">
                    <i class="fa-solid fa-folder-open fa-3x mb-3"></i>
                    <h4>No jobs posted yet.</h4>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-5 border-top border-secondary" style="border-color: rgba(255,255,255,0.05) !important;">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-3 col-6">
                <h2 class="display-5 fw-bold text-gradient mb-2">10k+</h2>
                <p class="text-muted mb-0">Active Jobs</p>
            </div>
            <div class="col-md-3 col-6">
                <h2 class="display-5 fw-bold text-gradient mb-2">5k+</h2>
                <p class="text-muted mb-0">Companies</p>
            </div>
            <div class="col-md-3 col-6">
                <h2 class="display-5 fw-bold text-gradient mb-2">2M+</h2>
                <p class="text-muted mb-0">Candidates</p>
            </div>
            <div class="col-md-3 col-6">
                <h2 class="display-5 fw-bold text-gradient mb-2">98%</h2>
                <p class="text-muted mb-0">Success Rate</p>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
