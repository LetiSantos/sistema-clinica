CREATE DATABASE IF NOT EXISTS clinica_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE clinica_db;

CREATE TABLE pessoa (
  cpf CHAR(11) PRIMARY KEY,
  nome VARCHAR(120) NOT NULL,
  data_nascimento DATE,
  logradouro VARCHAR(120),
  numero VARCHAR(15),
  complemento VARCHAR(80),
  bairro VARCHAR(80),
  cidade VARCHAR(80),
  cep CHAR(8),
  email VARCHAR(120) UNIQUE,
  telefone VARCHAR(20)
) ENGINE=InnoDB;

CREATE TABLE paciente (
  cpf CHAR(11) PRIMARY KEY,
  num_prontuario VARCHAR(30) NOT NULL UNIQUE,
  data_cadastro DATE NOT NULL,
  CONSTRAINT fk_paciente_pessoa FOREIGN KEY (cpf) REFERENCES pessoa(cpf)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE funcionario (
  cpf CHAR(11) PRIMARY KEY,
  salario DECIMAL(10,2) NOT NULL DEFAULT 0,
  data_admissao DATE NOT NULL,
  CONSTRAINT fk_funcionario_pessoa FOREIGN KEY (cpf) REFERENCES pessoa(cpf)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE recepcionista (
  cpf CHAR(11) PRIMARY KEY,
  matricula VARCHAR(30) NOT NULL UNIQUE,
  CONSTRAINT fk_recepcionista_funcionario FOREIGN KEY (cpf) REFERENCES funcionario(cpf)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE enfermeiro (
  cpf CHAR(11) PRIMARY KEY,
  coren VARCHAR(30) NOT NULL UNIQUE,
  CONSTRAINT fk_enfermeiro_funcionario FOREIGN KEY (cpf) REFERENCES funcionario(cpf)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE medico (
  cpf CHAR(11) PRIMARY KEY,
  crm VARCHAR(30) NOT NULL UNIQUE,
  CONSTRAINT fk_medico_funcionario FOREIGN KEY (cpf) REFERENCES funcionario(cpf)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE especialidade (
  id_especialidade INT AUTO_INCREMENT PRIMARY KEY,
  nome_especialidade VARCHAR(100) NOT NULL,
  descricao VARCHAR(255)
) ENGINE=InnoDB;

CREATE TABLE medico_especialidade (
  medico_cpf CHAR(11) NOT NULL,
  especialidade_id INT NOT NULL,
  PRIMARY KEY (medico_cpf, especialidade_id),
  FOREIGN KEY (medico_cpf) REFERENCES medico(cpf)
    ON UPDATE CASCADE ON DELETE CASCADE,
  FOREIGN KEY (especialidade_id) REFERENCES especialidade(id_especialidade)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE consulta (
  id_consulta INT AUTO_INCREMENT PRIMARY KEY,
  paciente_cpf CHAR(11) NOT NULL,
  medico_cpf CHAR(11) NOT NULL,
  recepcionista_cpf CHAR(11),
  consulta_anterior_id INT NULL,
  data_consulta DATE NOT NULL,
  hora_consulta TIME NOT NULL,
  motivo_consulta VARCHAR(255),
  diagnostico TEXT,
  status_consulta VARCHAR(30) NOT NULL DEFAULT 'Agendada',
  valor_consulta DECIMAL(10,2) NOT NULL DEFAULT 0,
  FOREIGN KEY (paciente_cpf) REFERENCES paciente(cpf)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  FOREIGN KEY (medico_cpf) REFERENCES medico(cpf)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  FOREIGN KEY (recepcionista_cpf) REFERENCES recepcionista(cpf)
    ON UPDATE CASCADE ON DELETE SET NULL,
  FOREIGN KEY (consulta_anterior_id) REFERENCES consulta(id_consulta)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE exame (
  id_exame INT AUTO_INCREMENT PRIMARY KEY,
  consulta_id INT NOT NULL,
  medico_cpf CHAR(11),
  tipo_exame VARCHAR(100) NOT NULL,
  data_realizacao DATE,
  resultado TEXT,
  valor_exame DECIMAL(10,2) NOT NULL DEFAULT 0,
  status VARCHAR(30) NOT NULL DEFAULT 'Solicitado',
  FOREIGN KEY (consulta_id) REFERENCES consulta(id_consulta)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  FOREIGN KEY (medico_cpf) REFERENCES medico(cpf)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE procedimento (
  id_procedimento INT AUTO_INCREMENT PRIMARY KEY,
  tipo_procedimento VARCHAR(120) NOT NULL,
  descricao TEXT,
  enfermeiro_cpf CHAR(11),
  FOREIGN KEY (enfermeiro_cpf) REFERENCES enfermeiro(cpf)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE exame_procedimento (
  exame_id INT NOT NULL,
  procedimento_id INT NOT NULL,
  PRIMARY KEY (exame_id, procedimento_id),
  FOREIGN KEY (exame_id) REFERENCES exame(id_exame)
    ON UPDATE CASCADE ON DELETE CASCADE,
  FOREIGN KEY (procedimento_id) REFERENCES procedimento(id_procedimento)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE cobranca (
  id_cobranca INT AUTO_INCREMENT PRIMARY KEY,
  paciente_cpf CHAR(11) NOT NULL,
  consulta_id INT NULL,
  exame_id INT NULL,
  procedimento_id INT NULL,
  data_emissao DATE NOT NULL,
  data_vencimento DATE,
  valor_total DECIMAL(10,2) NOT NULL,
  status_cobranca VARCHAR(30) NOT NULL DEFAULT 'Pendente',
  FOREIGN KEY (paciente_cpf) REFERENCES paciente(cpf)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  FOREIGN KEY (consulta_id) REFERENCES consulta(id_consulta)
    ON UPDATE CASCADE ON DELETE SET NULL,
  FOREIGN KEY (exame_id) REFERENCES exame(id_exame)
    ON UPDATE CASCADE ON DELETE SET NULL,
  FOREIGN KEY (procedimento_id) REFERENCES procedimento(id_procedimento)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE pagamento (
  id_pagamento INT AUTO_INCREMENT PRIMARY KEY,
  cobranca_id INT NOT NULL UNIQUE,
  paciente_cpf CHAR(11) NOT NULL,
  recepcionista_cpf CHAR(11),
  data_pagamento DATE NOT NULL,
  valor_pago DECIMAL(10,2) NOT NULL,
  forma_pagamento VARCHAR(30) NOT NULL,
  status_pagamento VARCHAR(30) NOT NULL DEFAULT 'Confirmado',
  FOREIGN KEY (cobranca_id) REFERENCES cobranca(id_cobranca)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  FOREIGN KEY (paciente_cpf) REFERENCES paciente(cpf)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  FOREIGN KEY (recepcionista_cpf) REFERENCES recepcionista(cpf)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

-- Observação: as tabelas de especialização usam o mesmo CPF da tabela-pai.
-- As regras de especialização (total/parcial e compartilhada/disjunta) devem
-- ser complementadas com validações na aplicação ou triggers, conforme a
-- interpretação final das restrições do MER.

-- ============================================================================
-- Dados iniciais para popular o banco de dados
-- ============================================================================

INSERT INTO pessoa (cpf, nome, data_nascimento, logradouro, numero, complemento, bairro, cidade, cep, email, telefone) VALUES
  ('11122233344', 'Ana Paula Silva', '1990-05-14', 'Rua das Flores', '120', 'Apto 201', 'Centro', 'São Luís', '65010000', 'ana.silva@email.com', '98991112233'),
  ('22233344455', 'Bruno Henrique Costa', '1985-11-22', 'Av. dos Holandeses', '450', NULL, 'Calhau', 'São Luís', '65071380', 'bruno.costa@email.com', '98992223344'),
  ('33344455566', 'Dra. Carla Mendes', '1978-03-08', 'Rua do Sol', '88', 'Sala 3', 'Centro', 'São Luís', '65010120', 'carla.mendes@clinica.com', '98993334455'),
  ('44455566677', 'Dr. Diego Almeida', '1982-09-19', 'Av. Colares Moreira', '310', NULL, 'Renascença', 'São Luís', '65075441', 'diego.almeida@clinica.com', '98994445566'),
  ('55566677788', 'Eduarda Ferreira', '1993-07-30', 'Rua Grande', '55', NULL, 'Centro', 'São Luís', '65020250', 'eduarda.ferreira@clinica.com', '98995556677'),
  ('66677788899', 'Felipe Rocha', '1995-01-12', 'Av. Litorânea', '900', 'Casa 4', 'Ponta d\'Areia', 'São Luís', '65077355', 'felipe.rocha@clinica.com', '98996667788');

INSERT INTO paciente (cpf, num_prontuario, data_cadastro) VALUES
  ('11122233344', 'PRONT-0001', '2026-01-10'),
  ('22233344455', 'PRONT-0002', '2026-02-05');

INSERT INTO funcionario (cpf, salario, data_admissao) VALUES
  ('33344455566', 14500.00, '2023-03-01'),
  ('44455566677', 13200.00, '2023-08-15'),
  ('55566677788', 5800.00, '2024-02-10'),
  ('66677788899', 3200.00, '2024-06-01');

INSERT INTO medico (cpf, crm) VALUES
  ('33344455566', 'CRM-MA-10234'),
  ('44455566677', 'CRM-MA-11890');

INSERT INTO enfermeiro (cpf, coren) VALUES
  ('55566677788', 'COREN-MA-456789');

INSERT INTO recepcionista (cpf, matricula) VALUES
  ('66677788899', 'REC-2024-01');

INSERT INTO especialidade (id_especialidade, nome_especialidade, descricao) VALUES
  (1, 'Cardiologia', 'Diagnóstico e tratamento de doenças do coração e sistema circulatório.'),
  (2, 'Clínica Geral', 'Atendimento médico primário, avaliação clínica e encaminhamentos.'),
  (3, 'Pediatria', 'Acompanhamento e tratamento da saúde infantil e adolescente.');

INSERT INTO medico_especialidade (medico_cpf, especialidade_id) VALUES
  ('33344455566', 1),
  ('33344455566', 2),
  ('44455566677', 2),
  ('44455566677', 3);

INSERT INTO consulta (id_consulta, paciente_cpf, medico_cpf, recepcionista_cpf, consulta_anterior_id, data_consulta, hora_consulta, motivo_consulta, diagnostico, status_consulta, valor_consulta) VALUES
  (1, '11122233344', '33344455566', '66677788899', NULL, '2026-03-01', '09:00:00', 'Dor torácica leve e cansaço', 'Hipertensão leve; solicitado eletrocardiograma e hemograma.', 'Realizada', 250.00),
  (2, '11122233344', '33344455566', '66677788899', 1, '2026-03-15', '10:30:00', 'Retorno com resultados de exames', 'Exames dentro da normalidade; manter acompanhamento.', 'Realizada', 180.00),
  (3, '22233344455', '44455566677', '66677788899', NULL, '2026-04-10', '14:00:00', 'Consulta de rotina (check-up)', NULL, 'Agendada', 200.00);

INSERT INTO exame (id_exame, consulta_id, medico_cpf, tipo_exame, data_realizacao, resultado, valor_exame, status) VALUES
  (1, 1, '33344455566', 'Eletrocardiograma', '2026-03-03', 'Ritmo sinusal normal, sem alterações isquêmicas.', 120.00, 'Realizado'),
  (2, 1, '33344455566', 'Hemograma Completo', '2026-03-03', 'Valores hematológicos dentro da faixa de referência.', 85.00, 'Realizado');

INSERT INTO procedimento (id_procedimento, tipo_procedimento, descricao, enfermeiro_cpf) VALUES
  (1, 'Aferição de Pressão e ECG', 'Preparo do paciente, posicionamento de eletrodos e registro do ECG.', '55566677788'),
  (2, 'Coleta de Sangue Venoso', 'Punção venosa periférica para coleta de amostra laboratorial.', '55566677788');

INSERT INTO exame_procedimento (exame_id, procedimento_id) VALUES
  (1, 1),
  (2, 2);

INSERT INTO cobranca (id_cobranca, paciente_cpf, consulta_id, exame_id, procedimento_id, data_emissao, data_vencimento, valor_total, status_cobranca) VALUES
  (1, '11122233344', 1, NULL, NULL, '2026-03-01', '2026-03-05', 250.00, 'Paga'),
  (2, '11122233344', NULL, 1, 1, '2026-03-03', '2026-03-10', 120.00, 'Paga'),
  (3, '22233344455', 3, NULL, NULL, '2026-04-10', '2026-04-15', 200.00, 'Pendente');

INSERT INTO pagamento (id_pagamento, cobranca_id, paciente_cpf, recepcionista_cpf, data_pagamento, valor_pago, forma_pagamento, status_pagamento) VALUES
  (1, 1, '11122233344', '66677788899', '2026-03-01', 250.00, 'Pix', 'Confirmado'),
  (2, 2, '11122233344', '66677788899', '2026-03-03', 120.00, 'Cartão de débito', 'Confirmado');
