<?
/*if ($_POST['idFormaPagamento'] == 0){
	header("Location: index.php");
}
else if ($_POST['idFormaPagamento'] == 13){
	?> <script language="javascript">
		window.open('cartao.php?preco=<?= $_GET['preco'] ?>','','width=540,height=480');
		</script>
	<? header("Location: carrinho1.php");
}*/

session_start();
include ("includes/conexao.php");
include ("includes/configpag.php");


if (isset($_POST['idFormaPagamento'])) {
		$opcoes = $_POST['idFormaPagamento'];
		//echo "Opc: $opcoes <br>";
		$opcoes_text = implode("," , $opcoes);
		foreach ($opcoes as $idFormaPagamento) {
 	    	//echo "Valorrrr : $idFormaPagamento <br>";
		}
}



$qtd = $_POST['qtd'];
$nome = $_POST['produto'];
$preco = $_POST['preco'];
$serv = $_POST['servico'];
$valorfrete = $_POST['valorfrete'];
$vtotal = $_POST['valorTotal'];

//echo "Valor Total: $vtotal <br />";
//$idformpag = $_POST['idFormaPagamento'];
/*echo "QTD: $qtd <br />";
echo "Nome: $nome <br />";
echo "Preco: $preco <br />";
echo "Servico: $serv <br />";
echo "Valor Frete: $valorfrete <br />";
echo "Valor Total: $vtotal <br />";
echo "Forma de Pag.: $idformpag <br />";*/
//Verificando se carrinho esta vazio
//$Resultado = $MySQL->query($QuerySQL);
//Requisitanto o codigo do pedido
	//$numPedidos = $MySQL->query("select max(idPedidoCliente) from pedidos_cliente");
	//Gravando no banco de dados os item contidos no carrinho

?>

<?
require ("includes/conexao.php");  
require("web-classes/TestaSession.php");

testaSessao();

?><head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title><?=$titulo_site?></title>
<link href="css/css.css" rel="stylesheet" type="text/css" />
</head>

<div id="centralizar_site">

<table width="100%" border="0"  cellpadding="0" cellspacing="5">
  <tr>
    <td colspan="3" scope="row"><? 	include ("includes/topo.php"); ?></td>
  </tr>
<!--- ***  Resultado *** ----------------------------------------------------------------------->
  <tr>
    <td>
<!--- ***  Resultado email*** --->
 <?
/****************** FIM ENVIO DE EMAIL DE CONFIRMACAO DA COMPRA ************************************/
// DATA
$ano = date('Y'); 
$mes = date('m'); 
$dia = date('d'); 
$diasem = date('w'); 
$hora=getdate();  
$horacerta=($hora['hours'].':'.$hora['minutes']); 
$data = $dia.'/'.$mes.'/'.$ano.' às '.$horacerta; 

#############################
# ENVIO DE EMAIL PARA LOJA #
#############################
$assunto = " Confirmação de Orçamento ";
#############################
$html = "Content-Type: text/html; charset=iso-8859-1\n";
$html.="From:$site <$email_site>\n";
####################################
$men = " 
<table width='500' border='0' style='border: solid 1px black' cellspacing='0' cellpadding='2'>
  <tr>
    <td height='70' colspan='4' style='border: solid 1px black'></td>
  </tr>
    <tr>
    <td colspan='4' bgcolor='#EFEBEF' style='border: solid 1px black' ><strong>Or&ccedil;amento n&ordm;: ". $codigo ."  </strong></td>
  </tr>
    <tr>
    <td colspan='4' style='border: solid 1px black' >&nbsp;</td>
  </tr>
  <tr>
    <td colspan='4' bgcolor='#EFEBEF' style='border: solid 1px black' ><strong>Dados do Cliente</strong></td>
  </tr>
  <tr>
    <td width='80' style='border: solid 1px black'><strong>Nome</strong></td>
    <td width='401' colspan='3' style='border: solid 1px black'>" .$_SESSION["cli_nome"]. "</td>
  </tr>
    <tr>
    <td width='80' style='border: solid 1px black'><strong>Email</strong></td>
    <td colspan='3' style='border: solid 1px black'>" .$_SESSION["cli_email"]. "</td>
  </tr>
    <tr>
    <td width='80' style='border: solid 1px black'><strong>Telefone</strong></td>
    <td colspan='3' style='border: solid 1px black'>" .$_SESSION["cli_tel1"]. "</td>
  </tr>
    <tr>
    <td width='80' style='border: solid 1px black'><strong>Endere&ccedil;o</strong></td>
    <td colspan='3' style='border: solid 1px black'>" .$_SESSION["cli_end"]. "</td>
  </tr>
      <tr>
    <td width='80' style='border: solid 1px black'><strong>Cidade</strong></td>
    <td colspan='3' style='border: solid 1px black'>" .$_SESSION["cli_cid"]. "</td>
  </tr>
      <tr>
    <td width='80' style='border: solid 1px black'><strong>Estado</strong></td>
    <td colspan='3' style='border: solid 1px black'>" .$_SESSION["cli_est"]. "</td>
  </tr>
      <tr>
    <td width='80' style='border: solid 1px black'><strong>Cep</strong></td>
    <td colspan='3' style='border: solid 1px black'>" .$_SESSION["cli_cep"]. "</td>
  </tr>
  <tr>
    <td colspan='4' style='border: solid 1px black'><div align='center'></div></td>
  </tr>
  <tr>
    <td colspan='4' bgcolor='#CCCCCC' style='border: solid 1px black'><div align='center'><strong>Lista de Or&ccedil;amento </strong></div></td>
  </tr>
    <tr>
    <td colspan='4' style='border: solid 1px black'> ";

//////////////////////// LISTA DE PRODUTOS /////////////////////////////////////////////////////////

		$consulta13 = "SELECT * FROM tbl_carrinho WHERE tbl_carrinho.id = '".$_SESSION["cli_cod"]."'";
			//$consulta = "select * from frete where f_desc = '".$_GET['valor']."'";
		$resultado13 = mysql_query($consulta13)
				or die("Erro na consulta: ". mysql_error());

		while($linha13 = mysql_fetch_assoc($resultado13))
		{
			$men= $men. "" . $linha13["nome"] . " - $nome \n<br />";
			
////////////////////////////////////////////////////////////////////////////////////////////////////
			
			$consulta98 = "SELECT prod_qdt_estoq, prod_qdt_estoq_min FROM produtos WHERE prod_cod = ".$linha13["cod"]." ";
			$resultado98 = mysql_query($consulta98)
				or die("Erro na consulta do campo quantidade na tabela produtos!!! ". mysql_error());
			while($linha98 = mysql_fetch_assoc($resultado98))
			{
				$qtd_at = $linha98["prod_qdt_estoq"] - $linha13["qtd"];//qtde atzda item estoque
				//echo "$qtd_at <br>";
				//echo $linha98["prod_qdt_estoq_min"];
				//echo "<br>";
				
				//prod_falta_estoq variavel que indica falta no estoque
				if ($qtd_at <= $linha98["prod_qdt_estoq_min"]) {
					$falt_etq = "1";//variavel que indica que o item esta em falta no estoque
					echo "$falt_etq <br>";
				}else {
					$falt_etq = "0";
					//echo "else $falt_etq <br>";
				 }
				 
/***** CADASTRAR 'S' P/ INDICADOR ESTOQUE MINIMO E DAR BAIXA NO ESTOQUE ***************************/
			
			$consulta99 = "UPDATE produtos set prod_qdt_estoq   = $qtd_at,
											   prod_falta_estoq = $falt_etq 
						   WHERE prod_cod=".$linha13["cod"]." ";
						   
			$resultado99 = mysql_query($consulta99)
				or die("<br>Erro na mudanca da quantidade do item: ". mysql_error());
			
/***** FIM DA BAIXA DE ESTOQUE ********************************************************************/
				 
			} //fechando select dos produtos
////////////////////////////////////////////////////////////////////////////////////////////////////			

		} //fechar select do carrinho

$men= $men."</td>
  </tr>
   <tr>
    <td colspan='4' style='border: solid 1px black'><div align='center'><strong>Informa&ccedil;&otilde;es Adicionais </strong></div></td>
  </tr>
  <tr>
    <td colspan='4' style='border: solid 1px black'><div align='left'> $informacoes </div></td>
  </tr>
  <tr>
    <td colspan='4' style='border: solid 1px black'><div align='left'>
Data do Pedido: $data <br /><br />
</div></td>
  </tr>
</table>
";
if (mail('alvaroluiz_rocha@yahoo.com.br',$assunto, $men, $html)){//;
 echo "Email enviado com sucesso";}
 else { echo "Erro ao enviar o email"; }
/// FIM DE ENVIO PARA EMAIL DA LOJA ///
########################################

########################################
/// Envio para cliente ///
########################################
// DATA
$date = date("d/m/Y h:i");
#############################
$resposta = "Confirmação de Pedido";
$mensagem = "
Enviado em: $date\n
Obrigado por visitar nosso Site.\n
Recebemos seu pedido de orçamento,logo entraremos em contato com você.\n
Nº do Pedido: $codigoPedido\n\n
Atenciosamente,\n
Equipe $site\n
Visite $url_site";

mail("" .$_SESSION["cli_email"]. "",$resposta, $mensagem,"From:$site <$email_site>");
/// FIM DE ENVIO PARA EMAIL PARA CLIENTE ///
/****************** FIM ENVIO DE EMAIL DE CONFIRMACAO DA COMPRA ************************************/
?>

<!-- #########COLETANDO DADOS PARA GERACAO DE BOLETO ############################################ -->

<form action="boletophp/boleto_real.php" method="post" enctype="multipart/form-data">
					  
<?

/// CADASTRO NO BANCO DE DADOS ///

########################################

$dataPedido=date("Y-m.d");

//  Adicionar dados na tabela pedidos_cliente  ///

########################################

//$idFormaPagamento = $_POST['idFormaPagamento[]'];
$endereco = $_POST['endereco'];
$numero = $_POST['numero'];
$complemento = $_POST['complemento'];
$bairro = $_POST['bairro'];
$cidade = $_POST['cidade'];
$estado = $_POST['estado'];
$cep = $_POST['cep'];
$valorFrete = $_POST['valorfrete'];
$servico = $_POST['servico'];
$cupomDesconto = $_POST['cupomDesconto'];
$valorTotal = $_POST['valorTotal'];
$tel = $_POST['tel'];
$telefone_2 = $_POST['telefone_2'];
$flagPresente = $_POST['flagPresente'];
$ipCliente=$_SERVER['REMOTE_ADDR'];
$dataPedido = date("d/m/Y");
$hora = date("H:i:s");

/////////INSERIR DADOS NA TABELA PEDIDOS ///////////////////////////////////////////////////////////

$consulta1 = "INSERT INTO pedidos_cliente (pedcli_cod, cli_cod, formpag_cod, pedcli_end, pedcli_num, pedcli_compl, pedcli_bairro, pedcli_cid, pedcli_est, pedcli_cep, pedcli_dt_ped, pedcli_vlr_fret, pedcli_cupom_descont, pedcli_vlr_total, pedcli_flag_present, pedcli_flag_sit, pedcli_ipcliente,pedcli_tel,pedcli_tel2,pedcli_hr)

VALUES (0, '". $_SESSION["cli_cod"] ."', '$idFormaPagamento', '$endereco', '$numero', '$complemento', '$bairro', '$cidade', '$estado', '$cep', '$dataPedido', '$valorFrete', '$cupomDesconto', '$valorTotal', '$flagPresente', '1', '$ipCliente', '$tel', '$telefone_2', '$hora')";
			$resultado1 = mysql_query($consulta1)
				or die("Erro no cadastro");

///////// FIM DA INSERCAO DADOS NA TABELA PEDIDOS //////////////////////////////////////////////////

////////// selecionando os dados do pedido ////////////////////////////////////////////////////////
			$consult = "SELECT * FROM pedidos_cliente where cli_cod = '". $_SESSION["cli_cod"] ."'";
			$resultad = mysql_query($consult)
				or die("Erro no cadastro");
			while($linha = mysql_fetch_assoc($resultad))
			{
				$codigo = $linha["pedcli_cod"];
				//echo "Valor : $valor_frete<br />";
			}

if ($idFormaPagamento == 13){
/////////INSERIR DADOS NA TABELA Credito ///////////////////////////////////////////////////////////

$sqlc = "UPDATE credito SET credito.ped_cli_cod = '$codigo' WHERE credito.ped_cli_cod = -1";

$resultadoc = mysql_query($sqlc)or die("Erro na inserção do pedido na tabela credito");

///////// FIM DA INSERCAO DADOS NA TABELA Credito //////////////////////////////////////////////////
}else {
	$sqlc1 = "DELETE FROM credito WHERE credito.ped_cli_cod = -1";

	$resultadoc1 = mysql_query($sqlc1)or die("Erro para deletar pedido na tabela credito");
}
?>
<!-- ################## GERACAO DE BOLETO ####################################################### -->

<TABLE cellSpacing="1" cellPadding="0" width="100%" border="0">

  <TBODY>

    <TR>

      <TD bgColor="#8DBAB9" colSpan="2" height="25"><STRONG>RECIBO DE COMPRA</STRONG></TD>

    </TR>

    <TR>

      <TD width="24%" bgColor="#F3F8F8" height="20">N&ordm; do Pedido:</TD>

      <TD width="76%" bgColor="#F3F8F8" height="20"><b>

        <?=$codigo?>

      </b></TD>

    </TR>

    <TR>

      <TD bgColor="#F3F8F8" height="20">Valor do Pedido </TD>

      <TD bgColor="#F3F8F8" height="20"><b>
		<input name="valorTotal" type="hidden" value="<? echo "$valorTotal";?>" /> 
        <?=$valorTotal?>
      </b></TD>
    </TR>
    <TR>
      <TD bgColor="#F3F8F8" height="20">Forma de entrega:</TD>
      <TD bgColor="#F3F8F8" height="20"><?=$servico?></TD>
    </TR>
    <TR>
      <TD bgColor="#F3F8F8" height="20">IP Usado na compra: </TD>
      <TD bgColor="#F3F8F8" height="20"><?=$ipCliente?></TD>
    </TR>
  </TBODY>
</TABLE>
<BR>
<TABLE cellSpacing="1" cellPadding="0" width="100%" border="0">
  <TBODY>
    <TR>
      <TD bgColor="#8DBAB9" colSpan="2" height="25"><STRONG>   ENTREGA</STRONG></TD>
    </TR>
    <TR>
      <TD width="20%" bgColor="#F3F8F8" height="20">Destinat&aacute;rio:</TD>
      <TD width="80%" bgColor="#F3F8F8" height="20"><b>
        <?= $_SESSION["cli_nome"] ?>
      </b></TD>
    </TR>
    <TR>
      <TD bgColor="#F3F8F8" height="20">Endere&ccedil;o:</TD>
      <TD bgColor="#F3F8F8" height="20"><b>
	          <?=$endereco?> <?=$numero?>
      </b></TD>
    </TR>
    <TR>
      <TD bgColor="#F3F8F8" height="20">Bairro:</TD>
      <TD bgColor="#F3F8F8" height="20"><b>
        <?=$bairro?>
      </b></TD>
    </TR>
    <TR>
      <TD bgColor="#F3F8F8" height="20">Complemento:</TD>
      <TD bgColor="#F3F8F8" height="20"><b>
        <?=$complemento?>
      </b></TD>
    </TR>
    <TR>
      <TD bgColor="#F3F8F8" height="20">Cidade:</TD>
      <TD bgColor="#F3F8F8" height="20"><b>
        <?=$cidade?> | <?=$estado?>
      </b></TD>
    </TR>
    <TR>
      <TD bgColor="#F3F8F8" height="20">Cep:</TD>
      <TD bgColor="#F3F8F8" height="20"><b>
        <?=$cep?>
      </b></TD>
    </TR>
	<TR>
      <TD bgColor="#F3F8F8" height="20">Telefone:</TD>
      <TD bgColor="#F3F8F8" height="20"><b>
        <?=$tel?>
      </b></TD>
    </TR>
	<TR>
      <TD bgColor="#F3F8F8" height="20">Telefone:</TD>
      <TD bgColor="#F3F8F8" height="20">
        <?=$telefone_2?>
      </TD>
    </TR>
  </TBODY>
</TABLE>

<table cellspacing="1" cellpadding="0" width="100%" border="0">

  <tbody>

    <tr>

      <td bgcolor="#8DBAB9" colspan="2" height="25"><strong>&nbsp;DADOS DE COBRAN&Ccedil;A</strong></td>

    </tr>

    <tr>

      <td width="20%" bgcolor="#F3F8F8" height="20">Tipo de Cobran&ccedil;a :</td>

      <td width="80%" bgcolor="#F3F8F8" height="20"><b>

 <?

if($idFormaPagamento == "1") {

$dataVenc = '11/02/208';//date("d/m/Y", time() + (5 * 86400));  //cinco dias depois

$dataImp  = '01/07/208'; //date("d/m/Y");

$Banco=bb; // escolha do banco (brasil, bradesco, caixa, santander, unibanco, itau, bbv )

// INSERE BOLETO NO BANCO DE DADOS

			/*$lin = mysql_connect("localhost","alvaro","admin")
				or die("Não foi possivel conectar!");
	
			mysql_select_db("fantasy_db")
				or die("Não foi possivel selecionar o banco de dados");
		
			$consult = "SELECT * FROM pedidos_cliente where cli_cod = '". $_SESSION["cli_cod"] ."'";
			$resultad = mysql_query($consult)
				or die("Erro no cadastro");
			while($linha = mysql_fetch_assoc($resultad))
			{
				$codigo = $linha["pedcli_cod"];
				//echo "Valor : $valor_frete<br />";
			}*/	

			//gravando as informações no boleto
			$consulta1 = "INSERT INTO boletos (ped_cli_cod,bc_cod,b_valor_cobrado) 
						  VALUES ('$codigo','BRE','$valorTotal')";
			$resultado1 = mysql_query($consulta1)
				or die("Erro ao cadastrar dados referente ao boleto impresso");

echo " <font color='#FF0000'>Boleto Bancário</font> "; 

echo " <a href='boletophp/boleto_real.php?banco=BRE&pedido=$codigo' target='_blank'>Clique Aqui para visualizar o Boleto Banco Real.</a>";

}
else if($idFormaPagamento == "2") {

// INSERE BOLETO NO BANCO DE DADOS //gravando as informações no boleto
			
			//$valorTotal = number_format($valorTotal,6,"",".");
			//echo "$valorTotal ";
			//$valorTotal = number_format($valorTotal,2,".",",");
			//echo $valorTotal;
			
			$consulta1 = "INSERT INTO boletos (ped_cli_cod,bc_cod,b_valor_cobrado) 
						  VALUES ('$codigo','BB','$valorTotal')";
			$resultado1 = mysql_query($consulta1)
				or die("Erro ao cadastrar dados referente ao boleto impresso");

echo " <font color='#FF0000'>Boleto Bancário</font> "; 

echo " <a href='boletophp/boleto_bb.php?banco=BB&pedido=$codigo' target='_blank'>Clique Aqui para visualizar o Boleto Banco do Brasil.</a>";
}
elseif($idFormaPagamento == "13") {
	
	echo " <font color='#FF0000'>Cartão de Crédito</font>  ";
}
?>
	</b>
  </td>
  </tr>
 </tbody>
</table>
<br />

<TABLE width="500">
  <TBODY>
    <TR bgColor="#ff8002">
      <TD height="25" bgColor="#8DBAB9"><STRONG>&nbsp;ITENS DO   PEDIDO:</STRONG>
        <DIV align="center"></DIV>        <DIV align="center"></DIV></TD>
    </TR>
    <TR>
      <TD>
	    <?php
		$consulta = "SELECT * FROM tbl_carrinho WHERE tbl_carrinho.id = '".$_SESSION["cli_cod"]."'";
			//$consulta = "select * from frete where f_desc = '".$_GET['valor']."'";
		$resultado = mysql_query($consulta)
				or die("Erro na consulta: ". mysql_error());
	
		while($linha = mysql_fetch_assoc($resultado))
		{
			$nome  = $linha["nome"];
		?>
  		<tr class="titulo">
    		<td height="22" bgcolor="#F1F4F8"><div align="left">
				&nbsp;&nbsp;<? echo" $nome "; 
				
				
		$consulta100 = "INSERT INTO detalhe_pedidos(detped_cod,pedcli_cod,prod_cod,detped_qtd,detped_preco,detped_preco_tot)
VALUES (0, $codigo,".$linha["cod"].",".$linha["qtd"].",".$linha["preco"].",".$linha["preco_tot"].")";
			$resultado100 = mysql_query($consulta100)
				or die("Erro na insercao de detalhes do pedido");
				
		/*		
	,detped_desc	,detped_qtd,detped_preco,detped_preco_tot,detped_peso
		
		,".$linha["nome"].",".$linha["qtd"].",".$linha["preco"].",".$linha["preco_tot"].",".$linha["peso"]."
			*/	
		}?>
		
		</div>
			</td>
		</tr>
	  </TD>
    </TR>
  </TBODY>
</TABLE>
<?

################ DAR BAIXA NO ESTOQUE ###############################################################
//prod_qdt_estoq prod_qdt_estoq_min

	

	

################ FIM DA BAIXA NO ESTOQUE ############################################################

################ EXCLUSSAO DOS ITENS DO CARRINHO DE COMPRA ##########################################

	$consultacar = "DELETE FROM tbl_carrinho WHERE tbl_carrinho.id = '".$_SESSION["cli_cod"]."'";
			//$consulta = "select * from frete where f_desc = '".$_GET['valor']."'";
	$resultadocar = mysql_query($consultacar)
				or die("Erro ao deletar pedidos do cliente: ". mysql_error());

############### FIM DA EXCLUSSAO DE ITENS NO CARRINHO #############################################

?>
 <p>
        Entraremos em contato o mais breve poss&iacute;vel. <br />
        <br />
      Atenciosamente,<br />
      <br />
      <strong>Equipe <?=$site?> </strong></p>
      <br />
    <br />
        <br />
<!--- *** Fim Resultado *** --->
</form>
	</td>
  </tr>
  <tr>
    <td colspan="3" scope="row"><? include ("includes/rodape.php"); ?></td>
  </tr>
</table>
</div>