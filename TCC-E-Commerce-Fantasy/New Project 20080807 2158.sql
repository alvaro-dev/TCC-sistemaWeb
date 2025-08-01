-- MySQL Administrator dump 1.4
--
-- ------------------------------------------------------
-- Server version	5.0.51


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
  `adm_cod` int(11) NOT NULL auto_increment,
  `nome` varchar(30) default NULL,
  `email` varchar(50) default NULL,
  `login` varchar(20) default NULL,
  `senha` varchar(30) default NULL,
  PRIMARY KEY  (`adm_cod`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `adm`
--

/*!40000 ALTER TABLE `adm` DISABLE KEYS */;
INSERT INTO `adm` (`adm_cod`,`nome`,`email`,`login`,`senha`) VALUES 
 (1,'Alvaro Luiz Rocha','alvaroluiz_rocha@yahoo.com.br','admn','adm123');
/*!40000 ALTER TABLE `adm` ENABLE KEYS */;


--
-- Definition of table `boleto_banco`
--

DROP TABLE IF EXISTS `boleto_banco`;
CREATE TABLE `boleto_banco` (
  `bc_cod` varchar(3) NOT NULL,
  `bc_codigobanco` varchar(7) default NULL,
  `bc_codigo_banco_com_dv` varchar(7) default NULL,
  `bc_nummoeda` varchar(7) default NULL,
  `bc_agencia` varchar(13) default NULL,
  `bc_agencia_dv` varchar(10) default NULL,
  `bc_codigo_cedente` varchar(13) default NULL,
  `bc_codigo_cliente` varchar(13) default NULL,
  `bc_conta` varchar(13) default NULL,
  `bc_conta_dv` varchar(10) default NULL,
  `bc_conta_cedente` varchar(13) default NULL,
  `bc_conta_cedente_dv` varchar(10) default NULL,
  `bc_carteira` varchar(13) default NULL,
  `bc_convenio` varchar(13) default NULL,
  `bc_contrato` varchar(13) default NULL,
  `bc_tipo_cobranca` varchar(10) default NULL,
  `bc_variacao_carteira` varchar(13) default NULL,
  PRIMARY KEY  (`bc_cod`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `boleto_banco`
--

/*!40000 ALTER TABLE `boleto_banco` DISABLE KEYS */;
INSERT INTO `boleto_banco` (`bc_cod`,`bc_codigobanco`,`bc_codigo_banco_com_dv`,`bc_nummoeda`,`bc_agencia`,`bc_agencia_dv`,`bc_codigo_cedente`,`bc_codigo_cliente`,`bc_conta`,`bc_conta_dv`,`bc_conta_cedente`,`bc_conta_cedente_dv`,`bc_carteira`,`bc_convenio`,`bc_contrato`,`bc_tipo_cobranca`,`bc_variacao_carteira`) VALUES 
 ('BRE','359',NULL,'9','1234','',NULL,NULL,'0012345',NULL,NULL,NULL,'57',NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `boleto_banco` ENABLE KEYS */;


--
-- Definition of table `boleto_conf`
--

DROP TABLE IF EXISTS `boleto_conf`;
CREATE TABLE `boleto_conf` (
  `cb_cod` int(11) unsigned NOT NULL auto_increment,
  `bc_cod` varchar(3) default NULL,
  `cb_dias_de_prazo_para_pagamento` smallint(6) default NULL,
  `cb_taxa_boleto` float(6,2) default NULL,
  `cb_nosso_numero` varchar(13) default NULL,
  `cb_demonstrativo1` varchar(50) default NULL,
  `cb_demonstrativo2` varchar(50) default NULL,
  `cb_demonstrativo3` varchar(50) default NULL,
  `cb_instrucoes1` varchar(50) default NULL,
  `cb_instrucoes2` varchar(50) default NULL,
  `cb_instrucoes3` varchar(50) default NULL,
  `cb_instrucoes4` varchar(50) default NULL,
  `cb_quantidade` varchar(7) default NULL,
  `cb_valor_unitario` varchar(11) default NULL,
  `cb_aceite` varchar(1) default NULL,
  `cb_uso_banco` varchar(30) default NULL,
  `cb_especie` varchar(5) default NULL,
  `cb_especie_doc` varchar(5) default NULL,
  PRIMARY KEY  (`cb_cod`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `boleto_conf`
--

/*!40000 ALTER TABLE `boleto_conf` DISABLE KEYS */;
INSERT INTO `boleto_conf` (`cb_cod`,`bc_cod`,`cb_dias_de_prazo_para_pagamento`,`cb_taxa_boleto`,`cb_nosso_numero`,`cb_demonstrativo1`,`cb_demonstrativo2`,`cb_demonstrativo3`,`cb_instrucoes1`,`cb_instrucoes2`,`cb_instrucoes3`,`cb_instrucoes4`,`cb_quantidade`,`cb_valor_unitario`,`cb_aceite`,`cb_uso_banco`,`cb_especie`,`cb_especie_doc`) VALUES 
 (1,'BRE',5,2.95,'0000000654321','Pagamento de Compra na Loja Virtual Fantasy E-Comm','Mensalidade referente a Taxa bancária - R$ ','Fantasy E-Commerce - http://www.fantasy.com.br','- Sr. Caixa, cobrar multa de 2% após o vencimento','- Receber até 10 dias após o vencimento','- Em caso de dúvidas entre em contato conosco: equ','&nbsp; Emitido pelo sistema Projeto Boleto Fantasy',NULL,NULL,'N',NULL,'R$','12');
/*!40000 ALTER TABLE `boleto_conf` ENABLE KEYS */;


--
-- Definition of table `boletos`
--

DROP TABLE IF EXISTS `boletos`;
CREATE TABLE `boletos` (
  `b_numero_documento` int(11) unsigned NOT NULL auto_increment,
  `ped_cli_cod` int(11) unsigned NOT NULL,
  `bc_cod` varchar(3) default NULL,
  `b_data_vencimento` varchar(10) default NULL,
  `b_data_documento` varchar(10) default NULL,
  `b_data_processamento` varchar(10) default NULL,
  `b_valor_cobrado` float(11,2) default NULL,
  `b_valor_boleto` float(11,2) default NULL,
  `b_sacado` varchar(50) default NULL,
  `b_endereco1` varchar(60) default NULL,
  `b_endereco2` varchar(60) default NULL,
  `b_codigo_barras` varchar(100) default NULL,
  `b_linha_digitavel` varchar(100) default NULL,
  `b_agencia_codigo` varchar(60) default NULL,
  PRIMARY KEY  (`b_numero_documento`)
) ENGINE=MyISAM AUTO_INCREMENT=78 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `boletos`
--

/*!40000 ALTER TABLE `boletos` DISABLE KEYS */;
INSERT INTO `boletos` (`b_numero_documento`,`ped_cli_cod`,`bc_cod`,`b_data_vencimento`,`b_data_documento`,`b_data_processamento`,`b_valor_cobrado`,`b_valor_boleto`,`b_sacado`,`b_endereco1`,`b_endereco2`,`b_codigo_barras`,`b_linha_digitavel`,`b_agencia_codigo`) VALUES 
 (71,114,'BRE','04/08/2008','30/07/2008','30/07/2008',28.00,30.95,'Alvaro Luiz da Rocha','357','','3599139540000030.951234001234570000000654321','35991.23407 01234.570008 00006.543219 1 39540000030.95','1234/0012345/7'),
 (72,115,'BRE','04/08/2008','30/07/2008','30/07/2008',22.00,24.95,'Alvaro Luiz da Rocha','357','','3599539540000024.951234001234570000000654321','35991.23407 01234.570008 00006.543219 5 39540000024.95','1234/0012345/7'),
 (73,116,'BRE',NULL,NULL,NULL,56.00,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
 (74,117,'BRE',NULL,NULL,NULL,56.00,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
 (75,118,'BRE','04/08/2008','30/07/2008','30/07/2008',56.00,58.95,'Paulo Henrique da Silveira','68','ap. 34','3599439540000058.951234001234570000000654321','35991.23407 01234.570008 00006.543219 4 39540000058.95','1234/0012345/7'),
 (76,119,'BRE','11/08/2008','06/08/2008','06/08/2008',30.00,32.95,'Alvaro Luiz','357','','3599839610000032.951234001234570000000654321','35991.23407 01234.570008 00006.543219 8 39610000032.95','1234/0012345/7');
INSERT INTO `boletos` (`b_numero_documento`,`ped_cli_cod`,`bc_cod`,`b_data_vencimento`,`b_data_documento`,`b_data_processamento`,`b_valor_cobrado`,`b_valor_boleto`,`b_sacado`,`b_endereco1`,`b_endereco2`,`b_codigo_barras`,`b_linha_digitavel`,`b_agencia_codigo`) VALUES 
 (77,125,'BRE','12/08/2008','07/08/2008','07/08/2008',91.00,93.95,'Alvaro Luiz','357','','3599139620000093.951234001234570000000654321','35991.23407 01234.570008 00006.543219 1 39620000093.95','1234/0012345/7');
/*!40000 ALTER TABLE `boletos` ENABLE KEYS */;


--
-- Definition of table `categorias`
--

DROP TABLE IF EXISTS `categorias`;
CREATE TABLE `categorias` (
  `categ_cod` int(11) NOT NULL auto_increment,
  `categ_desc` varchar(50) default NULL,
  PRIMARY KEY  (`categ_cod`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `categorias`
--

/*!40000 ALTER TABLE `categorias` DISABLE KEYS */;
INSERT INTO `categorias` (`categ_cod`,`categ_desc`) VALUES 
 (1,'eletro'),
 (2,'calc'),
 (3,'vestuario'),
 (4,'cama, mesa e banho'),
 (5,'Descon'),
 (6,'Utilitarios');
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
  `cli_cpf` bigint(14) default NULL,
  `cli_rg` int(12) default NULL,
  `cli_dt_nasc` varchar(10) default NULL,
  `cli_tel1` varchar(15) default NULL,
  `cli_tel2` varchar(15) default NULL,
  `cli_end` varchar(50) default NULL,
  `cli_num` varchar(10) default NULL,
  `cli_compl` varchar(15) default NULL,
  `cli_bairro` varchar(25) default NULL,
  `cli_cep` varchar(9) default NULL,
  `cli_cid` varchar(25) default NULL,
  `cli_est` varchar(2) default NULL,
  `cli_flag_env_prom` varchar(1) default NULL,
  PRIMARY KEY  (`cli_cod`)
) ENGINE=MyISAM AUTO_INCREMENT=46 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `clientes`
--

/*!40000 ALTER TABLE `clientes` DISABLE KEYS */;
INSERT INTO `clientes` (`cli_cod`,`cli_nome`,`cli_email`,`cli_email_sec`,`cli_senha`,`cli_dica_senha`,`cli_cpf`,`cli_rg`,`cli_dt_nasc`,`cli_tel1`,`cli_tel2`,`cli_end`,`cli_num`,`cli_compl`,`cli_bairro`,`cli_cep`,`cli_cid`,`cli_est`,`cli_flag_env_prom`) VALUES 
 (42,'','','','123','nada',0,0,'','','','','','','','','','',''),
 (43,'Paulo Henrique da Silveira','pauloironmaiden@yahoo.com.br','paulo@email.com.br','asd','ok',61427,12653,'04/02/1985','(35)9102-0309','','Rua Ficticia','68','ap. 34','Praião','37410-000','São Gonçalo do Sapucai','MG',''),
 (45,'Alvaro Luiz','alvaroluiz_rocha@yahoo.com.br','alr@email.com.br','123456','',61427,112653,'04/02/1984','(35)3346-1711','','Rua Donato Antonio da Silveira','357','','Vila Magalhaes','37445-000','Cruzilia','MG','S');
/*!40000 ALTER TABLE `clientes` ENABLE KEYS */;


--
-- Definition of table `empresa`
--

DROP TABLE IF EXISTS `empresa`;
CREATE TABLE `empresa` (
  `e_cod` varchar(3) NOT NULL,
  `e_identificacao` varchar(30) default NULL,
  `e_cpf_cnpj` varchar(18) default NULL,
  `e_endereco` varchar(50) default NULL,
  `e_cidade_uf` varchar(22) default NULL,
  `e_cedente` varchar(40) default NULL,
  `e_titulo_site` varchar(40) default NULL,
  `e_site` varchar(60) default NULL,
  `e_url_site` varchar(60) default NULL,
  `e_email_compra` varchar(60) default NULL,
  `e_email_site` varchar(60) default NULL,
  `e_cep_origem` varchar(9) default NULL,
  PRIMARY KEY  (`e_cod`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `empresa`
--

/*!40000 ALTER TABLE `empresa` DISABLE KEYS */;
INSERT INTO `empresa` (`e_cod`,`e_identificacao`,`e_cpf_cnpj`,`e_endereco`,`e_cidade_uf`,`e_cedente`,`e_titulo_site`,`e_site`,`e_url_site`,`e_email_compra`,`e_email_site`,`e_cep_origem`) VALUES 
 ('fec','BoletoPhp - Código Aberto de S','06246612354','Rua Central, 123','Cruzilia - MG','Alvaro Luiz da Rocha','\'..:: Fantasy e-commerce ::..\'','Fantasy e-commerce','http://www.fantasy.com.br','alvaroluiz_rocha@yahoo.com.br','alvaroluiz_rocha@yahoo.com.br','37445-000');
/*!40000 ALTER TABLE `empresa` ENABLE KEYS */;


--
-- Definition of table `formapagamento`
--

DROP TABLE IF EXISTS `formapagamento`;
CREATE TABLE `formapagamento` (
  `formpag_cod` int(11) NOT NULL auto_increment,
  `formpag_desc` varchar(50) default NULL,
  PRIMARY KEY  (`formpag_cod`)
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `formapagamento`
--

/*!40000 ALTER TABLE `formapagamento` DISABLE KEYS */;
INSERT INTO `formapagamento` (`formpag_cod`,`formpag_desc`) VALUES 
 (1,'Boleto Bancario'),
 (2,'Cartão de Credito');
/*!40000 ALTER TABLE `formapagamento` ENABLE KEYS */;


--
-- Definition of table `pedidos_cliente`
--

DROP TABLE IF EXISTS `pedidos_cliente`;
CREATE TABLE `pedidos_cliente` (
  `pedcli_cod` int(11) NOT NULL auto_increment,
  `cli_cod` int(11) default NULL,
  `formpag_cod` int(11) default NULL,
  `pedcli_end` varchar(50) default NULL,
  `pedcli_num` varchar(7) default NULL,
  `pedcli_compl` varchar(15) default NULL,
  `pedcli_bairro` varchar(20) default NULL,
  `pedcli_cid` varchar(20) default NULL,
  `pedcli_est` varchar(2) default NULL,
  `pedcli_tel` varchar(13) default NULL,
  `pedcli_cep` varchar(9) default NULL,
  `pedcli_dt_ped` varchar(10) default NULL,
  `pedcli_vlr_fret` float(11,2) default NULL,
  `pedcli_cupom_descont` float(11,2) default '0.00',
  `pedcli_vlr_total` float(11,2) default NULL,
  `pedcli_flag_present` varchar(2) default NULL,
  `pedcli_flag_sit` varchar(2) default NULL,
  `pedcli_ipcliente` varchar(15) default NULL,
  `pedcli_info` varchar(90) default NULL,
  PRIMARY KEY  (`pedcli_cod`)
) ENGINE=MyISAM AUTO_INCREMENT=126 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `pedidos_cliente`
--

/*!40000 ALTER TABLE `pedidos_cliente` DISABLE KEYS */;
INSERT INTO `pedidos_cliente` (`pedcli_cod`,`cli_cod`,`formpag_cod`,`pedcli_end`,`pedcli_num`,`pedcli_compl`,`pedcli_bairro`,`pedcli_cid`,`pedcli_est`,`pedcli_tel`,`pedcli_cep`,`pedcli_dt_ped`,`pedcli_vlr_fret`,`pedcli_cupom_descont`,`pedcli_vlr_total`,`pedcli_flag_present`,`pedcli_flag_sit`,`pedcli_ipcliente`,`pedcli_info`) VALUES 
 (119,45,1,' Rua Donato Antonio da Silveira','357','','Vila Magalhaes','Cruzilia','MG','(35)3346-1711','','01/03/2008',0.00,0.00,30.00,'','1','127.0.0.1',NULL),
 (125,45,1,' Rua Donato Antonio da Silveira','357','','Vila Magalhaes','Cruzilia','MG','(35)3346-1711','','01/03/2008',0.00,0.00,91.00,'','1','127.0.0.1',NULL);
/*!40000 ALTER TABLE `pedidos_cliente` ENABLE KEYS */;


--
-- Definition of table `produtos`
--

DROP TABLE IF EXISTS `produtos`;
CREATE TABLE `produtos` (
  `prod_cod` int(11) unsigned NOT NULL auto_increment,
  `categ_cod` int(11) unsigned NOT NULL,
  `prod_nome` varchar(20) default NULL,
  `prod_desc` text,
  `prod_qdt_estoq` int(11) default NULL,
  `prod_qdt_estoq_min` int(11) default NULL,
  `prod_peso` float(11,3) default NULL,
  `prod_preco` float(11,2) default NULL,
  `prod_preco_promo` float(11,2) default NULL,
  `prod_flag_dest` varchar(1) default NULL,
  `prod_top` varchar(3) default NULL,
  `prod_img_princ` varchar(60) default NULL,
  `prod_genero` varchar(15) default NULL,
  PRIMARY KEY  (`prod_cod`)
) ENGINE=MyISAM AUTO_INCREMENT=37 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `produtos`
--

/*!40000 ALTER TABLE `produtos` DISABLE KEYS */;
INSERT INTO `produtos` (`prod_cod`,`categ_cod`,`prod_nome`,`prod_desc`,`prod_qdt_estoq`,`prod_qdt_estoq_min`,`prod_peso`,`prod_preco`,`prod_preco_promo`,`prod_flag_dest`,`prod_top`,`prod_img_princ`,`prod_genero`) VALUES 
 (2,3,'Malhafim Blusas','comentario sobre a blusa',NULL,NULL,2.000,22.45,NULL,'1','ok','imagem_1202328338.jpg','blusas'),
 (3,1,'Comp. one','210 GB dsdsMB placa mae... quero um assim e vc?&nbsp; ',NULL,NULL,1.000,1459.46,1298.99,'1','','imagem_1202339691.jpg','Informática'),
 (4,2,'Tenis WorldStars','descrição do worrrrld strarssss',NULL,NULL,5.000,56.97,30.56,'1','ok','imagem_1202441447.jpg','tenis'),
 (5,1,'Cpu two','cpu 1024 gb 80 hd placa video g-force 5300',NULL,NULL,4.000,1800.99,NULL,'1',NULL,'imagem_1202340565.jpg','inf'),
 (6,1,'maq. digital','cartao mem.',NULL,NULL,6.000,499.59,380.88,'1',NULL,'imagem_1202356793.jpg','inf'),
 (9,2,'Rigth','okdasdosakd2 ',NULL,NULL,NULL,15.67,NULL,'1','ok','imagem_1218067548.jpg','Desconhecido'),
 (10,3,'Brasão','adsad ',NULL,NULL,NULL,87.98,NULL,'1','ok','imagem_1218067649.jpg','Informática');
/*!40000 ALTER TABLE `produtos` ENABLE KEYS */;


--
-- Definition of table `tbl_carrinho`
--

DROP TABLE IF EXISTS `tbl_carrinho`;
CREATE TABLE `tbl_carrinho` (
  `carcod` int(11) NOT NULL auto_increment,
  `cod` int(11) unsigned NOT NULL COMMENT 'chave secundária com a tabela "produtos", campo "prod_cod"',
  `id` int(11) unsigned zerofill NOT NULL COMMENT 'Chave secundária com a tabela "clientes"',
  `nome` varchar(40) default NULL,
  `qtd` int(11) default NULL,
  `preco` float(11,2) default NULL,
  `preco_tot` double(20,2) default NULL,
  `peso` float(20,0) default NULL,
  `sessao` int(11) default NULL,
  PRIMARY KEY  (`carcod`)
) ENGINE=MyISAM AUTO_INCREMENT=160 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_carrinho`
--

/*!40000 ALTER TABLE `tbl_carrinho` DISABLE KEYS */;
/*!40000 ALTER TABLE `tbl_carrinho` ENABLE KEYS */;




/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
