<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

require_login();
require_recruiter();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize_input($_POST['title']);
    $company = sanitize_input($_POST['company']);
    $location = sanitize_input($_POST['location']);
    $salary = sanitize_input($_POST['salary']);
    $skills = sanitize_input($_POST['skills']);
    $description = sanitize_input($_POST['description']);
    $recruiter_id = $_SESSION['user_id'];

    if (empty($title) || empty($company) || empty($location) || empty($salary) || empty($description) || empty($skills)) {
        $error = 'Please fill in all fields.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO jobs (title, company, location, salary, description, skills, recruiter_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$title, $company, $location, $salary, $description, $skills, $recruiter_id])) {
            $success = 'Job posted successfully!';
        } else {
            $error = 'Failed to post job.';
        }
    }
}

require_once 'includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="glass-card p-4 p-md-5">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="fw-bold mb-0">Post a New Job</h3>
                    <a href="recruiter_dashboard.php" class="btn btn-outline-light btn-sm">Back to Dashboard</a>
                </div>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>
                <?php if ($success): ?>
                    <div class="alert alert-success"><?= $success ?>
                        <div class="mt-2">
                            <a href="recruiter_dashboard.php" class="btn btn-sm btn-outline-success">View Dashboard</a>
                            <a href="view_jobs.php" class="btn btn-sm btn-success">View Live Job</a>
                        </div>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-light">Job Title</label>
                            <input type="text" name="title" class="form-control" required placeholder="e.g. Senior Frontend Developer">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-light">Company Name</label>
                            <input type="text" name="company" class="form-control" required placeholder="e.g. Tech Solutions Inc.">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-light">Location</label>
                            <input type="text" name="location" class="form-control" required placeholder="e.g. Remote, New York, etc.">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-light">Salary Range</label>
                            <input type="text" name="salary" class="form-control" required placeholder="e.g. $80k - $120k">
                        </div>
                        <div class="col-12">
                            <label class="form-label text-light">Required Skills (Comma separated)</label>
                            <input type="text" name="skills" class="form-control" required placeholder="e.g. React, Node.js, TypeScript">
                        </div>
                        <div class="col-12">
                            <label class="form-label text-light">Job Description</label>
                            <textarea name="description" class="form-control" rows="6" required placeholder="Describe the role, responsibilities, and requirements..."></textarea>
                        </div>
                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-primary w-100 py-3 fw-bold">Post Job</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
