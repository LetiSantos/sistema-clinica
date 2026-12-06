<section class="welcome">
    <div>
        <span class="eyebrow light">BEM-VINDO AO SISTEMA</span>
        <h2>Organização e cuidado<br>em um só lugar.</h2>
        <p>Gerencie os cadastros e acompanhe as informações da clínica.</p>
    </div>
    <div class="welcomeicon">✚</div>
</section>
<div class="sectionhead"><div><h2>Resumo dos cadastros</h2><p>Quantidade de registros por módulo</p></div></div>
<div class="stats">
    <?php foreach ($tables as $name => $meta): ?>
        <a class="stat" href="index.php?t=<?= h($name) ?>">
            <div class="staticon">✧</div><span><?= h($meta['title']) ?></span>
            <strong><?= number_format($counts[$name], 0, ',', '.') ?></strong><small> registros cadastrados →</small>
        </a>
    <?php endforeach; ?>
</div>
<div class="tip">
    <b>Fluxo sugerido para começar</b>
    <p>Cadastre primeiro as Pessoas. Depois, vincule cada pessoa como Paciente ou Funcionário. Para criar consultas, cadastre também os Médicos e, se necessário, os Recepcionistas.</p>
</div>
