
<?php
require_once __DIR__ . '/../config.php';

// If admin is already logged in, redirect to dashboard
if (!empty($_SESSION['admin_id'])) {
    redirect('dashboard.php');
    exit;
}

$flash = get_flash();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    if ($username === '' || $password === '') {

        $error = 'Please enter both username and password.';

    } else {

        try {

            $stmt = $pdo->prepare(
                "SELECT admin_id, username, email, password_hash
                 FROM admins
                 WHERE username = :username OR email = :email
                 LIMIT 1"
            );

            $stmt->execute([
                ':username' => $username,
                ':email' => $username
            ]);

            $admin = $stmt->fetch(PDO::FETCH_ASSOC);

            if (
                $admin &&
                password_verify($password, $admin['password_hash'])
            ) {

                session_regenerate_id(true);

                $_SESSION['admin_id'] = (int)$admin['admin_id'];
                $_SESSION['admin_username'] = $admin['username'];

                redirect('dashboard.php');
                exit;

            } else {

                $error = 'Invalid username/email or password.';
            }

        } catch (PDOException $e) {

            $error = 'Database error. Please check your database connection.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Administrator Login</title>

    <link rel="stylesheet" href="../assets/style.css">

    <style>

        /* Password field wrapper */
        .password-wrapper {
            position: relative;
            display: flex;
            align-items: center;
            width: 100%;
        }

        .password-wrapper input {
            width: 100%;
            padding-right: 48px;
        }

        /* Eye toggle button */
        .toggle-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            cursor: pointer;
            color: #555;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 5px;
        }

        .toggle-password svg {
            width: 21px;
            height: 21px;
        }

        .toggle-password:hover {
            color: #5146d8;
        }

    </style>

</head>

<body>

<main class="auth-wrap">

    <section class="panel">

        <a href="../index.php" class="back-link">
            &larr; Visitor page
        </a>

        <h1>Administrator Login</h1>

        <!-- Flash message -->
        <?php if ($flash): ?>

            <div class="alert <?= e($flash['type']) ?>">
                <?= e($flash['message']) ?>
            </div>

        <?php endif; ?>

        <!-- Error message -->
        <?php if ($error !== ''): ?>

            <div class="alert error">
                <?= e($error) ?>
            </div>

        <?php endif; ?>

        <form method="POST" action="">

            <!-- CSRF protection -->
            <input
                type="hidden"
                name="csrf_token"
                value="<?= e(csrf_token()) ?>"
            >

            <!-- Username -->
            <label>
                Username or email

                <input
                    type="text"
                    name="username"
                    placeholder="Enter username or email"
                    autocomplete="username"
                    required
                >
            </label>

            <!-- Password -->
            <label>
                Password

                <div class="password-wrapper">

                    <input
                        type="password"
                        name="password"
                        id="adminPassword"
                        placeholder="Enter password"
                        autocomplete="current-password"
                        required
                    >

                    <!-- Eye toggle -->
                    <button
                        type="button"
                        class="toggle-password"
                        id="togglePassword"
                        onclick="toggleAdminPassword()"
                        aria-label="Show password"
                        title="Show password"
                    >

                        <!-- Eye icon -->
                        <svg
                            id="eyeIcon"
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>

                    </button>

                </div>

            </label>

            <!-- Login button -->
            <button class="button" type="submit">
                Log in
            </button>

        </form>

    </section>

</main>

<script>

// Show / Hide Admin Password
function toggleAdminPassword() {

    const passwordInput = document.getElementById('adminPassword');
    const eyeIcon = document.getElementById('eyeIcon');
    const toggleButton = document.getElementById('togglePassword');

    if (passwordInput.type === 'password') {

        // Show password
        passwordInput.type = 'text';

        eyeIcon.innerHTML = `
            <path d="M3 3l18 18"></path>
            <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"></path>
            <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.5 0 10 7 10 7a15.8 15.8 0 0 1-4 4.8"></path>
            <path d="M6.2 6.2C3.5 8 2 12 2 12s3.5 7 10 7c1.4 0 2.7-.3 3.8-.8"></path>
        `;

        toggleButton.setAttribute('aria-label', 'Hide password');
        toggleButton.setAttribute('title', 'Hide password');

    } else {

        // Hide password
        passwordInput.type = 'password';

        eyeIcon.innerHTML = `
            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"></path>
            <circle cx="12" cy="12" r="3"></circle>
        `;

        toggleButton.setAttribute('aria-label', 'Show password');
        toggleButton.setAttribute('title', 'Show password');
    }
}

</script>

</body>
</html>
