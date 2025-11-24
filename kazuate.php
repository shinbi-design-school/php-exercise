<?php
$answer = mt_rand(1, 10);
$inputNumber = 0;

while ($inputNumber != $answer) {
    echo "数字を入れてください。 [1 ～ 10]\n";
    $line = trim(fgets(STDIN));
    $inputNumber = intval($line);

    if ($inputNumber < $answer) {
        echo "数字が小さいです。\n";
    } 
    elseif ($inputNumber > $answer) {
        echo "数字が大きいです。\n";
    } else {
        echo "正解です。\n";
    }
}


?>