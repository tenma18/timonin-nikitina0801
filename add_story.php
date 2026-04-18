<?php
// add_story.php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'title' => $_POST['title'],
        'category' => $_POST['category'],
        'short_description' => $_POST['short_description'],
        'content' => nl2br(htmlspecialchars($_POST['content'])),
        'author_name' => htmlspecialchars($_POST['author_name']),
        'author_email' => $_POST['author_email']
    ];
    
    if (addStory($pdo, $data)) {
        $_SESSION['message'] = 'Ваша история отправлена на модерацию!';
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = 'Ошибка при отправке истории. Попробуйте позже.';
        $_SESSION['message_type'] = 'error';
    }
}

header('Location: /stories.php');
exit;