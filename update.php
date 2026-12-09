<?php
header('Content-Type:text/plain;charset=utf-8');
$f=dirname(__DIR__).'/wall/index.html';$s=file_get_contents($f);
if(strpos($s,'/*gl*/')!==false){echo 'same';exit;}
$css='<style>/*gl*/.m{background:radial-gradient(90% 70% at 20% 0%,var(--h),transparent 65%),linear-gradient(165deg,var(--a),var(--b))!important;color:var(--t)!important;backdrop-filter:blur(16px) saturate(180%)!important;-webkit-backdrop-filter:blur(16px) saturate(180%)!important;border:1.5px solid rgba(255,255,255,.55)!important;text-shadow:none!important;--gs:inset 0 2px 1px rgba(255,255,255,.7),inset 0 -4px 8px var(--sh),inset 4px 0 8px rgba(255,255,255,.22),inset -4px 0 8px rgba(255,255,255,.14),0 20px 28px -10px var(--sh2),0 5px 10px rgba(0,0,0,.15)}.m::before{display:block!important;background:linear-gradient(rgba(255,255,255,.3),rgba(255,255,255,.03))!important}.m.c0{--h:rgba(255,130,160,.28);--a:rgba(142,21,56,.9);--b:rgba(100,10,38,.95);--t:#fff;--ln:rgba(255,255,255,.3);--sh:rgba(60,0,20,.5);--sh2:rgba(90,10,35,.55)}.m.c1{--h:rgba(240,215,160,.32);--a:rgba(134,112,77,.9);--b:rgba(96,78,48,.95);--t:#fff;--ln:rgba(255,255,255,.3);--sh:rgba(60,40,10,.45);--sh2:rgba(80,60,25,.5)}.m.c2{--h:rgba(255,255,255,.75);--a:rgba(250,247,243,.8);--b:rgba(232,226,218,.85);--t:#000;--ln:rgba(0,0,0,.15);--sh:rgba(120,100,80,.3);--sh2:rgba(100,85,65,.35)}.m .n{border-bottom:1.5px solid var(--ln)!important}.m .n svg{stroke:currentColor!important}</style>';
$n=0;$s=preg_replace('~<style>/\*cl\*/.*?</style>~s',$css,$s,1,$n);
if(!$n){echo 'old block missing';exit;}
file_put_contents($f,$s);echo 'ok';
