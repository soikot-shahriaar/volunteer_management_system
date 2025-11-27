<?php
require_once '../includes/functions.php';
require_once '../config/database.php';
require_once '../models/Opportunity.php';

// Require admin access
require_admin();

$database = new Database();
$db = $database->getConnection();
$opportunity = new Opportunity($db);

// Handle delete action
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    if (verify_csrf_token($_GET['token'] ?? '')) {
        $opportunity->id = $_GET['id'];
        if ($opportunity->delete()) {
            set_flash_message('Opportunity deleted successfully.', 'success');
        } else {
            set_flash_message('Failed to delete opportunity.', 'danger');
        }
    } else {
        set_flash_message('Invalid request.', 'danger');
    }
    redirect('opportunities.php');
}

// Get all opportunities
$opportunities = $opportunity->getAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Opportunities - Admin</title>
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
                    <a class="nav-link active" href="opportunities.php">Opportunities</a>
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
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1>Manage Opportunities</h1>
                    <a href="add_opportunity.php" class="btn btn-primary">Add New Opportunity</a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <?php if (empty($opportunities)): ?>
                            <div class="text-center py-5">
                                <h5>No opportunities created yet</h5>
                                <p class="text-muted">Create your first volunteer opportunity to get started.</p>
                                <a href="add_opportunity.php" class="btn btn-primary">Add Opportunity</a>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Title</th>
                                            <th>Date</th>
                                            <th>Location</th>
                                            <th>Status</th>
                                            <th>Volunteers</th>
                                            <th>Created</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($opportunities as $opp): ?>
                                            <tr>
                                                <td>
                                                    <strong><?php echo escape_html($opp['title']); ?></strong>
                                                    <br>
                                                    <small class="text-muted">
                                                        <?php echo escape_html(substr($opp['description'], 0, 100)) . '...'; ?>
                                                    </small>
                                                </td>
                                                <td>
                                                    <?php echo format_date($opp['event_date']); ?>
                                                    <?php if ($opp['start_time']): ?>
                                                        <br><small><?php echo format_time($opp['start_time']); ?></small>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?php echo escape_html($opp['location']); ?></td>
                                                <td>
                                                    <span class="badge bg-<?php 
                                                        echo $opp['status'] === 'active' ? 'success' : 
                                                            ($opp['status'] === 'completed' ? 'info' : 'secondary'); 
                                                    ?>">
                                                        <?php echo ucfirst($opp['status']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <?php echo $opp['current_volunteers']; ?>
                                                    <?php if ($opp['max_volunteers']): ?>
                                                        / <?php echo $opp['max_volunteers']; ?>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?php echo format_date($opp['created_at']); ?></td>
                                                <td>
                                                    <div class="btn-group btn-group-sm" role="group">
                                                        <a href="../opportunity_details.php?id=<?php echo $opp['id']; ?>" 
                                                           class="btn btn-outline-info" title="View">
                                                            View
                                                        </a>
                                                        <a href="edit_opportunity.php?id=<?php echo $opp['id']; ?>" 
                                                           class="btn btn-outline-primary" title="Edit">
                                                            Edit
                                                        </a>
                                                        <a href="view_applications.php?opportunity_id=<?php echo $opp['id']; ?>" 
                                                           class="btn btn-outline-success" title="Applications">
                                                            Apps (<?php echo $opp['current_volunteers']; ?>)
                                                        </a>
                                                        <a href="?action=delete&id=<?php echo $opp['id']; ?>&token=<?php echo generate_csrf_token(); ?>" 
                                                           class="btn btn-outline-danger" title="Delete"
                                                           onclick="return confirm('Are you sure you want to delete this opportunity?')">
                                                            Delete
                                                        </a>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

