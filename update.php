<?php
header('Content-Type:text/plain;charset=utf-8');
$root=dirname(__DIR__);require $root.'/api/lib.php';
$re='/تميم|الوالد|حمد بن خليفة|Tamim|Hamad bin Khalifa|Father/u';
function walk($v,$p,$re){if(is_string($v)){if(preg_match($re,$v))echo $p.' => '.str_replace("\n",'\n',$v)."\n";}elseif(is_array($v))foreach($v as $k=>$x)walk($x,$p.'/'.$k,$re);}
foreach(['quiz','where'] as $g){echo "## $g\n";walk(content_get($g)['content'],$g,$re);}
foreach(file($root.'/quiz/index.html') as $i=>$l){if(preg_match_all('/.{0,40}(?:تميم|الوالد|Tamim|Father).{0,70}/u',$l,$m))foreach($m[0] as $x)echo ($i+1).': '.$x."\n";}
