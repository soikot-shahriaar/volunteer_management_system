<?php
require_once '../includes/functions.php';
require_once '../config/database.php';
require_once '../models/Opportunity.php';

// Require admin access
require_admin();

// Get opportunity ID
$opportunity_id = $_GET['id'] ?? 0;

if (!$opportunity_id) {
    set_flash_message('Opportunity not found.', 'danger');
    redirect('opportunities.php');
}

$database = new Database();
$db = $database->getConnection();
$opportunity = new Opportunity($db);

// Load opportunity data
$opp_details = $opportunity->findById($opportunity_id);

if (!$opp_details) {
    set_flash_message('Opportunity not found.', 'danger');
    redirect('opportunities.php');
}

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Verify CSRF token
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid request. Please try again.';
    } else {
        // Get form data
        $title = sanitize_input($_POST['title'] ?? '');
        $description = sanitize_input($_POST['description'] ?? '');
        $location = sanitize_input($_POST['location'] ?? '');
        $event_date = sanitize_input($_POST['event_date'] ?? '');
        $start_time = sanitize_input($_POST['start_time'] ?? '');
        $end_time = sanitize_input($_POST['end_time'] ?? '');
        $required_skills = sanitize_input($_POST['required_skills'] ?? '');
        $max_volunteers = sanitize_input($_POST['max_volunteers'] ?? '');
        $status = sanitize_input($_POST['status'] ?? 'active');

        // Validate required fields
        $required_fields = ['title', 'description', 'location', 'event_date'];
        $field_errors = validate_required_fields($required_fields, $_POST);
        $errors = array_merge($errors, $field_errors);

        // Validate date
        if (!empty($event_date)) {
            $date = DateTime::createFromFormat('Y-m-d', $event_date);
            if (!$date || $date->format('Y-m-d') !== $event_date) {
                $errors[] = 'Please enter a valid event date.';
            }
        }

        // Validate max volunteers
        if (!empty($max_volunteers) && (!is_numeric($max_volunteers) || $max_volunteers < 1)) {
            $errors[] = 'Maximum volunteers must be a positive number.';
        }

        // Update opportunity if no errors
        if (empty($errors)) {
            $opportunity->title = $title;
            $opportunity->description = $description;
            $opportunity->location = $location;
            $opportunity->event_date = $event_date;
            $opportunity->start_time = !empty($start_time) ? $start_time : null;
            $opportunity->end_time = !empty($end_time) ? $end_time : null;
            $opportunity->required_skills = $required_skills;
            $opportunity->max_volunteers = !empty($max_volunteers) ? (int)$max_volunteers : null;
            $opportunity->status = $status;

            if ($opportunity->update()) {
                set_flash_message('Opportunity updated successfully!', 'success');
                redirect('opportunities.php');
            } else {
                $errors[] = 'Failed to update opportunity. Please try again.';
            }
        }
    }
} else {
    // Pre-populate form with existing data
    $_POST['title'] = $opp_details['title'];
    $_POST['description'] = $opp_details['description'];
    $_POST['location'] = $opp_details['location'];
    $_POST['event_date'] = $opp_details['event_date'];
    $_POST['start_time'] = $opp_details['start_time'];
    $_POST['end_time'] = $opp_details['end_time'];
    $_POST['required_skills'] = $opp_details['required_skills'];
    $_POST['max_volunteers'] = $opp_details['max_volunteers'];
    $_POST['status'] = $opp_details['status'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Opportunity - Admin</title>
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
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1>Edit Opportunity</h1>
                    <a href="opportunities.php" class="btn btn-secondary">Back to Opportunities</a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="card">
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
                            
                            <div class="mb-3">
                                <label for="title" class="form-label">Opportunity Title *</label>
                                <input type="text" class="form-control" id="title" name="title" 
                                       value="<?php echo escape_html($_POST['title'] ?? ''); ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Description *</label>
                                <textarea class="form-control" id="description" name="description" rows="5" required><?php echo escape_html($_POST['description'] ?? ''); ?></textarea>
                                <div class="form-text">Provide a detailed description of the volunteer opportunity.</div>
                            </div>

                            <div class="mb-3">
                                <label for="location" class="form-label">Location *</label>
                                <input type="text" class="form-control" id="location" name="location" 
                                       value="<?php echo escape_html($_POST['location'] ?? ''); ?>" required>
                            </div>

                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="event_date" class="form-label">Event Date *</label>
                                    <input type="date" class="form-control" id="event_date" name="event_date" 
                                           value="<?php echo escape_html($_POST['event_date'] ?? ''); ?>" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="start_time" class="form-label">Start Time</label>
                                    <input type="time" class="form-control" id="start_time" name="start_time" 
                                           value="<?php echo escape_html($_POST['start_time'] ?? ''); ?>">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="end_time" class="form-label">End Time</label>
                                    <input type="time" class="form-control" id="end_time" name="end_time" 
                                           value="<?php echo escape_html($_POST['end_time'] ?? ''); ?>">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="required_skills" class="form-label">Required Skills</label>
                                <textarea class="form-control" id="required_skills" name="required_skills" rows="3"><?php echo escape_html($_POST['required_skills'] ?? ''); ?></textarea>
                                <div class="form-text">List any specific skills or requirements for volunteers.</div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="max_volunteers" class="form-label">Maximum Volunteers</label>
                                    <input type="number" class="form-control" id="max_volunteers" name="max_volunteers" 
                                           value="<?php echo escape_html($_POST['max_volunteers'] ?? ''); ?>" min="1">
                                    <div class="form-text">Leave empty for unlimited volunteers.</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-control" id="status" name="status">
                                        <option value="active" <?php echo ($_POST['status'] ?? '') === 'active' ? 'selected' : ''; ?>>Active</option>
                                        <option value="inactive" <?php echo ($_POST['status'] ?? '') === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                                        <option value="completed" <?php echo ($_POST['status'] ?? '') === 'completed' ? 'selected' : ''; ?>>Completed</option>
                                    </select>
                                </div>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="opportunities.php" class="btn btn-secondary me-md-2">Cancel</a>
                                <button type="submit" class="btn btn-primary">Update Opportunity</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5>Opportunity Info</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Created:</strong> <?php echo format_date($opp_details['created_at']); ?></p>
                        <p><strong>Last Updated:</strong> <?php echo format_date($opp_details['updated_at']); ?></p>
                        <p><strong>Current Applications:</strong> <?php echo $opp_details['current_volunteers']; ?></p>
                        
                        <hr>
                        <h6>Quick Actions</h6>
                        <a href="../opportunity_details.php?id=<?php echo $opportunity_id; ?>" class="btn btn-outline-info btn-sm w-100 mb-2">
                            View Public Page
                        </a>
                        <a href="view_applications.php?opportunity_id=<?php echo $opportunity_id; ?>" class="btn btn-outline-success btn-sm w-100 mb-2">
                            View Applications
                        </a>
                        <a href="opportunities.php" class="btn btn-outline-secondary btn-sm w-100">
                            Back to List
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

