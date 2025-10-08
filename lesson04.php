<?php

$queue = [];

function read_line_teim() {
    $line = fgets(STDIN);
    if ($line === false) return false;
    return trim($line);
}

while (true) {
    echo PHP_EOL;
    echo "モードを選択してください：1=Enqueue, 2=Dequeue, 3=Front, 4=IsEmpty, その他=終了 >> ";
    $mode = read_line_trim();
    if ($mode === false) {
        echo "入力が読み取れませんでした。終了します。\n";
        break;
    }

    $modeInt = intval($mode);

    if ($modeInt === 1) {
        echo "Enqueueするデータを入力してください >> ";
        $data = read_line_trim();
        if ($data === false) {
            echo "データ入力が読み取れませんでした。戻ります。\n";
            continue;
        }

        $queue[] = $data;
        echo "Enqueued: " . $data . PHP_EOL;
        echo "現在のキュー: [" . implode(", ", $queue) . "]" . PHP_EOL;
        continue;
    } elseif ($modeInt === 2) {
        if(count($queue) === 0) {
            echo "Dequeue: キューは空です\n";
        } else {
            $value = array_shift($queue);
            echo "Dequeued: " . $value . PHP_EOL;
            echo "現在のキュー: [" . implode(", ", $queue) . "]" . PHP_EOL;
        }
        continue;
    } elseif ($modeInt === 3) {
        if (count($queue) === 0) {
            echo "Front: キューは空です\n";
        } else {
            echo "Front: " . $queue[0] . PHP_EOL;
    }
    continue;
    } elseif ($modeInt === 4) {
        // IsEmpty
        if (count($queue) === 0) {
            echo "empty\n";
        } else {
            echo "not empty\n";
        }
        continue;
    } else {
        // 1〜4以外が入力されたらループ終了（処理を終了）
        echo "1〜4以外が入力されました。処理を終了します。\n";
        break;
    }
}
echo "プログラムを終了しました。\n";
?>