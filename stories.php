<?php
// stories.php
require_once 'config.php';
$page_title = 'Истории читателей';

$stories = getStories($pdo);

include 'includes/header.php';
?>

<h2 class="section-title">⟡ Истории читателей ⟡</h2>
<p style="margin-bottom: 30px; color: #a87777;">Реальные свидетельства, присланные нашими читателями. Имена изменены.</p>

<div class="cards-grid">
    <?php foreach ($stories as $story): ?>
        <article class="article-card">
            <h3><?php echo htmlspecialchars($story['title']); ?></h3>
            <div class="article-meta">
                ✍ <?php echo htmlspecialchars($story['author_name']); ?> | 
                📂 <?php echo htmlspecialchars($story['category']); ?> |
                📅 <?php echo date('d.m.Y', strtotime($story['created_at'])); ?>
            </div>
            <p><?php echo htmlspecialchars(substr($story['short_description'], 0, 150)) . '...'; ?></p>
            <a href="/story.php?id=<?php echo $story['id']; ?>" class="read-more">Читать далее →</a>
        </article>
    <?php endforeach; ?>
</div>

<div class="form-card" style="margin-top: 50px;">
    <h3 style="color: #d4af37; margin-bottom: 20px;">📖 Поделиться своей историей</h3>
    <form action="/add_story.php" method="POST">
        <div class="form-group">
            <label for="title">Заголовок истории:</label>
            <input type="text" id="title" name="title" required placeholder="Например: Гость в зеркале">
        </div>
        
        <div class="form-group">
            <label for="category">Категория:</label>
            <select id="category" name="category" required>
                <option value="Личная встреча">Личная встреча с необъяснимым</option>
                <option value="Городская легенда">Городская легенда</option>
                <option value="Исследование">Исследование/наблюдение</option>
                <option value="Другое">Другое</option>
            </select>
        </div>
        
        <div class="form-group">
            <label for="short_description">Краткое описание:</label>
            <input type="text" id="short_description" name="short_description" required placeholder="Кратко о чём история">
        </div>
        
        <div class="form-group">
            <label for="content">Полная история:</label>
            <textarea id="content" name="content" rows="8" required placeholder="Опишите всё, что произошло. Детали важны..."></textarea>
        </div>
        
        <div class="form-group">
            <label for="author_name">Ваше имя (или псевдоним):</label>
            <input type="text" id="author_name" name="author_name" required>
        </div>
        
        <div class="form-group">
            <label for="author_email">Ваш Email:</label>
            <input type="email" id="author_email" name="author_email" required placeholder="для обратной связи">
        </div>
        
        <button type="submit" class="submit-btn">Отправить историю ⟡</button>
    </form>
    <p style="margin-top: 15px; font-size: 12px; color: #7a5a5a;">Все истории проверяются редакцией. Анонимность гарантируем.</p>
</div>

<?php include 'includes/footer.php'; ?>