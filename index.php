<?php
require_once 'includes/functions.php';
require_once 'config/database.php';
require_once 'models/Opportunity.php';
require_once 'models/Application.php';
require_once 'models/User.php';

$database = new Database();
$db = $database->getConnection();
$opportunity = new Opportunity($db);
$application = new Application($db);
$user = new User($db);

// Get all active opportunities
$opportunities = $opportunity->getAllActive();

// Get statistics
$totalOpportunities = count($opportunities);
$totalVolunteers = 0;
$totalApplications = 0;

if (is_logged_in()) {
    $applications = $application->getByVolunteer($_SESSION['user_id']);
    $totalApplications = count($applications);
}

// Get recent opportunities (limit to 6)
$recentOpportunities = array_slice($opportunities, 0, 6);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VolunteerHub - Make a Difference in Your Community</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <style>
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 100px 0;
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" fill="rgba(255,255,255,0.1)"><polygon points="0,100 1000,0 1000,100"/></svg>');
            background-size: cover;
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
        }
        
        .hero-title {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        
        .hero-subtitle {
            font-size: 1.25rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }
        
        .stats-section {
            background: white;
            padding: 60px 0;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 1rem;
            padding: 2rem;
            text-align: center;
            transition: all 0.3s ease;
            height: 100%;
        }
        
        .stat-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            font-size: 1.1rem;
            opacity: 0.9;
        }
        
        .opportunities-section {
            background: #f8f9fa;
            padding: 80px 0;
        }
        
        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 3rem;
            color: #2c3e50;
        }
        
        .opportunity-card {
            background: white;
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            height: 100%;
        }
        
        .opportunity-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
        }
        
        .opportunity-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1.5rem;
        }
        
        .opportunity-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        
        .opportunity-body {
            padding: 1.5rem;
        }
        
        .opportunity-meta {
            display: flex;
            align-items: center;
            margin-bottom: 0.75rem;
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        .opportunity-meta i {
            width: 20px;
            margin-right: 0.5rem;
            color: #667eea;
        }
        
        .opportunity-description {
            color: #495057;
            margin-bottom: 1rem;
            line-height: 1.6;
        }
        
        .volunteer-progress {
            background: #e9ecef;
            border-radius: 0.5rem;
            height: 8px;
            margin-bottom: 1rem;
            overflow: hidden;
        }
        
        .volunteer-progress-bar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 100%;
            transition: width 0.3s ease;
        }
        
        .cta-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 80px 0;
            text-align: center;
        }
        
        .cta-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
        }
        
        .cta-text {
            font-size: 1.25rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }
        
        .btn-hero {
            background: white;
            color: #667eea;
            border: none;
            padding: 1rem 2rem;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 2rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-hero:hover {
            background: #f8f9fa;
            color: #667eea;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        
        .btn-outline-hero {
            background: transparent;
            color: white;
            border: 2px solid white;
            padding: 1rem 2rem;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 2rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            margin-left: 1rem;
        }
        
        .btn-outline-hero:hover {
            background: white;
            color: #667eea;
            transform: translateY(-2px);
        }
        
        .navbar {
            background: rgba(255,255,255,0.95) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
        }
        
        .navbar-brand {
            color: #667eea !important;
            font-weight: 700;
            font-size: 1.5rem;
        }
        
        .nav-link {
            color: #2c3e50 !important;
            font-weight: 500;
            margin: 0 0.5rem;
            border-radius: 0.5rem;
            transition: all 0.3s ease;
        }
        
        .nav-link:hover {
            background: rgba(102, 126, 234, 0.1);
            color: #667eea !important;
        }
        
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .hero-subtitle {
                font-size: 1.1rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .btn-outline-hero {
                margin-left: 0;
                margin-top: 1rem;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-heart me-2"></i>VolunteerHub
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="navbar-nav ms-auto">
                    <?php if (is_logged_in()): ?>
                        <?php if (is_admin()): ?>
                            <a class="nav-link" href="admin/dashboard.php">
                                <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                            </a>
                        <?php else: ?>
                            <a class="nav-link" href="my_applications.php">
                                <i class="fas fa-clipboard-list me-1"></i>My Applications
                            </a>
                        <?php endif; ?>
                        <a class="nav-link" href="profile.php">
                            <i class="fas fa-user me-1"></i>Profile
                        </a>
                        <a class="nav-link" href="logout.php">
                            <i class="fas fa-sign-out-alt me-1"></i>Logout
                        </a>
                        <span class="navbar-text ms-3">
                            <i class="fas fa-user-circle me-1"></i>
                            Welcome, <?php echo escape_html($_SESSION['first_name']); ?>!
                        </span>
                    <?php else: ?>
                        <a class="nav-link" href="login.php">
                            <i class="fas fa-sign-in-alt me-1"></i>Login
                        </a>
                        <a class="nav-link" href="register.php">
                            <i class="fas fa-user-plus me-1"></i>Register
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 hero-content">
                    <h1 class="hero-title">Make a Difference Today</h1>
                    <p class="hero-subtitle">Join our community of volunteers and help create positive change in your neighborhood. Find meaningful opportunities that match your skills and interests.</p>
                    <div class="hero-buttons">
                        <?php if (!is_logged_in()): ?>
                            <a href="register.php" class="btn-hero">
                                <i class="fas fa-rocket me-2"></i>Get Started
                            </a>
                            <a href="#opportunities" class="btn-outline-hero">
                                <i class="fas fa-search me-2"></i>Browse Opportunities
                            </a>
                        <?php else: ?>
                            <a href="#opportunities" class="btn-hero">
                                <i class="fas fa-search me-2"></i>Find Opportunities
                            </a>
                            <a href="my_applications.php" class="btn-outline-hero">
                                <i class="fas fa-clipboard-list me-2"></i>My Applications
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <i class="fas fa-hands-helping" style="font-size: 15rem; opacity: 0.3;"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="stat-card">
                        <div class="stat-number"><?php echo $totalOpportunities; ?></div>
                        <div class="stat-label">Active Opportunities</div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="stat-card">
                        <div class="stat-number"><?php echo $totalApplications; ?></div>
                        <div class="stat-label">Your Applications</div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="stat-card">
                        <div class="stat-number">24/7</div>
                        <div class="stat-label">Community Support</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Opportunities Section -->
    <section id="opportunities" class="opportunities-section">
        <div class="container">
            <h2 class="section-title">Featured Volunteer Opportunities</h2>
            
            <?php if (empty($opportunities)): ?>
                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <div class="text-center">
                            <i class="fas fa-calendar-times" style="font-size: 4rem; color: #6c757d; margin-bottom: 2rem;"></i>
                            <h3>No opportunities available at the moment</h3>
                            <p class="text-muted">Please check back later for new volunteer opportunities in your area.</p>
                            <?php if (is_admin()): ?>
                                <a href="admin/create_opportunity.php" class="btn btn-primary">
                                    <i class="fas fa-plus me-2"></i>Create Opportunity
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($recentOpportunities as $opp): ?>
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="opportunity-card">
                                <div class="opportunity-header">
                                    <h5 class="opportunity-title"><?php echo escape_html($opp['title']); ?></h5>
                                    <div class="opportunity-meta">
                                        <i class="fas fa-calendar"></i>
                                        <?php echo format_date($opp['event_date']); ?>
                                        <?php if ($opp['start_time']): ?>
                                            at <?php echo format_time($opp['start_time']); ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="opportunity-body">
                                    <p class="opportunity-description">
                                        <?php echo escape_html(substr($opp['description'], 0, 120)) . '...'; ?>
                                    </p>
                                    
                                    <div class="opportunity-meta">
                                        <i class="fas fa-map-marker-alt"></i>
                                        <?php echo escape_html($opp['location']); ?>
                                    </div>

                                    <?php if ($opp['max_volunteers']): ?>
                                        <div class="opportunity-meta">
                                            <i class="fas fa-users"></i>
                                            <?php echo $opp['current_volunteers']; ?>/<?php echo $opp['max_volunteers']; ?> volunteers
                                        </div>
                                        <div class="volunteer-progress">
                                            <div class="volunteer-progress-bar" style="width: <?php echo ($opp['current_volunteers'] / $opp['max_volunteers']) * 100; ?>%"></div>
                                        </div>
                                    <?php endif; ?>

                                    <?php if ($opp['required_skills']): ?>
                                        <div class="opportunity-meta">
                                            <i class="fas fa-tools"></i>
                                            <small><?php echo escape_html(substr($opp['required_skills'], 0, 50)) . '...'; ?></small>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="card-footer bg-transparent border-0 p-3">
                                    <div class="d-flex justify-content-between">
                                        <a href="opportunity_details.php?id=<?php echo $opp['id']; ?>" class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-eye me-1"></i>View Details
                                        </a>
                                        <?php if (is_logged_in() && !is_admin()): ?>
                                            <a href="apply.php?id=<?php echo $opp['id']; ?>" class="btn btn-primary btn-sm">
                                                <i class="fas fa-paper-plane me-1"></i>Apply Now
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <?php if (count($opportunities) > 6): ?>
                    <div class="text-center mt-4">
                        <a href="opportunities.php" class="btn btn-outline-primary btn-lg">
                            <i class="fas fa-list me-2"></i>View All Opportunities
                        </a>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </section>

    <!-- Call to Action Section -->
    <?php if (!is_logged_in()): ?>
    <section class="cta-section">
        <div class="container">
            <h2 class="cta-title">Ready to Make a Difference?</h2>
            <p class="cta-text">Join thousands of volunteers who are already making an impact in their communities.</p>
            <a href="register.php" class="btn-hero">
                <i class="fas fa-user-plus me-2"></i>Join Our Community
            </a>
        </div>
    </section>
    <?php endif; ?>

    <!-- Footer -->
    <footer class="bg-dark text-light py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5><i class="fas fa-heart me-2"></i>VolunteerHub</h5>
                    <p class="text-muted">Connecting volunteers with meaningful opportunities to make a difference in our communities.</p>
                </div>
                <div class="col-md-3">
                    <h6>Quick Links</h6>
                    <ul class="list-unstyled">
                        <li><a href="index.php" class="text-muted">Home</a></li>
                        <li><a href="opportunities.php" class="text-muted">Opportunities</a></li>
                        <li><a href="about.php" class="text-muted">About Us</a></li>
                        <li><a href="contact.php" class="text-muted">Contact</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h6>Connect</h6>
                    <div class="social-links">
                        <a href="#" class="text-muted me-3"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="text-muted me-3"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-muted me-3"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-muted"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
            </div>
            <hr class="my-4">
            <div class="text-center my-2">
                <div>
                    <span>© 2025 . </span>
                    <span class="text-muted">Developed by </span>
                    <a href="https://rivertheme.com" class="fw-semibold text-decoration-none" target="_blank" rel="noopener">RiverTheme</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Add fade-in animation to cards
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        document.querySelectorAll('.opportunity-card, .stat-card').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(card);
        });
    </script>
</body>
</html>

