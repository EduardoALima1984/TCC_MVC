<?php
class ConexaoBD {
  private string $host = 'localhost';
  private string $user = 'root';
  private string $pass = '';
  private string $db   = 'projeto_final';

  public function conectar(): mysqli {
    $conn = new mysqli($this->host, $this->user, $this->pass, $this->db);
    if ($conn->connect_error) {
      throw new RuntimeException('Erro ao conectar: ' . $conn->connect_error);
    }
    $conn->set_charset('utf8');
    return $conn;
  }
}
