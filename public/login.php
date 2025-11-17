<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/ActivityLog.php';

session_protect();

// Logout handling
if (isset($_GET['logout'])) {
    $log = new ActivityLog();
    $u = current_user();
    if ($u) {
        // $log->addLog([
        //     'user_id' => $u['id'] ?? null,
        //     'action' => 'logout',
        //     'module' => 'auth',
        //     'description' => 'User logout',
        //     'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
        // ]);
    }
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params['path'], $params['domain'], $params['secure'], $params['httponly']
        );
    }
    session_destroy();
    header('Location: /public/login.php');
    exit;
}

$csrf = csrf_token();
$message = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? null;
    if (!csrf_validate($token)) {
        http_response_code(400);
        $message = 'CSRF token invalid';
    } else {
        $email = sanitize_str($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $userModel = new User();
        $log = new ActivityLog();
        $found = $userModel->findByEmail($email);
        $row = $found['data'] ?? null;
        if (!$row) {
            $message = 'Email tidak ditemukan';
        } else if (!password_verify($password, $row['password'] ?? '')) {
            $message = 'Password salah';
        } else {
            $role = $row['role'] ?? '';
            if (!in_array($role, ['admin','editor'], true)) {
                $message = 'Role tidak diizinkan mengakses halaman admin';
            } else {
                session_regenerate_id(true);
                $_SESSION['user'] = [
                    'id' => $row['id'] ?? null,
                    'name' => $row['name'] ?? null,
                    'email' => $row['email'] ?? null,
                    'role' => $role,
                    // 'is_active' => !empty($row['is_active']),
                ];
                // $log->addLog([
                //     'user_id' => $row['id'] ?? null,
                //     'action' => 'login',
                //     'module' => 'auth',
                //     'description' => 'Login success for ' . ($row['email'] ?? ''),
                //     'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
                // ]);
                header('Location: /pbl_lab_dt/admin/index.php');
                exit;
            }
        }
    }
}

// If already logged in, redirect to admin
if (current_user()) {
    header('Location: /admin/index.php');
    exit;
}
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>
<main class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="w-100" style="max-width: 420px;">
        
        <div class="card shadow-sm">
            <div class="card-body p-4">

                <h3 class="text-center mb-4">Login Admin</h3>

                <?php if ($message): ?>
                    <div class="alert alert-danger">
                        <?php echo htmlspecialchars($message, ENT_QUOTES); ?>
                    </div>
                <?php endif; ?>

                <form method="post">
                    <input type="hidden" name="csrf_token" 
                           value="<?php echo htmlspecialchars($csrf, ENT_QUOTES); ?>">

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" 
                               name="email" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control" 
                               name="password" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        Login
                    </button>
                </form>

                <p class="text-muted text-center mt-3" style="font-size: 0.9rem;">
                    Hanya akun dengan peran <strong>admin</strong> atau <strong>editor</strong>
                    yang dapat mengakses halaman admin.
                </p>

            </div>
        </div>

    </div>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
