<?php
// includes/header.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HRMS - Human Resource Management System</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/home.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <?php startSession(); ?>
    
    <nav class="navbar" id="mainNav">
        <div class="container">
            <div class="nav-wrapper">
                <div class="nav-brand">
                    <a href="index.php">
                        <i class="fas fa-users-cog"></i>
                        <span>HRMS</span>
                    </a>
                </div>
                
                <button class="nav-toggle" id="navToggle">
                    <i class="fas fa-bars"></i>
                </button>
                
                <div class="nav-links" id="navLinks">
                    <ul>
                        <li><a href="index.php" class="active"><i class="fas fa-home"></i> Home</a></li>
                        
                        <?php if (isLoggedIn()): ?>
                            <li><a href="dashboard.php"><i class="fas fa-chart-pie"></i> Dashboard</a></li>
                            <?php if (in_array($_SESSION['user_role'], ['Admin', 'Manager'])): ?>
                                <li><a href="#"><i class="fas fa-users"></i> Employees</a></li>
                                <li><a href="#"><i class="fas fa-building"></i> Departments</a></li>
                            <?php endif; ?>
                            <li class="nav-dropdown">
                                <a href="#" class="nav-dropdown-toggle">
                                    <i class="fas fa-user-circle"></i>
                                    <?php echo escape($_SESSION['user_name'] ?? 'User'); ?>
                                    <i class="fas fa-chevron-down"></i>
                                </a>
                                <ul class="nav-dropdown-menu">
                                    <li><a href="#"><i class="fas fa-id-card"></i> Profile</a></li>
                                    <li><a href="#"><i class="fas fa-cog"></i> Settings</a></li>
                                    <li><hr></li>
                                    <li><a href="logout.php" class="text-danger"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                                </ul>
                            </li>
                        <?php else: ?>
                            <li><a href="login.php" class="btn-nav btn-outline">Login</a></li>
                            <li><a href="register.php" class="btn-nav btn-primary">Register</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </nav>