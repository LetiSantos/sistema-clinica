<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Clínica | Gestão</title>
    <link rel="stylesheet" href="assets/style.css">
    <script src="assets/masks.js" defer></script>
</head>
<body>
<div class="app">
    <aside class="sidebar">
        <div class="brand"><div class="brandmark">+</div><div><strong>Clínica</strong><small>PAINEL DE GESTÃO</small></div></div>
        <div class="navlabel">MENU PRINCIPAL</div>
        <a class="navitem <?= !isset($_GET['t']) ? 'active' : '' ?>" href="index.php"><span>▦</span> Visão geral</a>
        <div class="navlabel">CADASTROS</div>
        <?php foreach ($tables as $name => $meta): ?>
            <a class="navitem <?= $table === $name ? 'active' : '' ?>" href="index.php?t=<?= h($name) ?>">
                <span><?= ['pessoa'=>'◉','paciente'=>'♡','funcionario'=>'♙','recepcionista'=>'▤','enfermeiro'=>'✚','medico'=>'⚕','especialidade'=>'✧','consulta'=>'▣','exame'=>'⌕','procedimento'=>'⚙','cobranca'=>'▧','pagamento'=>'＄'][$name] ?></span>
                <?= h($meta['title']) ?>
            </a>
        <?php endforeach; ?>
        <div class="sidebarfoot">Sistema acadêmico demonstrativo<br>MySQL · PHP · PDO</div>
    </aside>

    <main class="main">
        <header class="topbar">
            <div><span class="eyebrow">GESTÃO DE CLÍNICA</span><h1><?= isset($_GET['t']) ? h($cfg['title']) : 'Visão geral' ?></h1></div>
            <div class="userchip"><span class="avatar">G</span><span><b>Gestor</b><small>Administrador</small></span></div>
        </header>

        <?php if ($notice): ?>
            <div class="notice <?= h($notice['type']) ?>"><?= h($notice['msg']) ?></div>
        <?php endif; ?>

        <?php if (!isset($_GET['t'])): ?>
            <?php require __DIR__ . '/dashboard.php'; ?>
        <?php else: ?>
            <?php require __DIR__ . '/table_page.php'; ?>
        <?php endif; ?>

        <footer>Clínica · Sistema de gerenciamento acadêmico <span>Conectado ao banco <?= h($db) ?></span></footer>
    </main>
</div>
</body>
</html>
