-- ============================================================
-- PATCH CORRIGIDO: Curso de Administração
-- Sistema: saep_live_multicursos
-- Banco: saep_live_multicursos
-- ============================================================

CREATE DATABASE IF NOT EXISTS saep_live_multicursos
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE saep_live_multicursos;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ============================================================
-- TABELA: cursos
-- ============================================================

CREATE TABLE IF NOT EXISTS cursos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    curso_codigo VARCHAR(20) NOT NULL UNIQUE,
    nome_curso VARCHAR(160) NOT NULL,
    carga_horaria INT DEFAULT NULL,
    status ENUM('ativo','inativo') DEFAULT 'ativo',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    atualizado_em DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- TABELA: disciplinas
-- ============================================================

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

-- ============================================================
-- TABELA: turmas
-- ============================================================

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

-- ============================================================
-- TABELA: users
-- ============================================================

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

-- ============================================================
-- TABELA: competencias
-- ============================================================

CREATE TABLE IF NOT EXISTS competencias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    curso_codigo VARCHAR(20) NOT NULL,
    codigo_competencia VARCHAR(30) NOT NULL,
    descricao TEXT NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uk_competencia_curso (curso_codigo, codigo_competencia)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- TABELA: unidades_curriculares
-- ============================================================

CREATE TABLE IF NOT EXISTS unidades_curriculares (
    id INT AUTO_INCREMENT PRIMARY KEY,
    curso_codigo VARCHAR(20) NOT NULL,
    codigo_uc VARCHAR(30) NOT NULL,
    nome_uc VARCHAR(180) NOT NULL,
    carga_horaria INT DEFAULT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uk_uc_curso (curso_codigo, codigo_uc)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- TABELA: questoes_saep
-- ============================================================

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

-- ============================================================
-- CURSO
-- ============================================================

INSERT INTO cursos (curso_codigo, nome_curso, carga_horaria, status)
VALUES ('ADM', 'Administração', 1200, 'ativo')
ON DUPLICATE KEY UPDATE
    nome_curso = VALUES(nome_curso),
    carga_horaria = VALUES(carga_horaria),
    status = VALUES(status);

-- ============================================================
-- DISCIPLINAS
-- ============================================================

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

-- ============================================================
-- UNIDADES CURRICULARES
-- ============================================================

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

-- ============================================================
-- TURMA
-- ============================================================

INSERT INTO turmas (
    curso_codigo,
    turma,
    nome_turma,
    ano_letivo,
    turno,
    unidade,
    professor_responsavel,
    status
)
VALUES (
    'ADM',
    'ADM-2026',
    'Turma Administração 2026',
    '2026',
    'Noite',
    'Estácio',
    'Marcelo Rocha',
    'ativa'
)
ON DUPLICATE KEY UPDATE
    nome_turma = VALUES(nome_turma),
    ano_letivo = VALUES(ano_letivo),
    turno = VALUES(turno),
    unidade = VALUES(unidade),
    professor_responsavel = VALUES(professor_responsavel),
    status = VALUES(status);

-- ============================================================
-- ALUNOS
-- ============================================================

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

-- ============================================================
-- COMPETÊNCIAS
-- ============================================================

INSERT INTO competencias (curso_codigo, codigo_competencia, descricao)
VALUES
('ADM','ADM-F1','Aplicar fundamentos de gestão organizacional em situações administrativas.'),
('ADM','ADM-F2','Desenvolver liderança e gestão de equipes em ambientes corporativos.'),
('ADM','ADM-F3','Aplicar estratégias de motivação, engajamento e clima organizacional.'),
('ADM','ADM-F4','Analisar comportamento organizacional, cultura, poder e autoridade.'),
('ADM','ADM-F5','Aplicar ferramentas administrativas, indicadores e análise de dados para tomada de decisão.')
ON DUPLICATE KEY UPDATE
    descricao = VALUES(descricao);

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================
-- VALIDAÇÃO
-- ============================================================

SELECT 'Curso Administração' AS item, COUNT(*) AS total
FROM cursos
WHERE curso_codigo = 'ADM';

SELECT 'Alunos ADM-2026' AS item, COUNT(*) AS total
FROM users
WHERE curso_codigo = 'ADM'
AND turma = 'ADM-2026'
AND perfil = 'aluno';

SELECT 'Competências Administração' AS item, COUNT(*) AS total
FROM competencias
WHERE curso_codigo = 'ADM';
