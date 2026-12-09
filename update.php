<?php
header('Content-Type:text/plain;charset=utf-8');
$root=dirname(__DIR__);require $root.'/api/lib.php';
$c=content_get('where')['content'];echo 'where nb='.substr_count(json_encode($c,JSON_UNESCAPED_UNICODE),"\xC2\xA0").' ';
$c=content_get('quiz')['content'];echo 'quiz nb='.substr_count(json_encode($c,JSON_UNESCAPED_UNICODE),"\xC2\xA0").' ';
echo 'html nb='.substr_count(file_get_contents($root.'/quiz/index.html'),"\xC2\xA0");
