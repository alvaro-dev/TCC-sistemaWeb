<?
//session_start();
/*
echo "tipo de permissao: ".$_SESSION["tipo_perm"]."<br><br>";

$dbh=mysql_connect ("localhost", "alvaro", "admin") or die ('I cannot connect to the database because: ' . mysql_error());
mysql_select_db ("fantasy_db"); 
$p = $_SESSION['tipo_perm'];
			$ce = "select * from mm_items where perm_id = $p and text = 'Gerar Backup' ";
			$re = mysql_query($ce)
				or die("Erro na consulta de itens: ". mysql_error());
	
			$le = mysql_fetch_assoc($re);
			if($le)
			{
				echo "ooooookkkk <br><br>";
			}else{
				echo "no permission <br><br>";
			}
*/

$p = $_SESSION["id_adm"];
//echo "idadmmmmm: ".$_SESSION["id_adm"]."<br>numerooooo: ".$numero_menu."";

$dbh=mysql_connect ("localhost", "alvaro", "admin") or die ('I cannot connect to the database because: ' . mysql_error());
mysql_select_db ("fantasy_db"); 


			$ce12 = "select * from permisao_usu where cli_cod = $p and itemid = $numero_menu";
			$re12 = mysql_query($ce12)
				or die("Erro na consulta de permisao da tabela permisao_usu: ". mysql_error());
	
			$le12 = mysql_fetch_assoc($re12);
			if($le12)
			{
				// tenho que redirecioná-la para outra página para poder usar a session... 
			    //header("Location: ../painel_index.php");
				//echo "ok vc tem permisao";
				$l_permisao = '1';
			} 
			else { 
			$l_permisao = '0';
			
			}

?>