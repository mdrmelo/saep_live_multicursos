USE saep_live_multicursos;

ALTER TABLE usuarios
  ADD COLUMN matricula VARCHAR(30) UNIQUE NULL AFTER email,
  ADD COLUMN turma VARCHAR(80) NULL AFTER matricula;

CREATE TABLE IF NOT EXISTS importacoes_alunos(
  id INT AUTO_INCREMENT PRIMARY KEY,
  professor_id INT,
  arquivo VARCHAR(180),
  curso_codigo VARCHAR(10),
  turma VARCHAR(80),
  total_linhas INT,
  total_importados INT,
  total_atualizados INT,
  total_erros INT,
  criado_em DATETIME
);

UPDATE usuarios SET matricula='00000000', turma='Turma Demo' WHERE email='aluno@senai.local';

CREATE INDEX idx_usuarios_curso_turma ON usuarios(curso_codigo,turma);
CREATE INDEX idx_tentativas_status_nota ON tentativas(status,nota);
