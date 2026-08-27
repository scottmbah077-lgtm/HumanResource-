<?php
// includes/functions.php

function startSession() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function isLoggedIn() {
    startSession();
    return isset($_SESSION['user_id']) && isset($_SESSION['user_role']);
}

function getCurrentUser() {
    startSession();
    if (isLoggedIn()) {
        return [
            'id' => $_SESSION['user_id'],
            'name' => $_SESSION['user_name'],
            'email' => $_SESSION['user_email'],
            'role' => $_SESSION['user_role']
        ];
    }
    return null;
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function sanitize($input) {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

function escape($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

function timeAgo($dateString) {
    $now = new DateTime();
    $past = new DateTime($dateString);
    $diff = $now->diff($past);
    
    if ($diff->y > 0) return $diff->y . ' year' . ($diff->y > 1 ? 's' : '') . ' ago';
    if ($diff->m > 0) return $diff->m . ' month' . ($diff->m > 1 ? 's' : '') . ' ago';
    if ($diff->d > 0) return $diff->d . ' day' . ($diff->d > 1 ? 's' : '') . ' ago';
    if ($diff->h > 0) return $diff->h . ' hour' . ($diff->h > 1 ? 's' : '') . ' ago';
    if ($diff->i > 0) return $diff->i . ' minute' . ($diff->i > 1 ? 's' : '') . ' ago';
    return 'Just now';
}

function getSystemStats() {
    $db = Database::getInstance()->getConnection();
    
    try {
        $stmt = $db->query("SELECT COUNT(*) as total FROM Employees");
        $totalEmployees = $stmt->fetch()['total'];
        
        $stmt = $db->query("SELECT COUNT(*) as total FROM Departments");
        $totalDepartments = $stmt->fetch()['total'];
        
        $stmt = $db->prepare("SELECT COUNT(*) as total FROM Attendance WHERE Date = CURDATE() AND Status = 'Present'");
        $stmt->execute();
        $todayAttendance = $stmt->fetch()['total'];
        
        $stmt = $db->prepare("SELECT COUNT(*) as total FROM Leaves WHERE Status = 'Pending'");
        $stmt->execute();
        $pendingLeaves = $stmt->fetch()['total'];
        
        $stmt = $db->prepare("SELECT COUNT(*) as total FROM Employees WHERE MONTH(HireDate) = MONTH(CURDATE()) AND YEAR(HireDate) = YEAR(CURDATE())");
        $stmt->execute();
        $newEmployees = $stmt->fetch()['total'];
        
        return [
            'total_employees' => $totalEmployees,
            'total_departments' => $totalDepartments,
            'today_attendance' => $todayAttendance,
            'pending_leaves' => $pendingLeaves,
            'new_employees' => $newEmployees
        ];
    } catch (PDOException $e) {
        return [
            'total_employees' => 0,
            'total_departments' => 0,
            'today_attendance' => 0,
            'pending_leaves' => 0,
            'new_employees' => 0
        ];
    }
}

function getRecentActivities($limit = 5) {
    $db = Database::getInstance()->getConnection();
    
    try {
        $stmt = $db->prepare("
            SELECT ua.*, u.FirstName, u.LastName 
            FROM UserActivities ua
            JOIN Users u ON ua.UserID = u.UserID
            ORDER BY ua.CreatedAt DESC 
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

function getUpcomingHolidays() {
    return [
        ['date' => date('Y-m-d', strtotime('+1 month')), 'name' => 'Labor Day', 'type' => 'Public Holiday'],
        ['date' => date('Y-m-d', strtotime('+2 month')), 'name' => 'Christmas Day', 'type' => 'Public Holiday'],
        ['date' => date('Y-m-d', strtotime('+3 month')), 'name' => 'New Year', 'type' => 'Public Holiday']
    ];
}
?>