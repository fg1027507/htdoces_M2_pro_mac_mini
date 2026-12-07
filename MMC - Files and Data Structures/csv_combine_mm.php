<?php

require (__DIR__ . '/friday_games.csv');
require (__DIR__ . '/saturday_games.csv');
require (__DIR__ . '/weekend_games.csv');

$friday_file = fopen('friday_games.csv', 'r');
$saturday_file = fopen('saturday_games.csv', 'r');
$file = fopen('weekend_games.csv', 'a');

foreach (['friday_games.csv' , 'saturday_games.csv'] as $file_name) {
    $file_handle = fopen($file_name, 'r');
    // while (($data = fgetcsv($file_handle)) !== false) {
    //     fputcsv($file, $data);
    // }

    
    fclose($file_handle);
}
fclose($file);
?>