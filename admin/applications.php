<?php
require_once '../includes/functions.php';
require_once '../config/database.php';
require_once '../models/Application.php';

// Require admin access
require_admin();

$database = new Database();
$db = $database->getConnection();
$application = new Application($db);

// Handle status update
if (isset($_POST['action']) && $_POST['action'] === 'update_status') {
    if (verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $app_id = $_POST['application_id'] ?? 0;
        $new_status = $_POST['status'] ?? '';
        
        if ($app_id && in_array($new_status, ['pending', 'approved', 'rejected'])) {
            $app = new Application($db);
            $app->id = $app_id;
            if ($app->updateStatus($new_status)) {
                set_flash_message('Application status updated successfully.', 'success');
            } else {
                set_flash_message('Failed to update application status.', 'danger');
            }
        }
    }
    redirect('applications.php');
}

// Get all applications
$applications = $application->getAll();
$stats = $application->getStats();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Applications - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="../index.php">Volunteer Management</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="navbar-nav me-auto">
                    <a class="nav-link" href="dashboard.php">Dashboard</a>
                    <a class="nav-link" href="opportunities.php">Opportunities</a>
                    <a class="nav-link active" href="applications.php">Applications</a>
                    <a class="nav-link" href="volunteers.php">Volunteers</a>
                </div>
                <div class="navbar-nav ms-auto">
                    <a class="nav-link" href="../index.php">View Site</a>
                    <a class="nav-link" href="../logout.php">Logout</a>
                    <span class="navbar-text">
                        Admin: <?php echo escape_html($_SESSION['first_name']); ?>
                    </span>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <?php display_flash_message(); ?>

        <div class="row">
            <div class="col-12">
                <h1>Manage Applications</h1>
                <p class="lead">Review and manage volunteer applications</p>
            </div>
        </div>

        <!-- Statistics -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <h4><?php echo $stats['total']; ?></h4>
                        <p class="mb-0">Total Applications</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <h4><?php echo $stats['pending']; ?></h4>
                        <p class="mb-0">Pending Review</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h4><?php echo $stats['approved']; ?></h4>
                        <p class="mb-0">Approved</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-danger text-white">
                    <div class="card-body">
                        <h4><?php echo $stats['rejected']; ?></h4>
                        <p class="mb-0">Rejected</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <?php if (empty($applications)): ?>
                            <div class="text-center py-5">
                                <h5>No applications received yet</h5>
                                <p class="text-muted">Applications will appear here when volunteers apply for opportunities.</p>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Volunteer</th>
                                            <th>Opportunity</th>
                                            <th>Applied Date</th>
                                            <th>Event Date</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($applications as $app): ?>
                                            <tr>
                                                <td>
                                                    <strong><?php echo escape_html($app['first_name'] . ' ' . $app['last_name']); ?></strong>
                                                    <br>
                                                    <small class="text-muted"><?php echo escape_html($app['email']); ?></small>
                                                </td>
                                                <td>
                                                    <strong><?php echo escape_html($app['opportunity_title']); ?></strong>
                                                    <?php if ($app['application_message']): ?>
                                                        <br>
                                                        <small class="text-muted">
                                                            <?php echo escape_html(substr($app['application_message'], 0, 100)); ?>
                                                            <?php if (strlen($app['application_message']) > 100): ?>...<?php endif; ?>
                                                        </small>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?php echo format_date($app['applied_at']); ?></td>
                                                <td><?php echo format_date($app['event_date']); ?></td>
                                                <td>
                                                    <span class="badge bg-<?php 
                                                        echo $app['status'] === 'approved' ? 'success' : 
                                                            ($app['status'] === 'rejected' ? 'danger' : 
                                                            ($app['status'] === 'withdrawn' ? 'secondary' : 'warning')); 
                                                    ?>">
                                                        <?php echo ucfirst($app['status']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <?php if ($app['status'] === 'pending'): ?>
                                                        <div class="btn-group btn-group-sm" role="group">
                                                            <button class="btn btn-success" 
                                                                    onclick="updateStatus(<?php echo $app['id']; ?>, 'approved')">
                                                                Approve
                                                            </button>
                                                            <button class="btn btn-danger" 
                                                                    onclick="updateStatus(<?php echo $app['id']; ?>, 'rejected')">
                                                                Reject
                                                            </button>
                                                        </div>
                                                    <?php else: ?>
                                                        <button class="btn btn-outline-secondary btn-sm" 
                                                                onclick="updateStatus(<?php echo $app['id']; ?>, 'pending')">
                                                            Reset to Pending
                                                        </button>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Hidden form for status updates -->
    <form id="statusForm" method="POST" style="display: none;">
        <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
        <input type="hidden" name="action" value="update_status">
        <input type="hidden" name="application_id" id="applicationId">
        <input type="hidden" name="status" id="newStatus">
    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function updateStatus(applicationId, status) {
            if (confirm('Are you sure you want to ' + status + ' this application?')) {
                document.getElementById('applicationId').value = applicationId;
                document.getElementById('newStatus').value = status;
                document.getElementById('statusForm').submit();
            }
        }
    </script>
</body>
</html>

