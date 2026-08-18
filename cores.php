<?php
$nome = $_GET['nome'] ?? "Fulano";
$cor = $_GET['cor'] ?? "black";

echo "<p style = 'background-color: $cor;'> $nome</p>";


?>