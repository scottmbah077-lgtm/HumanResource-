<?php
// dashboard.php
require_once 'config/database.php';
require_once 'includes/functions.php';

startSession();

if (!isLoggedIn()) {
    redirect('login.php');
}

$user = getCurrentUser();
$stats = getSystemStats();

include 'includes/header.php';
?>

<div class="dashboard-page">
    <div class="container">
        <div class="dashboard-header">
            <h1>Welcome back, <?php echo escape($user['name']); ?>!</h1>
            <p>Here's what's happening with your HRMS today.</p>
        </div>
        
        <div class="stats-grid" style="margin-top: 30px;">
            <div class="stat-card">
                <div class="stat-icon bg-primary">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo $stats['total_employees']; ?></h3>
                    <p>Total Employees</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon bg-success">
                    <i class="fas fa-building"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo $stats['total_departments']; ?></h3>
                    <p>Departments</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon bg-warning">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo $stats['today_attendance']; ?></h3>
                    <p>Today Present</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon bg-danger">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo $stats['pending_leaves']; ?></h3>
                    <p>Pending Leaves</p>
                </div>
            </div>
        </div>
        
        <div style="margin-top: 40px; padding: 40px; background: white; border-radius: 12px; text-align: center;">
            <h2>Your HRMS Dashboard</h2>
            <p style="color: var(--secondary); margin-top: 10px;">
                You are logged in as: <strong><?php echo escape($user['role']); ?></strong>
            </p>
            <p style="color: var(--secondary); margin-top: 10px;">
                <a href="logout.php" class="btn btn-primary" style="margin-top: 20px;">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>