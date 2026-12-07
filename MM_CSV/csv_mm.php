<?php 
$books = [
    ['B101', 'Learning PHP', '24.95'],
    ['B102', 'Design, Build, Test', '19.50'],
    ['B103', 'Web Basics', '15.00'],
];
$myfile = fopen(__DIR__ . "/books.csv", "w+") or die("unable to open file!");
foreach ($books as $book){
   fputcsv($myfile, $book); 
}
fclose($myfile);
?>