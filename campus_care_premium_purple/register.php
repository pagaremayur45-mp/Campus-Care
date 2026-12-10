
<?php
require_once 'includes/functions.php';

if (user()) {
    redirect('dashboard.php');
}

$error = '';

/* Allowed Departments */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $roll  = trim($_POST['roll_no'] ?? '');
    $dept  = (int)($_POST['department_id'] ?? 0);
    $pass  = $_POST['password'] ?? '';

    if ($name === '' || $roll === '') {

        $error = 'Please fill in all required fields.';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = 'Please enter a valid email address.';

    } elseif (strlen($pass) < 8) {

        $error = 'Password must be at least 8 characters.';

    } else {

        try {

            // Verify selected department
            $check = $pdo->prepare(
                'SELECT id, name FROM departments WHERE id = ?'
            );

            $check->execute([$dept]);
            $department = $check->fetch();

            if (!$department) {
    $error = 'Please select a valid department.';
}
             else {

                // Register student
                $s = $pdo->prepare(
                    'INSERT INTO users
                    (name, email, roll_no, department_id, password, role)
                    VALUES (?, ?, ?, ?, ?, "student")'
                );

                $s->execute([
                    $name,
                    $email,
                    $roll,
                    $dept,
                    password_hash($pass, PASSWORD_DEFAULT)
                ]);

                flash('Registration successful. Please sign in.');
                redirect('index.php');
            }

        } catch (PDOException $e) {

            $error = 'This email or roll number may already be registered.';
        }
    }
}

/* Fetch only selected departments */
/* Fetch all departments from database */

$deps = $pdo->query("
    SELECT id, name
    FROM departments
    ORDER BY id ASC
")->fetchAll(PDO::FETCH_ASSOC);

?>

<!doctype html>
<html lang="en">

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Student Registration | Campus Care</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link href="assets/style.css" rel="stylesheet">

</head>

<body class="login-bg">

<div class="container py-5">

    <div class="auth-card mx-auto" style="max-width:560px">

        <a href="index.php" class="link-purple">
            ← Back to login
        </a>

        <div class="text-center my-4">

            <div class="auth-icon">✦</div>

            <h3 class="fw-bold">Create student account</h3>

            <p class="text-muted">
                Join Campus Care and make your voice heard.
            </p>

        </div>

        <?php if ($error): ?>

            <div class="alert alert-danger">
                <?= e($error) ?>
            </div>

        <?php endif; ?>

        <form method="post">

            <input
                type="hidden"
                name="csrf"
                value="<?= e(csrf_token()) ?>"
            >

            <!-- Full Name -->

            <label class="form-label">Full name</label>

            <input
                class="form-control mb-3"
                type="text"
                name="name"
                placeholder="Enter your full name"
                value="<?= e($_POST['name'] ?? '') ?>"
                required
            >

            <!-- Email Address -->

            <label class="form-label">Email address</label>

            <input
                class="form-control mb-3"
                type="email"
                name="email"
                placeholder="Enter your email address"
                value="<?= e($_POST['email'] ?? '') ?>"
                autocomplete="off"
                required
            >

            <!-- Roll Number -->

            <label class="form-label">Roll number</label>

            <input
                class="form-control mb-3"
                type="text"
                name="roll_no"
                placeholder="Enter your roll number"
                value="<?= e($_POST['roll_no'] ?? '') ?>"
                required
            >

            <!-- Department -->

            <label class="form-label">Department</label>

            <select
                class="form-select mb-3"
                name="department_id"
                required
            >

                <option value="">Select department</option>

                <?php foreach ($deps as $d): ?>

                    <option
                        value="<?= (int)$d['id'] ?>"
                        <?= (
                            (int)($_POST['department_id'] ?? 0)
                            === (int)$d['id']
                        ) ? 'selected' : '' ?>
                    >
                        <?= e($d['name']) ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <!-- Password -->

            <label class="form-label">Password</label>

            <input
                class="form-control mb-4"
                type="password"
                name="password"
                placeholder="Create password (minimum 8 characters)"
                minlength="8"
                required
            >

            <!-- Create Account -->

            <button
                class="btn btn-purple w-100 btn-lg"
                type="submit"
            >
                Create account
            </button>

        </form>

    </div>

</div>

</body>
</html>
