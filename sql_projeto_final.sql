CREATE SCHEMA IF NOT EXISTS `projeto_final` DEFAULT CHARACTER SET latin1;
USE `projeto_final`;

CREATE TABLE IF NOT EXISTS `usuario` (
  `idusuario` INT AUTO_INCREMENT PRIMARY KEY,
  `nome` VARCHAR(150),
  `cpf`  VARCHAR(11) NOT NULL UNIQUE,
  `dataNascimento` DATE,
  `email` VARCHAR(150),
  `senha` VARCHAR(60)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

CREATE TABLE IF NOT EXISTS `formacaoAcademica` (
  `idformacaoAcademica` INT AUTO_INCREMENT PRIMARY KEY,
  `idusuario` INT NOT NULL,
  `inicio` DATE NOT NULL,
  `fim` DATE NULL,
  `descricao` VARCHAR(150),
  INDEX `IDUSUARIO_idx` (`idusuario`),
  CONSTRAINT `IDUSUARIO` FOREIGN KEY (`idusuario`) REFERENCES `usuario`(`idusuario`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

CREATE TABLE IF NOT EXISTS `experienciaprofissional` (
  `idexperienciaprofissional` INT AUTO_INCREMENT PRIMARY KEY,
  `idusuario` INT NOT NULL,
  `inicio` DATE NULL,
  `fim` DATE NULL,
  `empresa` VARCHAR(45),
  `descricao` VARCHAR(45),
  INDEX `idUser_idx` (`idusuario`),
  CONSTRAINT `idUser` FOREIGN KEY (`idusuario`) REFERENCES `usuario`(`idusuario`)
) ENGINE=InnoDB;