<?php
$stack = [];

function push(&$stack, $value) {
    array_push($stack, $value);
    echo "Pushed: $value\n";
}

function pop(&$stack) {
    if (!empty($stack)) {
        $value = array_pop($stack);
        echo "Poped: $value\n";
    } else {
        echo "スタックが空です\n";
    }
}

function peek(&$stack) {
    if (!empty($stack)) {
        $value = end($stack);
        echo "Peek: $value\n";
    } else {
        echo "スタックが空です\n";
    }
}

function isEmpty(&$stack) {
    if (empty($stack)) {
        echo "empty\n";
    } else {
        echo "not empty\n";
    }
}

while (true) {
    echo "\nモードを選択してください ((1:Push, 2:Pop, 3:Peek, 4:IsEmpty, その他:終了): ";
    $mode = trim(fgets(STDIN));

    if ($mode == "1") {
        echo "Pushする値を入力してください: ";
        $date = trim(fgets(STDIN));
        push($stack, $data);

    } elseif ($mode == "2") {
        pop($stack);
    
    } elseif ($mode == "3") {
        peek($stack);

    } elseif ($mode == "4") {
        isEmpty($stack);
    
    } else {
        echo "終了します。\n";
        break;
    }
}
?>