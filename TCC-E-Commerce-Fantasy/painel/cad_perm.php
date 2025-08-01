<link href="css.css" rel="stylesheet" type="text/css" />
<? 
require("conexao.php");
//inserir permisao aos usuario
if (isset($_POST['excluir'])) {
		$opcoes = $_POST['excluir'];
		//echo "$opcoes";
		$opcoes_text = implode("," , $opcoes);
		//$op = implode(','$opcoes);
		//foreach ($opcoes as &$excluir) {
 	    	//$value = $value * 3;
			//echo "Valor : $excluir <br>";
		//}
		for($i = 0; $i < count( $opcoes ); $i++)
		{
			/*
			$sql = "SELECT * FROM adm WHERE adm_cod = " . $opcoes[$i];
			echo $sql . "<br>";
			$rs = mysql_query( $sql );
			$rows = mysql_fetch_object( $rs );
			*/
			
			//Inserir usuario a acesso a menu
			if (isset($_POST['perm'])) {
				$opcoes1 = $_POST['perm'];
				//echo "$opcoes1";
				$opcoes_text1 = implode("," , $opcoes1);
				//$op = implode(','$opcoes1);
				//foreach ($opcoes1 as &$perm) {
 	    		//$value = $value * 3;
				//echo "Valor : $perm <br>";
				//}
			for($j = 0; $j < count( $opcoes1 ); $j++)
			{

				/*$sql = "SELECT * FROM mm_items WHERE mm_items.itemid = " . $opcoes1[$i];
				echo $sql . "<br>";
				$rs = mysql_query( $sql );
				$rows = mysql_fetch_object( $rs );
				*/
				$sql = "";
	
				$sql = " INSERT INTO permisao_usu set permisao_usu.itemid  = ".$opcoes1[$j].",
													  permisao_usu.cli_cod = ".$opcoes[$i]."";								
				mysql_query( $sql );
			}
		}
			//$sql = "";
			//$sql = " INSERT INTO permisao_usu set cli_cod = ".$opcoes[$i]."";								
			//mysql_query( $sql );
		}
	}

echo "
</script>";
echo "
<script language = 'javascript'>
location.href='permi_usu.php' 
</script>";
?>