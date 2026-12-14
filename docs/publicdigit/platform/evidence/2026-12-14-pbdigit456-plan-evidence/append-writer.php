<?php
// One writer: appends <n> lines of <size> bytes with the observer's exact call (test-presence-observer.php:51).
[$_, $file, $id, $n, $size] = $argv;
for ($i = 0; $i < (int)$n; $i++) {
    $o = ['w' => $id, 'i' => $i, 'pad' => str_repeat(chr(97 + ((int)$id % 26)), (int)$size)];
    file_put_contents($file, json_encode($o, JSON_UNESCAPED_SLASHES) . "\n", FILE_APPEND);
}
