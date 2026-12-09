<?php
header('Content-Type:text/plain;charset=utf-8');
$f=dirname(__DIR__).'/order/index.html';$s=file_get_contents($f);
if(strpos($s,'/*kb*/')!==false){echo 'same';exit;}
$add=<<<'H'
<style>/*kb*/#who{transition:padding .2s}#who.kb{justify-content:flex-start!important;padding-top:calc(var(--u)*24)!important;gap:calc(var(--u)*18)!important}#who.kb img.logo{display:none}</style>
<script>(function(){var w=document.getElementById('who'),i=document.getElementById('pname');if(!w||!i)return;var t;
function up(){clearTimeout(t);w.classList.add('kb');setTimeout(function(){window.scrollTo(0,0);document.documentElement.scrollTop=0;document.body.scrollTop=0},120)}
function down(){clearTimeout(t);t=setTimeout(function(){w.classList.remove('kb')},350)}
i.addEventListener('focus',up);i.addEventListener('blur',down);i.addEventListener('input',up);
if(window.visualViewport){window.visualViewport.addEventListener('resize',function(){if(document.activeElement===i)up()})}})();</script>
H;
$s=preg_replace('~</body>~',$add."\n</body>",$s,1,$c);
file_put_contents($f,$s);echo $c?'added':'no body tag';
