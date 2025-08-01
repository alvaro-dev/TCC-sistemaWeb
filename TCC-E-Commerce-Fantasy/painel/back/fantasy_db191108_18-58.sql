-- Sistema de backup Equipe Fantasy E-Commerce
-- Servidor: localhost
-- Banco de dados: fantasy_db
-- Data backup: 19/11/2008 18:58:58
-- Versao MySQL: 5.0.51
-- Versao PHP: 5.2.5

CREATE DATABASE IF NOT EXISTS `fantasy_db`;
USE `fantasy_db`;

-- Estrutura da tabela adm

DROP TABLE IF EXISTS adm;
CREATE TABLE adm (
	adm_cod int(11) NOT NULL auto_increment,
	nome varchar(30) default NULL,
	email varchar(50) default NULL,
	login varchar(20) default NULL,
	senha varchar(30) default NULL,
	tipo_perm varchar(10) default NULL,
	PRIMARY KEY	(adm_cod),
	UNIQUE KEY email (email)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=latin1 AUTO_INCREMENT=3;

INSERT INTO adm (adm_cod, nome, email, login, senha, tipo_perm) VALUES ("1", "Alvaro Luiz Rocha", "alvaroluiz_rocha@yahoo.com.br", "adm", "123456", "1");
INSERT INTO adm (adm_cod, nome, email, login, senha, tipo_perm) VALUES ("2", "Pedro", "", "", "", "2");

