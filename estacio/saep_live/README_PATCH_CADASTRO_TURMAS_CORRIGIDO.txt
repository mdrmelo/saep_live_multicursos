PATCH CORRIGIDO - CADASTRO DE TURMAS SEM BOOTSTRAP

Correção feita:
- Removido require_once dirname(__DIR__) . '/app/bootstrap.php'
- Agora usa:
  require_once '../app/config.php';
  require_once '../app/functions.php'; se existir
  session_start();

Instalação:
1. Execute no phpMyAdmin:
   database/patch_cadastro_turmas.sql

2. Copie:
   public/turmas.php

3. Substitua em:
   C:\xampp\htdocs\versões\saep_live_v3\public\turmas.php

4. No menu do professor, em public/header.php, adicione:
   <a href="turmas.php">Turmas</a>

Compatível com:
- usuarios.id
- usuarios.nome
- usuarios.matricula
- usuarios.turma
- usuarios.perfil
- usuarios.curso_codigo

Observação:
Este patch espera que app/config.php crie a conexão PDO na variável $pdo.
