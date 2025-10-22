<?php
require_once __DIR__.'/Model/ConexaoBD.php';

try {
    $conn = (new ConexaoBD())->conectar();
    echo "<h3 style='color:green'>Conexão OK com o banco!</h3>";

    $res = $conn->query("SHOW TABLES");
    echo "<ul>";
    while($r = $res->fetch_row()) echo "<li>{$r[0]}</li>";
    echo "</ul>";
} catch (Throwable $e) {
    echo "<h3 style='color:red'>Erro: ".$e->getMessage()."</h3>";
}
