<?php
// index.php - HRMS Home Page
require_once 'config/database.php';
require_once 'includes/functions.php';

startSession();

$stats = getSystemStats();
$activities = getRecentActivities();
$holidays = getUpcomingHolidays();

include 'includes/header.php';
?>

<main>
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-wrapper">
                <div class="hero-content animate-slide-in">
                    <h1>Welcome to <span class="text-gradient">HRMS</span></h1>
                    <h2>Human Resource Management System</h2>
                    <p>
                        Streamline your HR operations with our comprehensive system.
                        Manage employees, attendance, leaves, payroll, and more - all in one place.
                    </p>
                    
                    <?php if (isLoggedIn()): ?>
                        <a href="dashboard.php" class="btn btn-primary btn-large">
                            <i class="fas fa-chart-pie"></i> Go to Dashboard
                        </a>
                    <?php else: ?>
                        <div class="hero-actions">
                            <a href="login.php" class="btn btn-primary btn-large">Get Started</a>
                            <a href="#features" class="btn btn-outline btn-large">Learn More</a>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="hero-image animate-fade-in">
                    <div class="hero-illustration">
                        <i class="fas fa-users-cog fa-10x"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon bg-primary">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number" data-count="<?php echo $stats['total_employees']; ?>">0</h3>
                        <p class="stat-label">Total Employees</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon bg-success">
                        <i class="fas fa-building"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number" data-count="<?php echo $stats['total_departments']; ?>">0</h3>
                        <p class="stat-label">Departments</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon bg-warning">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number" data-count="<?php echo $stats['today_attendance']; ?>">0</h3>
                        <p class="stat-label">Today Present</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon bg-danger">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number" data-count="<?php echo $stats['pending_leaves']; ?>">0</h3>
                        <p class="stat-label">Pending Leaves</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon bg-info">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number" data-count="<?php echo $stats['new_employees']; ?>">0</h3>
                        <p class="stat-label">New This Month</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section" id="features">
        <div class="container">
            <div class="section-header text-center">
                <h2>Powerful Features for Modern HR</h2>
                <p>Everything you need to manage your workforce efficiently</p>
            </div>
            
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon bg-primary">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <h3>Employee Management</h3>
                    <p>Complete employee profiles, history, and management tools.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon bg-success">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3>Attendance Tracking</h3>
                    <p>Real-time attendance monitoring with detailed reports.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon bg-warning">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <h3>Leave Management</h3>
                    <p>Streamlined leave requests with approval workflows.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon bg-danger">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <h3>Payroll Processing</h3>
                    <p>Automated payroll calculation and salary management.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon bg-info">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <h3>Recruitment</h3>
                    <p>Manage job postings and recruitment processes.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon bg-purple">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3>Analytics & Reports</h3>
                    <p>Comprehensive reporting and data visualization.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Recent Activities & Holidays -->
    <section class="updates-section">
        <div class="container">
            <div class="updates-grid">
                <!-- Recent Activities -->
                <div class="updates-card">
                    <div class="updates-header">
                        <h3><i class="fas fa-bell"></i> Recent Activities</h3>
                        <?php if (isLoggedIn()): ?>
                            <a href="#" class="view-all">View All</a>
                        <?php endif; ?>
                    </div>
                    <div class="updates-list">
                        <?php if (empty($activities)): ?>
                            <p class="no-data">No recent activities</p>
                        <?php else: ?>
                            <?php foreach ($activities as $activity): ?>
                                <div class="activity-item">
                                    <div class="activity-icon">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div class="activity-content">
                                        <p class="activity-text">
                                            <strong><?php echo escape($activity['FirstName'] . ' ' . $activity['LastName']); ?></strong>
                                            <?php echo escape($activity['Action']); ?>
                                            <?php if ($activity['Resource']): ?>
                                                <span class="activity-resource"><?php echo escape($activity['Resource']); ?></span>
                                            <?php endif; ?>
                                        </p>
                                        <span class="activity-time" data-time="<?php echo $activity['CreatedAt']; ?>">
                                            <?php echo timeAgo($activity['CreatedAt']); ?>
                                        </span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Upcoming Holidays -->
                <div class="updates-card">
                    <div class="updates-header">
                        <h3><i class="fas fa-calendar-day"></i> Upcoming Holidays</h3>
                    </div>
                    <div class="updates-list">
                        <?php foreach ($holidays as $holiday): ?>
                            <div class="holiday-item">
                                <span class="holiday-date">
                                    <?php echo date('M d', strtotime($holiday['date'])); ?>
                                </span>
                                <span class="holiday-name">
                                    <?php echo escape($holiday['name']); ?>
                                </span>
                                <span class="holiday-type badge public">
                                    <?php echo escape($holiday['type']); ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action Section (only for non-logged in users) -->
    <?php if (!isLoggedIn()): ?>
    <section class="cta-section">
        <div class="container">
            <div class="cta-wrapper">
                <div class="cta-content">
                    <h2>Ready to Streamline Your HR Operations?</h2>
                    <p>Join thousands of organizations using HRMS to manage their workforce efficiently.</p>
                </div>
                <div class="cta-actions">
                    <a href="register.php" class="btn btn-light btn-large">
                        <i class="fas fa-user-plus"></i> Create Account
                    </a>
                    <a href="login.php" class="btn btn-outline-light btn-large">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <?php include 'includes/footer.php'; ?>
</main>