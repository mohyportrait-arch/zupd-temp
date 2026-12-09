<?php
header('Content-Type:text/plain;charset=utf-8');
$root=dirname(__DIR__);require $root.'/api/lib.php';
$nb="\xC2\xA0";$from=' - رحمه الله -';$to=' -'.$nb.'رحمه'.$nb.'الله'.$nb.'-';
function walk($v){global $from,$to;if(is_string($v))return str_replace($from,$to,$v);if(is_array($v))foreach($v as $k=>$x)$v[$k]=walk($x);return $v;}
$out=[];
foreach(['quiz','order','voice','wall','where','cards'] as $g){$d=content_get($g)['content'];$d2=walk($d);if($d2!==$d){content_put($g,$d2);$out[]="$g:changed";}else $out[]="$g:same";}
foreach(glob($root.'/*/index.html') as $f){$s=file_get_contents($f);$s2=str_replace($from,$to,$s);if($s2!==$s){file_put_contents($f,$s2);$out[]=basename(dirname($f)).'.html:changed';}}
echo implode(' ',$out);
