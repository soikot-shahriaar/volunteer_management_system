<?php
require_once 'includes/functions.php';
require_once 'config/database.php';
require_once 'models/Opportunity.php';
require_once 'models/Application.php';

// Require login and non-admin
require_login();
if (is_admin()) {
    redirect('admin/dashboard.php');
}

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
if ($application->exists($opportunity_id, $_SESSION['user_id'])) {
    set_flash_message('You have already applied for this opportunity.', 'warning');
    redirect('opportunity_details.php?id=' . $opportunity_id);
}

// Check if opportunity is active and not full
if ($opp_details['status'] !== 'active') {
    set_flash_message('This opportunity is no longer accepting applications.', 'warning');
    redirect('opportunity_details.php?id=' . $opportunity_id);
}

if ($opportunity->isFull()) {
    set_flash_message('This opportunity is currently full.', 'warning');
    redirect('opportunity_details.php?id=' . $opportunity_id);
}

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Verify CSRF token
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid request. Please try again.';
    } else {
        // Get form data
        $application_message = sanitize_input($_POST['application_message'] ?? '');

        // Create application
        $application->opportunity_id = $opportunity_id;
        $application->volunteer_id = $_SESSION['user_id'];
        $application->application_message = $application_message;
        $application->status = 'pending';

        if ($application->create()) {
            set_flash_message('Your application has been submitted successfully! You will be notified of the status.', 'success');
            redirect('my_applications.php');
        } else {
            $errors[] = 'Failed to submit application. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply for <?php echo escape_html($opp_details['title']); ?> - Volunteer Management System</title>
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
                    <a class="nav-link" href="my_applications.php">My Applications</a>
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
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item"><a href="opportunity_details.php?id=<?php echo $opportunity_id; ?>">Opportunity Details</a></li>
                        <li class="breadcrumb-item active">Apply</li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h4>Apply for Volunteer Opportunity</h4>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?php echo escape_html($error); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="">
                            <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                            
                            <div class="mb-4">
                                <h5>Opportunity Details</h5>
                                <div class="bg-light p-3 rounded">
                                    <h6><?php echo escape_html($opp_details['title']); ?></h6>
                                    <p class="mb-2"><strong>Date:</strong> <?php echo format_date($opp_details['event_date']); ?></p>
                                    <p class="mb-2"><strong>Location:</strong> <?php echo escape_html($opp_details['location']); ?></p>
                                    <?php if ($opp_details['required_skills']): ?>
                                        <p class="mb-0"><strong>Required Skills:</strong> <?php echo escape_html($opp_details['required_skills']); ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="application_message" class="form-label">Application Message</label>
                                <textarea class="form-control" id="application_message" name="application_message" rows="6" 
                                          placeholder="Tell us why you're interested in this opportunity and what you can bring to it..."><?php echo escape_html($_POST['application_message'] ?? ''); ?></textarea>
                                <div class="form-text">Optional: Share your motivation, relevant experience, or any questions you have.</div>
                            </div>

                            <div class="alert alert-info">
                                <h6>Before you apply:</h6>
                                <ul class="mb-0">
                                    <li>Make sure you're available on the scheduled date and time</li>
                                    <li>Review any required skills or qualifications</li>
                                    <li>You'll receive an email notification about your application status</li>
                                    <li>You can view and manage your applications in your profile</li>
                                </ul>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="opportunity_details.php?id=<?php echo $opportunity_id; ?>" class="btn btn-secondary me-md-2">Cancel</a>
                                <button type="submit" class="btn btn-success">Submit Application</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5>Your Profile</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Name:</strong> <?php echo escape_html($_SESSION['first_name'] . ' ' . $_SESSION['last_name']); ?></p>
                        <p><strong>Username:</strong> <?php echo escape_html($_SESSION['username']); ?></p>
                        <p class="mb-3">Make sure your profile information is up to date.</p>
                        <a href="profile.php" class="btn btn-outline-primary btn-sm">Update Profile</a>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-header">
                        <h5>Need Help?</h5>
                    </div>
                    <div class="card-body">
                        <p>If you have questions about this opportunity or the application process, please contact the organization directly.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

