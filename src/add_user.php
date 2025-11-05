<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/includes/database.php';

    $name = $_POST['name'];
    $email = $_POST['email'];

    try {
        $stmt = $pdo->prepare("INSERT INTO users (name, email) VALUES (:name, :email)");
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        header('Location: index.php?status=success');

    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            header('Location: index.php?status=duplicate');
        } else {
            header('Location: index.php?status=error');
        }
    }
    exit();
}