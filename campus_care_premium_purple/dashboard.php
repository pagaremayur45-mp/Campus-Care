
<?php
require_once 'includes/functions.php';
require_login();

$me = user();
$pageTitle = 'Dashboard';

// Mark notification as read
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['mark_notification_read'])
) {
    verify_csrf();

    $notificationId = (int)($_POST['notification_id'] ?? 0);

    $update = $pdo->prepare("
        UPDATE notifications
        SET is_read = 1
        WHERE id = ? AND user_id = ?
    ");

    $update->execute([$notificationId, $me['id']]);

    header('Location: dashboard.php#notifications');
    exit;
}

// Get unread notification count
$unreadQuery = $pdo->prepare("
    SELECT COUNT(*)
    FROM notifications
    WHERE user_id = ? AND is_read = 0
");

$unreadQuery->execute([$me['id']]);
$unreadCount = (int)$unreadQuery->fetchColumn();


// ==============================
// STUDENT DASHBOARD
// ==============================

if ($me['role'] === 'student') {

    $q = $pdo->prepare("
        SELECT *
        FROM complaints
        WHERE user_id = ?
        ORDER BY created_at DESC
    ");

    $q->execute([$me['id']]);
    $rows = $q->fetchAll();

    $count = $pdo->prepare("
        SELECT status, COUNT(*) AS n
        FROM complaints
        WHERE user_id = ?
        GROUP BY status
    ");

    $count->execute([$me['id']]);

    $stats = [];

    foreach ($count as $r) {
        $stats[$r['status']] = (int)$r['n'];
    }


// ==============================
// STAFF DASHBOARD
// ==============================

} elseif ($me['role'] === 'staff') {

    $q = $pdo->prepare("
        SELECT c.*, u.name AS student_name
        FROM complaints c
        LEFT JOIN users u ON u.id = c.user_id
        WHERE c.assigned_to = ?
        ORDER BY c.created_at DESC
    ");

    $q->execute([$me['id']]);
    $rows = $q->fetchAll();


// ==============================
// ADMIN DASHBOARD
// ==============================

} else {

    $rows = $pdo->query("
        SELECT c.*, u.name AS student_name
        FROM complaints c
        LEFT JOIN users u ON u.id = c.user_id
        ORDER BY c.created_at DESC
    ")->fetchAll();

    $tot = $pdo->query("
        SELECT
            COUNT(*) AS total,
            SUM(status = 'Submitted') AS submitted,
            SUM(status = 'In Progress') AS progress,
            SUM(status = 'Resolved') AS resolved
        FROM complaints
    ")->fetch();
}


// ==============================
// RECENT NOTIFICATIONS
// ==============================

$not = $pdo->prepare("
    SELECT *
    FROM notifications
    WHERE user_id = ?
    ORDER BY created_at DESC
    LIMIT 8
");

$not->execute([$me['id']]);
$notifications = $not->fetchAll();

require 'includes/header.php';

?>

<!-- WELCOME BANNER -->

<div class="welcome-banner">

    <div>

        <span class="eyebrow">WELCOME TO YOUR CAMPUS</span>

        <h2 class="fw-bold mt-2">
            Hello,
            <?php
            if ($me['role'] === 'staff') {
                echo 'Staff';
            } elseif ($me['role'] === 'admin') {
                echo 'Admin';
            } else {
                echo e(explode(' ', $me['name'])[0]);
            }
            ?>
        </h2>

        <p class="mb-0 text-white-50">

            <?php if ($me['role'] === 'student'): ?>

                Your voice matters. Keep track of every concern and update.

            <?php elseif ($me['role'] === 'admin'): ?>

                Here is your campus grievance overview.

            <?php else: ?>

                Review your assigned grievances and keep students updated.

            <?php endif; ?>

        </p>

    </div>

    <?php if ($me['role'] === 'student'): ?>

        <a href="submit.php" class="btn btn-light fw-semibold">
            + New grievance
        </a>

    <?php endif; ?>

</div>


<!-- STATISTICS -->

<div class="row g-3 my-3">

    <?php if ($me['role'] === 'student'): ?>

        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <span>Total grievances</span>
                <strong><?= count($rows) ?></strong>
                <small>All submissions</small>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <span>Submitted</span>
                <strong>
                    <?= ($stats['Submitted'] ?? 0) + ($stats['Under Review'] ?? 0) ?>
                </strong>
                <small>Awaiting action</small>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <span>In progress</span>
                <strong>
                    <?= ($stats['In Progress'] ?? 0) + ($stats['Assigned'] ?? 0) ?>
                </strong>
                <small>Being addressed</small>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <span>Resolved</span>
                <strong><?= $stats['Resolved'] ?? 0 ?></strong>
                <small>Completed cases</small>
            </div>
        </div>

    <?php else: ?>

        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <span>Total grievances</span>
                <strong>
                    <?= number_format(
                        $me['role'] === 'admin'
                            ? (int)$tot['total']
                            : count($rows)
                    ) ?>
                </strong>
                <small>All cases</small>
            </div>
        </div>

        <?php if ($me['role'] === 'admin'): ?>

            <div class="col-6 col-xl-3">
                <div class="stat-card">
                    <span>New submissions</span>
                    <strong><?= (int)$tot['submitted'] ?></strong>
                    <small>Need review</small>
                </div>
            </div>

            <div class="col-6 col-xl-3">
                <div class="stat-card">
                    <span>In progress</span>
                    <strong><?= (int)$tot['progress'] ?></strong>
                    <small>Being addressed</small>
                </div>
            </div>

            <div class="col-6 col-xl-3">
                <div class="stat-card">
                    <span>Resolved</span>
                    <strong><?= (int)$tot['resolved'] ?></strong>
                    <small>Completed</small>
                </div>
            </div>

        <?php else: ?>

            <div class="col-6 col-xl-3">
                <div class="stat-card">
                    <span>Assigned to me</span>
                    <strong><?= count($rows) ?></strong>
                    <small>Work queue</small>
                </div>
            </div>

        <?php endif; ?>

    <?php endif; ?>

</div>


<!-- MAIN DASHBOARD -->

<div class="row g-4">

    <!-- GRIEVANCES TABLE -->

    <div class="col-xl-8">

        <section class="panel" id="my-complaints">

            <div class="panel-head">

                <div>

                    <h5>
                        <?= $me['role'] === 'student'
                            ? 'My grievances'
                            : ($me['role'] === 'admin'
                                ? 'All grievances'
                                : 'Assigned grievances') ?>
                    </h5>

                    <p>
                        Track each case from submission to resolution.
                    </p>

                </div>

                <?php if ($me['role'] === 'student'): ?>

                    <a href="submit.php"
                       class="btn btn-sm btn-outline-purple">
                        + Submit new
                    </a>

                <?php endif; ?>

            </div>


            <div class="table-responsive">

                <table class="table align-middle">

                    <thead>
                        <tr>

                            <th>Case ID</th>
                            <th>Subject</th>

                            <?php if ($me['role'] !== 'student'): ?>
                                <th>Student</th>
                            <?php endif; ?>

                            <th>Priority</th>
                            <th>Status</th>
                            <th></th>

                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($rows as $r): ?>

                            <tr>

                                <td class="fw-semibold text-purple">
                                    CC-<?= str_pad(
                                        $r['id'],
                                        5,
                                        '0',
                                        STR_PAD_LEFT
                                    ) ?>
                                </td>

                                <td>

                                    <b><?= e($r['subject']) ?></b>

                                    <small class="d-block text-muted">
                                        <?= e($r['category']) ?>
                                    </small>

                                </td>

                                <?php if ($me['role'] !== 'student'): ?>

                                    <td>
                                        <?= e(
                                            $r['is_anonymous']
                                                ? 'Anonymous'
                                                : ($r['student_name'] ?? '—')
                                        ) ?>
                                    </td>

                                <?php endif; ?>

                                <td>

                                    <span class="priority priority-<?= strtolower(e($r['priority'])) ?>">
                                        <?= e($r['priority']) ?>
                                    </span>

                                </td>

                                <td>

                                    <span class="badge text-bg-<?= badge_class($r['status']) ?>">
                                        <?= e($r['status']) ?>
                                    </span>

                                </td>

                                <td>

                                    <a href="complaint.php?id=<?= (int)$r['id'] ?>"
                                       class="btn btn-sm btn-light">
                                        View →
                                    </a>

                                </td>

                            </tr>

                        <?php endforeach; ?>


                        <?php if (!$rows): ?>

                            <tr>
                                <td colspan="6"
                                    class="text-center text-muted py-5">
                                    No grievances found yet.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

    </div>


    <!-- RIGHT SIDE -->

    <div class="col-xl-4">


        <!-- NOTIFICATIONS -->

        <section class="panel" id="notifications">

            <div class="panel-head">

                <div>

                    <h5>Recent notifications</h5>

                    <p>Your latest activity</p>

                </div>

                <?php if ($unreadCount > 0): ?>

                    <span class="count-pill">
                        <?= $unreadCount ?> New
                    </span>

                <?php endif; ?>

            </div>


            <?php foreach ($notifications as $n): ?>

                <div class="notification-item">

                    <div class="notif-icon">
                        ✦
                    </div>

                    <div class="flex-grow-1">

                        <b><?= e($n['title']) ?></b>

                        <p><?= e($n['message']) ?></p>

                        <small>
                            <?= e(date(
                                'd M, h:i A',
                                strtotime($n['created_at'])
                            )) ?>
                        </small>


                        <?php if ((int)$n['is_read'] === 0): ?>

                            <form method="POST" class="mt-2">

                                <input type="hidden"
                                       name="csrf"
                                       value="<?= e(csrf_token()) ?>">

                                <input type="hidden"
                                       name="notification_id"
                                       value="<?= (int)$n['id'] ?>">

                                <button
                                    type="submit"
                                    name="mark_notification_read"
                                    value="1"
                                    class="btn btn-sm btn-outline-purple">

                                    ✓ Mark as Read

                                </button>

                            </form>

                        <?php else: ?>

                            <small class="text-success d-block mt-2">
                                ✓ Seen
                            </small>

                        <?php endif; ?>

                    </div>

                </div>

            <?php endforeach; ?>


            <?php if (!$notifications): ?>

                <p class="text-muted small">
                    You're all caught up. Notifications will appear here.
                </p>

            <?php endif; ?>

        </section>


        <!-- HELP ASSISTANT -->

        <section class="panel mt-4">

            <h5>Need help?</h5>

            <p class="text-muted small">
                Use the Campus Care assistant for quick guidance
                about grievance submissions and tracking.
            </p>

            <button
                class="btn btn-outline-purple btn-sm"
                onclick="toggleBot()">

                Open help assistant

            </button>


            <div id="helpBot" class="help-bot d-none mt-3">

                <div id="botMessages" class="bot-messages">

                    <p class="bot-msg">
                        Hi! Ask me about submitting or tracking a grievance.
                    </p>

                </div>

                <div class="input-group">

                    <input
                        id="botInput"
                        class="form-control form-control-sm"
                        placeholder="Type a question..."
                    >

                    <button
                        class="btn btn-purple btn-sm"
                        onclick="sendBot()">

                        Send

                    </button>

                </div>

            </div>

        </section>

    </div>

</div>


<?php require 'includes/footer.php'; ?>
