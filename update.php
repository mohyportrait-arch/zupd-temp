<?php
header('Content-Type:text/plain;charset=utf-8');
$f=dirname(__DIR__).'/wall/index.html';$s=file_get_contents($f);
if(strpos($s,'/*cl*/')!==false){echo 'same';exit;}
$a="d.className='m'+(isNew?' new':'')";
if(strpos($s,$a)===false){echo 'JS anchor missing';exit;}
$s=str_replace($a,"d.className='m c'+(function(){const n=parseInt(m.id,10);return ((isNaN(n)?[...String(m.id)].reduce((a,c)=>a+c.charCodeAt(0),0):n)%3+3)%3})()+(isNew?' new':'')",$s);
$css='<style>/*cl*/.m{background:var(--c)!important;color:var(--t)!important;backdrop-filter:none!important;-webkit-backdrop-filter:none!important;border:0!important;text-shadow:none!important;--gs:0 16px 26px -12px rgba(0,0,0,.4),0 4px 10px rgba(0,0,0,.18)}.m::before{display:none!important}.m.c0{--c:#8E1537;--t:#fff;--ln:rgba(255,255,255,.28)}.m.c1{--c:#86704D;--t:#fff;--ln:rgba(255,255,255,.28)}.m.c2{--c:#F2EEEA;--t:#000;--ln:rgba(0,0,0,.18)}.m .n{border-bottom:1.5px solid var(--ln)!important}.m .n svg{stroke:currentColor!important}</style>';
$s=preg_replace('~</body>~',$css."\n</body>",$s,1,$c);
file_put_contents($f,$s);echo $c?'ok':'no body';
