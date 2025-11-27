<?php
require_once 'includes/functions.php';
require_once 'config/database.php';
require_once 'models/Application.php';

// Require login and non-admin
require_login();
if (is_admin()) {
    redirect('admin/dashboard.php');
}

$database = new Database();
$db = $database->getConnection();
$application = new Application($db);

// Get user's applications
$applications = $application->getByVolunteer($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Applications - Volunteer Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">Volunteer Management</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="navbar-nav ms-auto">
                    <a class="nav-link active" href="my_applications.php">My Applications</a>
                    <a class="nav-link" href="profile.php">Profile</a>
                    <a class="nav-link" href="logout.php">Logout</a>
                    <span class="navbar-text">
                        Welcome, <?php echo escape_html($_SESSION['first_name']); ?>!
                    </span>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <?php display_flash_message(); ?>

        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1>My Applications</h1>
                    <a href="index.php" class="btn btn-primary">Browse Opportunities</a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <?php if (empty($applications)): ?>
                    <div class="card">
                        <div class="card-body text-center py-5">
                            <h5>No Applications Yet</h5>
                            <p class="text-muted">You haven't applied for any volunteer opportunities yet.</p>
                            <a href="index.php" class="btn btn-primary">Browse Available Opportunities</a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="row">
                        <?php foreach ($applications as $app): ?>
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <h5 class="card-title"><?php echo escape_html($app['title']); ?></h5>
                                        <p class="card-text"><?php echo escape_html(substr($app['description'], 0, 100)) . '...'; ?></p>
                                        
                                        <div class="mb-2">
                                            <small class="text-muted">
                                                <i class="fas fa-calendar"></i> <?php echo format_date($app['event_date']); ?>
                                                <?php if ($app['start_time']): ?>
                                                    at <?php echo format_time($app['start_time']); ?>
                                                <?php endif; ?>
                                            </small>
                                        </div>
                                        
                                        <div class="mb-2">
                                            <small class="text-muted">
                                                <i class="fas fa-map-marker-alt"></i> <?php echo escape_html($app['location']); ?>
                                            </small>
                                        </div>

                                        <div class="mb-3">
                                            <small class="text-muted">
                                                <i class="fas fa-clock"></i> Applied: <?php echo format_date($app['applied_at']); ?>
                                            </small>
                                        </div>

                                        <div class="mb-3">
                                            <span class="badge bg-<?php 
                                                echo $app['status'] === 'approved' ? 'success' : 
                                                    ($app['status'] === 'rejected' ? 'danger' : 
                                                    ($app['status'] === 'withdrawn' ? 'secondary' : 'warning')); 
                                            ?> fs-6">
                                                <?php echo ucfirst($app['status']); ?>
                                            </span>
                                        </div>

                                        <?php if ($app['application_message']): ?>
                                            <div class="mb-3">
                                                <small class="text-muted">
                                                    <strong>Your message:</strong><br>
                                                    <?php echo escape_html(substr($app['application_message'], 0, 100)); ?>
                                                    <?php if (strlen($app['application_message']) > 100): ?>...<?php endif; ?>
                                                </small>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="card-footer">
                                        <a href="opportunity_details.php?id=<?php echo $app['opportunity_id']; ?>" class="btn btn-outline-primary btn-sm">
                                            View Opportunity
                                        </a>
                                        <?php if ($app['status'] === 'pending'): ?>
                                            <button class="btn btn-outline-danger btn-sm" 
                                                    onclick="withdrawApplication(<?php echo $app['id']; ?>)">
                                                Withdraw
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Application Statistics -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Application Summary</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row text-center">
                                        <div class="col-md-3">
                                            <h4 class="text-primary"><?php echo count($applications); ?></h4>
                                            <p class="mb-0">Total Applications</p>
                                        </div>
                                        <div class="col-md-3">
                                            <h4 class="text-warning"><?php echo count(array_filter($applications, function($app) { return $app['status'] === 'pending'; })); ?></h4>
                                            <p class="mb-0">Pending</p>
                                        </div>
                                        <div class="col-md-3">
                                            <h4 class="text-success"><?php echo count(array_filter($applications, function($app) { return $app['status'] === 'approved'; })); ?></h4>
                                            <p class="mb-0">Approved</p>
                                        </div>
                                        <div class="col-md-3">
                                            <h4 class="text-danger"><?php echo count(array_filter($applications, function($app) { return $app['status'] === 'rejected'; })); ?></h4>
                                            <p class="mb-0">Rejected</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Withdraw Application Modal -->
    <div class="modal fade" id="withdrawModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Withdraw Application</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to withdraw your application? This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmWithdraw">Withdraw Application</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let applicationToWithdraw = null;

        function withdrawApplication(applicationId) {
            applicationToWithdraw = applicationId;
            const modal = new bootstrap.Modal(document.getElementById('withdrawModal'));
            modal.show();
        }

        document.getElementById('confirmWithdraw').addEventListener('click', function() {
            if (applicationToWithdraw) {
                window.location.href = 'withdraw_application.php?id=' + applicationToWithdraw + '&token=<?php echo generate_csrf_token(); ?>';
            }
        });
    </script>
</body>
</html>

