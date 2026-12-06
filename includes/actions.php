<?php
// Trata inclusão, edição e exclusão antes de montar a página.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    try {
        if ($action === 'save') {
            $id = $_POST['_id'] ?? '';
            $data = [];

            foreach ($cfg['fields'] as $field => $meta) {
                $value = $_POST[$field] ?? null;
                if ($value === '') {
                    $value = null;
                }
                if ($value !== null && (isCpfField($field) || $field === 'cep' || $field === 'telefone')) {
                    $value = onlyDigits((string)$value);
                    if ($value === '') {
                        $value = null;
                    }
                }
                $data[$field] = $value;
            }

            // CPF é texto: preserva zeros à esquerda e exige exatamente 11 algarismos.
            if ($table === 'pessoa') {
                $cpf = (string)($data['cpf'] ?? '');
                if (!preg_match('/^[0-9]{11}$/', $cpf)) {
                    throw new InvalidArgumentException('O CPF deve conter exatamente 11 números.');
                }
                if ($data['cep'] !== null && !preg_match('/^[0-9]{8}$/', (string)$data['cep'])) {
                    throw new InvalidArgumentException('O CEP deve conter exatamente 8 números.');
                }
                if ($data['telefone'] !== null && !preg_match('/^[0-9]{10,11}$/', (string)$data['telefone'])) {
                    throw new InvalidArgumentException('O telefone deve conter 10 ou 11 números (com DDD).');
                }
            }

            if ($id !== '') {
                $sets = implode(',', array_map(fn($field) => "`$field` = ?", array_keys($data)));
                $values = array_values($data);
                $values[] = $id;
                $statement = $pdo->prepare("UPDATE `$table` SET $sets WHERE `$pk` = ?");
                $statement->execute($values);
                flash('Registro atualizado com sucesso.');
            } else {
                $columns = array_keys($data);
                $marks = array_fill(0, count($columns), '?');
                $sql = "INSERT INTO `$table` (`" . implode('`,`', $columns) . "`) VALUES (" . implode(',', $marks) . ")";
                $statement = $pdo->prepare($sql);
                $statement->execute(array_values($data));
                flash('Registro cadastrado com sucesso.');
            }
        } elseif ($action === 'delete') {
            $statement = $pdo->prepare("DELETE FROM `$table` WHERE `$pk` = ?");
            $statement->execute([$_POST['id'] ?? '']);
            flash('Registro excluído.');
        }
    } catch (InvalidArgumentException $e) {
        flash($e->getMessage(), 'err');
    } catch (PDOException $e) {
        flash('Não foi possível concluir. Verifique campos obrigatórios, duplicidades e vínculos com outros registros.', 'err');
    }

    header('Location: index.php?t=' . urlencode($table));
    exit;
}
