<?php
header('Content-Type:text/plain;charset=utf-8');
$f=dirname(__DIR__).'/order/index.html';$s=file_get_contents($f);
$n=substr_count($s,'translateY(calc(var(--u)*-80))');
if($n){file_put_contents($f,str_replace('translateY(calc(var(--u)*-80))','translateY(calc(var(--u)*-30))',$s));echo "changed $n";}
else echo 'same has30='.substr_count($s,'*-30))');
