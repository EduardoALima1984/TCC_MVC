<?php
require_once __DIR__.'/../Model/Usuario.php';

class UsuarioController {

  // Primeiro acesso (form: txtNome, txtCPF, txtEmail, txtSenha)
  public function cadastrar(array $post): bool {
    $u = new Usuario();
    $u->setNome(trim($post['txtNome'] ?? $post['nome'] ?? ''));
    // CPF só dígitos
    $u->setCPF(preg_replace('/\D+/', '', (string)($post['txtCPF'] ?? $post['cpf'] ?? '')));
    $u->setEmail(trim($post['txtEmail'] ?? $post['email'] ?? ''));
    $u->setSenha((string)($post['txtSenha'] ?? $post['senha'] ?? '')); // o Model deve fazer o hash
    return $u->inserirBD();
  }

  // Login por CPF + senha
  public function login(string $cpf, string $Senha): ?array {
    $u = new Usuario();
    $cpf = preg_replace('/\D+/', '', $cpf);
    if ($u->carregarUsuario($cpf)) {
      if (password_verify($Senha, $u->getSenha())) {
        return ['id'=>$u->getID(), 'nome'=>$u->getNome(), 'cpf'=>$u->getCPF()];
      }
    }
    return null;
  }

  // Atualização de dados pessoais (view principal.php)
  public function atualizar(array $post): bool {
    $u = new Usuario();

    // mapeia nomes vindos do formulário
    $id    = (int)($post['txtID'] ?? $post['idusuario'] ?? 0);
    $nome  = trim((string)($post['txtNome'] ?? $post['nome'] ?? ''));
    $cpf   = preg_replace('/\D+/', '', (string)($post['txtCPF'] ?? $post['cpf'] ?? ''));
    $email = trim((string)($post['txtEmail'] ?? $post['email'] ?? ''));
    // <input type="date"> chega como YYYY-MM-DD
    $data  = (string)($post['txtData'] ?? $post['dataNascimento'] ?? '');

    if ($id <= 0) return false;
    if ($nome === '') return false;
    if ($cpf !== '' && !preg_match('/^\d{11}$/', $cpf)) return false;
    if ($data === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $data)) {
      $data = null; // permite deixar sem data
    }

    $u->setID($id);
    $u->setNome($nome);
    $u->setCPF($cpf);
    $u->setEmail($email);
    $u->setDataNascimento($data);

    return $u->atualizarBD(); // deve dar true mesmo se não alterou linhas
  }
}
