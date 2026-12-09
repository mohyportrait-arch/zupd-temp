<?php
header('Content-Type:text/plain;charset=utf-8');
$root=dirname(__DIR__);require $root.'/api/lib.php';
$F='صاحب السمو الأمير الوالد الشيخ حمد بن خليفة آل ثاني - رحمه الله -';
$T='حضرة صاحب السمو الشيخ تميم بن حمد آل ثاني أمير البلاد المفدى';
function fx($s){global $F,$T;
 $s=str_replace("سمو الأمير الوالد\nحمد بن خليفة آل ثاني\nرحمه الله","صاحب السمو الأمير الوالد\nالشيخ حمد بن خليفة آل ثاني\n- رحمه الله -",$s);
 $s=str_replace('سمو الأمير الوالد حمد بن خليفة آل ثاني رحمه الله',$F,$s);
 $s=str_replace("حضرة صاحب السمو\nالشيخ تميم بن حمد آل ثاني","حضرة صاحب السمو\nالشيخ تميم بن حمد آل ثاني\nأمير البلاد المفدى",$s);
 $s=preg_replace('/(?:حضرة )?(?:صاحب )?(?:السمو|سمو)(?: الأمير)?(?: الشيخ)? تميم بن حمد آل ثاني(?: أمير البلاد المفدى)?/u',$T,$s);
 $s=str_replace("the Father Emir\nHamad","the Father Emir\nSheikh Hamad",$s);
 $s=str_replace('the Father Emir Hamad bin','the Father Emir Sheikh Hamad bin',$s);
 $s=str_replace("His Highness\nSheikh Tamim bin Hamad Al Thani","His Highness the Beloved Emir\nSheikh Tamim bin Hamad Al Thani",$s);
 $s=preg_replace('/(?:HH|His Highness)(?: the Amir)? Sheikh Tamim bin Hamad Al Thani/u','His Highness the Beloved Emir Sheikh Tamim bin Hamad Al Thani',$s);
 return $s;}
function walk($v){if(is_string($v))return fx($v);if(is_array($v))foreach($v as $k=>$x)$v[$k]=walk($x);return $v;}
$out=[];
foreach(['quiz','order','voice','wall','where','cards'] as $g){$d=content_get($g)['content'];$d2=walk($d);if($d2!==$d){content_put($g,$d2);$out[]="$g:changed";}else $out[]="$g:same";}
foreach(glob($root.'/*/index.html') as $f){$s=file_get_contents($f);$s2=fx($s);if($s2!==$s){file_put_contents($f,$s2);$out[]=basename(dirname($f)).'.html:changed';}}
echo implode(' ',$out);
