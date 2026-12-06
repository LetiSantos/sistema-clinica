<?php
// Gera o controle HTML adequado ao tipo de campo configurado em tables.php.
function renderField(PDO $pdo, string $name, array $meta, $value): void {
    [$label, $type] = $meta;
    $required = in_array(true, array_slice($meta, 2), true);

    echo '<label class="field"><span>' . h($label) .
         ($required ? ' <b>*</b>' : '') . '</span>';

    if (str_starts_with($type, 'fk:')) {
        [, $ref, $refpk, $display] = explode(':', $type);

        if ($refpk === 'cpf') {
            if ($ref === 'pessoa') {
                $options = $pdo->query(
                    "SELECT cpf AS k, nome AS nome FROM pessoa ORDER BY nome LIMIT 500"
                )->fetchAll();
            } else {
                $options = $pdo->query(
                    "SELECT t.`$refpk` AS k, p.nome AS nome
                     FROM `$ref` t
                     JOIN pessoa p ON p.cpf = t.`$refpk`
                     ORDER BY p.nome LIMIT 500"
                )->fetchAll();
            }

            $selectedLabel = '';
            foreach ($options as $option) {
                if ((string)$value === (string)$option['k']) {
                    $selectedLabel = formatCpf((string)$option['k']) . ' - ' . (string)$option['nome'];
                    break;
                }
            }

            echo '<div class="combo" data-combo>';
            echo '<input type="hidden" name="' . h($name) . '" value="' . h($value) . '">';
            echo '<input type="text" class="combo-input" value="' . h($selectedLabel) . '" placeholder="Pesquisar por nome ou CPF..." autocomplete="off"' . ($required ? ' required' : '') . '>';
            echo '<div class="combo-list" hidden>';
            if (!$required) {
                echo '<button type="button" class="combo-item combo-clear" data-value="">Nenhum selecionado</button>';
            }
            foreach ($options as $option) {
                $labelText = formatCpf((string)$option['k']) . ' - ' . (string)$option['nome'];
                $isSelected = ((string)$value === (string)$option['k']) ? ' is-selected' : '';
                echo '<button type="button" class="combo-item' . $isSelected . '" data-value="' . h($option['k']) . '">' .
                     h($labelText) . '</button>';
            }
            echo '</div></div>';
        } else {
            $options = $pdo->query(
                "SELECT `$refpk` AS k, `$display` AS v FROM `$ref` ORDER BY `$display` LIMIT 500"
            )->fetchAll();

            echo '<select name="' . h($name) . '" ' . ($required ? 'required' : '') . '>';
            echo '<option value="">Selecione...</option>';
            foreach ($options as $option) {
                $selected = ((string)$value === (string)$option['k']) ? 'selected' : '';
                $labelText = ($display === $refpk)
                    ? (string)$option['v']
                    : (string)$option['v'] . ' (' . (string)$option['k'] . ')';
                echo '<option value="' . h($option['k']) . '" ' . $selected . '>' .
                     h($labelText) . '</option>';
            }
            echo '</select>';
        }
    } elseif (str_starts_with($type, 'select:')) {
        $options = explode('|', substr($type, 7));
        echo '<select name="' . h($name) . '" ' . ($required ? 'required' : '') . '>';
        echo '<option value="">Selecione...</option>';
        foreach ($options as $option) {
            $selected = ($value === $option) ? 'selected' : '';
            echo '<option value="' . h($option) . '" ' . $selected . '>' . h($option) . '</option>';
        }
        echo '</select>';
    } elseif ($type === 'textarea') {
        echo '<textarea name="' . h($name) . '" rows="3">' . h($value) . '</textarea>';
    } else {
        $extraAttributes = '';
        $displayValue = (string)($value ?? '');

        if ($type === 'text' && $name === 'cpf') {
            $extraAttributes = ' data-mask="cpf" maxlength="14" minlength="14" pattern="\d{3}\.\d{3}\.\d{3}-\d{2}" inputmode="numeric" placeholder="000.000.000-00"';
            if ($displayValue !== '') {
                $displayValue = formatCpf($displayValue);
            }
        } elseif ($type === 'text' && $name === 'cep') {
            $extraAttributes = ' data-mask="cep" maxlength="9" pattern="\d{5}-\d{3}" inputmode="numeric" placeholder="00000-000"';
            if ($displayValue !== '') {
                $displayValue = formatCep($displayValue);
            }
        } elseif ($type === 'text' && $name === 'telefone') {
            $extraAttributes = ' data-mask="telefone" maxlength="15" pattern="\(\d{2}\)\s\d{4,5}-\d{4}" inputmode="numeric" placeholder="(00) 00000-0000"';
            if ($displayValue !== '') {
                $displayValue = formatTelefone($displayValue);
            }
        }

        $step = ($type === 'number') ? '0.01' : 'any';
        echo '<input name="' . h($name) . '" type="' . h($type) . '" value="' . h($displayValue) . '"' .
             ($required ? ' required' : '') . ' step="' . $step . '"' . $extraAttributes . '>';
    }
    echo '</label>';
}
