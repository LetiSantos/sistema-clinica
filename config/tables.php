<?php
// Configuração dos módulos, campos e relacionamentos exibidos no sistema.
$tables = [
 'pessoa' => ['title'=>'Pessoas','pk'=>'cpf','fields'=>[
  'cpf'=>['CPF','text',true], 'nome'=>['Nome','text',true], 'data_nascimento'=>['Nascimento','date'],
  'logradouro'=>['Logradouro','text'], 'numero'=>['Número','text'], 'complemento'=>['Complemento','text'],
  'bairro'=>['Bairro','text'], 'cidade'=>['Cidade','text'], 'cep'=>['CEP','text'],
  'email'=>['E-mail','email'], 'telefone'=>['Telefone','text']]],
 'paciente' => ['title'=>'Pacientes','pk'=>'cpf','fields'=>[
  'cpf'=>['Pessoa (CPF)','fk:pessoa:cpf:nome',true], 'num_prontuario'=>['Nº prontuário','text',true], 'data_cadastro'=>['Data do cadastro','date',true]]],
 'funcionario' => ['title'=>'Funcionários','pk'=>'cpf','fields'=>[
  'cpf'=>['Pessoa (CPF)','fk:pessoa:cpf:cpf',true], 'salario'=>['Salário','number',true], 'data_admissao'=>['Data de admissão','date',true]]],
 'recepcionista' => ['title'=>'Recepcionistas','pk'=>'cpf','fields'=>[
  'cpf'=>['Funcionário (CPF)','fk:funcionario:cpf:cpf',true], 'matricula'=>['Matrícula','text',true]]],
 'enfermeiro' => ['title'=>'Enfermeiros','pk'=>'cpf','fields'=>[
  'cpf'=>['Funcionário (CPF)','fk:funcionario:cpf:cpf',true], 'coren'=>['COREN','text',true]]],
 'medico' => ['title'=>'Médicos','pk'=>'cpf','fields'=>[
  'cpf'=>['Funcionário (CPF)','fk:funcionario:cpf:cpf',true], 'crm'=>['CRM','text',true]]],
 'especialidade' => ['title'=>'Especialidades','pk'=>'id_especialidade','fields'=>[
  'nome_especialidade'=>['Nome da especialidade','text',true], 'descricao'=>['Descrição','textarea']]],
 'consulta' => ['title'=>'Consultas','pk'=>'id_consulta','fields'=>[
  'paciente_cpf'=>['Paciente','fk:paciente:cpf:cpf',true], 'medico_cpf'=>['Médico','fk:medico:cpf:cpf',true],
  'recepcionista_cpf'=>['Recepcionista','fk:recepcionista:cpf:cpf'], 'consulta_anterior_id'=>['Consulta anterior','fk:consulta:id_consulta:id_consulta'],
  'data_consulta'=>['Data','date',true], 'hora_consulta'=>['Horário','time',true],
  'motivo_consulta'=>['Motivo','text'], 'diagnostico'=>['Diagnóstico','textarea'],
  'status_consulta'=>['Status','select:Agendada|Realizada|Cancelada'], 'valor_consulta'=>['Valor','number',true]]],
 'exame' => ['title'=>'Exames','pk'=>'id_exame','fields'=>[
  'consulta_id'=>['Consulta','fk:consulta:id_consulta:id_consulta',true], 'medico_cpf'=>['Médico responsável','fk:medico:cpf:cpf'],
  'tipo_exame'=>['Tipo de exame','text',true], 'data_realizacao'=>['Data de realização','date'],
  'resultado'=>['Resultado','textarea'], 'valor_exame'=>['Valor','number',true],
  'status'=>['Status','select:Solicitado|Agendado|Realizado|Cancelado']]],
 'procedimento' => ['title'=>'Procedimentos','pk'=>'id_procedimento','fields'=>[
  'tipo_procedimento'=>['Tipo de procedimento','text',true], 'descricao'=>['Descrição','textarea'],
  'enfermeiro_cpf'=>['Enfermeiro executor','fk:enfermeiro:cpf:cpf']]],
 'cobranca' => ['title'=>'Cobranças','pk'=>'id_cobranca','fields'=>[
  'paciente_cpf'=>['Paciente','fk:paciente:cpf:cpf',true], 'consulta_id'=>['Consulta','fk:consulta:id_consulta:id_consulta'],
  'exame_id'=>['Exame','fk:exame:id_exame:id_exame'], 'procedimento_id'=>['Procedimento','fk:procedimento:id_procedimento:id_procedimento'],
  'data_emissao'=>['Data de emissão','date',true], 'data_vencimento'=>['Vencimento','date'],
  'valor_total'=>['Valor total','number',true], 'status_cobranca'=>['Status','select:Pendente|Paga|Vencida|Cancelada']]],
 'pagamento' => ['title'=>'Pagamentos','pk'=>'id_pagamento','fields'=>[
  'cobranca_id'=>['Cobrança','fk:cobranca:id_cobranca:id_cobranca',true], 'paciente_cpf'=>['Paciente','fk:paciente:cpf:cpf',true],
  'recepcionista_cpf'=>['Registrado por','fk:recepcionista:cpf:cpf'], 'data_pagamento'=>['Data do pagamento','date',true],
  'valor_pago'=>['Valor pago','number',true], 'forma_pagamento'=>['Forma de pagamento','select:Dinheiro|Pix|Cartão de crédito|Cartão de débito|Transferência',true],
  'status_pagamento'=>['Status','select:Confirmado|Pendente|Estornado',true]]]
];
