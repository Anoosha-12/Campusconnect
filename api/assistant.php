<?php require '../includes/auth.php'; header('Content-Type: application/json');
$q=trim((json_decode(file_get_contents('php://input'),true)['q']??'')); if($q===''||mb_strlen($q)>300){ echo json_encode(['results'=>[]]); exit; }
$stop=['the','how','do','can','what','for','and','you','your','are','was','with','this','that'];
$words=array_values(array_filter(preg_split('/\W+/u',mb_strtolower($q)),fn($w)=>mb_strlen($w)>2&&!in_array($w,$stop)));
$scored=[]; foreach($pdo->query('SELECT * FROM faqs') as $f){ $score=0; $hay=mb_strtolower($f['question'].' '.$f['answer'].' '.$f['category']);
  foreach($words as $w){ if(str_contains(mb_strtolower($f['question']),$w)) $score+=3; elseif(str_contains($hay,$w)) $score+=1; }
  if($score>0) $scored[]=['score'=>$score,'question'=>$f['question'],'answer'=>$f['answer']]; }
usort($scored,fn($a,$b)=>$b['score']<=>$a['score']); $top=array_slice($scored,0,3); $out=['results'=>$top];
// Optional: an LLM writes a short answer grounded ONLY in the matched FAQs (needs ANTHROPIC_API_KEY env var).
$key=getenv('ANTHROPIC_API_KEY');
if($key && $top){ $ctx=implode("\n\n",array_map(fn($x)=>"Q: {$x['question']}\nA: {$x['answer']}",$top));
  $ch=curl_init('https://api.anthropic.com/v1/messages'); curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>1,CURLOPT_TIMEOUT=>15,CURLOPT_POST=>1,
   CURLOPT_HTTPHEADER=>['content-type: application/json','x-api-key: '.$key,'anthropic-version: 2023-06-01'],
   CURLOPT_POSTFIELDS=>json_encode(['model'=>getenv('ANTHROPIC_MODEL')?:'claude-sonnet-4-6','max_tokens'=>300,
    'system'=>'You are a university support assistant. Answer using only the FAQ context. If it does not answer the question, say so and suggest submitting a ticket.',
    'messages'=>[['role'=>'user','content'=>"FAQ context:\n$ctx\n\nStudent question: $q"]]])]);
  $res=json_decode(curl_exec($ch),true); if(!empty($res['content'][0]['text'])) $out['summary']=$res['content'][0]['text']; }
echo json_encode($out);
