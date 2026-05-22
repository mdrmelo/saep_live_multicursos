<?php
session_start(); require_once '../config/db.php';
if(!isset($_SESSION['user']) || $_SESSION['user']['perfil']!=='professor'){ http_response_code(403); die('Acesso negado'); }
$cursoPadrao=$_POST['curso_codigo']??'ds'; $turmaPadrao=trim($_POST['turma']??'');
if(!isset($_FILES['arquivo']) || $_FILES['arquivo']['error']!==UPLOAD_ERR_OK){ die('Falha no envio.'); }
$tmp=$_FILES['arquivo']['tmp_name']; $nomeArquivo=$_FILES['arquivo']['name']; $ext=strtolower(pathinfo($nomeArquivo,PATHINFO_EXTENSION));
function curso_ok($v,$p){$v=strtolower(trim((string)$v)); if($v==='' )return $p; return (strpos($v,'iot')!==false||strpos($v,'internet')!==false)?'iot':'ds';}
function mat($v){return preg_replace('/[^0-9]/','',(string)$v);} 
function csv_rows($file){$rows=[];$f=fopen($file,'r');$first=fgets($f);$delim=(substr_count($first,';')>=substr_count($first,','))?';':',';rewind($f);while(($r=fgetcsv($f,0,$delim))!==false)$rows[]=$r;fclose($f);return $rows;}
function col($ref){$l=preg_replace('/[^A-Z]/','',strtoupper($ref));$n=0;for($i=0;$i<strlen($l);$i++)$n=$n*26+(ord($l[$i])-64);return $n-1;}
function xlsx_rows($file){$zip=new ZipArchive();$rows=[];if($zip->open($file)!==true)return $rows;$shared=[];$ss=$zip->getFromName('xl/sharedStrings.xml');if($ss){$x=simplexml_load_string($ss);foreach($x->si as $si){$shared[]=(string)$si->t;}}$sheet=$zip->getFromName('xl/worksheets/sheet1.xml');if(!$sheet)return $rows;$x=simplexml_load_string($sheet);foreach($x->sheetData->row as $row){$arr=[];foreach($row->c as $c){$idx=col((string)$c['r']);$v=(string)$c->v;if((string)$c['t']==='s')$v=$shared[(int)$v]??'';$arr[$idx]=$v;}if($arr){ksort($arr);$rows[]=array_values($arr);}}$zip->close();return $rows;}
$rows=$ext==='xlsx'?xlsx_rows($tmp):csv_rows($tmp); if(!$rows) die('Arquivo vazio.');
$head=array_map(function($x){return strtolower(trim(strtr((string)$x,['í'=>'i','á'=>'a','ã'=>'a','â'=>'a','é'=>'e','ê'=>'e','ó'=>'o','ô'=>'o','õ'=>'o','ú'=>'u','ç'=>'c'])));},$rows[0]);
$has=in_array('matricula',$head)||in_array('nome',$head);$map=[];if($has){foreach($head as $i=>$h)$map[$h]=$i;array_shift($rows);} $hash=password_hash('123456',PASSWORD_DEFAULT);$total=$imp=$upd=$err=0;
foreach($rows as $r){$total++; if($has){$m=mat($r[$map['matricula']??0]??'');$n=trim($r[$map['nome']??1]??'');$c=curso_ok($r[$map['curso']??-1]??'',$cursoPadrao);$t=trim($r[$map['turma']??-1]??$turmaPadrao);}else{$m=mat($r[0]??'');$n=trim($r[1]??'');$c=$cursoPadrao;$t=$turmaPadrao;} if(!$m||!$n){$err++;continue;} $email=$m.'@aluno.local';$st=$pdo->prepare('SELECT id FROM usuarios WHERE matricula=?');$st->execute([$m]);$ex=$st->fetch(); if($ex){$pdo->prepare('UPDATE usuarios SET nome=?,email=?,turma=?,curso_codigo=?,perfil="aluno",ativo=1 WHERE id=?')->execute([$n,$email,$t,$c,$ex['id']]);$upd++;}else{$pdo->prepare('INSERT INTO usuarios(nome,email,matricula,turma,senha_hash,perfil,curso_codigo,ativo) VALUES(?,?,?,?,?,"aluno",?,1)')->execute([$n,$email,$m,$t,$hash,$c]);$imp++;}}
$pdo->prepare('INSERT INTO importacoes_alunos(professor_id,arquivo,curso_codigo,turma,total_linhas,total_importados,total_atualizados,total_erros,criado_em) VALUES(?,?,?,?,?,?,?,?,NOW())')->execute([$_SESSION['user']['id'],$nomeArquivo,$cursoPadrao,$turmaPadrao,$total,$imp,$upd,$err]);
header('Location: ../public/turmas.php?msg='.urlencode("Importação concluída: $imp novos, $upd atualizados, $err erros."));
?>
