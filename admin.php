<?php
// admin/index.php
require_once '../config.php';

// Проверка прав администратора
if (!isAdmin()) {
    header('Location: /login.php');
    exit;
}

$page_title = 'Админ-панель';

// Статистика
$stmt = $pdo->query("SELECT COUNT(*) FROM stories WHERE status = 'pending'");
$pending_stories = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM messages WHERE is_read = FALSE");
$unread_messages = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'");
$total_users = $stmt->fetchColumn();

include '../includes/header.php';
?>

<h2 class="section-title">⟡ Админ-панель ⟡</h2>

<div class="cards-grid" style="margin-bottom: 40px;">
    <div class="article-card">
        <h3>📝 На модерации</h3>
        <p style="font-size: 48px; text-align: center;"><?php echo $pending_stories; ?></p>
        <p>историй ожидают проверки</p>
        <a href="/admin/stories.php?status=pending" class="read-more">Проверить →</a>
    </div>
    
    <div class="article-card">
        <h3>✉️ Сообщения</h3>
        <p style="font-size: 48px; text-align: center;"><?php echo $unread_messages; ?></p>
        <p>непрочитанных сообщений</p>
        <a href="/admin/messages.php" class="read-more">Прочитать →</a>
    </div>
    
    <div class="article-card">
        <h3>👥 Пользователи</h3>
        <p style="font-size: 48px; text-align: center;"><?php echo $total_users; ?></p>
        <p>зарегистрированных пользователей</p>
        <a href="/admin/users.php" class="read-more">Управлять →</a>
    </div>
</div>

<div class="cards-grid">
    <div class="article-card">
        <h3>📄 Управление статьями</h3>
        <p>Добавление, редактирование и удаление статей журнала</p>
        <a href="/admin/articles.php" class="read-more">Перейти →</a>
    </div>
    
    <div class="article-card">
        <h3>📖 Все истории</h3>
        <p>Просмотр и управление всеми историями читателей</p>
        <a href="/admin/stories.php" class="read-more">Перейти →</a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>