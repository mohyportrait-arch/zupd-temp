<?php
header('Content-Type:text/plain;charset=utf-8');
$f=dirname(__DIR__).'/order/index.html';$s=file_get_contents($f);$o=[];
$a='translateY(calc(var(--u)*-80))';
if(strpos($s,$a)!==false){$s=str_replace($a,'translateY(calc(var(--u)*-30))',$s);$o[]='logo moved';}
if(strpos($s,'id="fsBtn"')===false){
$add=<<<'H'
<button id="fsBtn" aria-label="ملء الشاشة" style="position:fixed;top:12px;left:12px;z-index:99998;width:48px;height:48px;border-radius:50%;border:0;background:rgba(138,21,56,.92);color:#fff;display:none;align-items:center;justify-content:center;cursor:pointer;box-shadow:0 2px 10px rgba(0,0,0,.25);padding:0"></button>
<script>(function(){var b=document.getElementById('fsBtn'),d=document.documentElement;if(!(d.requestFullscreen||d.webkitRequestFullscreen))return;
var EX='<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5"/></svg>',
XT='<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M9 4v5H4M15 4v5h5M9 20v-5H4M15 20v-5h5"/></svg>';
function on(){return document.fullscreenElement||document.webkitFullscreenElement}
function ic(){b.innerHTML=on()?XT:EX}
b.style.display='flex';ic();
b.addEventListener('click',function(e){e.stopPropagation();try{if(on()){(document.exitFullscreen||document.webkitExitFullscreen).call(document)}else{(d.requestFullscreen||d.webkitRequestFullscreen).call(d)}}catch(x){}});
document.addEventListener('fullscreenchange',ic);document.addEventListener('webkitfullscreenchange',ic);})();</script>
H;
$s=preg_replace('~</body>~',$add."\n</body>",$s,1,$c);if($c)$o[]='fs added';}
file_put_contents($f,$s);echo implode(', ',$o)?:'nothing';
