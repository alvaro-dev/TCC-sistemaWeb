-- MySQL Administrator dump 1.4
--
-- ------------------------------------------------------
-- Server version	5.0.45-community-nt


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;


--
-- Create schema fantasy_db
--

CREATE DATABASE IF NOT EXISTS fantasy_db;
USE fantasy_db;

--
-- Definition of table `adm`
--

DROP TABLE IF EXISTS `adm`;
CREATE TABLE `adm` (
  `adm-cod` int(11) NOT NULL auto_increment,
  `administrador` varchar(30) default NULL,
  `adm-email` varchar(50) default NULL,
  `adm-login` varchar(20) default NULL,
  `adm-senha` varchar(30) default NULL,
  PRIMARY KEY  (`adm-cod`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `adm`
--

/*!40000 ALTER TABLE `adm` DISABLE KEYS */;
INSERT INTO `adm` (`adm-cod`,`administrador`,`adm-email`,`adm-login`,`adm-senha`) VALUES 
 (1,'Alvaro Luiz da Rocha','alvaroluiz_rocha@yahoo.com.br','admin','admin');
/*!40000 ALTER TABLE `adm` ENABLE KEYS */;


--
-- Definition of table `boleto_impresso`
--

DROP TABLE IF EXISTS `boleto_impresso`;
CREATE TABLE `boleto_impresso` (
  `bol-imp` int(11) NOT NULL auto_increment,
  `bol-remet-nome` varchar(40) default NULL,
  `bol-agencia` varchar(20) default NULL,
  `bol-agencia-digito` varchar(20) default NULL,
  `bol-conta` varchar(20) default NULL,
  `bol-conta-digito` varchar(30) default NULL,
  `bol-carteira` varchar(30) default NULL,
  `bol-codigo` varchar(20) default NULL,
  `bol-especie` varchar(20) default NULL,
  `bol-especie_doc` varchar(20) default NULL,
  `bol-instrucao_linha1` varchar(50) default NULL,
  `bol-instrucao_linha2` varchar(50) default NULL,
  `bol-instrucao_linha3` varchar(50) default NULL,
  `bol-instrucao_linha4` varchar(50) default NULL,
  `ped-cod` varchar(50) default NULL,
  `bol-linha_digitavel` varchar(200) default NULL,
  `bol-valor_imp` float default NULL,
  `bol-sacado` varchar(40) default NULL,
  `bol-endereco1` varchar(60) default NULL,
  `bol-endereco2` varchar(60) default NULL,
  `bol-data_imp` varchar(20) default NULL,
  `bol-data_venc` varchar(20) default NULL,
  `bol-status` varchar(10) default NULL,
  `bol-cliente` varchar(40) default NULL,
  PRIMARY KEY  (`bol-imp`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `boleto_impresso`
--

/*!40000 ALTER TABLE `boleto_impresso` DISABLE KEYS */;
INSERT INTO `boleto_impresso` (`bol-imp`,`bol-remet-nome`,`bol-agencia`,`bol-agencia-digito`,`bol-conta`,`bol-conta-digito`,`bol-carteira`,`bol-codigo`,`bol-especie`,`bol-especie_doc`,`bol-instrucao_linha1`,`bol-instrucao_linha2`,`bol-instrucao_linha3`,`bol-instrucao_linha4`,`ped-cod`,`bol-linha_digitavel`,`bol-valor_imp`,`bol-sacado`,`bol-endereco1`,`bol-endereco2`,`bol-data_imp`,`bol-data_venc`,`bol-status`,`bol-cliente`) VALUES 
 (1,NULL,NULL,NULL,NULL,NULL,NULL,'1',NULL,NULL,NULL,NULL,NULL,NULL,'1','00190.00009 00000.100008 00000.0000 7 38910000000521',521,'teste','  Donato Antonio da Silveira','11','28-05-2008','02/06/2008',NULL,'1'),
 (2,NULL,NULL,NULL,NULL,NULL,NULL,'1',NULL,NULL,NULL,NULL,NULL,NULL,'1','00190.00009 00000.100008 00000.0000 8 38920000001868',1868,'teste',' Donato Antonio da Silveira','11','29-05-2008','03-06-2008',NULL,'1'),
 (3,NULL,NULL,NULL,NULL,NULL,NULL,'1',NULL,NULL,NULL,NULL,NULL,NULL,'1','00190.00009 00000.100008 00000.0000 4 38920000001800',1800,'alvaro rocha',' Rua Ficticia','45','29-05-2008','03/06/2008',NULL,'2');
/*!40000 ALTER TABLE `boleto_impresso` ENABLE KEYS */;


--
-- Definition of table `categorias`
--

DROP TABLE IF EXISTS `categorias`;
CREATE TABLE `categorias` (
  `categ_cod` int(11) NOT NULL auto_increment,
  `categ_desc` varchar(50) default NULL,
  PRIMARY KEY  (`categ_cod`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `categorias`
--

/*!40000 ALTER TABLE `categorias` DISABLE KEYS */;
INSERT INTO `categorias` (`categ_cod`,`categ_desc`) VALUES 
 (1,'eletro'),
 (2,'calc'),
 (3,'vestuario'),
 (4,'cama, mesa e banho');
/*!40000 ALTER TABLE `categorias` ENABLE KEYS */;


--
-- Definition of table `clientes`
--

DROP TABLE IF EXISTS `clientes`;
CREATE TABLE `clientes` (
  `cli_cod` int(11) unsigned NOT NULL auto_increment,
  `cli_nome` varchar(40) default NULL,
  `cli_email` varchar(60) default NULL,
  `cli_email_sec` varchar(60) default NULL,
  `cli_senha` varchar(30) default NULL,
  `cli_dica_senha` varchar(50) default NULL,
  `cli_cpf` bigint(20) default NULL,
  `cli_rg` int(20) default NULL,
  `cli_dt_nasc` varchar(10) default NULL,
  `cli_tel1` varchar(15) default NULL,
  `cli_tel2` varchar(15) default NULL,
  `cli_end` varchar(60) default NULL,
  `cli_num` mediumint(9) default NULL,
  `cli_compl` varchar(15) default NULL,
  `cli_bairro` varchar(30) default NULL,
  `cli_cep` mediumint(9) default NULL,
  `cli_cid` varchar(30) default NULL,
  `cli_est` varchar(2) default NULL,
  `cli_flag_env_prom` varchar(1) default NULL,
  PRIMARY KEY  (`cli_cod`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `clientes`
--

/*!40000 ALTER TABLE `clientes` DISABLE KEYS */;
INSERT INTO `clientes` (`cli_cod`,`cli_nome`,`cli_email`,`cli_email_sec`,`cli_senha`,`cli_dica_senha`,`cli_cpf`,`cli_rg`,`cli_dt_nasc`,`cli_tel1`,`cli_tel2`,`cli_end`,`cli_num`,`cli_compl`,`cli_bairro`,`cli_cep`,`cli_cid`,`cli_est`,`cli_flag_env_prom`) VALUES 
 (2,'alvaro rocha','al@e.com','alr@email.com.br','123','nenhum',45456456,45456456,'1985-02-04','23','12321232','Rua Ficticia',231,'45','Vila M',12321,'Fantasia','RN','S'),
 (3,'paulo silveira','ph@em.c','ps@email.com.br','asd','todos',1312321321,32131321,'1999-04-07','23','3','323',23,'232','2',34,'23','MG',NULL),
 (4,'a','1','1','1','1',1,1,'1','1','1','1',1,'1','1',1,'1','AC',''),
 (5,'a','687','786','87','786',56878767867,78675645,'6','9798798797','7878979878','6876',76878,'6876','8768',97987,'76','AC','S'),
 (6,'tyu','78','6','786','67',6786,6876,'786','7','87','78',678,'6','876',876,'87','AC',''),
 (7,'tuy','76','765','76','765',675765,5765,'675','76','765','5',765,'76','576',76576,'57','AC',''),
 (8,'y','89','987','897','787',897,787,'897','89','78789','89',789,'787','987',7,'89','AC',''),
 (9,'a','7987','897','89','7',8,7897,'789','789','789','789',787,'897','98',87,'7','AC','');
/*!40000 ALTER TABLE `clientes` ENABLE KEYS */;


--
-- Definition of table `config_boleto`
--

DROP TABLE IF EXISTS `config_boleto`;
CREATE TABLE `config_boleto` (
  `Prim` int(11) NOT NULL auto_increment,
  `agencia_digito` varchar(20) default NULL,
  `agencia` varchar(20) default NULL,
  `conta` varchar(20) default NULL,
  `conta_digito` varchar(20) default NULL,
  `especie` varchar(20) default NULL,
  `especie_doc` varchar(20) default NULL,
  `carteira` varchar(20) default NULL,
  `codigo` varchar(20) default NULL,
  `convenio` varchar(20) default NULL,
  `contrato` varchar(20) default NULL,
  `remetente_cnpj` varchar(20) default NULL,
  `remetente_endereco` varchar(50) default NULL,
  `remetente_cidade` varchar(20) default NULL,
  `remetente_cep` varchar(20) default NULL,
  `remetente_uf` varchar(10) default NULL,
  `remetente_bairro` varchar(20) default NULL,
  `remetente_numero` varchar(10) default NULL,
  `remetente_complemento` varchar(10) default NULL,
  `remetente_nome` varchar(30) default NULL,
  `instrucao_linha1` varchar(200) default NULL,
  `instrucao_linha2` varchar(200) default NULL,
  `instrucao_linha3` varchar(200) default NULL,
  `instrucao_linha4` varchar(200) default NULL,
  `instrucao_linha5` varchar(200) default NULL,
  PRIMARY KEY  (`Prim`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `config_boleto`
--

/*!40000 ALTER TABLE `config_boleto` DISABLE KEYS */;
/*!40000 ALTER TABLE `config_boleto` ENABLE KEYS */;


--
-- Definition of table `formapagamento`
--

DROP TABLE IF EXISTS `formapagamento`;
CREATE TABLE `formapagamento` (
  `formpag-cod` int(11) NOT NULL auto_increment,
  `formpag-desc` varchar(50) default NULL,
  PRIMARY KEY  (`formpag-cod`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `formapagamento`
--

/*!40000 ALTER TABLE `formapagamento` DISABLE KEYS */;
INSERT INTO `formapagamento` (`formpag-cod`,`formpag-desc`) VALUES 
 (1,'Boleto Bancario'),
 (2,'Cartão de Credito');
/*!40000 ALTER TABLE `formapagamento` ENABLE KEYS */;


--
-- Definition of table `pedidos`
--

DROP TABLE IF EXISTS `pedidos`;
CREATE TABLE `pedidos` (
  `ped-cod` int(11) NOT NULL auto_increment,
  `prod-cod` int(11) default NULL,
  `ped-qtde` int(11) default NULL,
  PRIMARY KEY  (`ped-cod`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `pedidos`
--

/*!40000 ALTER TABLE `pedidos` DISABLE KEYS */;
INSERT INTO `pedidos` (`ped-cod`,`prod-cod`,`ped-qtde`) VALUES 
 (1,2,1);
/*!40000 ALTER TABLE `pedidos` ENABLE KEYS */;


--
-- Definition of table `pedidos_cliente`
--

DROP TABLE IF EXISTS `pedidos_cliente`;
CREATE TABLE `pedidos_cliente` (
  `pedcli-cod` int(11) NOT NULL auto_increment,
  `cli-cod` int(11) default NULL,
  `formpag-cod` int(11) default NULL,
  `ped-cod` int(11) NOT NULL,
  `pedcli-end` varchar(60) default NULL,
  `pedcli-num` varchar(5) default NULL,
  `pedcli-comple` varchar(15) default NULL,
  `pedcli-bairro` varchar(20) default NULL,
  `pedcli-cid` varchar(30) default NULL,
  `pedcli-est` varchar(2) default NULL,
  `pedcli-tel` int(11) default NULL,
  `pedcli-cep` varchar(8) default NULL,
  `pedcli-dt-ped` date default NULL,
  `pedcli-vlr-fret` float default NULL,
  `pedcli-cupom-descont` float default '0',
  `pedcli-vlr-total` float default NULL,
  `pedcli-flag-present` varchar(1) default NULL,
  `pedcli-flag-sit` varchar(1) default NULL,
  `pedcli-ipcliente` varchar(15) default NULL,
  `pedcli-info` varchar(90) default NULL,
  PRIMARY KEY  (`pedcli-cod`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `pedidos_cliente`
--

/*!40000 ALTER TABLE `pedidos_cliente` DISABLE KEYS */;
INSERT INTO `pedidos_cliente` (`pedcli-cod`,`cli-cod`,`formpag-cod`,`ped-cod`,`pedcli-end`,`pedcli-num`,`pedcli-comple`,`pedcli-bairro`,`pedcli-cid`,`pedcli-est`,`pedcli-tel`,`pedcli-cep`,`pedcli-dt-ped`,`pedcli-vlr-fret`,`pedcli-cupom-descont`,`pedcli-vlr-total`,`pedcli-flag-present`,`pedcli-flag-sit`,`pedcli-ipcliente`,`pedcli-info`) VALUES 
 (1,2,1,1,'rua','231','45','Vila M','Fantasia','RN',12321232,'12321','2008-12-10',10.59,2.59,999.99,'S','1','127.0.0.1','Classe A');
/*!40000 ALTER TABLE `pedidos_cliente` ENABLE KEYS */;


--
-- Definition of table `produtos`
--

DROP TABLE IF EXISTS `produtos`;
CREATE TABLE `produtos` (
  `prod_cod` int(11) NOT NULL auto_increment,
  `categ_cod` int(11) NOT NULL,
  `prod_nome` varchar(30) default NULL,
  `prod_desc` text,
  `prod_qtd_estoq` smallint(6) default NULL,
  `prod_qdt_estoq_min` tinyint(4) default NULL,
  `prod_peso` float(7,2) default NULL,
  `prod_preco` float(7,2) default NULL,
  `prod_preco_promo` float(7,2) default NULL,
  `prod_flag_dest` varchar(1) default NULL,
  `prod_img_princ` varchar(90) default NULL,
  `prod_genero` varchar(20) default NULL,
  PRIMARY KEY  (`prod_cod`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `produtos`
--

/*!40000 ALTER TABLE `produtos` DISABLE KEYS */;
INSERT INTO `produtos` (`prod_cod`,`categ_cod`,`prod_nome`,`prod_desc`,`prod_qtd_estoq`,`prod_qdt_estoq_min`,`prod_peso`,`prod_preco`,`prod_preco_promo`,`prod_flag_dest`,`prod_img_princ`,`prod_genero`) VALUES 
 (1,4,'Travesseiros Pluma','tenha uma boa noite',NULL,NULL,1.00,12.90,NULL,NULL,'imagem_1202340416.jpg','travesseiros'),
 (2,3,'Malhafim Blusas','comentario sobre a blusa',NULL,NULL,1.00,22.45,NULL,'1','imagem_1202328338.jpg','blusas'),
 (3,1,'Comp. one','210 GB dsdsMB placa mae opsss',NULL,NULL,12.00,1459.46,1298.99,NULL,'imagem_1202339691.jpg','inf'),
 (4,2,'Tenis WorldStars','descrição do worrrrld strarssss',NULL,NULL,0.00,56.97,30.56,'1','imagem_1202441447.jpg','tenis'),
 (5,1,'Cpu two','cpu 1024 gb 80 hd placa video g-force 5300',NULL,NULL,16.00,1800.99,NULL,'1','imagem_1202340565.jpg','inf'),
 (6,1,'maq. digital','cartao mem.',NULL,NULL,4.00,499.59,380.88,'1','imagem_1202356793.jpg','inf');
/*!40000 ALTER TABLE `produtos` ENABLE KEYS */;




/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
