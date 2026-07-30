<?php
$pdo = new PDO('mysql:host=127.0.0.1;dbname=IT_Support_chatbot','root','', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$rows = $pdo->query('SELECT id, email, role, created_at FROM users ORDER BY id DESC LIMIT 10')->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($rows, JSON_PRETTY_PRINT)."\n";
