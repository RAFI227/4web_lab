<?php
session_start();
$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$errors = [];

if (!$username) $errors[] = 'Имя обязательно';
if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Неверный email';

if ($errors) {
    $_SESSION['errors'] = $errors;
} else {
    $_SESSION['data'] = ['username' => $username, 'email' => $email];
    file_put_contents('data.txt', "$username;$email\n", FILE_APPEND);
    setcookie('username', $username, time() + 3600, '/');

    require_once 'ApiClient.php';
    $api = new ApiClient();
    $cache = 'api_cache.json';
    
    if (file_exists($cache) && (time() - filemtime($cache) < 300)) {
        $_SESSION['api_data'] = json_decode(file_get_contents($cache), true);
    } else {
        $res = $api->request('https://api.tvmaze.com/search/shows?q=batman');
        $show = $res[0]['show'] ?? ['error' => 'Запрос не выполнен'];
        file_put_contents($cache, json_encode($show, JSON_UNESCAPED_UNICODE));
        $_SESSION['api_data'] = $show;
    }
}
header('Location: index.php');
exit;
