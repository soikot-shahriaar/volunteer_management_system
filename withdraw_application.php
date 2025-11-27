<?php
require_once 'includes/functions.php';
require_once 'config/database.php';
require_once 'models/Application.php';

// Require login and non-admin
require_login();
if (is_admin()) {
    redirect('admin/dashboard.php');
}

// Get application ID and verify CSRF token
$application_id = $_GET['id'] ?? 0;
$token = $_GET['token'] ?? '';

if (!$application_id || !verify_csrf_token($token)) {
    set_flash_message('Invalid request.', 'danger');
    redirect('my_applications.php');
}

$database = new Database();
$db = $database->getConnection();
$application = new Application($db);

// Find application and verify ownership
$app_details = $application->findById($application_id);

if (!$app_details || $app_details['volunteer_id'] != $_SESSION['user_id']) {
    set_flash_message('Application not found or access denied.', 'danger');
    redirect('my_applications.php');
}

// Check if application can be withdrawn
if ($app_details['status'] !== 'pending') {
    set_flash_message('Only pending applications can be withdrawn.', 'warning');
    redirect('my_applications.php');
}

// Withdraw the application
if ($application->withdraw()) {
    set_flash_message('Application withdrawn successfully.', 'success');
} else {
    set_flash_message('Failed to withdraw application. Please try again.', 'danger');
}

redirect('my_applications.php');
?>

