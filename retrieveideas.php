<?php
 
$pdo=new pdo("mysql:dbname=if0_37143728_appideasdatabase;host=sql110.infinityfree.com","if0_37143728","V9cZFLVNKuT1Z");

$capture=$pdo->prepare("SELECT appideas FROM App_ideas_table ORDER BY no DESC");
$capture->execute();

$display=$capture->fetchAll();

echo json_encode($display);
?>


