<?php
require_once __DIR__ . '/../auth/guard.php';
require_once __DIR__ . '/../services/resource_repo.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/catalog.php');
    exit;
}

$action = $_POST['action'] ?? '';
try {
    if ($action === 'create') {
        $data = [
            'name' => trim($_POST['name']),
            'number' => trim($_POST['number']),
            'category' => trim($_POST['category']),
            'building' => $_POST['building'],
            'floor' => $_POST['floor'],
            'room' => $_POST['room'],
            'condition' => $_POST['condition'] ?? 'sprawny',
            'status' => $_POST['status'] ?? 'dostepny',
        ];
        if ($data['name'] === '' || $data['number'] === '' || $data['category'] === '' || (int) $data['building'] < 1 || (int) $data['room'] < 1) {
            header('Location: ../pages/catalog.php?error=validation');
            exit;
        }
        createResource($pdo, $data);
        header('Location: ../pages/catalog.php?success=created');
        exit;
    } elseif ($action === 'update') {
        $data = [
            'name' => trim($_POST['name']),
            'number' => trim($_POST['number']),
            'category' => trim($_POST['category']),
            'building' => $_POST['building'],
            'floor' => $_POST['floor'],
            'room' => $_POST['room'],
            'condition' => $_POST['condition'] ?? 'sprawny',
            'status' => $_POST['status'] ?? 'dostepny',
        ];
        if ($data['name'] === '' || $data['number'] === '' || $data['category'] === '' || (int) $data['building'] < 1 || (int) $data['room'] < 1) {
            header('Location: ../pages/catalog.php?error=validation');
            exit;
        }
        updateResource($pdo, $_POST['id'], $data);
        header('Location: ../pages/catalog.php?success=updated');
        exit;
    } elseif ($action === 'delete') {
        deleteResource($pdo, $_POST['id']);
        header('Location: ../pages/catalog.php?success=deleted');
        exit;
    }
} catch (PDOException $exception) {
    header('Location: ../pages/catalog.php?error=1');
    exit;
}

header('Location: ../pages/catalog.php');
exit;
