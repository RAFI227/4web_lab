<?php
error_reporting(0);
require_once __DIR__ . '/ApiClient.php';

$api = new ApiClient();

$movies = ['batman', 'dune', 'inception', 'matrix'];
$query = $movies[array_rand($movies)];

$data = $api->request("https://api.tvmaze.com/search/shows?q=$query");
$show = $data[0]['show'] ?? ['error' => 'Запрос не выполнен'];

@file_put_contents(__DIR__ . '/api_cache.json', json_encode($show, JSON_UNESCAPED_UNICODE));

$show['updated_at'] = date('Y-m-d H:i:s');

header('Content-Type: application/json; charset=utf-8');
echo json_encode($show);
exit;
