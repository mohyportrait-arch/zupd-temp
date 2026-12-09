<?php
header('Content-Type:text/plain;charset=utf-8');
$s=file_get_contents(dirname(__DIR__).'/order/index.html');
echo 'fs='.substr_count($s,'id="fsBtn"').' m80='.substr_count($s,'*-80))').' m30='.substr_count($s,'*-30))')."\n";
foreach(explode("\n",$s) as $i=>$l)if(preg_match('/#home img\.logo|h2\*\//',$l))echo ($i+1).': '.substr($l,0,300)."\n";
