-- Sistema de backup Equipe Fantasy E-Commerce
-- Servidor: localhost
-- Banco de dados: fantasy_db
-- Data backup: 20/11/2008 21:49:01
-- Versao MySQL: 5.0.51
-- Versao PHP: 5.2.5

CREATE DATABASE IF NOT EXISTS `fantasy_db`;
USE `fantasy_db`;

-- Estrutura da tabela permisao_usu

DROP TABLE IF EXISTS permisao_usu;
CREATE TABLE permisao_usu (
	pu_id int(10) unsigned zerofill NOT NULL auto_increment,
	cli_cod int(10) unsigned zerofill default NULL,
	itemid int(10) unsigned zerofill default NULL,
	pu_info varchar(15) default NULL,
	PRIMARY KEY	(pu_id)
) ENGINE=MyISAM AUTO_INCREMENT=22 DEFAULT CHARSET=latin1 AUTO_INCREMENT=22;

INSERT INTO permisao_usu (pu_id, cli_cod, itemid, pu_info) VALUES ("0000000001", "0000000001", "0000000015", "gerar backup");
INSERT INTO permisao_usu (pu_id, cli_cod, itemid, pu_info) VALUES ("0000000002", "0000000001", "0000000016", "adm banco");
INSERT INTO permisao_usu (pu_id, cli_cod, itemid, pu_info) VALUES ("0000000003", "0000000001", "0000000052", "permissao");
INSERT INTO permisao_usu (pu_id, cli_cod, itemid, pu_info) VALUES ("0000000014", "0000000001", "0000000013", "");
INSERT INTO permisao_usu (pu_id, cli_cod, itemid, pu_info) VALUES ("0000000015", "0000000001", "0000000021", "");
INSERT INTO permisao_usu (pu_id, cli_cod, itemid, pu_info) VALUES ("0000000017", "0000000002", "0000000052", "");
INSERT INTO permisao_usu (pu_id, cli_cod, itemid, pu_info) VALUES ("0000000018", "0000000001", "0000000019", "");
INSERT INTO permisao_usu (pu_id, cli_cod, itemid, pu_info) VALUES ("0000000019", "0000000001", "0000000004", "");
INSERT INTO permisao_usu (pu_id, cli_cod, itemid, pu_info) VALUES ("0000000020", "0000000002", "0000000019", "");
INSERT INTO permisao_usu (pu_id, cli_cod, itemid, pu_info) VALUES ("0000000021", "0000000002", "0000000004", "");

