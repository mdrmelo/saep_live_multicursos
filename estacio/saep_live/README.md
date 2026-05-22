# SAEP Live Multicursos - IoT + Desenvolvimento de Sistemas

Sistema pronto para rodar em XAMPP/WAMP, com:
- Login de aluno/professor
- Escolha do curso no login: IoT ou Desenvolvimento de Sistemas
- Banco com 1000 questões contextualizadas, 500 por curso
- Painel do professor ao vivo por polling
- Controle de turma: aluno online, curso, IP, progresso, tempo, nota
- Relatório automático por aluno com gabarito comentado
- Exportação PDF pelo navegador
- Endpoint HTTP para ESP32

## Instalação
1. Copie a pasta `saep_live` para `C:\xampp\htdocs\saep_live`.
2. Abra o XAMPP e inicie Apache e MySQL.
3. Acesse `http://localhost/phpmyadmin`.
4. Importe `database/saep_live_multicursos.sql`.
5. Acesse `http://localhost/saep_live/public`.

## Uso na rede
No computador servidor, rode `ipconfig` e veja o IPv4, por exemplo `192.168.0.105`.
Os alunos acessam: `http://192.168.0.105/saep_live/public`.

## Usuários de teste
Aluno: `aluno@senai.local` / `123456`
Professor: `professor@senai.local` / `123456`

## ESP32
Edite `esp32/esp32_envio_iot_saep_live.ino` com Wi-Fi e IP do servidor.
Endpoint: `/api/receber_iot.php`
API key: `SENAI-IOT-123`

## Novos recursos
- Login por matrícula para alunos.
- Importação CSV/XLSX de alunos.
- Controle de turma por professor.
- Ranking por aluno.
Se atualizar uma instalação existente, execute `database/patch_login_matricula_importacao_ranking.sql`.
Aluno demo por matrícula: 00000000 / 123456.


## Versão pedagógica profissional
Novos recursos adicionados:
- Painel pedagógico por capacidade, conhecimento, unidade curricular e taxa de erro.
- Sistema anti-cola com registro de copiar, colar, botão direito, atalhos, troca de aba e perda de foco.
- Relatório SAEP automático por aluno/tentativa, com síntese pedagógica, encaminhamento e eventos de segurança.
- SQL de atualização: `database/patch_pedagogico_anticola_relatorio_saep.sql`.

Após atualizar uma instalação existente, execute os dois patches, nesta ordem:
1. `database/patch_login_matricula_importacao_ranking.sql` (caso ainda não tenha executado)
2. `database/patch_pedagogico_anticola_relatorio_saep.sql`


Atualização solicitada: matriz curricular de IoT, tela Funções por curso e banco de questões IoT. Para aplicar em banco existente, execute: database/patch_matriz_iot_funcoes_banco_questoes.sql


## Atualização Automação Industrial
- Curso Técnico em Automação Industrial acrescentado ao login, matriz, funções e banco de questões.
- Professor pode criar, editar e excluir questões em public/questoes_professor.php.
- SQL complementar: database/patch_automacao_editor_questoes.sql.
- Usuário demo: AUT0001 / 123456.


## Atualização desta versão

Esta versão mantém o sistema original e acrescenta somente:

- Curso Automação Industrial (`aut`);
- matriz curricular de Automação Industrial;
- funções/competências de Automação Industrial;
- banco de questões contextualizadas de Automação Industrial;
- tela `public/questoes_professor.php` para o professor criar, editar e excluir questões;
- tela `public/selecionar_questoes.php` para o professor escolher manualmente as questões;
- tela `public/provas_manuais.php` para consultar provas manuais criadas.

Para atualizar um banco já existente, execute:

`database/patch_automacao_questoes_editor_seletor.sql`

Base curricular: Plano de Curso Técnico em Automação Industrial e matriz enviada pelo usuário.
