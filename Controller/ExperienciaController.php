<?php
require_once __DIR__.'/../Model/ExperienciaProfissional.php';

class ExperienciaController {
  public function add(int $idusuario, array $post): bool {
    $m = new ExperienciaProfissional();
    $m->setIdUsuario($idusuario);
    $m->setInicio($post['inicio'] ?? null);
    $m->setFim($post['fim'] ?? null);
    $m->setEmpresa($post['empresa'] ?? '');
    $m->setDescricao($post['descricao'] ?? '');
    return $m->inserirBD();
  }

  public function remove(int $id): bool {
    $m = new ExperienciaProfissional(); return $m->excluirBD($id);
  }

  public function listar(int $idusuario): array {
    $m = new ExperienciaProfissional();
    $re = $m->listaExperiencias($idusuario);
    $itens=[]; if($re){ while($r=$re->fetch_assoc()) $itens[]=$r; }
    return $itens;
  }
}
