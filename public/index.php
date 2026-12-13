<?php

require_once __DIR__ . '/../app/core/database.php';

$db = new Database;

$pdo = $db->getConnection();

var_dump($pdo);