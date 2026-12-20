<?php
session_start();

// Universal include path
$phpBase = dirname(__DIR__) . '/';
include $phpBase . 'db.php';
include $phpBase . 'functions.php';

if (!isset($_GET['id'])) {
    http_response_code(400);
    echo "Missing song ID";
    exit;
}

$id = intval($_GET['id']);

// Check $mysqli exists
if (!isset($mysqli)) {
    http_response_code(500);
    echo "Database connection not found!";
    exit;
}

[$visSql, $visTypes, $visParams] = song_visibility_condition();
$stmt = $mysqli->prepare("SELECT content FROM songs WHERE id = ? AND $visSql");
$stmt->bind_param("i" . $visTypes, $id, ...$visParams);
$stmt->execute();
$result = $stmt->get_result();
$song = $result->fetch_assoc();

if (!$song) {
    http_response_code(404);
    echo "Song not found";
    exit;
}

echo htmlspecialchars($song['content']);
