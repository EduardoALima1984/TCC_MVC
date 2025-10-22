<?php
declare(strict_types=1);
require_once 'Pessoa.php';

class Professor extends Pessoa {
  private string $formacao = '';

  public function getFormacao(): string { return $this->formacao; }
  public function setFormacao(string $formacao): void { $this->formacao = trim($formacao); }
}
