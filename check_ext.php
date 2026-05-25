<?php

echo "<pre>";

echo "Loaded ini: " . php_ini_loaded_file() . PHP_EOL;

echo "Extension dir: " . ini_get('extension_dir') . PHP_EOL;

echo "curl loaded? ";
var_dump(extension_loaded('curl'));

echo PHP_EOL;

print_r(get_loaded_extensions());