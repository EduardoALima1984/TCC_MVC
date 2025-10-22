<?php
declare(strict_types=1);

class Pessoa {
  protected string $nome;
  protected string $cpf;

  public function __construct(string $nome = '', string $cpf = '') {
    $this->setNome($nome);
    $this->setCpf($cpf);
  }

  public function getNome(): string { return $this->nome; }
  public function setNome(string $nome): void { $this->nome = trim($nome); }

  public function getCpf(): string { return $this->cpf; }
  public function setCpf(string $cpf): void { $this->cpf = preg_replace('/\D+/','', $cpf); }
}