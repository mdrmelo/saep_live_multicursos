CREATE TABLE IF NOT EXISTS cursos (
  codigo VARCHAR(20) PRIMARY KEY,
  nome VARCHAR(160) NOT NULL,
  eixo VARCHAR(160) DEFAULT NULL,
  carga_horaria INT DEFAULT 1200
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO cursos (codigo,nome,eixo,carga_horaria) VALUES
('DS','Desenvolvimento de Sistemas','Tecnologia da Informação',1200),
('IOT','Internet das Coisas','Tecnologia da Informação / Automação',1200),
('AUTOMACAO','Automação Industrial','Controle e Processos Industriais',1200)
ON DUPLICATE KEY UPDATE nome=VALUES(nome), eixo=VALUES(eixo), carga_horaria=VALUES(carga_horaria);

CREATE TABLE IF NOT EXISTS questoes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  curso_codigo VARCHAR(20) NOT NULL,
  modulo VARCHAR(160) DEFAULT NULL,
  competencia VARCHAR(220) DEFAULT NULL,
  habilidade VARCHAR(220) DEFAULT NULL,
  dificuldade ENUM('facil','medio','dificil') DEFAULT 'medio',
  enunciado TEXT NOT NULL,
  alternativa_a TEXT NOT NULL,
  alternativa_b TEXT NOT NULL,
  alternativa_c TEXT NOT NULL,
  alternativa_d TEXT NOT NULL,
  alternativa_e TEXT NOT NULL,
  correta CHAR(1) NOT NULL,
  justificativa_correta TEXT,
  justificativa_incorreta TEXT,
  criado_por INT NULL,
  ativo TINYINT(1) DEFAULT 1,
  criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
  KEY idx_questoes_curso (curso_codigo),
  KEY idx_questoes_modulo (modulo),
  KEY idx_questoes_competencia (competencia),
  KEY idx_questoes_dificuldade (dificuldade)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS provas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(180) NOT NULL,
  curso_codigo VARCHAR(20) NOT NULL,
  turma VARCHAR(80) DEFAULT NULL,
  modo ENUM('ia','manual','adaptativa') DEFAULT 'ia',
  dificuldade VARCHAR(30) DEFAULT 'medio',
  quantidade INT DEFAULT 30,
  tempo_minutos INT DEFAULT 60,
  status ENUM('rascunho','ativa','encerrada') DEFAULT 'ativa',
  criado_por INT NULL,
  criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
  KEY idx_provas_curso_turma (curso_codigo,turma)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS prova_questoes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  prova_id INT NOT NULL,
  questao_id INT NOT NULL,
  ordem INT NOT NULL,
  KEY idx_pq_prova (prova_id),
  KEY idx_pq_questao (questao_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS tentativas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  prova_id INT NOT NULL,
  usuario_id INT NOT NULL,
  curso_codigo VARCHAR(20) NOT NULL,
  turma VARCHAR(80) DEFAULT NULL,
  inicio DATETIME DEFAULT CURRENT_TIMESTAMP,
  fim DATETIME NULL,
  nota DECIMAL(5,2) DEFAULT 0,
  acertos INT DEFAULT 0,
  total INT DEFAULT 0,
  status ENUM('em_andamento','finalizada','cancelada') DEFAULT 'em_andamento',
  ip VARCHAR(80) DEFAULT NULL,
  user_agent TEXT,
  eventos_anticola INT DEFAULT 0,
  KEY idx_tentativas_usuario (usuario_id),
  KEY idx_tentativas_prova (prova_id),
  KEY idx_tentativas_curso_turma (curso_codigo,turma)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS respostas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  tentativa_id INT NOT NULL,
  questao_id INT NOT NULL,
  resposta CHAR(1) DEFAULT NULL,
  correta CHAR(1) NOT NULL,
  acertou TINYINT(1) DEFAULT 0,
  respondido_em DATETIME DEFAULT CURRENT_TIMESTAMP,
  KEY idx_respostas_tentativa (tentativa_id),
  KEY idx_respostas_questao (questao_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS eventos_anticola (
  id INT AUTO_INCREMENT PRIMARY KEY,
  tentativa_id INT NULL,
  usuario_id INT NULL,
  evento VARCHAR(100) NOT NULL,
  detalhes TEXT,
  criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
  KEY idx_eventos_tentativa (tentativa_id),
  KEY idx_eventos_usuario (usuario_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS presencas_iot (
  id INT AUTO_INCREMENT PRIMARY KEY,
  matricula VARCHAR(30) DEFAULT NULL,
  dispositivo VARCHAR(80) DEFAULT NULL,
  curso_codigo VARCHAR(20) DEFAULT NULL,
  turma VARCHAR(80) DEFAULT NULL,
  temperatura DECIMAL(8,2) DEFAULT NULL,
  umidade DECIMAL(8,2) DEFAULT NULL,
  presenca TINYINT(1) DEFAULT 1,
  criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
  KEY idx_presencas_matricula (matricula),
  KEY idx_presencas_curso_turma (curso_codigo,turma)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS matriz_saep (
  id INT AUTO_INCREMENT PRIMARY KEY,
  curso_codigo VARCHAR(20) NOT NULL,
  modulo VARCHAR(160) NOT NULL,
  competencia VARCHAR(220) NOT NULL,
  habilidade VARCHAR(220) NOT NULL,
  descricao TEXT,
  KEY idx_matriz_curso (curso_codigo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO matriz_saep (curso_codigo,modulo,competencia,habilidade,descricao) VALUES
('AUTOMACAO','Instrumentação e Controle','Desenvolver soluções para medição de variáveis','Medição de variáveis físicas industriais','Selecionar instrumentos, calibrar, validar sinais e documentar resultados.'),
('AUTOMACAO','Sistemas Lógicos Programáveis','Desenvolver soluções para controle de variáveis','CLP e intertravamento','Programar, testar e validar lógicas de controle e segurança.'),
('AUTOMACAO','Acionamentos','Desenvolver soluções para acionamento de dispositivos','Acionamento de motores','Selecionar acionamento, proteção e comandos conforme carga e segurança.'),
('AUTOMACAO','Projetos de Controle','Integrar sistemas e tecnologias de controle','Comissionamento e supervisório','Integrar sensores, CLP, atuadores, IHM e supervisório.'),
('IOT','Sistemas Embarcados','Desenvolver soluções embarcadas','ESP32 e microcontroladores','Programar dispositivos e validar entradas e saídas.'),
('IOT','Redes IoT','Integrar dispositivos IoT','MQTT, HTTP e redes','Selecionar protocolos e validar comunicação.'),
('DS','Banco de Dados','Manipular banco de dados','SQL e integridade','Modelar, consultar e manter dados íntegros.'),
('DS','Testes e Qualidade','Garantir qualidade de software','Testes unitários e integração','Validar software conforme requisitos.');

INSERT INTO questoes
(curso_codigo,modulo,competencia,habilidade,dificuldade,enunciado,alternativa_a,alternativa_b,alternativa_c,alternativa_d,alternativa_e,correta,justificativa_correta,justificativa_incorreta)
VALUES
('AUTOMACAO','Instrumentação e Controle','Desenvolver soluções para medição de variáveis','Medição de variáveis físicas industriais','medio',
'Durante o comissionamento de uma malha de temperatura, o transmissor indica valor instável no supervisório. O técnico precisa decidir a primeira ação antes de substituir o instrumento. Qual procedimento é mais adequado?',
'Verificar instalação, alimentação, sinal, faixa de medição e calibração do instrumento.',
'Trocar imediatamente o CLP sem analisar os sinais de campo.',
'Remover o alarme para evitar parada da produção.',
'Aumentar o setpoint sem registrar a alteração.',
'Ignorar a oscilação se o processo continuar funcionando.',
'A',
'O aluno acertou porque avaliou o diagnóstico técnico antes da substituição do componente.',
'O aluno não acertou porque escolheu uma ação sem diagnóstico, sem segurança ou sem documentação.'),

('AUTOMACAO','Sistemas Lógicos Programáveis','Desenvolver soluções para controle de variáveis','CLP e intertravamento','medio',
'Uma esteira automatizada volta a partir mesmo com a proteção aberta. A equipe identificou que o sensor de segurança chega ao CLP, mas a lógica não bloqueia a saída do motor. Qual decisão técnica corrige a causa?',
'Revisar a lógica de intertravamento no CLP e validar o bloqueio da saída em condição insegura.',
'Aumentar a velocidade da esteira para reduzir tempo de exposição.',
'Desligar o sensor de segurança para evitar falhas de leitura.',
'Trocar o motor por outro de maior potência.',
'Apagar o histórico de alarmes do supervisório.',
'A',
'O aluno acertou porque relacionou a falha à lógica de segurança e ao intertravamento.',
'O aluno não acertou porque a alternativa não elimina a condição insegura.'),

('AUTOMACAO','Acionamentos','Desenvolver soluções para acionamento de dispositivos','Acionamento de motores','medio',
'Após a troca de um motor, o disjuntor desarma durante a partida. A equipe precisa analisar o acionamento antes de liberar a máquina. Qual ação é mais adequada?',
'Conferir corrente nominal, tipo de partida, proteção, carga mecânica e parametrização do acionamento.',
'Substituir o disjuntor por outro de maior corrente sem cálculo.',
'Remover a proteção para permitir a partida.',
'Alterar a tensão de alimentação sem verificar a placa do motor.',
'Liberar a máquina e aguardar nova falha.',
'A',
'O aluno acertou porque considerou critérios elétricos, mecânicos e de proteção.',
'O aluno não acertou porque a ação proposta compromete segurança ou não diagnostica a causa.'),

('AUTOMACAO','Projetos de Controle','Integrar sistemas e tecnologias de controle','Comissionamento e supervisório','dificil',
'Em um projeto de automação, a IHM mostra nível do tanque diferente do valor medido no campo. O CLP recebe sinal 4–20 mA e o supervisório usa escala em porcentagem. Qual decisão técnica é mais adequada?',
'Comparar escala do transmissor, conversão analógica no CLP e tag configurada na IHM/supervisório.',
'Alterar apenas a cor do gráfico para destacar o valor.',
'Substituir a bomba porque o nível exibido está incorreto.',
'Desativar o histórico para reduzir processamento.',
'Considerar o valor da IHM correto sem validar o campo.',
'A',
'O aluno acertou porque analisou toda a cadeia de medição e comunicação.',
'O aluno não acertou porque ignorou a rastreabilidade do sinal e a validação técnica.');
