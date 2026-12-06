<?php
declare(strict_types=1);
session_start();

// 1. Carrega configurações e funções.
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/tables.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/field_renderer.php';

// 2. Descobre qual módulo será exibido.
$table = $_GET['t'] ?? 'pessoa';
if (!isset($tables[$table])) {
    $table = 'pessoa';
}
$cfg = $tables[$table];
$pk = $cfg['pk'];
$editing = null;

// 3. Busca registro para edição, se o usuário clicou em Editar.
if (isset($_GET['edit'])) {
    $statement = $pdo->prepare("SELECT * FROM `$table` WHERE `$pk` = ?");
    $statement->execute([$_GET['edit']]);
    $editing = $statement->fetch() ?: null;
}

// 4. Processa salvar/excluir.
require_once __DIR__ . '/includes/actions.php';

// 5. Busca registros e contadores para a interface.
$rows = $pdo->query("SELECT * FROM `$table` ORDER BY `$pk` DESC LIMIT 200")->fetchAll();
$counts = [];
foreach ($tables as $name => $meta) {
    try {
        $counts[$name] = (int)$pdo->query("SELECT COUNT(*) FROM `$name`")->fetchColumn();
    } catch (Throwable $e) {
        $counts[$name] = 0;
    }
}
$notice = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

// 6. Exibe a interface.
require __DIR__ . '/views/layout.php';
