<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

require_login();

if (is_recruiter() || is_admin()) {
    redirect('index.php');
}

$job_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$job_id) {
    redirect('view_jobs.php');
}

// Fetch job details
$stmt = $pdo->prepare("SELECT j.*, u.name as recruiter_name, u.email as recruiter_email FROM jobs j JOIN users u ON j.recruiter_id = u.id WHERE j.job_id = ?");
$stmt->execute([$job_id]);
$job = $stmt->fetch();

if (!$job) {
    redirect('view_jobs.php');
}

// Check if already applied
$stmt = $pdo->prepare("SELECT app_id FROM applications WHERE user_id = ? AND job_id = ?");
$stmt->execute([$_SESSION['user_id'], $job_id]);
$already_applied = $stmt->rowCount() > 0;

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$already_applied) {
    if (isset($_FILES['resume']) && $_FILES['resume']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['resume']['tmp_name'];
        $file_name = $_FILES['resume']['name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
        if ($file_ext === 'pdf') {
            $new_file_name = uniqid('resume_') . '.pdf';
            $upload_path = 'uploads/resumes/' . $new_file_name;
            
            // Ensure directory exists
            if (!is_dir('uploads/resumes/')) {
                mkdir('uploads/resumes/', 0777, true);
            }
            
            if (move_uploaded_file($file_tmp, $upload_path)) {
                $stmt = $pdo->prepare("INSERT INTO applications (user_id, job_id, resume) VALUES (?, ?, ?)");
                if ($stmt->execute([$_SESSION['user_id'], $job_id, $new_file_name])) {
                    $success = 'Successfully applied for this job!';
                    $already_applied = true;
                } else {
                    $error = 'Database error. Please try again.';
                }
            } else {
                $error = 'Failed to upload resume.';
            }
        } else {
            $error = 'Only PDF files are allowed.';
        }
    } else {
        $error = 'Please upload a resume.';
    }
}

require_once 'includes/header.php';
?>

<div class="container py-5">
    <div class="row">
        <!-- Job Details -->
        <div class="col-lg-8 mb-4 mb-lg-0">
            <div class="glass-card p-5">
                <div class="d-flex align-items-center mb-4">
                    <div class="bg-secondary rounded p-3 me-4" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                        <i class="fa-solid fa-building text-white fa-2x"></i>
                    </div>
                    <div>
                        <h2 class="fw-bold mb-1"><?= htmlspecialchars($job['title']) ?></h2>
                        <h5 class="text-muted mb-0"><?= htmlspecialchars($job['company']) ?></h5>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-sm-4">
                        <div class="p-3 bg-dark rounded border border-secondary text-center">
                            <i class="fa-solid fa-location-dot text-primary mb-2 fa-lg"></i>
                            <h6 class="mb-0 text-muted">Location</h6>
                            <span class="fw-bold"><?= htmlspecialchars($job['location']) ?></span>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="p-3 bg-dark rounded border border-secondary text-center">
                            <i class="fa-solid fa-dollar-sign text-success mb-2 fa-lg"></i>
                            <h6 class="mb-0 text-muted">Salary</h6>
                            <span class="fw-bold"><?= htmlspecialchars($job['salary']) ?></span>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="p-3 bg-dark rounded border border-secondary text-center">
                            <i class="fa-regular fa-clock text-info mb-2 fa-lg"></i>
                            <h6 class="mb-0 text-muted">Posted</h6>
                            <span class="fw-bold"><?= date('M d, Y', strtotime($job['created_at'])) ?></span>
                        </div>
                    </div>
                </div>

                <h4 class="fw-bold mb-3">Job Description</h4>
                <div class="text-muted mb-5" style="white-space: pre-wrap;"><?= htmlspecialchars($job['description']) ?></div>

                <h4 class="fw-bold mb-3">Required Skills</h4>
                <div class="d-flex gap-2 flex-wrap">
                    <?php 
                    $skills = explode(',', $job['skills']);
                    foreach($skills as $skill): ?>
                        <span class="badge badge-soft-primary rounded-pill px-3 py-2"><?= htmlspecialchars(trim($skill)) ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Apply Form -->
        <div class="col-lg-4">
            <div class="glass-card p-4 sticky-top" style="top: 100px;">
                <h4 class="fw-bold mb-4">Apply for this Job</h4>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>
                <?php if ($success): ?>
                    <div class="alert alert-success"><?= $success ?></div>
                <?php endif; ?>

                <?php if ($already_applied): ?>
                    <div class="alert alert-info">
                        <i class="fa-solid fa-circle-check me-2"></i>You have already applied for this position.
                    </div>
                    <a href="dashboard.php" class="btn btn-outline-light w-100">Back to Dashboard</a>
                <?php else: ?>
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-4">
                            <label class="form-label text-light">Upload Resume (PDF only)</label>
                            <input type="file" name="resume" class="form-control" accept=".pdf" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Submit Application</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
