<?php
// admin/stories.php
require_once '../config.php';

if (!isAdmin()) {
    header('Location: /login.php');
    exit;
}

$status = isset($_GET['status']) ? $_GET['status'] : 'all';
$sql = "SELECT * FROM stories";
if ($status !== 'all') {
    $sql .= " WHERE status = :status";
}
$sql .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);
if ($status !== 'all') {
    $stmt->bindParam(':status', $status);
}
$stmt->execute();
$stories = $stmt->fetchAll();

$page_title = 'Управление историями';
include '../includes/header.php';
?>

<h2 class="section-title">⟡ Управление историями ⟡</h2>

<div class="filter-bar" style="margin-bottom: 20px;">
    <a href="?status=all" class="read-more" style="background: <?php echo $status == 'all' ? '#8b0000' : 'transparent'; ?>">Все</a>
    <a href="?status=pending" class="read-more" style="background: <?php echo $status == 'pending' ? '#8b0000' : 'transparent'; ?>">На модерации</a>
    <a href="?status=approved" class="read-more" style="background: <?php echo $status == 'approved' ? '#8b0000' : 'transparent'; ?>">Одобренные</a>
    <a href="?status=rejected" class="read-more" style="background: <?php echo $status == 'rejected' ? '#8b0000' : 'transparent'; ?>">Отклонённые</a>
</div>

<div class="cards-grid">
    <?php foreach ($stories as $story): ?>
        <article class="article-card">
            <h3><?php echo htmlspecialchars($story['title']); ?></h3>
            <div class="article-meta">
                ✍ <?php echo htmlspecialchars($story['author_name']); ?> | 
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
            
            <div style="display: flex; gap: 10px; margin-top: 15px;">
                <a href="/story.php?id=<?php echo $story['id']; ?>" class="read-more" target="_blank">Просмотр</a>
                
                <?php if ($story['status'] == 'pending'): ?>
                    <a href="approve_story.php?id=<?php echo $story['id']; ?>" class="read-more" onclick="return confirm('Одобрить эту историю?')">✅ Одобрить</a>
                    <a href="reject_story.php?id=<?php echo $story['id']; ?>" class="read-more" onclick="return confirm('Отклонить эту историю?')">❌ Отклонить</a>
                <?php endif; ?>
                
                <a href="delete_story.php?id=<?php echo $story['id']; ?>" class="read-more" onclick="return confirm('Удалить эту историю навсегда?')" style="background: #4a1a1a;">🗑 Удалить</a>
            </div>
        </article>
    <?php endforeach; ?>
</div>

<a href="/admin/" class="read-more" style="margin-top: 30px; display: inline-block;">← Назад в админ-панель</a>

<?php include '../includes/footer.php'; ?>