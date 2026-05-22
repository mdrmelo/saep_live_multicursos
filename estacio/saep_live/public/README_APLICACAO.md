# Patch Administração - saep_live_multicursos

Este pacote adiciona o curso de Administração ao sistema saep_live_multicursos.

## Arquivos incluídos

- `administracao_saep_live_multicursos.patch`
- `001_integracao_administracao.sql`
- `turma_administracao_adm_2026.csv`
- `config_cursos_patch.php`
- `importar_turma_administracao.php`
- `dashboard_administracao_snippet.php`

## Como aplicar

### Opção 1 — Aplicar patch no projeto

Copie o arquivo `.patch` para a raiz do projeto e execute:

```bash
git apply administracao_saep_live_multicursos.patch
```

Os arquivos serão criados em:

```text
patches/administracao/
```

### Opção 2 — Executar diretamente o SQL

No MySQL/phpMyAdmin:

```sql
SOURCE 001_integracao_administracao.sql;
```

Ou no terminal:

```bash
mysql -u root -p saep_live_multicursos < 001_integracao_administracao.sql
```

## Observação

O patch foi montado de forma segura usando `CREATE TABLE IF NOT EXISTS` e `ON DUPLICATE KEY UPDATE`, para evitar duplicação de curso, turma, alunos e competências.