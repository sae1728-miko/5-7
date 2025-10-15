<?php
$queue = [];

function enqueue(&$queue, $value) {
    array_push($queue, $value);
    echo "Enqueued: $value\n";
}

function dequeue(&$queue) {
    if (!empty($queue)) {
        $value = array_shift($queue);
        echo "Dequeued: $value\n";
    } else {
        echo "キューが空です\n";
    }
}

function front(&$queue) {
    if (!empty($queue)) {
        echo "Front: " . $queue[0] . "\n";
    } else {
        echo "キューが空です\n";
    }
}

function isEmpty(&$queue) {
    if (empty($queue)) {
        echo "empty\n";
    } else {
        echo "not empty\n";
    }
}


while (true) {
    echo "\nモード選択してください (1:Enqueue, 2:Dequeue, 3:Front, 4:IsEmpty, その他:終了): ";
    $mode = trim(fgets(STDIN));

    if ($mode == "1") {
        echo "Enqueueするデータを入力してください: ";
        $data = trim(fgets(STDIN));
        enqueue($queue, $data);

    } elseif ($mode == "2") {
        dequeue($queue);

    } elseif ($mode == "3") {
        front($queue);

    } elseif ($mode == "4") {
        isEmpty($queue);

    } else {
        echo "処理を終了します。\n";
        break;
    }
}
?>