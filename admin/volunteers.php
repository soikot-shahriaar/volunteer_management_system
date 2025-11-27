<?php
require_once '../includes/functions.php';
require_once '../config/database.php';
require_once '../models/User.php';
require_once '../models/Application.php';

// Require admin access
require_admin();

$database = new Database();
$db = $database->getConnection();
$user = new User($db);
$application = new Application($db);

// Get all volunteers
$volunteers = $user->getAllVolunteers();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Volunteers - Admin</title>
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
                    <a class="nav-link" href="applications.php">Applications</a>
                    <a class="nav-link active" href="volunteers.php">Volunteers</a>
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
                <h1>Registered Volunteers</h1>
                <p class="lead">View and manage volunteer accounts</p>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h4><?php echo count($volunteers); ?></h4>
                        <p class="mb-0">Total Volunteers</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <h4><?php echo count(array_filter($volunteers, function($v) { return strtotime($v['created_at']) > strtotime('-30 days'); })); ?></h4>
                        <p class="mb-0">New This Month</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <h4><?php echo count(array_filter($volunteers, function($v) { return strtotime($v['created_at']) > strtotime('-7 days'); })); ?></h4>
                        <p class="mb-0">New This Week</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <?php if (empty($volunteers)): ?>
                            <div class="text-center py-5">
                                <h5>No volunteers registered yet</h5>
                                <p class="text-muted">Volunteers will appear here when they register for accounts.</p>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Phone</th>
                                            <th>Username</th>
                                            <th>Registered</th>
                                            <th>Applications</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($volunteers as $volunteer): ?>
                                            <?php
                                            // Get application count for this volunteer
                                            $volunteer_applications = $application->getByVolunteer($volunteer['id']);
                                            $app_count = count($volunteer_applications);
                                            $approved_count = count(array_filter($volunteer_applications, function($app) { return $app['status'] === 'approved'; }));
                                            ?>
                                            <tr>
                                                <td>
                                                    <strong><?php echo escape_html($volunteer['first_name'] . ' ' . $volunteer['last_name']); ?></strong>
                                                </td>
                                                <td><?php echo escape_html($volunteer['email']); ?></td>
                                                <td><?php echo escape_html($volunteer['phone'] ?: 'Not provided'); ?></td>
                                                <td><?php echo escape_html($volunteer['username']); ?></td>
                                                <td><?php echo format_date($volunteer['created_at']); ?></td>
                                                <td>
                                                    <span class="badge bg-primary"><?php echo $app_count; ?> total</span>
                                                    <?php if ($approved_count > 0): ?>
                                                        <span class="badge bg-success"><?php echo $approved_count; ?> approved</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <div class="btn-group btn-group-sm" role="group">
                                                        <button class="btn btn-outline-info" 
                                                                onclick="viewVolunteerDetails(<?php echo $volunteer['id']; ?>)"
                                                                data-bs-toggle="modal" 
                                                                data-bs-target="#volunteerModal">
                                                            View Details
                                                        </button>
                                                    </div>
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

    <!-- Volunteer Details Modal -->
    <div class="modal fade" id="volunteerModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Volunteer Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="volunteerDetails">
                    <!-- Content will be loaded here -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function viewVolunteerDetails(volunteerId) {
            // Find volunteer data
            const volunteers = <?php echo json_encode($volunteers); ?>;
            const volunteer = volunteers.find(v => v.id == volunteerId);
            
            if (volunteer) {
                const detailsHtml = `
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Personal Information</h6>
                            <p><strong>Name:</strong> ${volunteer.first_name} ${volunteer.last_name}</p>
                            <p><strong>Email:</strong> ${volunteer.email}</p>
                            <p><strong>Phone:</strong> ${volunteer.phone || 'Not provided'}</p>
                            <p><strong>Username:</strong> ${volunteer.username}</p>
                        </div>
                        <div class="col-md-6">
                            <h6>Account Information</h6>
                            <p><strong>Registered:</strong> ${new Date(volunteer.created_at).toLocaleDateString()}</p>
                            <p><strong>Last Updated:</strong> ${new Date(volunteer.updated_at).toLocaleDateString()}</p>
                            <p><strong>Account Type:</strong> ${volunteer.user_type}</p>
                        </div>
                    </div>
                    <hr>
                    <div class="text-center">
                        <p class="text-muted">For detailed application history, please check the Applications section.</p>
                    </div>
                `;
                
                document.getElementById('volunteerDetails').innerHTML = detailsHtml;
            }
        }
    </script>
</body>
</html>

