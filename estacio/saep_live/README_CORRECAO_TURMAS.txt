PATCH - TURMAS.PHP CORRIGIDO COM CONFIGURAÇÃO AUTOMÁTICA

Arquivo corrigido:
public/turmas.php

O que foi corrigido:
- Removido o require fixo: require_once '../app/config.php';
- Agora o sistema procura automaticamente:
  ../app/config.php
  ../config.php
  ./config.php
  ../includes/config.php
  ../core/config.php
  ../conexao.php
  ./conexao.php
  ../db.php
  ./db.php

Como instalar:
1. Copie o arquivo:
   public/turmas.php

2. Substitua em:
   C:\xampp\htdocs\versões\saep_live_v3\public\turmas.php

3. Acesse:
   http://localhost/versões/saep_live_v3/public/turmas.php

Observação:
O arquivo original enviado usava ../app/config.php na linha 2, causando erro quando essa pasta não existia.
