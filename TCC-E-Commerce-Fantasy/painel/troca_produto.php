<? 
require("conexao.php");
require("web-classes/TestaSession.php");

testaSessao();
include ("includes/configpag.php");

if (isset($_POST['aprov'])) {
	
	$opcoes = $_POST['aprov'];
	$opcoes_text = implode("," , $opcoes);

	for($i = 0; $i < count( $opcoes ); $i++)
	{
		echo "OPC: $opcoes[$i]<br>";
		$mot = substr($opcoes[$i], strlen($opcoes[$i]) -1 ,strlen($opcoes[$i]));
		$numped = substr($opcoes[$i], 0 ,strlen($opcoes[$i]) -1);;
		echo "OPC: $opcoes[$i]<br> numped: ".$numped."<br>MOT:".$mot."<br>";
				
		//opcao 11111111111111 ////////////////////////////////////////////////////////////////
		if ($mot == 1){
			echo "opcao 1";
$sql_tdprod1="select * from tdprodutos where td_tipo = 'T' and td_numped = $numped";
$res1 = mysql_query($sql_tdprod1) or die("Erro ise table tdprodutos: ". mysql_error());
$lin1 = mysql_fetch_array($res1);

$sql_pedidos1="select * from pedidos_cliente where pedcli_cod = ".$lin1['td_numped']." Order by 'pedcli_cod' desc"; 
$resultado_pedidos1 = mysql_query($sql_pedidos1) or die(mysql_error());
$linhapedidos1 = mysql_fetch_array($resultado_pedidos1);

$total_linha1 = mysql_num_rows($resultado_pedidos1);

$sql_dp1="select * from detalhe_pedidos where pedcli_cod = ".$linhapedidos1['pedcli_cod']." and
									         prod_cod   = ".$lin1['td_codprod']."";
$resdp1 = mysql_query($sql_dp1) or die("Erro insert table detalhe pedido: ". mysql_error());
$lindp1 = mysql_fetch_array($resdp1);

$sql_p1="select * from produtos where prod_cod = ".$lindp1['prod_cod']."";
$resp1 = mysql_query($sql_p1) or die("Erro sel table tdprodutos: ". mysql_error());
$linp1 = mysql_fetch_array($resp1);

$dt_rej = date("d/m/Y H:i");
//echo "DATA: ".$dt_rej."<br> NOME:".$linp1['prod_nome']."<br>";
$nome = $linp1['prod_nome'];
$preco = $linp1['prod_preco'];
$qtd = $lindp1['detped_qtd'];

			$sql_insert="insert into produtos_rejeitados 
			(pr_nome,
			 pr_preco,
			 pr_qtd,
			 pr_dt_rej,
			 pr_status,
			 pr_info) values 
			 		('$nome',
					 '$preco',
					 '$qtd',
					 '$dt_rej',
					 '1',
					 'INFO')";
mysql_query($sql_insert) or die ("problema na inserção na tabelas de produtos rejeitados". mysql_error());

$sql_up="update tdprodutos set
			td_tipo = 'I'
			where td_numped = '$numped'";
mysql_query($sql_up) or die ("problema na alteracao do tipo para inativo table tdprodutos". mysql_error());

		}
		
		//opcao 22222222222222 ////////////////////////////////////////////////////////////////
		else if ($mot == 2){
echo "opcao 2";
$sql_tdprod2="select * from tdprodutos where td_tipo = 'T' and td_numped = $numped";
$res2 = mysql_query($sql_tdprod2) or die("Erro selecion table tdprodutos: ". mysql_error());
$lin2 = mysql_fetch_array($res2);

$sql_pedidos2="select * from pedidos_cliente where pedcli_cod = ".$lin2['td_numped']." Order by 'pedcli_cod' desc"; 
$resultado_pedidos2 = mysql_query($sql_pedidos2) or die(mysql_error());
$linhapedidos2 = mysql_fetch_array($resultado_pedidos2);
//$total_pedidos = mysql_num_rows($resultado);
$total_linha2 = mysql_num_rows($resultado_pedidos2);

$sql_dp2="select * from detalhe_pedidos where pedcli_cod = ".$linhapedidos2['pedcli_cod']." and
									         prod_cod   = ".$lin2['td_codprod']."";//where td_clicod =".$_SESSION['cli_cod']."
$resdp2 = mysql_query($sql_dp2) or die("Erro insert table detalhe pedido: ". mysql_error());
$lindp2 = mysql_fetch_array($resdp2);

$sql_p2="select * from produtos where prod_cod = ".$lindp2['prod_cod']."";//where td_clicod =".$_SESSION['cli_cod']."
$resp2 = mysql_query($sql_p2) or die("Erro selecionar table produtos: ". mysql_error());
$linp2 = mysql_fetch_array($resp2);

$c = $linp2['prod_cod'];
$quant = $lindp2['prod_qdt_estoq'] + $lindp2['detped_qtd'];

$sql_up3="update produtos set
			prod_qdt_estoq = $quant
			where prod_cod = '$c'";
mysql_query($sql_up3) or die ("problema na alteracao do tipo para finalizado table tdprodutos". mysql_error());

//informar produto a ser substituido, e quantidade... calcular preco e preco total
//////////////////////////////////////////////////////////////////////////////////////////
$codi = $_POST['cod'];
$quanti = $_POST['qt'];
$pr = $_POST['pr'];
$prt = $quanti * $pr;

$sql_up4="update detalhe_pedidos set
			prod_cod = '$codi', detped_qtd = '$quanti', detped_preco = '$pr', detped_preco_tot = '$prt'
			where pedcli_cod = '$numped'";
mysql_query($sql_up4) or die ("problema na alteracao donovo produto da table det pedidos para andamento". mysql_error());

//dando baixa no estoque do novo item validar ......... quantidade minima
////////////////////////////////////////////////////////////////////////////////////////
$qu = $linp2['prod_qdt_estoq'] - $quanti;

$sql_up5="update produtos set
			prod_qdt_estoq = '$qu'
			where prod_cod = '$codi'";
mysql_query($sql_up5) or die("problema na baixa do novo item no estoque dos produtos". mysql_error());

$sql_up6="update tdprodutos set
			td_tipo = 'F'
			where td_numped = '$numped'";
mysql_query($sql_up6) or die ("problema na alteracao do tipo para finalizado da table tdprodutos". mysql_error());

$sql_up7="update pedidos_cliente set
			pedcli_flag_sit = '3',
			pedcli_vlr_total = $prt
			where pedcli_cod = '$numped'";
mysql_query($sql_up7) or die ("problema na sql7 mudar sit table pedidos para andamento". mysql_error());
		}
		//opcao 33333333333333 ////////////////////////////////////////////////////////////////
		else if ($mot == 3){
			echo "opcao 3";
$sql_tdprod3="select * from tdprodutos where td_tipo = 'T' and td_numped = $numped";
$res3 = mysql_query($sql_tdprod3) or die("Erro seasdas table tdprodutos: ". mysql_error());
$lin3 = mysql_fetch_array($res3);

$sql_pedidos3="select * from pedidos_cliente where pedcli_cod = ".$lin3['td_numped']." Order by 'pedcli_cod' desc"; 
$resultado_pedidos3 = mysql_query($sql_pedidos3) or die(mysql_error());
$linhapedidos3 = mysql_fetch_array($resultado_pedidos3);
//$total_pedidos = mysql_num_rows($resultado);
$total_linha3 = mysql_num_rows($resultado_pedidos3);

$sql_dp3="select * from detalhe_pedidos where pedcli_cod = ".$linhapedidos3['pedcli_cod']." and
									         	prod_cod = ".$lin3['td_codprod']."";
$resdp3 = mysql_query($sql_dp3) or die("erro ao seleci table detalhe pedido: ". mysql_error());
$lindp3 = mysql_fetch_array($resdp3);

$sql_p3="select * from produtos where prod_cod = ".$lindp3['prod_cod']."";
$resp3 = mysql_query($sql_p3) or die("sleeca table tdprodutos: ". mysql_error());
$linp3 = mysql_fetch_array($resp3);

$sql_up1="update tdprodutos set
			td_tipo = 'F'
			where td_numped = '$numped'";
mysql_query($sql_up1) or die ("problema na alteracao do tipo para finalizado table tdprodutos". mysql_error());

$sql_up2="update pedidos_cliente set
			pedcli_flag_sit = '3'
			where pedcli_cod = '$numped'";
mysql_query($sql_up2) or die ("problema na alteracao da situacao da table pedidos para andamento". mysql_error());

		}//fim do else
		
	}//fim for
}// fim do if
?>

<head>
<link href="css.css" rel="stylesheet" type="text/css" />
<script src="Scripts/AC_RunActiveContent.js" type="text/javascript"></script>
<link href="niceforms-default.css" rel="stylesheet" type="text/css" />

<script> 

function mOvr(src,clrOver) { 
if (!src.contains(event.fromElement)) { 
src.style.cursor = 'hand'; 
src.bgColor = clrOver; 
} 
} 
function mOut(src,clrIn) { 
if (!src.contains(event.toElement)) { 
src.style.cursor = 'default'; 
src.bgColor = clrIn; 
} 
} 
function mClk(src) { 
if(event.srcElement.tagName=='TD') 
src.children.tags('A')[0].click(); 
} 


function validara(){
 	if (document.exclusao.a.value = " + Detalhes"){
 		document.getElementById('parcialRenda').style.display = 'block';
		//alert("primeira opcao" + flag);
		}else alert("Erro ao ocul");
 }
 function validarb(){
	 if(document.exclusao.b.value = " - Detalhe"){
		document.getElementById('parcialRenda').style.display = 'none';
		//alert("segunda opcao" + flag);
	}else alert("erro");
 }

</script> 
<style type="text/css">
<!--
.style1 {font-size: 13px}
-->
</style>
</head>

<body>
<!-- INICIO DIV SITE -->
<div id=site>
<!-- INICIO DIV TOPO -->
<!--<div id=topo>
<script type="text/javascript">
AC_FL_RunContent( 'codebase','http://download.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=7,0,19,0','width','770','height','83','src','topo','quality','high','pluginspage','http://www.macromedia.com/go/getflashplayer','movie','topo' ); //end AC code
</script><noscript><object classid="clsid:D27CDB6E-AE6D-11cf-96B8-444553540000" codebase="http://download.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=7,0,19,0" width="770" height="83">
      <param name="movie" value="topo.swf" />
      <param name="quality" value="high" />
      <embed src="topo.swf" quality="high" pluginspage="http://www.macromedia.com/go/getflashplayer" type="application/x-shockwave-flash" width="770" height="83"></embed>
    </object></noscript>
	
</div>-->	
<!-- FIM DIV TOPO -->
<!-- INICIO DIV MENU -->
<? include('includes/topo.php'); ?>
<!-- FIM DIV MENU -->
<!-- INICIO DIV CONTEUDO -->	
<?
$sql_tdprod="select * from tdprodutos where td_tipo = 'T'";//where td_clicod =".$_SESSION['cli_cod']."
$res = mysql_query($sql_tdprod) or die("Erro select td produtos tipo T table tdprodutos: ". mysql_error());
//$lin = mysql_fetch_array($res);

		while($lin = mysql_fetch_assoc($res))
		{
		

$sql_pedidos="select * from pedidos_cliente where pedcli_cod = ".$lin['td_numped']." Order by 'pedcli_cod' desc"; 
$resultado_pedidos = mysql_query($sql_pedidos) or die(mysql_error());
$linhapedidos = mysql_fetch_array($resultado_pedidos);
//$total_pedidos = mysql_num_rows($resultado);
$total_linha = mysql_num_rows($resultado_pedidos);

$sql_dp="select * from detalhe_pedidos where pedcli_cod = ".$linhapedidos['pedcli_cod']." and
									         prod_cod   = ".$lin['td_codprod']."";
$resdp = mysql_query($sql_dp) or die("Erro selctins table detalhe pedido: ". mysql_error());
$lindp = mysql_fetch_array($resdp);

$sql_p="select * from produtos where prod_cod = ".$lindp['prod_cod']."";
$resp = mysql_query($sql_p) or die("Esele table tdprodutos: ". mysql_error());
$linp = mysql_fetch_array($resp);
?>	
	
<!--<span class="vermelho">+ Detalhes:</span><span class="azul"> <?// echo $total_linha; ?></span>-->


<form name="exclusao" action="troca_produto.php" method="POST"  id="exclusao" enctype="multipart/form-data" target="_parent" >

  <div align="left">
  	<br>
  	<!--<input name="Deletar" type="submit" class="buttonSubmit" value="Deletar" />-->
  </div>
  <table width="770" border="0" cellspacing="0" style='border: solid 1px  #CCCCCC' cellpadding="0">
    <tr>
      <td bgcolor="#f4f4f4">
<table width="770" border="1" cellpadding="0" cellspacing="2" bordercolor="#CCCCCC" class="texto">
  <tr>
    <td onMouseOver="mOvr(this,'#ffffff');" onMouseOut="mOut(this,'#F4F4F4');" width="10%" height="25" bgcolor="#F4F4F4">
<div align="left"><strong>Pedido:</strong>&nbsp;</div>
</a></td>

    <td onMouseOver="mOvr(this,'#ffffff');" onMouseOut="mOut(this,'#F4F4F4');" width="19%" bgcolor="#F4F4F4">
<div align="left"> &nbsp;<strong>Data:</strong></div></a></td>

    <td onMouseOver="mOvr(this,'#ffffff');" onMouseOut="mOut(this,'#F4F4F4');" width="21%" bgcolor="#F4F4F4">
	<div align="left"> &nbsp;<strong>Valor:</strong></div></a></td>
    <td onMouseOver="mOvr(this,'#ffffff');" onMouseOut="mOut(this,'#F4F4F4');" width="21%" bgcolor="#F4F4F4"><div align="left"> &nbsp;<strong>Cliente:</strong></div></td>
    <td onMouseOver="mOvr(this,'#ffffff');" onMouseOut="mOut(this,'#F4F4F4');" width="23%" bgcolor="#F4F4F4"><div align="left"> &nbsp;<strong>Situa&ccedil;&atilde;o:</strong></div></td>
    <td onMouseOver="mOvr(this,'#ffffff');" onMouseOut="mOut(this,'#F4F4F4');" width="10%" bgcolor="#F4F4F4"><div align="left"> &nbsp;<strong>Excluir:</strong></div></td>
  </tr>
</table>
  
<?php do { ?>

<table width="770" border="1" cellpadding="0" cellspacing="2" bordercolor="#CCCCCC" class="texto">
  <tr>
    <td onMouseOver="mOvr(this,'#ffffff');" onMouseOut="mOut(this,'#F4F4F4');" width="10%" height="25" bgcolor="#F4F4F4"><div align="left"><?php echo $linhapedidos['pedcli_cod']; ?></div>
	<input type="hidden" name"cod" id="cod" value="<?php echo $linhapedidos['pedcli_cod']; ?>">
      </a></td>
    <td onMouseOver="mOvr(this,'#ffffff');" onMouseOut="mOut(this,'#F4F4F4');" width="19%" bgcolor="#F4F4F4"><div align="left">
	<img src='imagens/p/<?= $linp['prod_img_princ'] ?>' border='0' style='border: solid 1px #FFFFFF' />
	</div>
      </a></td>
    <td onMouseOver="mOvr(this,'#ffffff');" onMouseOut="mOut(this,'#F4F4F4');" width="21%" bgcolor="#F4F4F4"><div align="left"><?php echo $linp['prod_nome'] ?></div>
      </a></td>
    <td onMouseOver="mOvr(this,'#ffffff');" onMouseOut="mOut(this,'#F4F4F4');" width="21%" bgcolor="#F4F4F4"><div align="left"><?php echo $lin['td_nome'] ?></div></td>
	
    <td onMouseOver="mOvr(this,'#ffffff');" onMouseOut="mOut(this,'#F4F4F4');" width="23%" bgcolor="#F4F4F4"><div align="left">	
<?
if($lin['td_mot1']== "1") { 
?>
<font color='#FF0000'>Produto Avariado</font>
<?
} elseif($lin['td_mot1']== "2") { 
?> 
<font color="#006600">Produto Diferente do Solicitado</font> 
<?
}
elseif($lin['td_mot1']== "3") { 
?> 
<font color="blue">Produto Faltando Acessorio</font> 
<?
}
?>	

	</div></td>
    <td onMouseOver="mOvr(this,'#ffffff');" onMouseOut="mOut(this,'#F4F4F4');" width="10%" bgcolor="#F4F4F4">
		<div align="left">
		  <input name="aprov[]" type="radio" id="aprov" value="<?php echo $lin['td_numped'];
		  															 echo $lin['td_mot1']; ?>"   >
		   </div>
	</td>
	
  </tr>
  
  <table>
  <td>
  <input type="button" name="a" value=" + Detalhes" onClick="return validara(this.value)"/>
  <input type="button" name="b" value=" - Detalhes" onClick="return validarb(this.value)" />
  </td>
  </table>
  <div id="parcialRenda">
      
	  <table width="100%" border="0" align="center" cellpadding="2" cellspacing="0">
        <tr>
          <td class="tabelaproduto"><strong>Dados do Endere&ccedil;o de Entrega</strong></td>
        </tr>
        <tr>
          <td height="2"></td>
        </tr>
      </table>
      <strong><font color="#003366"> <br />
        </font></strong>



<?  
if($lin['td_mot1']== "1") { 
?>
	<font color='#FF0000' >Produto Avariado: </font><br>
	O produto "<strong class="titulo_menor">  <? echo $linp['prod_nome'] ?> </strong>" será recolhido e enviado para o seu devido fornecedor.
	Para que isto aconteça, confirme a troca:
	<td>
		<input name="Aprovar" type="submit" class="buttonSubmit" value="Aprovar" />
	</td>
<?
} elseif($lin['td_mot1']== "2") { 
?> 
<font color="#006600">Produto Diferente do Solicitado: </font><br>
	O produto "<strong class="titulo_menor">  <? echo $linp['prod_nome'] ?> </strong>" será recolhido e será enviado a correta solicitação do pedido ao cliente <?php echo $lin['td_nome'] ?>.
	Para que isto aconteça, confirme a troca:<br><br>
	<br><br>
	<tr>
		<td>
			Informe o Código do Novo Produto solicitado:
		</td>
	</tr>
	<tr>
		<td>
			<input name="cod" type="text" class="azul" />
		</td>
	</tr>
	<tr>
		<td>
			Informe a Quantidade solicitada:
		</td>
	</tr>
	<tr>
		<td>
			<input name="qt" type="text" class="azul" />
		</td>
	</tr>
	<tr>
		<td>
			Informe o Preco Unitário:
		</td>
	</tr>
	<tr>
		<td>
			<input name="pr" type="text" class="azul" />
		</td>
	</tr>
	<tr>
	<td>
		<input name="Aprovar" type="submit" class="buttonSubmit" value="Aprovar" />
	</td>
	</tr>
<?
}
elseif($lin['td_mot1']== "3") { 
?> 
<font color="blue">Produto Faltando Acessorio</font><br>
	O produto "<strong class="titulo_menor"> <? echo $linp['prod_nome'] ?> </strong>" será recolhido e será enviado a completa solicitação do pedido ao cliente <?php echo $lin['td_nome'] ?>.
	Para que isto aconteça, confirme a troca:<br><br>
	<br><br>
	<td>
		<input name="Aprovar" type="submit" class="buttonSubmit" value="Aprovar" />
	</td>
<?
}
?>
<strong><font color="#003366"><br />
<br /><br /></font></strong>
	  </table>
	
</table>

<?php } while ($linhapedidos = mysql_fetch_assoc($resultado_pedidos)); 
}//fim do while tdprodutos?>

<?php// mysql_free_result($resultado_pedidos); ?>	
	  
	  </td>
    </tr>
  </table> 
  <!--<input name="Deletar" type="submit" class="buttonSubmit" value="Deletar" />-->
    <? include("includes/rodape.php"); ?>
</form>	

<br />
</div>
<!-- FIM DIV CONTEUDO -->
<!-- INICIO DIV RODAPE -->
<!--<div id=rodape>
<script type="text/javascript">
AC_FL_RunContent( 'codebase','http://download.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=7,0,19,0','width','770','height','50','src','rodape','quality','high','pluginspage','http://www.macromedia.com/go/getflashplayer','movie','rodape' ); //end AC code
</script><noscript><object classid="clsid:D27CDB6E-AE6D-11cf-96B8-444553540000" codebase="http://download.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=7,0,19,0" width="770" height="50">
      <param name="movie" value="rodape.swf" />
      <param name="quality" value="high" />
      <embed src="rodape.swf" quality="high" pluginspage="http://www.macromedia.com/go/getflashplayer" type="application/x-shockwave-flash" width="770" height="50"></embed> </object></noscript>
</div>-->
<!-- FIM DIV RODAPE -->
</div>
<!-- FIM DIV SITE -->
</body>