<?php

$dbPath = __DIR__ . '/app.sqlite';
$schemaPath = dirname(__DIR__) . '/sql/schema.sql';

$pdo = new PDO('sqlite:' . $dbPath);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec(file_get_contents($schemaPath));

echo "Base SQLite créée : {$dbPath}\n";
