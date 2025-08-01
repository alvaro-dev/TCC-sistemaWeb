<link href="css.css" rel="stylesheet" type="text/css" />
<? 
require("conexao.php");

//$excluir=array(1,23,54,67);
//$excluir = array($_POST[$excluir]);
//echo "$excluir[0]";

//foreach ($excluir as $value) {
	//echo "Valor : $value <br>";
//}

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

			$sql = " SELECT * FROM produtos WHERE prod_cod = " . $opcoes[$i] ;
			//echo $sql . "<br>";
			$rs = mysql_query( $sql );
			$rows = mysql_fetch_object( $rs );
	
			$sql = "";

			$sql = " DELETE FROM produtos where prod_cod = " . $opcoes[$i];								
			mysql_query( $sql );
			$path = "imagens/g/";
			$path1 = "imagens/p/";
			unlink ($path . $rows->foto );
			unlink ($path1 . $rows->foto );
		}
	}
	//else {
		//echo "Array em branco";
	//}
echo "
</script>";
echo "
<script language = 'javascript'>
location.href='excluir_produto.php' 
</script>";

?>