ALTER TABLE usuarios
ADD COLUMN curso_codigo VARCHAR(30) NULL AFTER perfil;
DESCRIBE usuarios;

UPDATE usuarios
SET curso_codigo = 'DS'
WHERE perfil = 'professor';
ALTER TABLE usuarios
ADD COLUMN login VARCHAR(80) NULL AFTER nome;

INSERT INTO usuarios
(nome, login, senha, perfil, status)
VALUES
('Professor Administração', 'professor', MD5('123456'), 'professor', 'ativo');
SHOW COLUMNS FROM usuarios;

INSERT INTO usuarios
(nome, login, senha_hash, perfil, status)
VALUES
(
'Professor Administração',
'professor',
MD5('123456'),
'professor',
'ativo'
);