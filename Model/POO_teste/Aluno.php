<?php
declare(strict_types=1);
require_once 'Pessoa.php';

class Aluno extends Pessoa {
  private string $curso = '';

  public function getCurso(): string { return $this->curso; }
  public function setCurso(string $curso): void { $this->curso = trim($curso); }
}