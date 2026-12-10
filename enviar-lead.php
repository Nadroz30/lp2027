<?php
// Requer PHP com cURL. Configuração da unidade mantida exclusivamente no servidor.
header('Content-Type: application/json; charset=utf-8');
function fail($status){http_response_code($status); echo json_encode(['success'=>false]); exit;}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') fail(405);
if (($_SERVER['CONTENT_LENGTH'] ?? 0)>30000) fail(413);
$input=json_decode(file_get_contents('php://input'),true);
if (!is_array($input)) fail(400);
function field($id,$type,$title,$value,$required='0'){return ['id'=>$id,'type'=>$type,'title'=>$title,'value'=>$value,'raw_value'=>$value,'required'=>$required];}
function val($key){global $input; $v=$input['fields'][$key]['value']??''; return is_string($v)?trim($v):'';}
$profissoes=['Administrador(a)','Advogado(a)','Analista','Analista de BI','Arquiteto(a)','Bancário','Cabeleireiro(a)','Consultor de Vendas','Consultor empresarial','Contador(a)','Corretor de imóveis','Corretor de seguros','Costureira','Dentista','Dona de casa','Desempregado','Economista','Empresário(a)','Enfermeiro(a)','Engenheiro','Engenheiro Ambiental','Estudante','Farmacêutico(a)','Fisioterapeuta','Fonoaudiólogo(a)','Gestor','Influenciador','Jornalista','Médico(a)','Nutricionista','Operador de Estoque','Pedagogo(a)','Personal Trainer','Politico(a)','Professor(a)','Psicólogo(a)','Representante Comercial','Servidor Público','Terapeuta','Técnico de enfermagem','Técnico em segurança do Trabalho','TI - Tecnologia da Informação','Outros'];
$nome=val('nome'); $telefone=val('telefone'); $email=val('email'); $profissao=val('profissao');
if (!preg_match('/^\S+\s+\S+/u',$nome) || !preg_match('/^\([1-9][0-9]\) [0-9]{4,5}-[0-9]{4}$/',$telefone) || !filter_var($email,FILTER_VALIDATE_EMAIL) || !in_array($profissao,$profissoes,true)) fail(422);
$fields=[];
$fields['subdomain']=field('subdomain','hidden','Subdomínio','vox2youvoltaredonda','1');
$fields['contaId']=field('contaId','hidden','Conta ID','36583839','1');
$fields['funilId']=field('funilId','hidden','Funil ID','13893691','1');
$fields['unidade']=field('unidade','hidden','Unidade','Vox2you - Volta Redonda','1');
$fields['nome']=field('nome','text','Nome',$nome,'1');
$fields['telefone']=field('telefone','maskphone_with_ddd','Telefone',$telefone,'1');
$fields['email']=field('email','email','E-mail',$email,'1');
$fields['profissao']=field('profissao','text','Profissão',$profissao,'1');
$fields['origem']=field('origem','hidden','Origem','Landing Page');
$midia=val('midia'); if(!in_array($midia,['Instagram ADS','Facebook ADS','Google ADS','Direto (sem mídia)'],true)) $midia='Direto (sem mídia)';
$fields['midia']=field('midia','hidden','Mídia',$midia);
foreach (['utm_source'=>'UTM Source','utm_medium'=>'UTM Medium','utm_campaign'=>'UTM Campaign','utm_content'=>'UTM Content','utm_term'=>'UTM Term','utm_referrer'=>'UTM Referrer','referrer'=>'Referrer','gclientid'=>'Google Client ID','gclid'=>'Google Click ID','fbclid'=>'Facebook Click ID'] as $key=>$title) $fields[$key]=field($key,'hidden',$title,substr(val($key),0,2048));
date_default_timezone_set('America/Sao_Paulo');
$url=$input['meta']['page_url']['value']??''; if(!is_string($url)||!filter_var($url,FILTER_VALIDATE_URL)) $url='';
$payload=['form'=>['id'=>'lp-vox-franqueadora','name'=>'LP FRANQUEADORA'],'fields'=>$fields,'meta'=>['date'=>['title'=>'Data','value'=>date('d/m/Y')],'time'=>['title'=>'Horário','value'=>date('H:i')],'page_url'=>['title'=>'URL da página','value'=>$url],'request_id'=>bin2hex(random_bytes(16))]];
$ch=curl_init('https://sistema.evoresult.com.br/api/kommo/cadastrarLeadVox2you');
curl_setopt_array($ch,[CURLOPT_POST=>true,CURLOPT_HTTPHEADER=>['Content-Type: application/json; charset=utf-8'],CURLOPT_POSTFIELDS=>json_encode($payload,JSON_UNESCAPED_UNICODE),CURLOPT_RETURNTRANSFER=>true,CURLOPT_CONNECTTIMEOUT=>5,CURLOPT_TIMEOUT=>20]);
$response=curl_exec($ch); $status=curl_getinfo($ch,CURLINFO_HTTP_CODE); curl_close($ch);
if($response===false||$status<200||$status>=300) fail(502);
// O manual não especifica o formato de resposta; confirmar em homologação.
echo json_encode(['success'=>true]);
