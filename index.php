<?php
// index.php
require_once 'config.php';
$page_title = 'Главная';

// Получаем последние статьи
$latest_articles = getArticles($pdo, 3);

// Получаем последние истории
$latest_stories = getStories($pdo, 3);

include 'includes/header.php';
?>

<h2 class="section-title">⟡ Свежий выпуск ⟡</h2>

<div class="cards-grid">
    <?php foreach ($latest_articles as $article): ?>
        <article class="article-card">
            <h3><?php echo htmlspecialchars($article['title']); ?></h3>
            <div class="article-meta">
                📅 <?php echo date('d.m.Y', strtotime($article['published_at'])); ?>
            </div>
            <p><?php echo htmlspecialchars(substr($article['excerpt'], 0, 150)) . '...'; ?></p>
            <a href="/articles.php?slug=<?php echo $article['slug']; ?>" class="read-more">Читать далее →</a>
        </article>
    <?php endforeach; ?>
</div>

<h2 class="section-title">⟡ Свежие истории читателей ⟡</h2>

<div class="cards-grid">
    <?php foreach ($latest_stories as $story): ?>
        <article class="article-card">
            <h3><?php echo htmlspecialchars($story['title']); ?></h3>
            <div class="article-meta">
                ✍ <?php echo htmlspecialchars($story['author_name']); ?> | 
                📅 <?php echo date('d.m.Y', strtotime($story['created_at'])); ?>
            </div>
            <p><?php echo htmlspecialchars(substr($story['short_description'], 0, 150)) . '...'; ?></p>
            <a href="/story.php?id=<?php echo $story['id']; ?>" class="read-more">Читать далее →</a>
        </article>
    <?php endforeach; ?>
</div>

<?php include 'includes/footer.php'; ?>