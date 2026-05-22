<?php session_start(); if(!isset($_SESSION['user']) || $_SESSION['user']['perfil']!=='professor'){header('Location:index.php');exit;} include 'header.php'; ?>
<div class="card"><h2>Painel do professor ao vivo</h2><p class="muted">Atualiza automaticamente presença, curso escolhido, etapa, IP, andamento, tempo e nota.</p></div>
<div class="grid grid-4" id="kpis"></div><div class="card"><h3>Controle de turma</h3><div id="tabela">Carregando...</div></div>
<script>
async function carregar(){let r=await fetch('../api/professor_live.php');let d=await r.json();kpis.innerHTML=`<div class="card"><div class="muted">Online</div><div class="kpi">${d.kpi.online}</div></div><div class="card"><div class="muted">Em prova</div><div class="kpi">${d.kpi.em_prova}</div></div><div class="card"><div class="muted">Finalizados</div><div class="kpi">${d.kpi.finalizados}</div></div><div class="card"><div class="muted">Média</div><div class="kpi">${d.kpi.media??0}</div></div>`;
let html='<table><tr><th>Matrícula</th><th>Aluno</th><th>Turma</th><th>Curso</th><th>Status</th><th>Progresso</th><th>Nota</th><th>Eventos</th><th>Último sinal</th><th>IP</th><th>Ação</th></tr>';
d.alunos.forEach(a=>{let p=a.total_questoes>0?Math.round(a.respondidas/a.total_questoes*100):0;html+=`<tr><td>${a.matricula??"-"}</td><td>${a.nome}</td><td>${a.turma??"-"}</td><td>${a.curso}</td><td><span class="badge ${a.status=='finalizada'?'ok':(a.status?'warn':'')}">${a.status??a.pagina}</span></td><td><div class="progress"><div style="width:${p}%"></div></div>${a.respondidas??0}/${a.total_questoes??0}</td><td>${a.nota??'-'}</td><td>${a.eventos??0}</td><td>${a.ultimo_ping}</td><td>${a.ip}</td><td>${a.tentativa_id?`<a href="resultado.php?id=${a.tentativa_id}">ver</a>`:'-'}</td></tr>`}); html+='</table>'; tabela.innerHTML=html;}
setInterval(carregar,3000); carregar();
</script>
<?php include 'footer.php'; ?>
