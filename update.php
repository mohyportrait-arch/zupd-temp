<?php
$root=dirname(__DIR__);
copy(__DIR__.'/wall_logo.png',$root.'/shared/wall_logo.png');
$f=$root.'/wall/index.html';$s=file_get_contents($f);
if(strpos($s,'wall_logo.png')!==false){echo 'same';exit;}
$n=str_replace('src="../shared/logo_maroon.png"','src="../shared/wall_logo.png"',$s,$c);
$n=str_replace('.logo{filter:brightness(0)!important}','',$n,$d);
file_put_contents($f,$n);echo "ok $c $d";
