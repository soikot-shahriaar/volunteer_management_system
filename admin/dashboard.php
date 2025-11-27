<?php
require_once '../includes/functions.php';
require_once '../config/database.php';
require_once '../models/Opportunity.php';
require_once '../models/Application.php';
require_once '../models/User.php';

// Require admin access
require_admin();

$database = new Database();
$db = $database->getConnection();

// Get statistics
$opportunity = new Opportunity($db);
$application = new Application($db);
$user = new User($db);

$opportunities = $opportunity->getAll();
$applications = $application->getAll();
$volunteers = $user->getAllVolunteers();
$app_stats = $application->getStats();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Volunteer Management System</title>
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
                    <a class="nav-link active" href="dashboard.php">Dashboard</a>
                    <a class="nav-link" href="opportunities.php">Opportunities</a>
                    <a class="nav-link" href="applications.php">Applications</a>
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
                <h1>Admin Dashboard</h1>
                <p class="lead">Manage volunteer opportunities and applications</p>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4><?php echo count($opportunities); ?></h4>
                                <p class="mb-0">Total Opportunities</p>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-calendar-alt fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4><?php echo count($volunteers); ?></h4>
                                <p class="mb-0">Registered Volunteers</p>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-users fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4><?php echo $app_stats['total']; ?></h4>
                                <p class="mb-0">Total Applications</p>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-file-alt fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4><?php echo $app_stats['pending']; ?></h4>
                                <p class="mb-0">Pending Applications</p>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-clock fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <a href="add_opportunity.php" class="btn btn-primary me-2">Add New Opportunity</a>
                        <a href="opportunities.php" class="btn btn-outline-primary me-2">Manage Opportunities</a>
                        <a href="applications.php" class="btn btn-outline-info me-2">Review Applications</a>
                        <a href="volunteers.php" class="btn btn-outline-success">View Volunteers</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Opportunities -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5>Recent Opportunities</h5>
                        <a href="opportunities.php" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="card-body">
                        <?php if (empty($opportunities)): ?>
                            <p class="text-muted">No opportunities created yet.</p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Title</th>
                                            <th>Date</th>
                                            <th>Location</th>
                                            <th>Status</th>
                                            <th>Applications</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach (array_slice($opportunities, 0, 5) as $opp): ?>
                                            <tr>
                                                <td><?php echo escape_html($opp['title']); ?></td>
                                                <td><?php echo format_date($opp['event_date']); ?></td>
                                                <td><?php echo escape_html($opp['location']); ?></td>
                                                <td>
                                                    <span class="badge bg-<?php echo $opp['status'] === 'active' ? 'success' : 'secondary'; ?>">
                                                        <?php echo ucfirst($opp['status']); ?>
                                                    </span>
                                                </td>
                                                <td><?php echo $opp['current_volunteers']; ?></td>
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

        <!-- Recent Applications -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5>Recent Applications</h5>
                        <a href="applications.php" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="card-body">
                        <?php if (empty($applications)): ?>
                            <p class="text-muted">No applications received yet.</p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Volunteer</th>
                                            <th>Opportunity</th>
                                            <th>Applied Date</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach (array_slice($applications, 0, 5) as $app): ?>
                                            <tr>
                                                <td><?php echo escape_html($app['first_name'] . ' ' . $app['last_name']); ?></td>
                                                <td><?php echo escape_html($app['opportunity_title']); ?></td>
                                                <td><?php echo format_date($app['applied_at']); ?></td>
                                                <td>
                                                    <span class="badge bg-<?php 
                                                        echo $app['status'] === 'approved' ? 'success' : 
                                                            ($app['status'] === 'rejected' ? 'danger' : 'warning'); 
                                                    ?>">
                                                        <?php echo ucfirst($app['status']); ?>
                                                    </span>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

