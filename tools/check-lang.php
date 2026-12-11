<?php
// tools/check-lang.php: checks that every language file has the same keys.
// Run it from the project folder:  php tools/check-lang.php

$files = ['en', 'rw', 'fr'];
$keys  = [];

foreach ($files as $code) {
    $keys[$code] = array_keys(require __DIR__ . '/../src/lang/' . $code . '.php');
}

$ok = true;
foreach (['rw', 'fr'] as $code) {
    foreach (array_diff($keys['en'], $keys[$code]) as $missing) {
        echo "[$code] missing key: $missing\n";
        $ok = false;
    }
    foreach (array_diff($keys[$code], $keys['en']) as $extra) {
        echo "[$code] key not in en.php: $extra\n";
        $ok = false;
    }
}

echo $ok ? "OK: all language files have the same " . count($keys['en']) . " keys.\n" : "Fix the lines above.\n";