# Correção do erro Undefined variable $conn

## Erro corrigido

```txt
Warning: Undefined variable $conn in api/login.php on line 16
Fatal error: Call to a member function prepare() on null
```

## Causa

O arquivo `api/login.php` usa a variável `$conn`, mas ela não estava sendo criada pelo arquivo de conexão com o banco.

## Como aplicar

1. Copie `config/db.php` para:

```txt
C:\xampp\htdocs\estacio\saep_live\config\db.php
```

2. Copie `api/login.php` para:

```txt
C:\xampp\htdocs\estacio\saep_live\api\login.php
```

3. Abra `config/db.php` e confirme o nome do banco:

```php
$DB_NAME = 'saep_live';
```

Se seu banco tiver outro nome, altere esse valor.

4. Confirme se a tabela `users` possui os campos:

```sql
id, nome, matricula, senha, perfil, curso_codigo
```

ou, se usar senha criptografada:

```sql
id, nome, matricula, senha_hash, perfil, curso_codigo
```

## Observação

O login agora filtra usuário por `matricula` e `curso_codigo`, permitindo separar professores e alunos por curso.
