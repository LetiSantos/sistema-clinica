<div class="contentgrid">
    <section class="panel formpanel">
        <div class="panelhead">
            <div><h2><?= $editing ? 'Editar registro' : 'Novo cadastro' ?></h2><p>Preencha os campos abaixo. Itens com * são obrigatórios.</p></div>
            <span class="pill"><?= h($table) ?></span>
        </div>
        <form method="post" class="dataform">
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="_id" value="<?= h($editing[$pk] ?? '') ?>">
            <?php foreach ($cfg['fields'] as $field => $meta): ?>
                <?php renderField($pdo, $field, $meta, fieldValue($editing, $field)); ?>
            <?php endforeach; ?>
            <div class="formactions">
                <button class="btn primary" type="submit"><?= $editing ? 'Salvar alterações' : 'Cadastrar registro' ?></button>
                <?php if ($editing): ?><a class="btn secondary" href="index.php?t=<?= h($table) ?>">Cancelar</a><?php endif; ?>
            </div>
        </form>
    </section>

    <section class="panel listpanel">
        <div class="panelhead">
            <div><h2>Registros cadastrados</h2><p>Exibindo até 200 registros mais recentes.</p></div>
            <span class="count"><?= count($rows) ?></span>
        </div>
        <div class="tablewrap">
            <table>
                <thead><tr>
                    <th><?= h($pk) ?></th>
                    <?php foreach (array_slice(array_keys($cfg['fields']), 0, 3) as $field): ?>
                        <th><?= h($cfg['fields'][$field][0]) ?></th>
                    <?php endforeach; ?>
                    <th>Ações</th>
                </tr></thead>
                <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td class="key"><?= h(formatDisplayValue($pk, $row[$pk])) ?></td>
                        <?php foreach (array_slice(array_keys($cfg['fields']), 0, 3) as $field): ?>
                            <td><?= h(formatDisplayValue($field, $row[$field] ?? null)) ?></td>
                        <?php endforeach; ?>
                        <td class="actions">
                            <a class="edit" href="index.php?t=<?= h($table) ?>&edit=<?= urlencode((string)$row[$pk]) ?>">Editar</a>
                            <form method="post" onsubmit="return confirm('Excluir este registro? Esta ação pode ser impedida se houver registros vinculados.')" style="display:inline">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= h($row[$pk]) ?>">
                                <button class="delete" type="submit">Excluir</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$rows): ?><tr><td colspan="5" class="empty">Nenhum registro cadastrado ainda.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
