<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LearnHub LMS</title>
    <!-- Use Bootstrap CSS for utility classes only -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= url('/public/css/utilities.css') ?>">
    <link rel="stylesheet" href="<?= url('/public/css/layout.css') ?>">
    <link rel="stylesheet" href="<?= url('/public/css/components.css') ?>">
    <link rel="stylesheet" href="<?= url('/public/css/forms.css') ?>">
    <link rel="stylesheet" href="<?= url('/public/css/tables.css') ?>">
    <link rel="stylesheet" href="<?= url('/public/css/dashboard.css') ?>">
</head>
<body>

<?php $role = is_logged_in() ? get_user_role() : null; ?>

<?php if(!$role): ?>
    <main class="auth-page">
<?php else: ?>
<div class="app-layout">
    <!-- Fixed Sidebar Navigation -->
    <aside class="app-sidebar d-none d-md-flex">
        <div class="sidebar-header">
            <i class="bi bi-mortarboard-fill text-primary me-2"></i> LearnHub
        </div>
        <nav class="sidebar-nav">
            <?php if($role === 'Admin'): ?>
                <a href="<?= url('/admin/dashboard') ?>" class="sidebar-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/dashboard') !== false ? 'active' : '' ?>"><i class="bi bi-grid-1x2"></i> Overview</a>
                <a href="<?= url('/admin/users') ?>" class="sidebar-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/users') !== false ? 'active' : '' ?>"><i class="bi bi-people"></i> Users</a>
                <a href="<?= url('/admin/courses') ?>" class="sidebar-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/courses') !== false ? 'active' : '' ?>"><i class="bi bi-journal-text"></i> Courses</a>
                <a href="<?= url('/admin/categories') ?>" class="sidebar-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/categories') !== false ? 'active' : '' ?>"><i class="bi bi-tags"></i> Categories</a>
                <a href="<?= url('/admin/enrollments') ?>" class="sidebar-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/enrollments') !== false ? 'active' : '' ?>"><i class="bi bi-card-checklist"></i> Enrollments</a>
                <a href="<?= url('/admin/settings') ?>" class="sidebar-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/settings') !== false ? 'active' : '' ?>"><i class="bi bi-gear"></i> Settings</a>
            <?php elseif($role === 'Instructor'): ?>
                <a href="<?= url('/instructor/dashboard') ?>" class="sidebar-link <?= strpos($_SERVER['REQUEST_URI'], '/instructor/dashboard') !== false ? 'active' : '' ?>"><i class="bi bi-grid-1x2"></i> Dashboard</a>
                <a href="<?= url('/instructor/courses') ?>" class="sidebar-link <?= strpos($_SERVER['REQUEST_URI'], '/instructor/courses') !== false ? 'active' : '' ?>"><i class="bi bi-journal-richtext"></i> My Courses</a>
            <?php elseif($role === 'Student'): ?>
                <a href="<?= url('/student/dashboard') ?>" class="sidebar-link <?= strpos($_SERVER['REQUEST_URI'], '/student/dashboard') !== false ? 'active' : '' ?>"><i class="bi bi-grid-1x2"></i> Dashboard</a>
                <a href="<?= url('/student/courses') ?>" class="sidebar-link <?= strpos($_SERVER['REQUEST_URI'], '/student/courses') !== false ? 'active' : '' ?>"><i class="bi bi-compass"></i> Explore</a>
            <?php endif; ?>
        </nav>
    </aside>

    <div class="app-main">
        <!-- Top Navigation Bar -->
        <header class="app-topbar">
            <!-- Mobile Menu Toggle (CSS only if possible, or just visible on small screens) -->
            <div class="d-md-none me-auto fw-bold fs-5"><i class="bi bi-mortarboard-fill text-primary"></i> LearnHub</div>
            
            <div class="user-profile-menu">
                <span class="text-secondary d-none d-sm-inline"><?= sanitize($_SESSION['name']) ?></span>
                <div class="user-avatar"><?= strtoupper(substr($_SESSION['name'], 0, 1)) ?></div>
                <a href="<?= url('/logout') ?>" class="btn btn-outline btn-sm ms-2" title="Sign out"><i class="bi bi-box-arrow-right"></i></a>
            </div>
        </header>
        
        <main class="app-content">
            <?php if($msg = flash_message('success')): ?>
                <div class="alert-custom alert-success-custom">
                    <i class="bi bi-check-circle-fill"></i>
                    <?= sanitize($msg) ?>
                </div>
            <?php endif; ?>
            <?php if($msg = flash_message('error')): ?>
                <div class="alert-custom alert-danger-custom">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <?= sanitize($msg) ?>
                </div>
            <?php endif; ?>
<?php endif; ?>
