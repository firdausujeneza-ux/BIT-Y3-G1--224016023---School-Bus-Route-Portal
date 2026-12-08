<?php 
use App\Support\View; 
$currentUri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';
$isAdmin = !empty($user) && $user['role'] === 'admin';
$currentPath = parse_url($currentUri, PHP_URL_PATH);
$adminPaths = array($base . '/dashboard', $base . '/routes', $base . '/stops', $base . '/buses', $base . '/users', $base . '/tests');
$showAdminLayout = $isAdmin && in_array($currentPath, $adminPaths, true);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo View::e(isset($title) ? $title : 'School Bus Route Planning'); ?></title>
  <script>window.APP_BASE = <?php echo json_encode($base, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;</script>
  <link rel="stylesheet" href="<?php echo $base; ?>/assets/style.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Google+Sans:wght@400;500;700&display=swap" rel="stylesheet">
</head>
<body class="google-sans">

<header class="topbar">
  <a href="<?php echo $base; ?>/" class="topbar-brand">
    <div class="brand-icon">BUS</div>
    <div class="brand-text">
      <h1>School Bus Route Portal</h1>
      <small>Real-time Itinerary & Fleet Management</small>
    </div>
  </a>

  <nav class="topbar-nav">
    <a href="<?php echo $base; ?>/" class="nav-link">Home</a>
    <a href="<?php echo $base; ?>/#public-routes" class="nav-link">Public Routes</a>
    
    <?php if (!empty($user)): ?>
      <a href="<?php echo $base; ?>/dashboard" class="nav-link">Dashboard</a>
      <?php if ($isAdmin): ?>
        <a href="<?php echo $base; ?>/tests" class="nav-link">Test Plan</a>
      <?php endif; ?>

      <div class="user-badge">
        <span><?php echo View::e($user['username']); ?></span>
        <span class="role-pill role-<?php echo View::e($user['role']); ?>"><?php echo View::e($user['role']); ?></span>
      </div>
      <a href="<?php echo $base; ?>/logout" class="btn btn-sm btn-secondary" style="color:#ef4444;">Logout</a>
    <?php else: ?>
      <a href="<?php echo $base; ?>/register" class="nav-link">Register</a>
      <a href="<?php echo $base; ?>/login" class="btn btn-sm nav-signin">Sign In</a>
    <?php endif; ?>
  </nav>
</header>

<?php if ($showAdminLayout): ?>
<div class="admin-layout-wrapper">
  <!-- Admin Sidebar -->
  <aside class="admin-sidebar">
    <div class="admin-sidebar-header">
      <div class="brand-icon" style="width: 32px; height: 32px; font-size: 0.75rem;">ADM</div>
      <h3>Admin Console</h3>
    </div>
    <div class="admin-sidebar-nav">
      <div class="sidebar-category">Overview</div>
      <a href="<?php echo $base; ?>/dashboard" class="sidebar-link <?php echo strpos($currentUri, '/dashboard') !== false ? 'active' : ''; ?>">
        Dashboard
      </a>

      <div class="sidebar-category">Fleet & Transit</div>
      <a href="<?php echo $base; ?>/routes" class="sidebar-link <?php echo strpos($currentUri, '/routes') !== false ? 'active' : ''; ?>">
        Routes Manager
      </a>
      <a href="<?php echo $base; ?>/stops" class="sidebar-link <?php echo strpos($currentUri, '/stops') !== false ? 'active' : ''; ?>">
        Stops & Schedule
      </a>
      <a href="<?php echo $base; ?>/buses" class="sidebar-link <?php echo strpos($currentUri, '/buses') !== false ? 'active' : ''; ?>">
        Buses & Fleet
      </a>

      <div class="sidebar-category">Access & Verification</div>
      <a href="<?php echo $base; ?>/users" class="sidebar-link <?php echo strpos($currentUri, '/users') !== false ? 'active' : ''; ?>">
        User Accounts
      </a>
      <a href="<?php echo $base; ?>/tests" class="sidebar-link <?php echo strpos($currentUri, '/tests') !== false ? 'active' : ''; ?>">
        Test Plan Suite
      </a>

      <div class="sidebar-category">Public Portal</div>
      <a href="<?php echo $base; ?>/" class="sidebar-link" target="_blank">
        View Public Site &nearr;
      </a>
      <a href="<?php echo $base; ?>/logout" class="sidebar-link" style="color: #f87171; margin-top: auto;">
        Sign Out
      </a>
    </div>
  </aside>

  <!-- Admin Main Content Area -->
  <main class="admin-content-area">
    <?php if (!empty($flash)): ?>
      <div class="alert alert-<?php echo View::e($flash['type']); ?>">
        <span><?php echo View::e($flash['message']); ?></span>
      </div>
    <?php endif; ?>
<?php else: ?>
<main class="container">
  <?php if (!empty($flash)): ?>
    <div class="alert alert-<?php echo View::e($flash['type']); ?>">
      <span><?php echo View::e($flash['message']); ?></span>
    </div>
  <?php endif; ?>
<?php endif; ?>
