<?php
require_once __DIR__.'/ConexaoBD.php';

class ExperienciaProfissional {
  private int $id = 0;
  private int $idusuario = 0;
  private ?string $inicio = null;
  private ?string $fim = null;
  private string $empresa = '';
  private string $descricao = '';

  public function setID(int $v){$this->id=$v;} public function getID(): int {return $this->id;}
  public function setIdUsuario(int $v){$this->idusuario=$v;} public function getIdUsuario(): int {return $this->idusuario;}
  public function setInicio(?string $v){$this->inicio=$v?:null;} public function getInicio(): ?string {return $this->inicio;}
  public function setFim(?string $v){$this->fim=$v?:null;} public function getFim(): ?string {return $this->fim;}
  public function setEmpresa(string $v){$this->empresa=trim($v);} public function getEmpresa(): string {return $this->empresa;}
  public function setDescricao(string $v){$this->descricao=trim($v);} public function getDescricao(): string {return $this->descricao;}

  public function inserirBD(): bool {
    $conn=(new ConexaoBD())->conectar();
    $sql="INSERT INTO experienciaprofissional (idusuario,inicio,fim,empresa,descricao)
          VALUES (?,?,?,?,?)";
    $stmt=$conn->prepare($sql);
    $stmt->bind_param('issss', $this->idusuario, $this->inicio, $this->fim, $this->empresa, $this->descricao);
    $ok=$stmt->execute(); if($ok) $this->id=(int)$stmt->insert_id;
    $stmt->close(); $conn->close(); return $ok;
  }

  public function excluirBD(int $id): bool {
    $conn=(new ConexaoBD())->conectar();
    $stmt=$conn->prepare("DELETE FROM experienciaprofissional WHERE idexperienciaprofissional=?");
    $stmt->bind_param('i',$id);
    $ok=$stmt->execute();
    $stmt->close(); $conn->close(); return $ok;
  }

  /** @return mysqli_result|null */
  public function listaExperiencias(int $idusuario) {
    $conn=(new ConexaoBD())->conectar();
    $stmt=$conn->prepare("SELECT * FROM experienciaprofissional WHERE idusuario=? ORDER BY inicio DESC");
    $stmt->bind_param('i',$idusuario);
    $stmt->execute();
    $re=$stmt->get_result();
    $stmt->close(); $conn->close();
    return $re;
  }
}
