# PATCH - SAEP Live Multicursos com seleção de curso no login

## Objetivo
Este patch organiza o sistema para que o curso seja escolhido no momento do login e para que as perguntas fiquem separadas por curso.

Cursos configurados inicialmente:
- Desenvolvimento de Sistemas (`DS`)
- Automação Industrial (`AUTOMACAO`)
- Administração (`ADMINISTRACAO`)
- Informática (`INFORMATICA`)

## Como aplicar

1. Faça backup da pasta atual do sistema e do banco `saep_live_multicursos`.
2. Copie as pastas deste patch para dentro da pasta principal do sistema `saep_live`.
3. Substitua os arquivos quando solicitado:
   - `public/index.php`
   - `api/login.php`
4. Execute no phpMyAdmin o arquivo:
   - `database/001_patch_multicursos_login_questoes.sql`
5. Nas páginas que listam questões, resultados, turmas ou relatórios, garanta o filtro pelo curso atual:

```php
require_once __DIR__ . '/../config/helpers_multicursos.php';
saep_exigir_login();
$curso_codigo = saep_curso_atual();
```

Exemplo de filtro de questões:

```php
$sql = "SELECT * FROM banco_questoes_saep WHERE ativo = 1 AND curso_codigo = ? ORDER BY RAND() LIMIT 40";
$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $curso_codigo);
$stmt->execute();
$questoes = $stmt->get_result();
```

Exemplo de filtro de usuários/alunos:

```php
$sql = "SELECT * FROM users WHERE curso_codigo = ? AND perfil = 'aluno' ORDER BY nome";
$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $curso_codigo);
```

Exemplo de filtro de turmas:

```php
$sql = "SELECT * FROM turmas WHERE curso_codigo = ? ORDER BY turma";
$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $curso_codigo);
```

## Como cadastrar alunos de Administração
Na tabela `users`, cada aluno precisa estar com:

```sql
curso_codigo = 'ADMINISTRACAO'
perfil = 'aluno'
```

Exemplo:

```sql
INSERT INTO users (curso_codigo, nome, matricula, senha, perfil, turma)
VALUES ('ADMINISTRACAO', 'Nome do Aluno', '202600000000', '123456', 'aluno', 'ADM-2026');
```

## Como cadastrar questões de outros cursos
Use a tabela `banco_questoes_saep` e altere somente o campo `curso_codigo`:

- `ADMINISTRACAO` para Administração
- `DS` para Desenvolvimento de Sistemas
- `AUTOMACAO` para Automação Industrial
- `INFORMATICA` para Informática

Assim, cada aluno verá somente as questões do curso selecionado no login.

## Observação importante
O arquivo `public/prova_multicursos_exemplo.php` é um modelo. Ele mostra como filtrar as perguntas por curso. Se o seu sistema já usa `public/prova.php`, aplique a mesma lógica de filtro nele.
