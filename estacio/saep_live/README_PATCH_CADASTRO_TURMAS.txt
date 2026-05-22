PATCH - CADASTRO DE TURMAS

Arquivos:
- database/patch_cadastro_turmas.sql
- public/turmas.php
- docs/menu_header_patch.txt

Instalação:
1. Execute no phpMyAdmin: database/patch_cadastro_turmas.sql
2. Copie public/turmas.php para a pasta public do sistema.
3. No arquivo public/header.php, adicione no menu do professor:
   <a href="turmas.php">Turmas</a>

Compatível com:
- usuarios.curso_codigo
- usuarios.turma
- usuarios.perfil
