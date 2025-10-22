<?php
require_once __DIR__.'/ConexaoBD.php';

class Usuario {
  private int $id = 0;
  private string $nome = '';
  private string $cpf = '';
  private ?string $dataNascimento = null; // Y-m-d
  private string $email = '';
  private string $senha = '';

  // getters/setters
  public function getID(): int { return $this->id; }
  public function setID(int $v): void { $this->id = $v; }

  public function getNome(): string { return $this->nome; }
  public function setNome(string $v): void { $this->nome = trim($v); }

  public function getCPF(): string { return $this->cpf; }
  public function setCPF(string $v): void { $this->cpf = preg_replace('/\D+/','',$v); }

  public function getDataNascimento(): ?string { return $this->dataNascimento; }
  public function setDataNascimento(?string $v): void { $this->dataNascimento = $v ?: null; }

  public function getEmail(): string { return $this->email; }
  public function setEmail(string $v): void { $this->email = trim($v); }

  public function getSenha(): string { return $this->senha; }
  public function setSenha(string $v): void { $this->senha = $v; }

  // A11 — inserir / carregar / atualizar
  public function inserirBD(): bool {
    $conn = (new ConexaoBD())->conectar();
    $sql  = "INSERT INTO usuario (nome,cpf,dataNascimento,email,senha)
             VALUES (?,?,?,?,?)";
    $stmt = $conn->prepare($sql);
    $hash = password_hash($this->senha, PASSWORD_DEFAULT);
    $stmt->bind_param('sssss', $this->nome, $this->cpf, $this->dataNascimento, $this->email, $hash);
    $ok = $stmt->execute();
    if ($ok) $this->id = (int)$stmt->insert_id;
    $stmt->close(); $conn->close();
    return $ok;
  }

  public function carregarUsuario(string $cpf): bool {
    $cpf = preg_replace('/\D+/', '', $cpf);
    $conn = (new ConexaoBD())->conectar();
    $stmt = $conn->prepare("SELECT * FROM usuario WHERE cpf=?");
    $stmt->bind_param('s', $cpf);
    $stmt->execute();
    $re = $stmt->get_result();
    $row = $re->fetch_assoc();
    $stmt->close(); $conn->close();

    if ($row) {
      $this->id = (int)$row['idusuario'];
      $this->nome = (string)$row['nome'];
      $this->cpf  = (string)$row['cpf'];
      $this->dataNascimento = $row['dataNascimento'];
      $this->email = (string)$row['email'];
      $this->senha = (string)$row['senha']; // hash
      return true;
    }
    return false;
  }

  public function atualizarBD(): bool {
    $conn = (new ConexaoBD())->conectar();
    $sql = "UPDATE usuario SET nome=?, cpf=?, dataNascimento=?, email=? WHERE idusuario=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ssssi', $this->nome, $this->cpf, $this->dataNascimento, $this->email, $this->id);
    $ok = $stmt->execute();
    $stmt->close(); $conn->close();
    return $ok;
  }
}
