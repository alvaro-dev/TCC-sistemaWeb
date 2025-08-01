<?
$conn = mysql_connect ("localhost", "alvaro", "admin") or die ('I cannot connect to the database because: ' . mysql_error());
$conn1 = mysql_select_db ("fantasy_db");

			$ce1 = "select * from empresa";
			//$consulta = "select * from frete where f_desc = '".$_GET['valor']."'";
			$re1 = mysql_query($ce1)
				or die("Erro na consulta da tabela empresa: ". mysql_error());
	
			while($le1 = mysql_fetch_assoc($re1))
			{
				# Configurações do Site
				$titulo_site = $le1["e_titulo_site"];#Titulo do Site
				$site = $le1["e_site"]; # Nome do Site
				$url_site = $le1["e_url_site"];#Endereço do seu site
				$email_compra = $le1["e_email_compra"];#Email do setor de compras
				$email_site = $le1["e_email_site"];#Email do site (Geral)
				$cep_origem = $le1["e_cep_origem"];#CEP DE ORIGEM das compras
			}

/*# Configurações do Site 
$titulo_site='..:: Fantasy e-commerce ::..'; #Titulo do Site
$site='Fantasy e-commerce'; # Nome do Site
$url_site="http://www.fantasy.com.br"; #Endereço do seu site
$email_compra="alvaroluiz_rocha@yahoo.com.br"; #Email do setor de compras
$email_site="alvaroluiz_rocha@yahoo.com.br"; #Email do site (Geral)
$cep_origem="37455-000";*/
?>