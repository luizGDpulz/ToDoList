<?php
// database/migrate.php
// Executa migrations para criar tabela 'tasks' se não existir


// database/migrate.php - Somente MySQL
$config = [
    'host' => 'localhost',
    'dbname' => 'todo_list',
    'user' => 'root',
    'pass' => ''
];
$dsn = "mysql:host={$config['host']};dbname={$config['dbname']};charset=utf8";
$pdo = new PDO($dsn, $config['user'], $config['pass']);
$schema = file_get_contents(__DIR__ . '/schema.mysql.sql');
$pdo->exec($schema);
echo "Migration concluída para MySQL!\n";
