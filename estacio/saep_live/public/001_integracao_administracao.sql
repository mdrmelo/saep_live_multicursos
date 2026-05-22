-- PATCH: Integração do curso de Administração ao banco saep_live_multicursos
-- Banco alvo: saep_live_multicursos
-- Curso: Administração
-- Disciplina base: TEC0765 - Gestão de Pessoas, Liderança e Motivação

CREATE DATABASE IF NOT EXISTS saep_live_multicursos
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE saep_live_multicursos;

-- =========================================================
-- 1. TABELAS DE APOIO
-- =========================================================

CREATE TABLE IF NOT EXISTS cursos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    curso_codigo VARCHAR(20) NOT NULL UNIQUE,
    nome_curso VARCHAR(160) NOT NULL,
    carga_horaria INT DEFAULT NULL,
    status ENUM('ativo','inativo') DEFAULT 'ativo',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    atualizado_em DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS disciplinas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    curso_codigo VARCHAR(20) NOT NULL,
    codigo_disciplina VARCHAR(30) NOT NULL,
    nome_disciplina VARCHAR(180) NOT NULL,
    carga_horaria INT DEFAULT NULL,
    status ENUM('ativa','inativa') DEFAULT 'ativa',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    atualizado_em DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uk_disciplina_curso_codigo (curso_codigo, codigo_disciplina)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS turmas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    curso_codigo VARCHAR(20) NOT NULL,
    turma VARCHAR(80) NOT NULL,
    nome_turma VARCHAR(160),
    ano_letivo VARCHAR(20),
    turno VARCHAR(40),
    unidade VARCHAR(120),
    professor_responsavel VARCHAR(160),
    status ENUM('ativa','inativa','concluida') DEFAULT 'ativa',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    atualizado_em DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uk_turma_curso (curso_codigo, turma)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    matricula VARCHAR(30) UNIQUE,
    nome VARCHAR(180) NOT NULL,
    email VARCHAR(180) DEFAULT NULL,
    senha VARCHAR(255) DEFAULT NULL,
    curso_codigo VARCHAR(20) DEFAULT NULL,
    turma VARCHAR(80) DEFAULT NULL,
    perfil ENUM('admin','professor','aluno','coordenador') DEFAULT 'aluno',
    status ENUM('ativo','inativo') DEFAULT 'ativo',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    atualizado_em DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS competencias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    curso_codigo VARCHAR(20) NOT NULL,
    codigo_competencia VARCHAR(30) NOT NULL,
    descricao TEXT NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uk_competencia_curso (curso_codigo, codigo_competencia)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS unidades_curriculares (
    id INT AUTO_INCREMENT PRIMARY KEY,
    curso_codigo VARCHAR(20) NOT NULL,
    codigo_uc VARCHAR(30) NOT NULL,
    nome_uc VARCHAR(180) NOT NULL,
    carga_horaria INT DEFAULT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uk_uc_curso (curso_codigo, codigo_uc)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS questoes_saep (
    id INT AUTO_INCREMENT PRIMARY KEY,
    curso_codigo VARCHAR(20) NOT NULL,
    disciplina_codigo VARCHAR(30) NOT NULL,
    competencia_codigo VARCHAR(30) DEFAULT NULL,
    unidade VARCHAR(120) DEFAULT NULL,
    tema VARCHAR(160) DEFAULT NULL,
    dificuldade ENUM('Fácil','Média','Difícil') DEFAULT 'Média',
    taxonomia_bloom VARCHAR(60) DEFAULT NULL,
    contexto LONGTEXT NOT NULL,
    enunciado LONGTEXT NOT NULL,
    alternativa_a TEXT NOT NULL,
    alternativa_b TEXT NOT NULL,
    alternativa_c TEXT NOT NULL,
    alternativa_d TEXT NOT NULL,
    alternativa_e TEXT NOT NULL,
    gabarito CHAR(1) NOT NULL,
    justificativa_a LONGTEXT,
    justificativa_b LONGTEXT,
    justificativa_c LONGTEXT,
    justificativa_d LONGTEXT,
    justificativa_e LONGTEXT,
    status ENUM('ativa','inativa') DEFAULT 'ativa',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    atualizado_em DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =========================================================
-- 2. CADASTRO DO CURSO
-- =========================================================

INSERT INTO cursos (curso_codigo, nome_curso, carga_horaria, status)
VALUES ('ADM', 'Administração', 1200, 'ativo')
ON DUPLICATE KEY UPDATE
    nome_curso = VALUES(nome_curso),
    carga_horaria = VALUES(carga_horaria),
    status = VALUES(status);

-- =========================================================
-- 3. DISCIPLINAS / UNIDADES CURRICULARES
-- =========================================================

INSERT INTO disciplinas (curso_codigo, codigo_disciplina, nome_disciplina, carga_horaria, status)
VALUES
('ADM','TEC0765','Gestão de Pessoas, Liderança e Motivação',80,'ativa'),
('ADM','TEC0799','Gerenciamento de Projetos',80,'ativa'),
('ADM','ADM001','Comportamento Organizacional',60,'ativa'),
('ADM','ADM002','Gestão Estratégica',60,'ativa'),
('ADM','ADM003','Excel Aplicado à Administração',40,'ativa')
ON DUPLICATE KEY UPDATE
    nome_disciplina = VALUES(nome_disciplina),
    carga_horaria = VALUES(carga_horaria),
    status = VALUES(status);

INSERT INTO unidades_curriculares (curso_codigo, codigo_uc, nome_uc, carga_horaria)
VALUES
('ADM','TEC0765','Gestão de Pessoas, Liderança e Motivação',80),
('ADM','TEC0799','Gerenciamento de Projetos',80),
('ADM','ADM001','Comportamento Organizacional',60),
('ADM','ADM002','Gestão Estratégica',60),
('ADM','ADM003','Excel Aplicado à Administração',40)
ON DUPLICATE KEY UPDATE
    nome_uc = VALUES(nome_uc),
    carga_horaria = VALUES(carga_horaria);

-- =========================================================
-- 4. TURMA
-- =========================================================

INSERT INTO turmas (
    curso_codigo, turma, nome_turma, ano_letivo, turno, unidade,
    professor_responsavel, status
)
VALUES (
    'ADM', 'ADM-2026', 'Turma Administração 2026', '2026', 'Noite',
    'Estácio', 'Marcelo Rocha', 'ativa'
)
ON DUPLICATE KEY UPDATE
    nome_turma = VALUES(nome_turma),
    ano_letivo = VALUES(ano_letivo),
    turno = VALUES(turno),
    unidade = VALUES(unidade),
    professor_responsavel = VALUES(professor_responsavel),
    status = VALUES(status);

-- =========================================================
-- 5. ALUNOS
-- =========================================================

INSERT INTO users (matricula, nome, curso_codigo, turma, perfil, status)
VALUES
('202508838389','Adriele Silva de Araujo','ADM','ADM-2026','aluno','ativo'),
('202508838354','ANA MIKAELE ARAUJO FERNANDES','ADM','ADM-2026','aluno','ativo'),
('202603721175','Evelyn Fialho De Moraes','ADM','ADM-2026','aluno','ativo'),
('202604073282','Fernando Garcia Rosa','ADM','ADM-2026','aluno','ativo'),
('202509094332','Heloar Do Nascimento Da Cruz','ADM','ADM-2026','aluno','ativo'),
('202509268381','Henrique SALAZAR MERELES DA SILVA','ADM','ADM-2026','aluno','ativo'),
('202509306038','Igor dos Santos Rodrigues','ADM','ADM-2026','aluno','ativo'),
('202603411079','João Guilherme de Lima Mileski','ADM','ADM-2026','aluno','ativo'),
('202603305473','Jonathan Ferreira Lopes','ADM','ADM-2026','aluno','ativo'),
('202603452859','Julia Lira Lorentz Sousa','ADM','ADM-2026','aluno','ativo'),
('202508863243','Juliana Souza Pinheiro','ADM','ADM-2026','aluno','ativo'),
('202603271201','MARIA EVILENE PORTELA DE AZEVEDO','ADM','ADM-2026','aluno','ativo'),
('202603271005','MATHEUS ALVES DA COSTA','ADM','ADM-2026','aluno','ativo'),
('202603261671','MAXIEL ALABHAMA VIDAL CAMOGLIANO','ADM','ADM-2026','aluno','ativo'),
('202604098749','Paulo Henrique dos Santos Mota','ADM','ADM-2026','aluno','ativo'),
('202508838291','PEDRO LUIZ MONTEIRO BASTOS RONQUI','ADM','ADM-2026','aluno','ativo'),
('202603271218','REBECA GIOVANNA APOLINARIO DE ALBUQUERQUE','ADM','ADM-2026','aluno','ativo'),
('202603261662','Ricardo Manuel Salazar Gallardo','ADM','ADM-2026','aluno','ativo'),
('202603270831','RUAN Lucas Lourenço de Oliveira','ADM','ADM-2026','aluno','ativo'),
('202508870533','Vinicius Rocha Oliveira Da Silva','ADM','ADM-2026','aluno','ativo'),
('202508838338','WILIAN PINTO ALEXANDRE','ADM','ADM-2026','aluno','ativo')
ON DUPLICATE KEY UPDATE
    nome = VALUES(nome),
    curso_codigo = VALUES(curso_codigo),
    turma = VALUES(turma),
    perfil = VALUES(perfil),
    status = VALUES(status);

-- =========================================================
-- 6. COMPETÊNCIAS SAEP - ADMINISTRAÇÃO
-- =========================================================

INSERT INTO competencias (curso_codigo, codigo_competencia, descricao)
VALUES
('ADM','ADM-F1','Aplicar fundamentos de gestão organizacional em situações administrativas.'),
('ADM','ADM-F2','Desenvolver liderança e gestão de equipes em ambientes corporativos.'),
('ADM','ADM-F3','Aplicar estratégias de motivação, engajamento e clima organizacional.'),
('ADM','ADM-F4','Analisar comportamento organizacional, cultura, poder e autoridade.'),
('ADM','ADM-F5','Aplicar ferramentas administrativas, indicadores e análise de dados para tomada de decisão.')
ON DUPLICATE KEY UPDATE
    descricao = VALUES(descricao);

-- =========================================================
-- 7. QUESTÕES MODELO SAEP - AMOSTRA INICIAL
-- Observação: use o arquivo saep_live_multicursos_100_questoes_administracao.sql
-- para carregar as 100 questões completas.
-- =========================================================

INSERT INTO questoes_saep (
    curso_codigo, disciplina_codigo, competencia_codigo, unidade, tema,
    dificuldade, taxonomia_bloom, contexto, enunciado,
    alternativa_a, alternativa_b, alternativa_c, alternativa_d, alternativa_e,
    gabarito,
    justificativa_a, justificativa_b, justificativa_c, justificativa_d, justificativa_e
)
VALUES
(
'ADM','TEC0765','ADM-F2','Unidade 1','Líder x Chefe',
'Média','Analisar',
'Uma empresa de serviços administrativos percebeu queda no desempenho da equipe. O supervisor cobra metas diariamente, não escuta sugestões e usa apenas sua autoridade formal para obter obediência.',
'Com base no estudo de caso, qual conceito melhor representa a atuação do supervisor?',
'Liderança democrática, pois ele estimula participação.',
'Liderança transformacional, pois ele inspira mudanças positivas.',
'Chefia tradicional, pois atua pela hierarquia e cobrança.',
'Liderança servidora, pois prioriza o desenvolvimento da equipe.',
'Liderança liberal, pois dá autonomia total aos colaboradores.',
'C',
'O aluno não acertou porque a situação não apresenta participação da equipe.',
'O aluno não acertou porque não há inspiração, transformação positiva ou valorização humana.',
'O aluno acertou porque o caso apresenta foco em hierarquia, cobrança e ausência de escuta, características de chefia tradicional.',
'O aluno não acertou porque o supervisor não demonstra serviço, apoio ou desenvolvimento da equipe.',
'O aluno não acertou porque não há liberdade nem autonomia no caso.'
),
(
'ADM','TEC0765','ADM-F3','Unidade 3','Clima Organizacional',
'Média','Analisar',
'Em uma organização, aumentaram as faltas, os conflitos internos e os pedidos de desligamento. Os colaboradores relatam falta de reconhecimento e baixa comunicação com a liderança.',
'Qual fator organizacional está mais diretamente associado aos sintomas apresentados?',
'Estrutura física da empresa.',
'Clima organizacional negativo.',
'Aumento do capital social.',
'Expansão do mercado consumidor.',
'Automação de processos administrativos.',
'B',
'O aluno não acertou porque a estrutura física não explica, sozinha, conflitos, faltas e desligamentos.',
'O aluno acertou porque absenteísmo, conflitos, desmotivação e rotatividade são sinais de clima organizacional negativo.',
'O aluno não acertou porque capital social não é o fator descrito no caso.',
'O aluno não acertou porque o caso trata de ambiente interno, não de mercado.',
'O aluno não acertou porque a automação não é indicada como causa do problema.'
),
(
'ADM','TEC0765','ADM-F4','Unidade 1','Poder e Autoridade',
'Fácil','Compreender',
'Em uma empresa, o gerente possui cargo formal, mas os funcionários procuram um analista experiente para orientar decisões técnicas, mesmo ele não tendo cargo de chefia.',
'Essa situação demonstra principalmente:',
'Autoridade formal baseada no cargo.',
'Poder informal baseado em conhecimento.',
'Controle financeiro da diretoria.',
'Planejamento estratégico anual.',
'Subordinação legal trabalhista.',
'B',
'O aluno não acertou porque autoridade formal está ligada ao cargo do gerente, não ao analista sem chefia.',
'O aluno acertou porque o analista influencia colegas por conhecimento e experiência, caracterizando poder informal.',
'O aluno não acertou porque o caso não trata de controle financeiro.',
'O aluno não acertou porque o caso não descreve planejamento estratégico.',
'O aluno não acertou porque a questão não aborda vínculo jurídico de trabalho.'
);

-- =========================================================
-- 8. CONSULTAS DE VALIDAÇÃO
-- =========================================================

SELECT 'CURSO ADM' AS validacao, COUNT(*) AS total
FROM cursos
WHERE curso_codigo = 'ADM';

SELECT 'ALUNOS ADM-2026' AS validacao, COUNT(*) AS total
FROM users
WHERE curso_codigo = 'ADM' AND turma = 'ADM-2026' AND perfil = 'aluno';

SELECT 'COMPETENCIAS ADM' AS validacao, COUNT(*) AS total
FROM competencias
WHERE curso_codigo = 'ADM';

SELECT 'QUESTOES ADM' AS validacao, COUNT(*) AS total
FROM questoes_saep
WHERE curso_codigo = 'ADM';