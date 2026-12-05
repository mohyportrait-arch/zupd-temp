<?php
// phase1: fetch candidate landmark images from Commons, build contact page
$root=dirname(__DIR__); $dir=$root.'/where/cand'; @mkdir($dir,0755,true);
$Q=['mia'=>'Museum of Islamic Art Doha','souq'=>'Souq Waqif Doha','katara'=>'Katara Cultural Village Doha','lusail'=>'Lusail Stadium','skyline'=>'Doha West Bay skyline','library'=>'Qatar National Library','msheireb'=>'Msheireb Downtown Doha','corniche'=>'Doha Corniche'];
function get($u){$c=curl_init($u);curl_setopt_array($c,[CURLOPT_RETURNTRANSFER=>1,CURLOPT_FOLLOWLOCATION=>1,CURLOPT_TIMEOUT=>40,CURLOPT_USERAGENT=>'QatarKioskGame/1.0 (mohyportrait@gmail.com)']);$r=curl_exec($c);$e=curl_error($c);return [$r,$e];}
$html='<meta charset=utf-8><body style="font:14px sans-serif">';
foreach($Q as $k=>$q){
 [$r,$e]=get('https://commons.wikimedia.org/w/api.php?action=query&format=json&generator=search&gsrnamespace=6&gsrlimit=6&gsrsearch='.urlencode($q.' filetype:bitmap').'&prop=imageinfo&iiprop=url|mime|size&iiurlwidth=1200');
 $j=json_decode((string)$r,true);$n=0;
 foreach(($j['query']['pages']??[]) as $p){$ii=$p['imageinfo'][0]??null;if(!$ii||$ii['mime']!=='image/jpeg'||$ii['width']<1400||$ii['width']<$ii['height'])continue;
  [$b,$e2]=get($ii['thumburl']);if(!$b||strlen($b)<30000)continue;$n++;$f="{$k}_$n.jpg";file_put_contents("$dir/$f",$b);$html.="<div style='display:inline-block;margin:4px'><img src='$f' width=420><br>$f ".htmlspecialchars($p['title'])."</div>";if($n>=3)break;}
 echo "$k $n $e\n";
}
file_put_contents("$dir/index.html",$html);echo 'done';
