<?php
// contacts.php
require_once 'config.php';

$message_sent = false;
$message_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'name' => htmlspecialchars($_POST['name']),
        'email' => $_POST['email'],
        'subject' => htmlspecialchars($_POST['subject']),
        'message' => nl2br(htmlspecialchars($_POST['message']))
    ];
    
    if (saveMessage($pdo, $data)) {
        $message_sent = true;
    } else {
        $message_error = 'Ошибка при отправке сообщения. Попробуйте позже.';
    }
}

$page_title = 'Контакты';
include 'includes/header.php';
?>

<h2 class="section-title">⟡ Связь с нами ⟡</h2>

<div class="cards-grid">
    <div class="article-card">
        <div style="font-size: 40px; margin-bottom: 15px;">📞</div>
        <h3>Горячая линия</h3>
        <p><strong>Телефон:</strong> 8 (917) 666-0666</p>
        <div style="background: rgba(139, 0, 0, 0.2); padding: 10px; margin-top: 15px; border-left: 4px solid #8b0000;">
            ⚠️ Мы работаем 24/7. Если вы слышите странные шумы — не вешайте трубку.
        </div>
    </div>
    
    <div class="article-card">
        <div style="font-size: 40px; margin-bottom: 15px;">✉️</div>
        <h3>Электронная почта</h3>
        <p><strong>Журнал:</strong> <a href="mailto:info@eluki.ru" style="color: #b8860b;">info@eluki.ru</a></p>
        <p><strong>Истории:</strong> <a href="mailto:stories@eluki.ru" style="color: #b8860b;">stories@eluki.ru</a></p>
    </div>
</div>

<?php if ($message_sent): ?>
    <div class="alert alert-success">⟡ Ваше сообщение отправлено! Мы свяжемся с вами в ближайшее время. ⟡</div>
<?php endif; ?>

<?php if ($message_error): ?>
    <div class="alert alert-error"><?php echo $message_error; ?></div>
<?php endif; ?>

<div class="form-card">
    <h3 style="color: #d4af37; margin-bottom: 20px;">📝 Написать нам</h3>
    <form method="POST">
        <div class="form-group">
            <label for="name">Ваше имя:</label>
            <input type="text" id="name" name="name" required>
        </div>
        
        <div class="form-group">
            <label for="email">Ваш Email:</label>
            <input type="email" id="email" name="email" required>
        </div>
        
        <div class="form-group">
            <label for="subject">Тема:</label>
            <input type="text" id="subject" name="subject" required>
        </div>
        
        <div class="form-group">
            <label for="message">Сообщение:</label>
            <textarea id="message" name="message" rows="6" required></textarea>
        </div>
        
        <button type="submit" class="submit-btn">Отправить сообщение ⟡</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>