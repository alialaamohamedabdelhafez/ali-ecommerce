<?php 
require_once 'includes/functions.php';
require_once 'includes/db.php';

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    try {
        $db = getDB();
        $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Success: session variables for user info
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_role'] = $user['role']; // New role field
            $_SESSION['user_info'] = [
                'name'    => $user['name'],
                'email'   => $user['email'],
                'phone'   => $user['phone'],
                'address' => $user['address'],
                'city'    => $user['city'],
                'zip'     => $user['zip'],
                'role'    => $user['role']
            ];
            header('Location: index.php');
            exit;
        } else {
            $error = "Invalid credentials. Please try again.";
        }
    } catch (Exception $e) {
        $error = "System error. Please try again later.";
    }
}
include 'includes/header.php';
?>

<section class="container animate-fade" style="padding-top: 8rem; padding-bottom: 8rem; max-width: 500px;">
    <div style="background: var(--bg-card); padding: 3rem; border-radius: var(--radius); border: 1px solid var(--border); box-shadow: var(--shadow-lg); text-align: center;">
        <i class="fa-solid fa-user-shield" style="font-size: 3rem; color: var(--primary); margin-bottom: 1.5rem;"></i>
        <h2 style="font-size: 2rem; font-weight: 900; margin-bottom: 0.5rem;">Welcome Back</h2>
        <p style="color: var(--text-light); margin-bottom: 2.5rem;">Enter your credentials to access your collective.</p>
        
        <form method="POST" style="text-align: left;">
            <?php if ($error): ?>
                <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid #ef4444; color: #ef4444; padding: 1rem; border-radius: 12px; margin-bottom: 2rem; font-size: 0.9rem; text-align: center;">
                    <i class="fa-solid fa-circle-exclamation"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-input" placeholder="name@example.com" required>
            </div>
            <div class="form-group" style="margin-bottom: 2rem;">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-input" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn-icon" style="width:100%; background:var(--primary); color:white; padding:1.25rem;">
                Sign In
            </button>
        </form>
        
        <div style="margin-top: 2rem; font-size: 0.9rem; color: var(--text-light);">
            Don't have an account? <a href="#" style="color: var(--primary); font-weight: 700;">Join the Collective</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
