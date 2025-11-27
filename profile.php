<?php
require_once 'includes/functions.php';
require_once 'config/database.php';
require_once 'models/User.php';

// Require login
require_login();

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

// Load current user data
$user->findById($_SESSION['user_id']);

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Verify CSRF token
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid request. Please try again.';
    } else {
        // Get form data
        $first_name = sanitize_input($_POST['first_name'] ?? '');
        $last_name = sanitize_input($_POST['last_name'] ?? '');
        $phone = sanitize_input($_POST['phone'] ?? '');

        // Validate required fields
        $required_fields = ['first_name', 'last_name'];
        $field_errors = validate_required_fields($required_fields, $_POST);
        $errors = array_merge($errors, $field_errors);

        // Update user if no errors
        if (empty($errors)) {
            $user->first_name = $first_name;
            $user->last_name = $last_name;
            $user->phone = $phone;

            if ($user->update()) {
                // Update session data
                $_SESSION['first_name'] = $first_name;
                $_SESSION['last_name'] = $last_name;
                
                set_flash_message('Profile updated successfully!', 'success');
                $success = true;
            } else {
                $errors[] = 'Failed to update profile. Please try again.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Volunteer Management System</title>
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
                    <?php if (is_admin()): ?>
                        <a class="nav-link" href="admin/dashboard.php">Admin Dashboard</a>
                    <?php else: ?>
                        <a class="nav-link" href="my_applications.php">My Applications</a>
                    <?php endif; ?>
                    <a class="nav-link active" href="profile.php">Profile</a>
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
                        <li class="breadcrumb-item active">My Profile</li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h4>My Profile</h4>
                    </div>
                    <div class="card-body">
                        <?php if ($success): ?>
                            <div class="alert alert-success">
                                Profile updated successfully!
                            </div>
                        <?php endif; ?>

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
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="first_name" class="form-label">First Name *</label>
                                    <input type="text" class="form-control" id="first_name" name="first_name" 
                                           value="<?php echo escape_html($user->first_name); ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="last_name" class="form-label">Last Name *</label>
                                    <input type="text" class="form-control" id="last_name" name="last_name" 
                                           value="<?php echo escape_html($user->last_name); ?>" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" class="form-control" id="username" 
                                       value="<?php echo escape_html($user->username); ?>" readonly>
                                <div class="form-text">Username cannot be changed.</div>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="email" 
                                       value="<?php echo escape_html($user->email); ?>" readonly>
                                <div class="form-text">Email address cannot be changed.</div>
                            </div>

                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" id="phone" name="phone" 
                                       value="<?php echo escape_html($user->phone); ?>">
                            </div>

                            <div class="mb-3">
                                <label for="user_type" class="form-label">Account Type</label>
                                <input type="text" class="form-control" id="user_type" 
                                       value="<?php echo ucfirst($user->user_type); ?>" readonly>
                            </div>

                            <div class="mb-3">
                                <label for="created_at" class="form-label">Member Since</label>
                                <input type="text" class="form-control" id="created_at" 
                                       value="<?php echo format_date($user->created_at); ?>" readonly>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="<?php echo is_admin() ? 'admin/dashboard.php' : 'index.php'; ?>" class="btn btn-secondary me-md-2">Cancel</a>
                                <button type="submit" class="btn btn-primary">Update Profile</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5>Account Information</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Account Type:</strong> <?php echo ucfirst($user->user_type); ?></p>
                        <p><strong>Member Since:</strong> <?php echo format_date($user->created_at); ?></p>
                        <p><strong>Last Updated:</strong> <?php echo format_date($user->updated_at); ?></p>
                        
                        <?php if (!is_admin()): ?>
                            <hr>
                            <h6>Quick Links</h6>
                            <a href="my_applications.php" class="btn btn-outline-primary btn-sm w-100 mb-2">My Applications</a>
                            <a href="index.php" class="btn btn-outline-success btn-sm w-100">Browse Opportunities</a>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-header">
                        <h5>Security</h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">For security reasons, username and email cannot be changed. If you need to update these, please contact an administrator.</p>
                        <p class="text-muted">To change your password, please log out and use the "Forgot Password" feature on the login page.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

