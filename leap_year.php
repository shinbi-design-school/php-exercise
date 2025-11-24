<?php
$T = intval(trim(fgets(STDIN)));
for($i = 0; $i < $T; $i++) {
    $N = intval(trim(fgets(STDIN)));
    checkLeapYear($N);
}

function checkLeapYear($year) {
    // この部分を修正してうるう年をチェックするプログラムを作ろう
    echo "Year: $year\n";
}
?>