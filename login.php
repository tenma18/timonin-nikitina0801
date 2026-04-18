<?php
// login.php
require_once 'config.php';

if (isLoggedIn()) {
    header('Location: /');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND is_active = TRUE");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['user_role'] = $user['role'];
        
        // Обновляем время последнего входа
        $stmt = $pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
        $stmt->execute([$user['id']]);
        
        header('Location: /');
        exit;
    } else {
        $error = 'Неверное имя пользователя или пароль';
    }
}

$page_title = 'Вход';
include 'includes/header.php';
?>

<h2 class="section-title">⟡ Вход в хранилище ⟡</h2>

<div class="form-card" style="max-width: 500px; margin: 0 auto;">
    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <form method="POST">
        <div class="form-group">
            <label for="username">Имя пользователя:</label>
            <input type="text" id="username" name="username" required>
        </div>
        
        <div class="form-group">
            <label for="password">Пароль:</label>
            <input type="password" id="password" name="password" required>
        </div>
        
        <button type="submit" class="submit-btn">Войти ⛧</button>
    </form>
    
    <p style="margin-top: 20px; text-align: center;">
        Нет аккаунта? <a href="/register.php" style="color: #b8860b;">Зарегистрироваться</a>
    </p>
</div>

<?php include 'includes/footer.php'; ?>