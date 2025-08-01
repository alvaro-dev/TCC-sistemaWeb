<link href="css.css" rel="stylesheet" type="text/css" />
<? include("conexao.php");

if ($_POST['frete'] == true ){
	$frete = "S";
}
else{
	$frete = "N";
}

if( $_POST['destaque'] == true){
	$destaque = "1";
}
else{
	$destaque = "";
}

if( $_POST['top10'] == true){
	$top10 = "ok";
}
else{
	$top10 = "";
}

//atualizar flag de falta de estoque
if( $_POST['qtd'] <= $_POST['qtdmin']){
	$qtd_falt = 1;
}
else{
	$qtd_falt = 0;
}
//fim da atualizacao da flata de estoque

//echo $_POST['categoria'] . "<br><br>";
$vatualizar=" update produtos set
prod_cod='". $_POST['id_pro'] ."',
prod_genero='". $_POST['genero'] ."',
prod_nome='". $_POST['nome'] ."',
prod_desc='". $_POST['descricao'] ."',
prod_img_princ='". $_POST['foto'] ."',
categ_cod='". $_POST['categoria'] ."',
prod_flag_dest='". $destaque ."',
prod_top='". $top10 . "',
prod_preco='". $_POST['preco'] ."',

prod_peso='". $_POST['peso'] ."',
prod_preco_promo='". $_POST['precopromo'] ."',
prod_qdt_estoq='". $_POST['qtd'] ."',
prod_qdt_estoq_min='". $_POST['qtdmin'] ."',
prod_falta_estoq = $qtd_falt,
prod_porc_juros  = '". $_POST['juros'] ."',
prod_flag_frete  = '". $frete . "'

where prod_cod=' ". $_POST['id_pro']."' ";

if ($_POST['atualizar'] == "Atualizar")
	{
		mysql_query($vatualizar) or die(mysql_error());
		echo " <br><br>
		<div align='center'>
			<span class='vermelho'> Produto Atualizado com Sucesso!!</span> 
			<br /><br />
			<span class='vermelho'>As novas informações estarão no site na próxima visualização.			            </span>
		</div> 
		<br><br><br><br>
		<div align='center'><span class='vermelho'>
		 	<a href='javascript:window.close()'><b>FECHAR</b></a>
			<p><br><br><br>
			Clique no link para ''FECHAR'' ou a janela será fechada automaticamente em alguns segundos...
			</span>
		</div>";
//fecha janela em 4 segundos
print '<script language = javascript>';
print 'function closeWindow(){';
print '  window.close();}';
print '  setTimeout("closeWindow()", 4000);';
print "</script>";
 }
?>