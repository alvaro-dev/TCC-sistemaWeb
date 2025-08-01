<? 	
session_start();

include ("includes/conexao.php"); 
$selecionado = base64_decode($_GET['prod_cod']);

include ("includes/configpag.php");

//echo "cliente: ".$_SESSION["cli_cod"]."";
?><head>
	<link href="css/css.css" rel="stylesheet" type="text/css" />
	<link href="formcss/css.css" rel="stylesheet" type="text/css" />
	<link rel="stylesheet" href="css/lightbox.css" type="text/css" media="screen" />
	
	<script src="js/prototype.js" type="text/javascript"></script>
	<script src="js/scriptaculous.js?load=effects,builder" type="text/javascript"></script>
	<script src="js/lightbox.js" type="text/javascript"></script>

</head>

<div id="centralizar_site">
<table width="100%" border="0"  cellpadding="0" cellspacing="5">
  <tr>
    <td colspan="3" scope="row"> <?php include("includes/topo.php") ?> </td>
  </tr>
  <tr>
    <td width="180" valign="top" scope="row"><?php include("includes/categorias.php") ?></td>
    
	<td valign="top" class="borda">
	
	<!--- *** Resultado *** --->  
<?
$sql_produto= " select * from produtos where prod_cod Like '$selecionado' "; 
$resultado_produto = mysql_query($sql_produto) or die(mysql_error());
$linhaproduto = mysql_fetch_array($resultado_produto);
//$total_linha = mysql_num_rows($resultado);
?>

<?php do  { ?>

<h1><?php echo $linhaproduto['prod_nome']; ?></h1>
<table width='500' border='0' cellspacing='5' align="left"  class="borda">
  <tr>
    <td width="264" align="left" class="borda" style="background-color: #F3F3F3">
	  <div align="center" class="input_val">
	  <!--<img src='painel/imagens/p/<?=$linhaproduto['prod_img_princ']?>' border='0' style='border: solid 1px #FFFFFF' />-->
	  <a href="painel/imagens/g/<?=$linhaproduto['prod_img_princ']?>" rel="lightbox"><img src="painel/imagens/p/<?=$linhaproduto['prod_img_princ']?>" alt="Clique aqui para ampliar a imagem"/></a>
	  <br />
	  
	  </div>
	  <br />
	  <p class="borda" align="center" style="background-color: #EAEBEE">
	  	<a name="Detalhes" id="Detalhes" href="#Detalhes" class="link" >Informação do Produto</a>
	  </p>
	  <p class="borda" align="center" style="background-color: #EAEBEE">
	  <a href="painel/imagens/g/<?=$linhaproduto['prod_img_princ']?>" rel="lightbox">
	  	AMPLIAR IMAGEM
	  </a>
	  <!--	<a href="javascript:;" class="link" onClick="window.open('ampliar.php?prod_cod=<?//= $linhaproduto['prod_cod']?>','','width=340,height=280');""">AMPLIAR IMAGEM</a>-->
	  </p>
	</td>
	
	<td width="215" class="borda" style="background-color: #F3F3F3">
	<div class='link_categorias' style="font-size:14px">
	 	<br>Código Ref.: <?=$linhaproduto['prod_cod']?></br></br>
	</div>
	<p>
	  <div style="font-size:14px">
	  
		Preço: <b><?php if ($linhaproduto['prod_preco_promo'] == 0) {
							echo $linhaproduto['prod_preco']; 
						}
						else { 
							$econ = $linhaproduto['prod_preco'] - $linhaproduto['prod_preco_promo'];
							echo("<br>
					    	          de   <STRIKE>".$linhaproduto['prod_preco']. " </STRIKE><br />
 									  por 
 							  	<span class='red'>".$linhaproduto['prod_preco_promo']. " </span>
								<br> <br> Economize R$ $econ");
						}
		   ?>
	 <b><br /><br />
	 <?php if ($linhaproduto['prod_porc_juros'] != 0) {
							echo "<span class='blue'>Contém Juros de ".$linhaproduto['prod_porc_juros']."% mês.</span>"; 
						}
	?><b>
	</div>
	<br />
	<div align="center">
		<? if ($linhaproduto['prod_falta_estoq'] != '1'){ ?>
			  		<a class='classe1' href='carrinho.php?acao=incluir&amp;cod=<?php echo $linhaproduto['prod_cod']; ?>'><img src='img/Meu carrinho.gif' alt="Adicionar ao Carrinho"/></a>
		<? }else{ ?>
			  		<a class='classe1' href='seleciona_produto.php?prod_cod=<?php echo base64_encode($linhaproduto['prod_cod']);?>'><img src='img/Meu carrinho.gif' alt="Produto Esgotado! Espere atualizamos o estoque."/>
					</a>
			</p>
			<p><br />
					<span style="color:#999999">PRODUTO ESGOTADO</span></p>
		<? } 
		   if ($linhaproduto['prod_flag_frete'] == 'N'){
		    	echo "<br><br> <div <div class='link_categorias'>FRETE GRÁTIS </div>";
			}else if ($linhaproduto['prod_flag_frete'] == 'S') { 
				echo "<br><br> FRETE INCLUSO";
			}
		?>
		</div>
	</td>


    <tr valign="top" >
    	<td class="borda" style="background-color: #F3F3F3" width="264">
			<p>Detalhes do Produto</p>
			<? echo $linhaproduto['prod_desc']; ?>
		</td>
	</tr>
</table>

<?php } while ($linhaproduto = mysql_fetch_assoc($resultado_produto)); ?>
<?php

mysql_free_result($resultado_produto);

?>	
</td>
	
<!--- *** Fim Resultado *** --->	

    <td width="180" valign="top"><?php //include("includes/direita.php") ?></td>
  </tr>
  <tr>
    <td colspan="3" scope="row"> <?php include("includes/rodape.php") ?> </td>
  </tr>
</table>
</div>