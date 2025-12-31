<?php

$name =trim($_POST["name"]);
$file="name.xls";

$f =fopen($file,"a");
fwrite($f,$name."\n");
fclose($f);

echo("สุขสันวันปีใหม่จากsun:3");
?>