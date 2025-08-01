<link href="css.css" rel="stylesheet" type="text/css" />
<? 
require("conexao.php");

if (isset($_POST['excluir'])) {
		$opcoes = $_POST['excluir'];
		$opcoes_text = implode("," , $opcoes);

	for($i = 0; $i < count( $opcoes ); $i++)
	{

		$sql = " SELECT * FROM pedidos_cliente WHERE pedcli_cod = " . $opcoes[$i];
		//echo $sql . "<br>";
		$rs = mysql_query( $sql );
		$rows = mysql_fetch_object( $rs );

		$sql = "";

		$sql = " DELETE FROM pedidos_cliente where pedcli_cod = " . $opcoes[$i] ;
		mysql_query( $sql );
	
	}
}	
	
echo "
<script language = 'javascript'>
location.href='consulta_pedidos.php' 
</script>";

?>
