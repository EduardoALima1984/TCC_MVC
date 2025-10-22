<?php
declare(strict_types=1);
require_once 'Aluno.php';
require_once 'Professor.php';

$a = new Aluno('Maria Souza','111.222.333-44');
$a->setCurso('Sistemas de Informação');

$p = new Professor('Carlos Lima','555.666.777-88');
$p->setFormacao('Mestrado em Computação');

echo "<h2>Teste POO — Agenda 09</h2>";
echo "<p><strong>Aluno:</strong> {$a->getNome()} — CPF {$a->getCpf()} — Curso: {$a->getCurso()}</p>";
echo "<p><strong>Professor:</strong> {$p->getNome()} — CPF {$p->getCpf()} — Formação: {$p->getFormacao()}</p>";
