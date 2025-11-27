<?php
require_once 'includes/functions.php';
require_once 'config/database.php';
require_once 'models/Opportunity.php';
require_once 'models/Application.php';

// Get opportunity ID
$opportunity_id = $_GET['id'] ?? 0;

if (!$opportunity_id) {
    redirect('index.php');
}

$database = new Database();
$db = $database->getConnection();
$opportunity = new Opportunity($db);
$application = new Application($db);

// Get opportunity details
$opp_details = $opportunity->findById($opportunity_id);

if (!$opp_details) {
    set_flash_message('Opportunity not found.', 'danger');
    redirect('index.php');
}

// Check if user has already applied
$user_applied = false;
if (is_logged_in() && !is_admin()) {
    $user_applied = $application->exists($opportunity_id, $_SESSION['user_id']);
}

// Check if opportunity is full
$is_full = $opportunity->isFull();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo escape_html($opp_details['title']); ?> - Volunteer Management System</title>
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
                    <?php if (is_logged_in()): ?>
                        <?php if (is_admin()): ?>
                            <a class="nav-link" href="admin/dashboard.php">Admin Dashboard</a>
                        <?php else: ?>
                            <a class="nav-link" href="my_applications.php">My Applications</a>
                        <?php endif; ?>
                        <a class="nav-link" href="profile.php">Profile</a>
                        <a class="nav-link" href="logout.php">Logout</a>
                        <span class="navbar-text">
                            Welcome, <?php echo escape_html($_SESSION['first_name']); ?>!
                        </span>
                    <?php else: ?>
                        <a class="nav-link" href="login.php">Login</a>
                        <a class="nav-link" href="register.php">Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <?php display_flash_message(); ?>

        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item active">Opportunity Details</li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <h1 class="card-title"><?php echo escape_html($opp_details['title']); ?></h1>
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <p><strong>Date:</strong> <?php echo format_date($opp_details['event_date']); ?></p>
                                <?php if ($opp_details['start_time']): ?>
                                    <p><strong>Time:</strong> 
                                        <?php echo format_time($opp_details['start_time']); ?>
                                        <?php if ($opp_details['end_time']): ?>
                                            - <?php echo format_time($opp_details['end_time']); ?>
                                        <?php endif; ?>
                                    </p>
                                <?php endif; ?>
                                <p><strong>Location:</strong> <?php echo escape_html($opp_details['location']); ?></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Status:</strong> 
                                    <span class="badge bg-<?php echo $opp_details['status'] === 'active' ? 'success' : 'secondary'; ?>">
                                        <?php echo ucfirst($opp_details['status']); ?>
                                    </span>
                                </p>
                                <?php if ($opp_details['max_volunteers']): ?>
                                    <p><strong>Volunteers:</strong> 
                                        <?php echo $opp_details['current_volunteers']; ?>/<?php echo $opp_details['max_volunteers']; ?>
                                        <?php if ($is_full): ?>
                                            <span class="badge bg-warning">Full</span>
                                        <?php endif; ?>
                                    </p>
                                <?php else: ?>
                                    <p><strong>Volunteers:</strong> <?php echo $opp_details['current_volunteers']; ?> registered</p>
                                <?php endif; ?>
                                <p><strong>Created by:</strong> <?php echo escape_html($opp_details['first_name'] . ' ' . $opp_details['last_name']); ?></p>
                            </div>
                        </div>

                        <div class="mb-4">
                            <h5>Description</h5>
                            <p><?php echo nl2br(escape_html($opp_details['description'])); ?></p>
                        </div>

                        <?php if ($opp_details['required_skills']): ?>
                            <div class="mb-4">
                                <h5>Required Skills</h5>
                                <p><?php echo nl2br(escape_html($opp_details['required_skills'])); ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5>Apply for this Opportunity</h5>
                    </div>
                    <div class="card-body">
                        <?php if (!is_logged_in()): ?>
                            <p>You need to be logged in to apply for this opportunity.</p>
                            <a href="login.php" class="btn btn-primary">Login</a>
                            <a href="register.php" class="btn btn-outline-primary">Register</a>
                        <?php elseif (is_admin()): ?>
                            <p>Administrators cannot apply for opportunities.</p>
                            <a href="admin/view_applications.php?opportunity_id=<?php echo $opportunity_id; ?>" class="btn btn-primary">
                                View Applications
                            </a>
                        <?php elseif ($opp_details['status'] !== 'active'): ?>
                            <p>This opportunity is no longer accepting applications.</p>
                        <?php elseif ($is_full): ?>
                            <p>This opportunity is currently full. Please check back later or apply for other opportunities.</p>
                        <?php elseif ($user_applied): ?>
                            <div class="alert alert-info">
                                <strong>Application Submitted!</strong><br>
                                You have already applied for this opportunity. Check your <a href="my_applications.php">applications page</a> for status updates.
                            </div>
                        <?php else: ?>
                            <p>Ready to make a difference? Apply for this volunteer opportunity!</p>
                            <a href="apply.php?id=<?php echo $opportunity_id; ?>" class="btn btn-success btn-lg w-100">
                                Apply Now
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if (is_admin()): ?>
                    <div class="card mt-3">
                        <div class="card-header">
                            <h5>Admin Actions</h5>
                        </div>
                        <div class="card-body">
                            <a href="admin/edit_opportunity.php?id=<?php echo $opportunity_id; ?>" class="btn btn-primary btn-sm w-100 mb-2">
                                Edit Opportunity
                            </a>
                            <a href="admin/view_applications.php?opportunity_id=<?php echo $opportunity_id; ?>" class="btn btn-info btn-sm w-100 mb-2">
                                View Applications (<?php echo $opp_details['current_volunteers']; ?>)
                            </a>
                            <a href="admin/opportunities.php" class="btn btn-secondary btn-sm w-100">
                                Back to Management
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

