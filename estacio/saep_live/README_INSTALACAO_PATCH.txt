PATCH NÍVEL MÁXIMO - SAEP MULTICURSOS

Inclui:
- Dashboard pedagógico em tempo real
- Heatmap de competências/módulos SAEP
- IA gerando prova adaptativa
- Anti-cola avançado
- Relatório PDF por aluno/turma
- Importação Excel/CSV
- Painel TV em tempo real
- Correção automática por competência
- Analytics pedagógico
- API ESP32 para presença/dados de laboratório

Como instalar:

1. Copie os arquivos da pasta public para:
   C:\xampp\htdocs\versões\saep_live_v3\public

2. Copie a pasta api para:
   C:\xampp\htdocs\versões\saep_live_v3\api

3. Copie docs se quiser usar o exemplo do ESP32.

4. Execute no phpMyAdmin:
   database/patch_nivel_maximo_multicursos.sql

5. Acesse os novos módulos:

Dashboard pedagógico:
public/dashboard_pedagogico_avancado.php

IA prova adaptativa:
public/ia_prova_adaptativa.php

Relatório PDF:
public/relatorio_pdf_turma.php

Importar alunos:
public/importar_alunos_excel_csv.php

Painel TV:
public/painel_tv.php

API ESP32:
api/esp32_presenca.php

Observação:
Este patch foi feito para sua estrutura atual com:
usuarios.curso_codigo
usuarios.turma
usuarios.perfil
usuarios.matricula
