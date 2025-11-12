<?php

require __DIR__ . '/Words.php';
try {
    if (PHP_SAPI != 'cli') {
        throw new RuntimeException('CLI only');
    } elseif (empty($argv[1])) {
        throw new RuntimeException('Missing argument');
    }
    echo 'original ';
    var_dump($argv[1]);
    echo '  result ';
    var_dump(Words::getReversed($argv[1]));

} catch (RuntimeException $e) {
    echo $e->getMessage() . PHP_EOL;
}
