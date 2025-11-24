<?php

echo "ローラもおともしとうございます。\n";

$agreed = false;

while (!$agreed) {
    echo "このローラもつれてってくださいますわね。\n";
    echo "[Y] はい [N] いいえ\n";

    $input = fgets(STDIN);
    $cleanInput = trim($input);

    if (strtoupper($cleanInput) === 'Y') {
        $agreed = true;
    } 
    else {
        echo "そんな ひどい・・・\n";
    }
}

echo "うれしゅうございます。\n";

?>