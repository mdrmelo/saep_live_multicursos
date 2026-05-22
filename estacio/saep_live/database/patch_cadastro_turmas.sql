-- PATCH - CADASTRO DE TURMAS
CREATE TABLE IF NOT EXISTS turmas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  curso_codigo VARCHAR(20) NOT NULL,
  turma VARCHAR(80) NOT NULL,
  nome_turma VARCHAR(160) DEFAULT NULL,
  ano_letivo VARCHAR(20) DEFAULT NULL,
  turno VARCHAR(40) DEFAULT NULL,
  unidade VARCHAR(120) DEFAULT NULL,
  professor_responsavel VARCHAR(160) DEFAULT NULL,
  status ENUM('ativa','inativa','concluida') DEFAULT 'ativa',
  observacoes TEXT,
  criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
  atualizado_em DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_turma_curso (curso_codigo, turma),
  KEY idx_turmas_curso (curso_codigo),
  KEY idx_turmas_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO turmas
(curso_codigo, turma, nome_turma, ano_letivo, turno, unidade, professor_responsavel, status, observacoes)
VALUES
('AUTOMACAO','AUT-2026','Automação Industrial - 2026','2026','Manhã','SENAI','Professor responsável','ativa','Turma padrão de Automação Industrial'),
('IOT','IOT-2026','Internet das Coisas - 2026','2026','Manhã','SENAI','Professor responsável','ativa','Turma padrão de IoT'),
('DS','DS-2026','Desenvolvimento de Sistemas - 2026','2026','Manhã','SENAI','Professor responsável','ativa','Turma padrão de Desenvolvimento de Sistemas')
ON DUPLICATE KEY UPDATE 
  nome_turma=VALUES(nome_turma), 
  ano_letivo=VALUES(ano_letivo), 
  turno=VALUES(turno), 
  unidade=VALUES(unidade), 
  status=VALUES(status);

INSERT IGNORE INTO turmas (curso_codigo, turma, nome_turma, ano_letivo, status)
SELECT DISTINCT 
  curso_codigo, 
  turma, 
  CONCAT(curso_codigo, ' - ', turma), 
  YEAR(CURDATE()), 
  'ativa'
FROM usuarios
WHERE perfil = 'aluno'
  AND curso_codigo IS NOT NULL
  AND turma IS NOT NULL
  AND turma <> '';
