<link href="css.css" rel="stylesheet" type="text/css" />
<? 
require("conexao.php");

//if (isset($_POST['excluir'])) {
	//	$opcoes = $_POST['excluir'];
		//echo "$opcoes";
		//$opcoes_text = implode("," , $opcoes);
		//$op = implode(','$opcoes);
		//foreach ($opcoes as $excluir) {
 	    	//$value = $value * 3;
			//echo "ID CLIENTE: $excluir <br>";
		//}
//}
//else {
	//echo "Array nulo";
//}
if (isset($_POST['excluir'])) {
		$opcoes = $_POST['excluir'];
		$opcoes_text = implode("," , $opcoes);

		for($i = 0; $i < count( $opcoes ); $i++) {
			$sql = " SELECT * FROM clientes WHERE cli_cod = " . $opcoes[$i];
			//echo $sql . "<br>";
			$rs = mysql_query( $sql );			
			$rows = mysql_fetch_object( $rs );

			$sql1 = " SELECT * FROM pedidos_cliente WHERE cli_cod = " . $opcoes[$i];
			$rs1 = mysql_query( $sql1 );
			$rows1 = mysql_fetch_object( $rs1 );
			// Se o total for igual a zero é sinal que o produto ainda não está no carrinho
			if ($rows1 == 0)
			{
			?>
				<!--<script language="javascript">
					var aux = confirm("Deseja excluir o Cliente?");
					document.write( "Valor do aux: " + aux );
					if (aux == true){ alert("SIM");  }
					else {alert("NAO") };
				</script>--> <?
				echo "<div align='center'>
			<span class='vermelho'>O cliente NÃO possui PEDIDOS PENDENTES e foi EXCLUÍDO!!!!</span> 
			<span class='vermelho'>As novas informações estarão no site na próxima visualização.			            </span>
		</div><br>";
				// Aqui pegamos os dados do produto a ser incluido no carrinho
			
				$sql =  "";

				$sql = " DELETE FROM clientes  where cli_cod = " . $opcoes[$i];
				mysql_query($sql);
								
			} //fim do if rows1
			else { 
			echo " 
		<div align='center'>
			<span class='vermelho'> CLIENTE NÃO PODE SER EXCLUIDO!!! Possuí pedidos pendentes. Favor liberar pedidos.</span> </div><br>";
		} //fim else nao excluido
			//$path = "../../home/imagens/g/";
			//$path1 = "../../home/imagens/p/";
			//unlink ($path . $rows->foto );
			//unlink ($path1 . $rows->foto );
	} // fim do for
} // fim do if
echo "<div align='center'><span class='vermelho'>
		 	<a href=excluir_clientes.php><b>VOLTAR</b></a>
			<br>";
/*echo "<script language = 'javascript'>
location.href='excluir_clientes.php' 
</script>";*/
?>