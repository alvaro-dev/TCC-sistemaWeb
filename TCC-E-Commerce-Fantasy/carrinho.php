<?php
session_start();

require ("includes/conexao.php");  
//require("web-classes/TestaSession.php");

//testaSessao();

include ("includes/configpag.php");

//echo "cliente:".$_SESSION["cli_cod"]."<br>";

//verificar se o usuario esta logado ou preparar o ambiente para usuarios nao logados
if (empty($_SESSION["cli_cod"])){
	//CLIENTE NAO CADASTRADO OU NAO LOGADO!!!
	session_register("sessao");
	$_SESSION["sessao"] = session_id();
	//echo "SESSAO: ".$_SESSION["sessao"]."";
}
else{
	// usuario logado echo $_SESSION["cli_cod"];
	//adicionar produtos ao cliente especificado
	$sql_up_car = "UPDATE tbl_carrinho SET id = '".$_SESSION["cli_cod"]."' WHERE id = '0' ";
	$rs_mod_up_car = mysql_query($sql_up_car) or die(mysql_error());
}

/////////////////////// FUNCAO DO CALCULO DE FRETE /////////////////////////////////////////////////

function calcula_frete($serv,$cep_org,$cep_dst,$peso,$mao,$valor,$aviso) {
/*
*********************************************
VARIAVEIS
*********************************************

$CEP_ORG      - CEP DE ORIGEM
$CEP_DST       - CEP DE DESTINO
$PESO            - PESO DA ENCOMENDA
$MAO              - ENTREGA EM MAOS ( DEFINIR (S)- SIM OU (N)-NAO
$VALOR           - VALOR DECLARADO DO CONTEUDO (FORMATO COM VIRGULA: 10,00)
*/

$url="http://www.correios.com.br/encomendas/precos/calculo.cfm?resposta=paginaCorreios&servico={$serv}&cepOrigem={$cep_org}&cepDestino={$cep_dst}&peso={$peso}&MaoPropria={$mao}&valorDeclarado={$valor}&avisoRecebimento={$aviso}";
$html = implode("", file($url));
$html = explode('<td  align="center" colspan="2">', $html);
$html = $html[5];
$html = explode("<b>",$html);
$html = $html[1];
$html = explode("</b>",$html);
return str_replace(',', '.', substr($html[0], 3));
}

// Recuperamos os valores passados por parametros
$acao = $_GET['acao'];
$cod =  $_GET['cod'];
//echo "Acao: ".$acao."";
//echo "<br>";
//echo "Codigo Produto:".$cod."";
//echo "<br>";

// Verificamos se a acao é igual a incluir
if ($acao == "incluir")
{	
	// Verificamos se cod do produto é diferente de vazio
	if ($cod != '')
	{
		// Se for diferente de vazio verificamos se é numérico
		if (is_numeric($cod))
		{	
		    // Tratamos a variavel de caracteres indevidos
			$cod = addslashes(htmlentities($cod));
			
			// Verificamos se o produto referente ao $cod já está no carrinho para o session_id() correnpondente
			$query_rs_carrinho = "SELECT * FROM tbl_carrinho WHERE tbl_carrinho.cod = '".$cod."'  AND tbl_carrinho.id = '". $_SESSION["cli_cod"]. "'";
			$rs_carrinho = mysql_query($query_rs_carrinho) or die(mysql_error());
			$row_rs_carrinho = mysql_fetch_assoc($rs_carrinho);
			$totalRows_rs_carrinho = mysql_num_rows($rs_carrinho);
			
			// Se o total for igual a zero é sinal que o produto ainda não está no carrinho
			if ($totalRows_rs_carrinho == 0)
			{
				//echo "o produto nao se encontra no carrinho!!!!";
				// Aqui pegamos os dados do produto a ser incluido no carrinho
				$query_rs_produto = "select * from produtos where prod_cod = '".$cod."'";
				$rs_produto = mysql_query($query_rs_produto) or die(mysql_error());
				$row_rs_produto = mysql_fetch_assoc($rs_produto);
				$totalRows_rs_produto = mysql_num_rows($rs_produto);
				
				//analisando se o preco do produto está na promoção
				if ($row_rs_produto['prod_preco_promo'] == 0) {
					$prec = $row_rs_produto['prod_preco']; 
				}
				else $prec = $row_rs_produto['prod_preco_promo']; 
				//Pegando preco promocional
				
				// Se total for maior que zero esse produto existe e então podemos incluir no carrinho
				if ($totalRows_rs_produto > 0)
				{
					$registro_produto = mysql_fetch_assoc($rs_produto);
					// Incluimos o produto selecionado no carrinho de compras
					$add_sql = "INSERT INTO tbl_carrinho (carcod,id, cod, nome, preco,preco_tot, qtd,peso,sessao) VALUES('0','".$_SESSION["cli_cod"]."','".$row_rs_produto['prod_cod']."','".$row_rs_produto['prod_nome']."','$prec','$prec','1','".$row_rs_produto['prod_peso']."','".$_SESSION["sessao"]."')";
					$rs_produto_add = mysql_query($add_sql) or die(mysql_error());
				}
			}
			//else { echo "o produto ja se encontra no carrinho!!!!"; }		
		}
	}
}	

// Verificamos se a acao é igual a excluir
if ($acao == "excluir")
{
	// Verificamos se cod do produto é diferente de vazio
	if ($cod != '')
	{
		// Se for diferente de vazio verificamos se é numérico
		if (is_numeric($cod))
		{	
		    // Tratamos a variavel de caracteres indevidos
			$cod = addslashes(htmlentities($cod));
			// Verificamos se o produto referente ao $cod  está no carrinho para o session id correnpondente
			$query_rs_car = "SELECT * FROM tbl_carrinho WHERE cod = '".$cod."'  AND id = '".$_SESSION["cli_cod"]."'";
			$rs_car = mysql_query($query_rs_car) or die(mysql_error());
			$row_rs_carrinho = mysql_fetch_assoc($rs_car);
			$totalRows_rs_car = mysql_num_rows($rs_car);
			
			// Se encontrarmos o registro, excluimos do carrinho
			if ($totalRows_rs_car > 0)
			{
				$sql_carrinho_excluir = "DELETE FROM tbl_carrinho WHERE cod = '".$cod."' AND id = '".$_SESSION["cli_cod"]."'";	
				$exec_carrinho_excluir = mysql_query($sql_carrinho_excluir) or die(mysql_error());
			}
		}
	}
}

// Verificamos se a ação é de modificar a quantidade do produto
if ($acao == "modifica")
{	
	
	$ceporigem = $_POST["cepOrigem"];
    $cepdestino = $_POST["cepDestino"];
    $peso = $_POST["peso"];
	$maopropria = $_POST["maoPropria"];
    $valordeclarado = $_POST["valorDeclarado"];
	$avisarrecebimento = $_POST["avisarRecebimento"];
    $servico = $_POST["servico"];
	
	$frete = calcula_frete($servico,$ceporigem, $cepdestino, $peso, $maopropria, $valordeclarado, $avisarrecebimento);
	
	$tot_compra = $valordeclarado + $frete;

	
	//echo calcula_frete("40010","37410000","37445000","12","N","65,00","S");
		
	$quant = $_POST['qtd'];
	//$tot = $_POST['prec'];
	// Se for diferente de vazio verificamos se é numérico
		if (is_array($quant))
		{	
		    // Aqui percorremos o nosso array
			foreach($quant as $cod => $qtd)
			{
				// Verificamos se os valores são do tipo numeric
				if(is_numeric($cod) && is_numeric($qtd))
				{
					// Fazemos nosso update nas quantidades dos produtos
					$sql_modifica = "UPDATE tbl_carrinho SET qtd = '$qtd' WHERE cod = '$cod' AND id = '".$_SESSION["cli_cod"]."'";
					$rs_modifica = mysql_query($sql_modifica) or die(mysql_error());
				}
			}
		}
}
?>

<style type="text/css">
<!--
.style3 {font-size: 10px; font-family: Verdana, Arial, Helvetica, sans-serif; }
.style4 {
	color: #000;
	font-weight: bold;
}
-->
</style>

<head>
<title>Exemplo de Consulta de Frete</title>

<link href="css/formcss.css" rel="stylesheet" type="text/css" />
<link href="css/css.css" rel="stylesheet" type="text/css" />
</head>

<body>
<div id="centralizar_site">

<table width="100%" border="0"  cellpadding="0" cellspacing="5">
  <tr>
	<td colspan="3" scope="row"><?php include ("includes/topo.php"); ?></td>
  </tr>
  <tr>
    <td valign="top"> <?php// include("includes/destaques.php")?> 
	<!-- INICIO DO CARRINHO -->

<!--TABELA CARRINHO DE COMPRAS-->
   <?
//verificar se há itens no carrinho
$query_rs_carrinho2 = "SELECT * FROM tbl_carrinho where id = '".$_SESSION["cli_cod"]."'";
$rs_carrinho2 = mysql_query($query_rs_carrinho2) or die(mysql_error());
$row_rs_carrinho2 = mysql_fetch_assoc($rs_carrinho2);
$totalRows_rs_carrinho2 = mysql_num_rows($rs_carrinho2);
// Se o total for igual a zero é sinal que o produto ainda não está no carrinho
//echo "total: ".$totalRows_rs_carrinho2."";
if (($totalRows_rs_carrinho2 == 0)){ // carrinho vazio
	?>
	<td align="center" valign="middle">
	<p class="link_categorias">
		-------------- NÃO HÁ ITENS NO SEU CARRINHO DE COMPRA --------------
	</p>
	<p>
		<tr>
  			<td colspan="5">
				<table width="100%" border="0" cellspacing="0" cellpadding="0">
  					<tr>
						<th width="33%" height="60" scope="col">
							<span ><a class="input" href="index.php">IR ÀS COMPRAS</a></span>
						</th>
					</tr>
				</table>
    		</td>
  		</tr>
	</p>
	</td>
	<?
}
else{ //carrinho contendo itens
?>	
	<div id="centralizar_site">
	<form action="carrinho.php?acao=modifica" method="post">
	<table width="100%" border="1" cellspacing="0" cellpadding="0" class="borda" >
  	<tr>
   	  <th width="30%" class="input2" scope="col"><div align="left">PRODUTO</div></th>
    	<th width="26%" class="input2" scope="col">PRE&Ccedil;O</th>
    	<th width="18%" class="input2" scope="col">QUANTIDADE</th>
    	<th width="17%" class="input2" scope="col">VALOR TOTAL</th>
		<th width="9%" class="input2" scope="col">&nbsp;</th>
  	</tr>
	
<!-- INICIO DA LISTAGEM DOS ITENS DO CARRINHO DO CLIENTE ------------------------------------------>
	<? $sql_meu_carrinho = "SELECT * FROM tbl_carrinho WHERE  id = '".$_SESSION["cli_cod"]."' ORDER BY nome ASC";
  	$exec_meu_carrinho =  mysql_query($sql_meu_carrinho) or die(mysql_error());
  	$qtd_meu_carrinho = mysql_num_rows($exec_meu_carrinho);
  
  	if ($qtd_meu_carrinho > 0)
  	{
  		$soma_carrinho = 0;
  		while ($row_rs_produto_carrinho = mysql_fetch_assoc($exec_meu_carrinho))
		{
			$soma_carrinho += ($row_rs_produto_carrinho['preco']*$row_rs_produto_carrinho['qtd']);
			$peso_total +=($row_rs_produto_carrinho['peso']*$row_rs_produto_carrinho['qtd']);
  	?>
    <tr>
    	<td class="input_car"><span class="style3">
      		<?=$row_rs_produto_carrinho['nome']?>
    	</span>
		</td>
    	<td class="input_car"><div align="center" class="style3"><?= $row_rs_produto_carrinho['preco'] ?></div>
		</td>
    	<td class="input_car"><div align="center" class="style3">
			<input type"text" size="2" name="qtd[<?=$row_rs_produto_carrinho['cod']?>]" value="<?=$row_rs_produto_carrinho['qtd']?>" />
            <input type="image" name="imageField" src="img/ic_atualizar.gif" /></div>
		</td>

		<td class="input_car"><div align="center" class="style3">
			<input type="hidden" size="10" name="prec" value="<?= $row_rs_produto_carrinho['preco']*$row_rs_produto_carrinho['qtd'] ?>" />
			<?= $row_rs_produto_carrinho['preco']*$row_rs_produto_carrinho['qtd'] ?>
		</div>
		</td>
	
    	<td class="input_car"><div align="center">
			<a href="carrinho.php?cod=<?=$row_rs_produto_carrinho['cod']?>&amp;acao=excluir"><img src="img/button_cancel.jpg" width="16" height="16" border="0" /></a>
		</div></td>
  	</tr>
    <?
  		}
	}
 	?>
    <tr>
    	<td colspan="3" class="input2">
			<div align="right"><strong>SUB TOTAL:</strong>&nbsp;</div>
		</td>
      	<td class="input_val">
			<div align="center" class="style3 style4">
				<?= $soma_carrinho ?>
			</div>
		</td>
      	<td>&nbsp;</td>
    </tr>
  <!--</table>-->
	<tr>
		<td colspan="3" class="input2">
			<div align="right"><strong>VALOR FRETE:</strong>&nbsp;</div>
		</td>
		
      	<td class="input_val">
			<div align="center" class="style3"><?= $frete ?></div>
			<div align="center" class="style3"></div>
		</td>
	</tr>

	<tr>
    	<td colspan="3" class="input2">
			<div align="right"><strong>TOTAL DA COMPRA:</strong>&nbsp;</div>
		</td>
      	<td class="input_val">
			<div align="center" class="style3 style4">
				<? $tot_compra = $soma_carrinho + $frete; ?>
				<?= $tot_compra ?>
			</div>
		</td>
      	<td>&nbsp;</td>
    </tr>
<!-- FIM DA LISTAGEM DE ITENS DO CLIENTE ------------------------------------------------------>
	</table>
	
<!--******************INICIO Calcular Frete****************************************************-->
  
<table width="100%" cellspacing="4" cellpadding="0" class="input_car">
<tr>
<td  width="60%" align="center">
<fieldset style="width:800">
<legend class="news">INFORMAÇÕES PARA CALCULAR FRETE</legend>
<p>
<label for="servico" class="rot_car">Servico: </label>
	<select name="servico" id="servico" class="input_cad" >
        <option value=<?php if ($servico != 0 ){
								 echo "$servico";
							}
							else echo "0";
						?>><?php if ($servico == 0){
								 	echo "SELECIONE";
								 }
						         else if ($servico == 40010){
								 	echo "SEDEX";
								 }
								 else if ($servico == 41106){
								 	echo "PAC";
								 } 
								 ?>
		</option>
        <option value="40010">SEDEX</option>
        <option value="41106">PAC</option>
    </select>
</p>
<!--cepOrigem------------------------------------------------------------------------------------>
<input name="cepOrigem" type="hidden" class="input" id="cepOrigem" value="<?= $cep_origem; ?>" size="9" maxlength="9" />
<!--cepOrigem------------------------------------------------------------------------------------>
<p>
<label for="cepDestino" class="rot_car">Cep de Destino: </label>
<input name="cepDestino" type="text" id="cepDestino" class="input_cad" value="<?php if (isset($cepdestino)) {
																  	echo "$cepdestino";
																  }else {
																  		echo $_SESSION["cli_cep"];
																        } 
															  ?>
"size="9" maxlength="9"/> 
</p>
<!--pesoKg--------------------------------------------------------------------------------------->
<input name="peso" type="hidden" class="input" id="peso" value="<?= "$peso_total"; ?>" />
<!--pesoKg--------------------------------------------------------------------------------------->
<p>
<label for="maoPropria" class="rot_car">M&atilde;o Propria:</label>
<select name="maoPropria" size="1" id="maoPropria" class="input_cad">
<option selected="selected" value=<?php if ($maopropria == "" ){
								 			echo "N";
										}
										else echo "$maopropria";
									?>>
								  <?php if ($maopropria == ""){
								 			echo "Não";
								 		}
						         		else if ($maopropria == "S"){
								 			echo "Sim";
								 		}
								 		else if ($maopropria == "N"){
								 			echo "Não";
								 		} 
								 	?>
</option>
<option value="S">Sim</option>
<option value="N">N&atilde;o</option>
</select>
</p>
<!--- valorDeclarado----------------------------------------------------------------------------->
<input  type="hidden" size="10" name="valorDeclarado" value="<?= $soma_carrinho ?>" />
<!--- valorDeclarado----------------------------------------------------------------------------->
<p>
<label for="avisarRecebimento" class="rot_car">Avisar Recebimento: </label>
<select name="avisarRecebimento" size="1" id="avisarRecebimento" class="input_cad" >
<option selected="selected" value=<?php if ($avisarrecebimento == "" ){
								 			echo "N";
										}
										else echo "$avisarrecebimento";
									?>>
								  <?php if ($avisarrecebimento == ""){
								 			echo "Não";
								 		}
						         		else if ($avisarrecebimento == "S"){
								 			echo "Sim";
								 		}
								 		else if ($avisarrecebimento == "N"){
								 			echo "Não";
								 		} 
								 	?>
</option>
<option value="S">Sim</option>
<option value="N">N&atilde;o</option>
</select>
</p>
<p>
<label for="prec_frete" class="rot_car">Preco Frete: </label>
<input name="prec_frete" type="text" id="pre_frete" class="input_cad" value="<?php echo $frete; ?>" size="12"  maxlength="12" />

<label style=" position:relative; left:240px;">
<input type="submit" id="bt-submit"  value="Calcular" />
</label>
</p>

</fieldset>

</td>

</tr>

<!--////////////////// FIM DO CALCULO DO FRETE ///////////////////////////////////////////////////-->

<tr>
  	<td height="62" colspan="5">
	  <table width="100%" border="0" cellspacing="0" cellpadding="0">
  		<tr>
			<th width="33%" height="60" scope="col"><span class="style3"><a href="index.php"><img src="img/comprar_mais.gif" width="108" height="26" border="0" /></a></span></th>
		<th width="33%" scope="col"><span class="style3"><a href="finalizar.php?tot_compra=<?= $tot_compra ?>&frete=<?= $frete ?>&valordeclarado=<?= $soma_carrinho ?>&servico=<?= $servico ?>&cep=<?= $cepdestino ?>"><img src="img/finalizar_pedido.gif" width="108" height="26" border="0" /></a></span>		</th>
		</tr>
	  </table>
   	</td>
</tr>
<?
  }//fim do echo da verificacao se ha itens no carrinho
  ?>
	<!-- FIM DO CARRINHO -->
</table>
</form>
</div>
	</td>
  </tr>
  <tr>
    <td colspan="3" scope="row"> <?php include("includes/rodape.php") ?> </td>
  </tr>
</table>
</div>
</body>
