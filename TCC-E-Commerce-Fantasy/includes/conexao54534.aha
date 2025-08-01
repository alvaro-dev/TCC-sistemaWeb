<?
# Configurações do Banco 
$dbh=mysql_connect ("localhost", "alvaro", "admin") or die ('I cannot connect to the database because: ' . mysql_error());
mysql_select_db ("fantasy_db"); 

			$ce = "select * from empresa";
			//$consulta = "select * from frete where f_desc = '".$_GET['valor']."'";
			$re = mysql_query($ce)
				or die("Erro na consulta da tabela empresa: ". mysql_error());
	
			while($le = mysql_fetch_assoc($re))
			{
				# Configurações do Site
				$titulo_site = $le["e_titulo_site"];#Titulo do Site
				$site = $le["e_site"]; # Nome do Site
				$url_site = $le["e_url_site"];#Endereço do seu site
				$email_compra = $le["e_email_compra"];#Email do setor de compras
				$email_site = $le["e_email_site"];#Email do site (Geral)
				$cep_origem = $le["e_cep_origem"];#CEP DE ORIGEM das compras
			}

/*# Configurações do Site
$titulo_site='..:: Fantasy e-commerce ::..'; #Titulo do Site
$site='Fantasy e-commerce'; # Nome do Site
$url_site="www.fantasy.com"; #Endereço do seu site
$email_compra='alvaroluiz_rocha@yahoo.com.br'; #Email do setor de compras
$email_site="alvaroluiz_rocha@yahoo.com.br"; #Email do site (Geral)
$cep_origem="37455-000";*/
?>