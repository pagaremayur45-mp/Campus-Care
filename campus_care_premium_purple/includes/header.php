
<?php
require_once __DIR__ . '/functions.php';

require_login();

$me = user();

$pageTitle = $pageTitle ?? 'Dashboard';

// Fetch unread notifications
$unread = $pdo->prepare("
    SELECT COUNT(*)
    FROM notifications
    WHERE user_id = ? AND is_read = 0
");

$unread->execute([$me['id']]);

$unreadCount = (int)$unread->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= e($pageTitle) ?> | Campus Care</title>

    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Custom CSS -->
    <link href="assets/style.css" rel="stylesheet">
</head>

<body class="app-bg">

<!-- ================= SIDEBAR ================= -->

<aside class="sidebar">

    <!-- Brand -->
    <a class="navbar-brand text-white fw-bold d-flex align-items-center gap-2 mb-5"
       href="dashboard.php">

        <span class="brand-mark">C</span>
        Campus Care

    </a>

    <div class="side-label">WORKSPACE</div>

    <!-- Dashboard -->
    <a class="side-link" href="dashboard.php">
        ▦ <span>Dashboard</span>
    </a>

    <!-- Student Navigation -->
    <?php if ($me['role'] === 'student'): ?>

        <a class="side-link" href="submit.php">
            ＋ <span>Submit grievance</span>
        </a>

        <a class="side-link" href="dashboard.php#my-complaints">
            ▤ <span>My grievances</span>
        </a>

    <!-- Admin Navigation -->
    <?php elseif ($me['role'] === 'admin'): ?>

        <a class="side-link" href="manage.php">
            ⚙ <span>Manage users</span>
        </a>

        <a class="side-link" href="manage.php#departments">
            ▥ <span>Departments</span>
        </a>

    <!-- Staff Navigation -->
    <?php else: ?>

        <a class="side-link" href="dashboard.php#assigned">
            ▤ <span>Assigned cases</span>
        </a>

    <?php endif; ?>

    <!-- Notifications -->
    <a class="side-link" href="dashboard.php#notifications">

        ♧

        <span class="d-flex align-items-center gap-2">

            Notifications

            <?php if ($unreadCount > 0): ?>

                <span class="count-pill">
                    <?= $unreadCount ?>
                </span>

            <?php endif; ?>

        </span>

    </a>

    <!-- ================= USER PROFILE ================= -->

    <div class="sidebar-bottom">

        <div class="user-mini">

            <div class="avatar">
                <?= e(strtoupper(substr($me['name'], 0, 1))) ?>
            </div>

            <div>
                <b><?= e($me['name']) ?></b>

                <small>
                    <?= e(ucfirst($me['role'])) ?>
                </small>
            </div>

        </div>

        <!-- Logout -->
        <a class="side-link mt-3" href="logout.php">
            ↪ <span>Sign out</span>
        </a>

    </div>

</aside>


<!-- ================= MAIN CONTENT ================= -->

<main class="main-content">

    <!-- Top Header -->
    <header class="top-header">

        <div>

            <div class="text-muted small">
                Campus Care / <?= e($pageTitle) ?>
            </div>

            <h4 class="mb-0 fw-bold">
                <?= e($pageTitle) ?>
            </h4>

        </div>

        <div class="d-flex align-items-center gap-3">

            <span class="small text-muted d-none d-md-inline">
                A connected campus community
            </span>

            <div class="avatar avatar-sm">
                <?= e(strtoupper(substr($me['name'], 0, 1))) ?>
            </div>

        </div>

    </header>

    <!-- Page Content -->
    <div class="content-wrap">

        <?php show_flash(); ?>
