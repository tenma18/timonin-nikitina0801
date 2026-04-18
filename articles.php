<?php
// articles.php
require_once 'config.php';
$page_title = 'Статьи';

$category = isset($_GET['category']) ? $_GET['category'] : null;
$articles = getArticles($pdo, null, $category);

include 'includes/header.php';
?>

<h2 class="section-title">⟡ Статьи журнала ⟡</h2>

<div class="cards-grid">
    <?php foreach ($articles as $article): ?>
        <article class="article-card">
            <h3><?php echo htmlspecialchars($article['title']); ?></h3>
            <div class="article-meta">
                📂 <?php echo htmlspecialchars($article['category']); ?> | 
                📅 <?php echo date('d.m.Y', strtotime($article['published_at'])); ?> |
                👁️ <?php echo $article['views']; ?> просмотров
            </div>
            <p><?php echo htmlspecialchars(substr($article['excerpt'], 0, 150)) . '...'; ?></p>
            <a href="/article.php?slug=<?php echo $article['slug']; ?>" class="read-more">Читать далее →</a>
        </article>
    <?php endforeach; ?>
</div>

<?php include 'includes/footer.php'; ?>