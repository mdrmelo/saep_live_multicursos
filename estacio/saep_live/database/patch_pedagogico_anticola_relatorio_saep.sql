USE saep_live_multicursos;

CREATE TABLE IF NOT EXISTS eventos_seguranca (
  id INT AUTO_INCREMENT PRIMARY KEY,
  tentativa_id INT NULL,
  usuario_id INT NOT NULL,
  tipo VARCHAR(60) NOT NULL,
  detalhe VARCHAR(255) NULL,
  ip VARCHAR(80) NULL,
  criado_em DATETIME NOT NULL,
  INDEX idx_eventos_tentativa (tentativa_id),
  INDEX idx_eventos_usuario (usuario_id),
  INDEX idx_eventos_tipo (tipo)
);

CREATE TABLE IF NOT EXISTS configuracoes_prova (
  id INT AUTO_INCREMENT PRIMARY KEY,
  curso_codigo VARCHAR(10) NOT NULL,
  turma VARCHAR(80) NULL,
  tempo_limite_minutos INT NOT NULL DEFAULT 60,
  total_questoes INT NOT NULL DEFAULT 30,
  bloquear_copiar TINYINT NOT NULL DEFAULT 1,
  bloquear_colar TINYINT NOT NULL DEFAULT 1,
  bloquear_contexto TINYINT NOT NULL DEFAULT 1,
  registrar_troca_aba TINYINT NOT NULL DEFAULT 1,
  limite_alertas INT NOT NULL DEFAULT 3,
  ativo TINYINT NOT NULL DEFAULT 1,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uniq_config_curso_turma (curso_codigo, turma)
);

INSERT IGNORE INTO configuracoes_prova(curso_codigo,turma,tempo_limite_minutos,total_questoes) VALUES
('ds',NULL,60,30),('iot',NULL,60,30);

CREATE OR REPLACE VIEW vw_desempenho_saep AS
SELECT
  t.id AS tentativa_id,
  t.usuario_id,
  u.nome AS aluno,
  u.matricula,
  u.turma,
  t.curso_codigo,
  c.nome AS curso,
  q.unidade_curricular,
  q.capacidade,
  q.subfuncao,
  q.conhecimento,
  COUNT(r.questao_id) AS respondidas,
  SUM(CASE WHEN r.correta=1 THEN 1 ELSE 0 END) AS acertos,
  ROUND(SUM(CASE WHEN r.correta=1 THEN 1 ELSE 0 END)/COUNT(r.questao_id)*100,1) AS aproveitamento
FROM respostas r
JOIN tentativas t ON t.id=r.tentativa_id
JOIN usuarios u ON u.id=t.usuario_id
JOIN cursos c ON c.codigo=t.curso_codigo
JOIN questoes q ON q.id=r.questao_id
WHERE t.status='finalizada'
GROUP BY t.id,t.usuario_id,u.nome,u.matricula,u.turma,t.curso_codigo,c.nome,q.unidade_curricular,q.capacidade,q.subfuncao,q.conhecimento;
