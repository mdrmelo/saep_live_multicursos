# PATCH - Questões SAEP Herzberg / Engajamento / QVT

Este patch acrescenta 40 questões tipo SAEP ao sistema `saep_live_multicursos`, com gabarito e justificativa contextualizada no padrão:

> O aluno acertou porque...

## Arquivos incluídos

- `banco_itens/questoes_herzberg_engajamento_qvt.json`  
  Banco de questões em JSON para importação ou integração direta ao sistema.

- `database/patch_questoes_herzberg_engajamento_qvt.sql`  
  Script SQL para criar a tabela `banco_questoes_saep`, caso ainda não exista, e inserir as 40 questões.

- `importar_questoes_herzberg.php`  
  Importador PHP opcional para colocar na pasta `admin/` do sistema.

## Como aplicar pelo phpMyAdmin

1. Abra o banco `saep-live_multicursos`.
2. Vá em SQL.
3. Cole o conteúdo de `database/patch_questoes_herzberg_engajamento_qvt.sql`.
4. Execute.
5. Confira a tabela `banco_questoes_saep`.

## Como aplicar pelo PHP

1. Copie a pasta `banco_itens` para a raiz do sistema.
2. Copie `importar_questoes_herzberg.php` para a pasta `admin/`.
3. Acesse no navegador:
   `http://localhost/saep_live_multicursos/admin/importar_questoes_herzberg.php`

## Observação

Caso seu sistema já use outra tabela para questões, adapte os nomes das colunas do SQL ou use o JSON como fonte para importar pelo módulo existente.
