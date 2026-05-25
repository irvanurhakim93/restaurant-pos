<?php

echo "Loaded php.ini: ";
echo php_ini_loaded_file();

echo "<hr>";

echo "curl loaded? ";
var_dump(function_exists('curl_init'));

echo "<hr>";

echo "<pre>";
print_r(get_loaded_extensions());
echo "</pre>";