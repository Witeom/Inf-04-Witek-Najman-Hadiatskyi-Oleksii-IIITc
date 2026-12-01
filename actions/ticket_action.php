<?php
require_once __DIR__ . '/../auth/guard.php';
require_once __DIR__ . '/../services/ticket_repo.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/tickets.php');
    exit;
}

$action = $_POST['action'] ?? '';
if ($action === 'create') {
    $resourceId = (int) ($_POST['resource_id'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    if (!$resourceId || $description === '') {
        header('Location: ../pages/tickets.php?error=validation');
        exit;
    }
    $created = createTicket(
        $pdo,
        $resourceId,
        (int) $_SESSION['user']['ID'],
        trim($_POST['type'] ?? 'nie_wiem'),
        $description
    );
} elseif ($action === 'close' && isAdmin()) {
    closeTicket($pdo, (int) $_POST['ticket_id']);
}

header('Location: ../pages/tickets.php');
exit;
