<?php
require __DIR__ . '/../config.php';
header('Content-Type: application/json');
echo json_encode(db()->query('SELECT model, type FROM vehicles ORDER BY model')->fetchAll());
