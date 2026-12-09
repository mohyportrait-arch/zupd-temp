<?php $f=dirname(__DIR__).'/wall/index.html';$s=file_get_contents($f);echo 'gl='.substr_count($s,'/*gl*/').' cl='.substr_count($s,'/*cl*/').' c0='.substr_count($s,"'m c'");
