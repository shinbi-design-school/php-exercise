<?php

echo "Enter を押したらスタートします。\n";
fgets(STDIN);

$start = microtime(true);
echo "10秒たったとかんじたら Enter を押してください。\n";
fgets(STDIN);
$end = microtime(true);

$time = $end - $start;

echo "$time 秒でした。\n";

?>
