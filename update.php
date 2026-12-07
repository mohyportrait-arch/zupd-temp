<?php
$root=dirname(__DIR__);require $root.'/api/lib.php';
$C='سمو الأمير الوالد حمد بن خليفة آل ثاني رحمه الله';
$P='(?:(?:صاحب )?(?:السمو|سمو) )?الأمير الوالد(?: الشيخ)? حمد بن خليفة آل ثاني';
function fx($s){global $C,$P;$n=0;
 $s=preg_replace('/صاحب السمو الأمير الوالد\n(?:الشيخ )?حمد بن خليفة آل ثاني\n\(رحمه الله\)/u',"سمو الأمير الوالد\nحمد بن خليفة آل ثاني\nرحمه الله",$s,-1,$a);$n+=$a;
 $s=preg_replace('/'.$P.'(?:\s*[،,])?\s*(?:-\s*رحمه الله\s*-|\(\s*رحمه الله\s*\)|رحمه الله|طيّب الله ثراه)/u',$C,$s,-1,$a);$n+=$a;
 $s=preg_replace('/'.$P.'(?!\s*رحمه)/u',$C,$s,-1,$a);$n+=$a;
 $s=str_replace("His Highness the Father Emir\nSheikh Hamad bin Khalifa Al Thani\n(may God","His Highness the Father Emir\nHamad bin Khalifa Al Thani\n(may God",$s,$a);$n+=$a;
 $s=str_replace('the late Father Amir Sheikh Hamad bin Khalifa Al Thani','His Highness the Father Emir Hamad bin Khalifa Al Thani (may God have mercy on him)',$s,$a);$n+=$a;
 return [$s,$n];}
function walk($v,&$n){if(is_string($v)){[$s,$k]=fx($v);$n+=$k;return $s;}if(is_array($v)){foreach($v as $k=>$x)$v[$k]=walk($x,$n);}return $v;}
$out=[];
foreach(['quiz','order','voice','wall','where','cards'] as $g){$d=content_get($g)['content'];$n=0;$d2=walk($d,$n);if($n){content_put($g,$d2);}$out[]="$g:$n";}
foreach(glob($root.'/*/index.html') as $f){$s=file_get_contents($f);[$s2,$k]=fx($s);if($k){file_put_contents($f,$s2);}$out[]=basename(dirname($f)).'.html:'.$k;}
echo implode(' ',$out);
