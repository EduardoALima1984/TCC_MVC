<?php
require_once __DIR__.'/../Model/FormacaoAcad.php';

class FormacaoController {

  public function add(int $idusuario, array $post): bool {
    // Lê os nomes de campo usados na tela principal:
    $inicio = trim($post['txtInicioFA'] ?? '');
    $fim    = trim($post['txtFimFA'] ?? '');
    $desc   = trim($post['txtDescricao'] ?? '');

   
    if ($inicio === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $inicio)) {
      return false;
    }
    
    if ($fim === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $fim)) {
      $fim = null;
    }

    $m = new FormacaoAcad();
    $m->setIdUsuario($idusuario);
    $m->setInicio($inicio);
    $m->setFim($fim);
    $m->setDescricao($desc);
    return $m->inserirBD();
  }

  
  public function remove(int $id, ?int $idusuario = null): bool {
   
    if ($idusuario === null) {
      $m = new FormacaoAcad();
      return $m->excluirBD($id);
    }

    
    $m = new FormacaoAcad();
    return $m->excluirBD($id);
  }

  /** @return array<int,array<string,mixed>> */
  public function listar(int $idusuario): array {
    $m = new FormacaoAcad();
    $re = $m->listaFormacoes($idusuario);

   
    if (is_array($re)) return $re;

    $itens = [];
    if ($re && method_exists($re, 'fetch_assoc')) {
      while ($r = $re->fetch_assoc()) $itens[] = $r;
    }
    return $itens;
  }
}