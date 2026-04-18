<?php
// profile.php
require_once 'config.php';

if (!isLoggedIn()) {
    header('Location: /login.php');
    exit;
}

$user = getUser($pdo, $_SESSION['user_id']);

// Получаем истории пользователя
$stmt = $pdo->prepare("SELECT * FROM stories WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$user_stories = $stmt->fetchAll();

$page_title = 'Личный кабинет';
include 'includes/header.php';
?>

<h2 class="section-title">⟡ Личный кабинет ⟡</h2>

<div class="cards-grid">
    <div class="article-card">
        <h3>👤 Информация</h3>
        <p><strong>Имя:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
        <p><strong>Роль:</strong> <?php echo $user['role'] == 'admin' ? 'Администратор' : 'Читатель'; ?></p>
        <p><strong>Регистрация:</strong> <?php echo date('d.m.Y', strtotime($user['created_at'])); ?></p>
        <p><strong>Последний вход:</strong> <?php echo $user['last_login'] ? date('d.m.Y H:i', strtotime($user['last_login'])) : '—'; ?></p>
    </div>
    
    <div class="article-card">
        <h3>📊 Статистика</h3>
        <p><strong>Опубликовано историй:</strong> <?php echo count($user_stories); ?></p>
        <p><strong>Одобрено:</strong> 
            <?php 
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM stories WHERE user_id = ? AND status = 'approved'");
            $stmt->execute([$_SESSION['user_id']]);
            echo $stmt->fetchColumn();
            ?>
        </p>
        <p><strong>На модерации:</strong>
            <?php 
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM stories WHERE user_id = ? AND status = 'pending'");
            $stmt->execute([$_SESSION['user_id']]);
            echo $stmt->fetchColumn();
            ?>
        </p>
    </div>
</div>

<h3 style="color: #c69c6d; margin: 40px 0 20px;">Мои истории</h3>

<div class="cards-grid">
    <?php foreach ($user_stories as $story): ?>
        <article class="article-card">
            <h3><?php echo htmlspecialchars($story['title']); ?></h3>
            <div class="article-meta">
                Статус: 
                <?php if ($story['status'] == 'pending'): ?>
                    <span style="color: #ffaa00;">⏳ На проверке</span>
                <?php elseif ($story['status'] == 'approved'): ?>
                    <span style="color: #00aa00;">✅ Одобрена</span>
                <?php else: ?>
                    <span style="color: #ff0000;">❌ Отклонена</span>
                <?php endif; ?>
            </div>
            <p><?php echo htmlspecialchars(substr($story['short_description'], 0, 150)); ?></p>
            <a href="/story.php?id=<?php echo $story['id']; ?>" class="read-more">Просмотр →</a>
        </article>
    <?php endforeach; ?>
</div>

<a href="/stories.php" class="read-more" style="margin-top: 30px; display: inline-block;">➕ Добавить новую историю</a>

<?php include 'includes/footer.php'; ?>