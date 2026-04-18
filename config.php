<?php
// config.php
session_start();

// Настройки базы данных
define('DB_HOST', 'localhost');
define('DB_NAME', 'eluki_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// Настройки сайта
define('SITE_NAME', 'Элюки');
define('SITE_URL', 'http://localhost/eluki/');
define('SITE_DESCRIPTION', 'Журнал о сверхъестественном');

// Подключение к БД
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Ошибка подключения к базе данных: " . $e->getMessage());
}

// Функции для работы с пользователями
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function getUser($pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

// Функции для работы со статьями
function getArticles($pdo, $limit = null, $category = null) {
    $sql = "SELECT * FROM articles WHERE is_published = TRUE ORDER BY published_at DESC";
    if ($category) {
        $sql .= " AND category = :category";
    }
    if ($limit) {
        $sql .= " LIMIT :limit";
    }
    $stmt = $pdo->prepare($sql);
    if ($category) {
        $stmt->bindParam(':category', $category);
    }
    if ($limit) {
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
    }
    $stmt->execute();
    return $stmt->fetchAll();
}

function getArticleBySlug($pdo, $slug) {
    $stmt = $pdo->prepare("SELECT * FROM articles WHERE slug = ? AND is_published = TRUE");
    $stmt->execute([$slug]);
    return $stmt->fetch();
}

// Функции для работы с историями
function getStories($pdo, $limit = null, $status = 'approved') {
    $sql = "SELECT * FROM stories WHERE status = :status ORDER BY created_at DESC";
    if ($limit) {
        $sql .= " LIMIT :limit";
    }
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':status', $status);
    if ($limit) {
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
    }
    $stmt->execute();
    return $stmt->fetchAll();
}

function getStoryById($pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM stories WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function addStory($pdo, $data) {
    $stmt = $pdo->prepare("INSERT INTO stories (title, category, short_description, content, author_name, author_email, user_id, status) 
                           VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')");
    return $stmt->execute([
        $data['title'],
        $data['category'],
        $data['short_description'],
        $data['content'],
        $data['author_name'],
        $data['author_email'],
        $_SESSION['user_id'] ?? null
    ]);
}

// Функция для сохранения сообщений
function saveMessage($pdo, $data) {
    $stmt = $pdo->prepare("INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
    return $stmt->execute([$data['name'], $data['email'], $data['subject'], $data['message']]);
}
?>