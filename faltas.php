<?php
$faltas = $_GET['faltas'];
$permitidas = $_GET['permitidas'];

echo $faltas <= $permitidas ? "Aprovado" : "Reporvado por falta";

?>