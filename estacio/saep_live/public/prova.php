<?php session_start(); require_once '../config/db.php'; if(!isset($_SESSION['user']) || $_SESSION['user']['perfil']!=='aluno'){header('Location:index.php');exit;}
$curso=$_SESSION['curso_codigo']; $uid=$_SESSION['user']['id'];
$cfgStmt=$pdo->prepare("SELECT * FROM configuracoes_prova WHERE curso_codigo=? AND (turma=? OR turma IS NULL) AND ativo=1 ORDER BY turma IS NOT NULL DESC LIMIT 1");
$cfgStmt->execute([$curso, $_SESSION['user']['turma'] ?? null]);
$cfg=$cfgStmt->fetch() ?: ['tempo_limite_minutos'=>60,'total_questoes'=>30];
$tempoLimite=(int)$cfg['tempo_limite_minutos']; $totalQuestoes=(int)$cfg['total_questoes'];
// cria tentativa se não houver uma em andamento
$stmt=$pdo->prepare("SELECT * FROM tentativas WHERE usuario_id=? AND status='em_andamento' ORDER BY id DESC LIMIT 1");$stmt->execute([$uid]);$tent=$stmt->fetch();
if(!$tent){
  $pdo->prepare("INSERT INTO tentativas(usuario_id,curso_codigo,inicio,status,tempo_limite_minutos,total_questoes,respondidas,nota) VALUES(?,?,NOW(),'em_andamento',?,?,0,0)")->execute([$uid,$curso,$tempoLimite,$totalQuestoes]);
  $tid=$pdo->lastInsertId();
  $q=$pdo->prepare("SELECT id FROM questoes WHERE curso_codigo=? ORDER BY RAND() LIMIT $totalQuestoes");$q->execute([$curso]);
  $ord=1; foreach($q as $row){$pdo->prepare('INSERT INTO tentativa_questoes(tentativa_id,questao_id,ordem) VALUES(?,?,?)')->execute([$tid,$row['id'],$ord++]);}
} else $tid=$tent['id'];
$pdo->prepare("REPLACE INTO sessoes_online(usuario_id,curso_codigo,pagina,tentativa_id,ultimo_ping,ip) VALUES(?,?,?,?,NOW(),?)")->execute([$uid,$curso,'prova',$tid,$_SERVER['REMOTE_ADDR']]);
include 'header.php';
$tent=$pdo->query("SELECT * FROM tentativas WHERE id=$tid")->fetch();
$qs=$pdo->prepare('SELECT q.*, tq.ordem FROM tentativa_questoes tq JOIN questoes q ON q.id=tq.questao_id WHERE tq.tentativa_id=? ORDER BY tq.ordem');$qs->execute([$tid]);
?>
<div class="card no-print danger-line"><h2>Simulado SAEP - <?=htmlspecialchars(strtoupper($curso))?></h2><p><strong>Modo prova seguro:</strong> copiar, colar, botão direito e troca de aba serão registrados no painel do professor.</p><p>Tempo restante: <span class="timer" id="timer">--:--</span></p><div class="progress"><div id="bar" style="width:0%"></div></div><p class="tiny" id="segInfo">Eventos de segurança: 0</p></div>
<form method="post" action="../api/corrigir.php" id="formProva">
<input type="hidden" name="tentativa_id" value="<?=$tid?>">
<?php foreach($qs as $q): ?>
<div class="card question"><h3>Questão <?=$q['ordem']?></h3><p><?=htmlspecialchars($q['enunciado'])?></p><p><strong>Comando:</strong> <?=htmlspecialchars($q['comando'])?></p>
<?php foreach(['A','B','C','D','E'] as $letra): ?><label class="alt"><input type="radio" name="q[<?=$q['id']?>]" value="<?=$letra?>" onchange="ping()"> <?=$letra?>) <?=htmlspecialchars($q['alt_'.$letra])?></label><?php endforeach; ?>
</div><?php endforeach; ?>
<button class="btn-ok">Finalizar simulado</button></form>
<script>
document.body.classList.add('locked');
const inicio = new Date('<?=$tent['inicio']?>'.replace(' ','T')).getTime(); const limite=<?=intval($tent['tempo_limite_minutos'])?>*60*1000;
function tick(){let rest=Math.max(0, limite-(Date.now()-inicio)); let m=Math.floor(rest/60000), s=Math.floor((rest%60000)/1000); timer.textContent=String(m).padStart(2,'0')+':'+String(s).padStart(2,'0'); if(rest<=0){document.getElementById('formProva').submit();}}
setInterval(tick,1000); tick();
function ping(){let total=document.querySelectorAll('.question').length;let resp=new Set([...document.querySelectorAll('input[type=radio]:checked')].map(x=>x.name)).size;bar.style.width=(resp/total*100)+'%';fetch('../api/heartbeat.php',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:'pagina=prova&tentativa_id=<?=$tid?>&respondidas='+resp});}
setInterval(ping,5000); ping();

let eventos = 0;
function alerta(msg){
  let box=document.getElementById('alertaProva');
  if(!box){box=document.createElement('div');box.id='alertaProva';box.className='alerta-prova';document.body.appendChild(box);}
  box.textContent=msg; setTimeout(()=>box.remove(),3500);
}
function registrar(tipo, detalhe){
  eventos++;
  document.getElementById('segInfo').textContent='Eventos de segurança: '+eventos;
  fetch('../api/registrar_evento.php',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:'tentativa_id=<?=$tid?>&tipo='+encodeURIComponent(tipo)+'&detalhe='+encodeURIComponent(detalhe||'')})
    .then(r=>r.json()).then(j=>{ if(j.total_eventos!==undefined){document.getElementById('segInfo').textContent='Eventos de segurança: '+j.total_eventos;} });
}
['copy','cut','paste'].forEach(ev=>document.addEventListener(ev,function(e){e.preventDefault(); registrar(ev,'Tentativa de '+ev); alerta('Ação bloqueada e registrada para fins pedagógicos.');}));
document.addEventListener('contextmenu',function(e){e.preventDefault(); registrar('botao_direito','Menu de contexto bloqueado'); alerta('Botão direito bloqueado durante a prova.');});
document.addEventListener('keydown',function(e){
  if(e.key==='F12' || (e.ctrlKey && ['u','s','p','c','v','x'].includes(e.key.toLowerCase()))){ e.preventDefault(); registrar('atalho_bloqueado','Tecla: '+e.key); alerta('Atalho bloqueado durante a prova.'); }
});
document.addEventListener('visibilitychange',function(){ if(document.hidden){ registrar('troca_aba','Aluno saiu da aba da prova'); }});
window.addEventListener('blur',function(){ registrar('perda_foco','Janela perdeu foco'); });
window.addEventListener('beforeunload',function(e){ registrar('saida_pagina','Tentativa de sair/atualizar página'); });
</script>
<?php include 'footer.php'; ?>
