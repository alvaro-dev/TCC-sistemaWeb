<?
# Configurações do Banco 
$dbh=mysql_connect ("localhost", "alvaro", "admin") or die ('I cannot connect to the database because: ' . mysql_error());
mysql_select_db ("fantasy_db"); 

			$ceb = "select * from empresa";
			//$consulta = "select * from frete where f_desc = '".$_GET['valor']."'";
			$reb = mysql_query($ceb)
				or die("Erro na consulta da tabela empresa: ". mysql_error());
	
			while($leb = mysql_fetch_assoc($reb))
			{
				# Configurações do Site
				$titulo_site = $leb["e_titulo_site"];#Titulo do Site
				$site = $leb["e_site"]; # Nome do Site
				$url_site = $leb["e_url_site"];#Endereço do seu site
				$email_compra = $leb["e_email_compra"];#Email do setor de compras
				$email_site = $leb["e_email_site"];#Email do site (Geral)
				$cep_origem = $leb["e_cep_origem"];#CEP DE ORIGEM das compras
			}

/*# Configurações do Site
$titulo_site='..:: Fantasy e-commerce ::..'; #Titulo do Site
$site='Fantasy e-commerce'; # Nome do Site
$url_site="www.fantasy.com"; #Endereço do seu site
$email_compra='alvaroluiz_rocha@yahoo.com.br'; #Email do setor de compras
$email_site="alvaroluiz_rocha@yahoo.com.br"; #Email do site (Geral)
$cep_origem="37455-000";*/

?>