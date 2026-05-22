TURMAS.PHP CORRIGIDO ROBUSTO

Arquivo corrigido com base no código enviado.

Principais melhorias:
- Função preparar() para mostrar o erro real do MySQL
- Função executar_query() para mostrar erro real de query()
- Detecção automática da tabela de alunos: usuarios ou users
- Evita erro silencioso no $mysqli->query()
- Mantém cadastro, edição, inativação e reativação de turmas

Instalação:
Substitua:
C:\xampp\htdocs\saep_live\public\turmas.php

por:
public/turmas.php
