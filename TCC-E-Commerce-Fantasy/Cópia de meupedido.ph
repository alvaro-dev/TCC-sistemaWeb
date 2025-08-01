<? 	
session_start();

include ("includes/conexao.php");
require("web-classes/TestaSession.php");

testaSessao(); 

include ("includes/configpag.php");

?>
<link href="css/css.css" rel="stylesheet" type="text/css" />

<body>
<div id="centralizar_site">

<table width="100%" border="0"  cellpadding="0" cellspacing="5">
  <tr>
    <td colspan="3" scope="row"><? 	include ("includes/topo.php"); ?></td>
  </tr>
  <tr>
  	<td align="justify">
		<a href='meupedido.php?opcao=1'>
			<font color='#FF0000'><span class="link">Pedidos por número</span><br /><br /></font>	
		</a>
		<a href='meupedido.php?opcao=2'>
		   <font color='#FF0000'><span class="link">Pedidos por data</span><br /><br /></font>
		</a>
		
		<a href='meupedido.php?opcao=3'>
		   <font color='#FF0000'><span class="link">Pedidos em Aberto</span><br /><br /></font>
		</a>
		
		<a href='meupedido.php?opcao=4'>
		   <font color='#FF0000'><span class="link">Pedidos em Análise</span><br /><br /></font>
		</a>
		
		<a href='meupedido.php?opcao=5'>
		   <font color='#FF0000'><span class="link">Pedidos em Andamento</span><br /><br /></font>
		</a>
		
		<a href='meupedido.php?opcao=6'>
		   <font color='#FF0000'><span class="link">Pedidos Entregues</span><br /><br /></font>
		</a>
		
		<a href='meupedido.php?opcao=7'>
		   <font color='#FF0000'><span class="link">Pedidos Cancelados</span><br /><br /></font>
		</a>		
		<a href='meupedido.php?opcao=8'>
		   <font color='#FF0000'><span class="link">Todos meus pedidos</span><br /><br /><br /></font>
		</a>
		
	</td>
    <td valign="top" align="justify">
<?php ############# OPCAO 1 ################################################################
		 
if ($_GET['opcao'] == 1) { 
   		
	 if (isset($_GET['nrpedido'])) {
	 	$sql_pedidos= " select * from pedidos_cliente where cli_cod ='". $_SESSION["cli_cod"] ."' and
														 pedcli_cod ='". $_GET['nrpedido'] ."'"; 
		$resultado_pedidos = mysql_query($sql_pedidos) or die(mysql_error());
		$linhapedidos = mysql_fetch_array($resultado_pedidos);
				
		do{?> 	
			<table width="100%" border="0" cellspacing="2" cellpadding="0">
				<tr>
					<td width="64" class="input" scope="row"><strong>N&ordm; Pedido</strong></td>
					<td width="74" class="input"><strong>Data</strong></td>
					<td width="74" class="input"><strong>Total</strong></td>
					<td width="143" class="input"><strong>Forma de Pgto.</strong></td>
					<td width="64" class="input"><strong>Status</strong></td>
				</tr>
				<tr>
					<td scope="row">&nbsp;<?php echo $linhapedidos['pedcli_cod']; ?></td>
					<td>&nbsp;<?php echo $linhapedidos['pedcli_dt_ped']; ?></td>
					<td>&nbsp;<?php echo $linhapedidos['pedcli_vlr_total']; ?></td>
					<td>&nbsp;
		<? if($linhapedidos['formpag_cod']== '1') { ?>
				<font color='#FF0000'>Boleto Bancário Banco Real</font> 
				<a href='boletophp/boleto_real.php?banco=BRE&pedido=<?php echo $linhapedidos['pedcli_cod']; ?>' target='_blank'>Clique Aqui para visualizar o Boleto</a>

<!--<a href='boleto/boleto.php?banco=bradesco&pedido=<?//php echo $linhapedidos['pedcli_cod']; ?>' target='_blank'><font color='#FF0000'>Boleto Bancário</font></a>-->
		<?
			}else if($linhapedidos['formpag_cod']== '2'){ 
		?>
			<font color='#FF0000'>Boleto Bancário Banco Brasil</font> 
			<a href='boletophp/boleto_real.php?banco=BB&pedido=<?php echo $linhapedidos['pedcli_cod']; ?>' target='_blank'>Clique Aqui para visualizar o Boleto</a>

<!--<a href='boleto/boleto.php?banco=bradesco&pedido=<?//php echo $linhapedidos['pedcli_cod']; ?>' target='_blank'><font color='#FF0000'>Boleto Bancário</font></a>-->
		<?
			}
			else if($linhapedidos['formpag_cod']== "13") { 
		?> 
				<font color='#FF0000'>Cartão de Credito &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Visa </font> 
		<?
			}
		?>
	</td>
	<td>&nbsp;
		<?	if($linhapedidos['pedcli_flag_sit']== "1") { ?>
				<font color='#FF0000'>Aberto</font>
		<?  } elseif($linhapedidos['pedcli_flag_sit']== "2") { ?> 
				<font color="#006600">Em Análise</font>
		<?  } elseif($linhapedidos['pedcli_flag_sit']== "3") { ?> 
				<font color="#006600">Em Andamento</font>	 
		<?	} elseif($linhapedidos['pedcli_flag_sit']== "4") { ?> 
				<font color="#006600">Concluído</font> 
		<?	} elseif($linhapedidos['pedcli_flag_sit']== "5") { ?> 
				<font color="#006600">Cancelado</font> 
		<?	}?>
	</td>
  </tr>
</table>

<?php } while ($linhapedidos = mysql_fetch_assoc($resultado_pedidos));
				mysql_free_result($resultado_pedidos);				   	 	
 } else{ //if (isset($_GET['nrpedido']) == 0) { echo "Pedido Não Cadastrado. Verifique o número correto."; } ?>   
 		
		<form name="pedido" method="get" action="meupedido.php" enctype="multipart/form-data">
			<br><br><font color='#FF0000'>Digite o Número do Pedido:</font>
			<p><input name="nrpedido" type="text" class="input_busca" value="0000000"></p>
			<p><input name="Submit" type="submit" class="input" value="ENVIAR" /></p>
			   <input name="opcao" type="hidden" value="1">
		</form>
 <? }
}
		############ FIM DA OPCAO 1 ################################################################
		############ OPCAO 2 ################################################################
else if ($_GET['opcao'] == 2) {	
if (isset($_GET['nrpedido'])) {
	 	$sql_pedidos= " select * from pedidos_cliente where cli_cod ='". $_SESSION["cli_cod"] ."' and
													  pedcli_dt_ped ='". $_GET['nrpedido'] ."'"; 
		$resultado_pedidos = mysql_query($sql_pedidos) or die(mysql_error());
		$linhapedidos = mysql_fetch_array($resultado_pedidos);
				
		do{?> 	
			<table width="100%" border="0" cellspacing="2" cellpadding="0">
				<tr>
					<td width="64" class="input" scope="row"><strong>N&ordm; Pedido</strong></td>
					<td width="74" class="input"><strong>Data</strong></td>
					<td width="74" class="input"><strong>Total</strong></td>
					<td width="143" class="input"><strong>Forma de Pgto.</strong></td>
					<td width="64" class="input"><strong>Status</strong></td>
				</tr>
				<tr>
					<td scope="row">&nbsp;<?php echo $linhapedidos['pedcli_cod']; ?></td>
					<td>&nbsp;<?php echo $linhapedidos['pedcli_dt_ped']; ?></td>
					<td>&nbsp;<?php echo $linhapedidos['pedcli_vlr_total']; ?></td>
					<td>&nbsp;
		<? if($linhapedidos['formpag_cod']== '1') { ?>
				<font color='#FF0000'>Boleto Bancário Banco Real</font> 
				<a href='boletophp/boleto_real.php?banco=BRE&pedido=<?php echo $linhapedidos['pedcli_cod']; ?>' target='_blank'>Clique Aqui para visualizar o Boleto</a>

<!--<a href='boleto/boleto.php?banco=bradesco&pedido=<?//php echo $linhapedidos['pedcli_cod']; ?>' target='_blank'><font color='#FF0000'>Boleto Bancário</font></a>-->
		<?
			}else if($linhapedidos['formpag_cod']== '2'){ 
		?>
			<font color='#FF0000'>Boleto Bancário Banco Brasil</font> 
			<a href='boletophp/boleto_real.php?banco=BB&pedido=<?php echo $linhapedidos['pedcli_cod']; ?>' target='_blank'>Clique Aqui para visualizar o Boleto</a>

<!--<a href='boleto/boleto.php?banco=bradesco&pedido=<?//php echo $linhapedidos['pedcli_cod']; ?>' target='_blank'><font color='#FF0000'>Boleto Bancário</font></a>-->
		<?
			}
			else if($linhapedidos['formpag_cod']== "13") { 
		?> 
				<font color='#FF0000'>Cartão de Credito &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Visa </font> 
		<?
			}
		?>
	</td>
	<td>&nbsp;
		<?	if($linhapedidos['pedcli_flag_sit']== "1") { ?>
				<font color='#FF0000'>Aberto</font>
		<?  } elseif($linhapedidos['pedcli_flag_sit']== "2") { ?> 
				<font color="#006600">Em Análise</font>
		<?  } elseif($linhapedidos['pedcli_flag_sit']== "3") { ?> 
				<font color="#006600">Em Andamento</font>	 
		<?	} elseif($linhapedidos['pedcli_flag_sit']== "4") { ?> 
				<font color="#006600">Concluído</font> 
		<?	} elseif($linhapedidos['pedcli_flag_sit']== "5") { ?> 
				<font color="#006600">Cancelado</font> 
		<?	}?>
	</td>
  </tr>
</table>

<?php } while ($linhapedidos = mysql_fetch_assoc($resultado_pedidos));
				mysql_free_result($resultado_pedidos);				   	 	
 } else{ //if (isset($_GET['nrpedido']) == 0) { echo "Pedido Não Cadastrado. Verifique o número correto."; } ?>   
 		
		<form name="pedido" method="get" action="meupedido.php" enctype="multipart/form-data">
			<br><br><font color='#FF0000'>Digite a Data da Solicitação do Pedido:</font>
			<p><input name="nrpedido" type="text" class="input_busca" value=""> dd/mm/aaaa</p>
			<p><input name="Submit" type="submit" class="input" value="ENVIAR" /></p>
			   <input name="opcao" type="hidden" value="2">
		</form>
 <? }
}
#################### FIM DA OPCAO 2 ################################################################
########################### OPCAO 3 ################################################################
else if ($_GET['opcao'] == 3) {	

	 	$sql_pedidos= " select * from pedidos_cliente where cli_cod ='". $_SESSION["cli_cod"] ."' and
													pedcli_flag_sit ='1'"; 
		$resultado_pedidos = mysql_query($sql_pedidos) or die(mysql_error());
		$linhapedidos = mysql_fetch_array($resultado_pedidos);
				
		do{?> 	
			<table width="100%" border="0" cellspacing="2" cellpadding="0">
				<tr>
					<td width="64" class="input" scope="row"><strong>N&ordm; Pedido</strong></td>
					<td width="74" class="input"><strong>Data</strong></td>
					<td width="74" class="input"><strong>Total</strong></td>
					<td width="143" class="input"><strong>Forma de Pgto.</strong></td>
					<td width="64" class="input"><strong>Status</strong></td>
				</tr>
				<tr>
					<td scope="row">&nbsp;<?php echo $linhapedidos['pedcli_cod']; ?></td>
					<td>&nbsp;<?php echo $linhapedidos['pedcli_dt_ped']; ?></td>
					<td>&nbsp;<?php echo $linhapedidos['pedcli_vlr_total']; ?></td>
					<td>&nbsp;
		<? if($linhapedidos['formpag_cod']== '1') { ?>
				<font color='#FF0000'>Boleto Bancário Banco Real</font> 
				<a href='boletophp/boleto_real.php?banco=BRE&pedido=<?php echo $linhapedidos['pedcli_cod']; ?>' target='_blank'>Clique Aqui para visualizar o Boleto</a>

<!--<a href='boleto/boleto.php?banco=bradesco&pedido=<?//php echo $linhapedidos['pedcli_cod']; ?>' target='_blank'><font color='#FF0000'>Boleto Bancário</font></a>-->
		<?
			}else if($linhapedidos['formpag_cod']== '2'){ 
		?>
			<font color='#FF0000'>Boleto Bancário Banco Brasil</font> 
			<a href='boletophp/boleto_real.php?banco=BB&pedido=<?php echo $linhapedidos['pedcli_cod']; ?>' target='_blank'>Clique Aqui para visualizar o Boleto</a>

<!--<a href='boleto/boleto.php?banco=bradesco&pedido=<?//php echo $linhapedidos['pedcli_cod']; ?>' target='_blank'><font color='#FF0000'>Boleto Bancário</font></a>-->
		<?
			}
			else if($linhapedidos['formpag_cod']== "13") { 
		?> 
				<font color='#FF0000'>Cartão de Credito &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Visa </font> 
		<?
			}
		?>
	</td>
	<td>
		&nbsp;<font color='#FF0000'>Aberto</font>
	</td>
  </tr>
</table>

<?php } while ($linhapedidos = mysql_fetch_assoc($resultado_pedidos));
				mysql_free_result($resultado_pedidos);

}
		############ FIM DA OPCAO 3 ################################################################
		############ OPCAO 4 ################################################################
else if ($_GET['opcao'] == 4) {	
		
		$sql_pedidos= " select * from pedidos_cliente where cli_cod ='". $_SESSION["cli_cod"] ."' and
													pedcli_flag_sit ='2'"; 
		$resultado_pedidos = mysql_query($sql_pedidos) or die(mysql_error());
		$linhapedidos = mysql_fetch_array($resultado_pedidos);
				
		do{?> 	
			<table width="100%" border="0" cellspacing="2" cellpadding="0">
				<tr>
					<td width="64" class="input" scope="row"><strong>N&ordm; Pedido</strong></td>
					<td width="74" class="input"><strong>Data</strong></td>
					<td width="74" class="input"><strong>Total</strong></td>
					<td width="143" class="input"><strong>Forma de Pgto.</strong></td>
					<td width="64" class="input"><strong>Status</strong></td>
				</tr>
				<tr>
					<td scope="row">&nbsp;<?php echo $linhapedidos['pedcli_cod']; ?></td>
					<td>&nbsp;<?php echo $linhapedidos['pedcli_dt_ped']; ?></td>
					<td>&nbsp;<?php echo $linhapedidos['pedcli_vlr_total']; ?></td>
					<td>&nbsp;
		<? if($linhapedidos['formpag_cod']== '1') { ?>
				<font color='#FF0000'>Boleto Bancário Banco Real</font> 
				<a href='boletophp/boleto_real.php?banco=BRE&pedido=<?php echo $linhapedidos['pedcli_cod']; ?>' target='_blank'>Clique Aqui para visualizar o Boleto</a>

<!--<a href='boleto/boleto.php?banco=bradesco&pedido=<?//php echo $linhapedidos['pedcli_cod']; ?>' target='_blank'><font color='#FF0000'>Boleto Bancário</font></a>-->
		<?
			}else if($linhapedidos['formpag_cod']== '2'){ 
		?>
			<font color='#FF0000'>Boleto Bancário Banco Brasil</font> 
			<a href='boletophp/boleto_real.php?banco=BB&pedido=<?php echo $linhapedidos['pedcli_cod']; ?>' target='_blank'>Clique Aqui para visualizar o Boleto</a>

<!--<a href='boleto/boleto.php?banco=bradesco&pedido=<?//php echo $linhapedidos['pedcli_cod']; ?>' target='_blank'><font color='#FF0000'>Boleto Bancário</font></a>-->
		<?
			}
			else if($linhapedidos['formpag_cod']== "13") { 
		?> 
				<font color='#FF0000'>Cartão de Credito &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Visa </font> 
		<?
			}
		?>
	</td>
	<td>&nbsp;
		<font color="#006600">Em Análise</font>
	</td>
  </tr>
</table>

<?php } while ($linhapedidos = mysql_fetch_assoc($resultado_pedidos));
				mysql_free_result($resultado_pedidos);

}
################### FIM DA OPCAO 4 ################################################################
########################## OPCAO 5 ################################################################
else if ($_GET['opcao'] == 5) {	
		
		$sql_pedidos= " select * from pedidos_cliente where cli_cod ='". $_SESSION["cli_cod"] ."' and
													pedcli_flag_sit ='3'"; 
		$resultado_pedidos = mysql_query($sql_pedidos) or die(mysql_error());
		$linhapedidos = mysql_fetch_array($resultado_pedidos);
				
		do{?> 	
			<table width="100%" border="0" cellspacing="2" cellpadding="0">
				<tr>
					<td width="64" class="input" scope="row"><strong>N&ordm; Pedido</strong></td>
					<td width="74" class="input"><strong>Data</strong></td>
					<td width="74" class="input"><strong>Total</strong></td>
					<td width="143" class="input"><strong>Forma de Pgto.</strong></td>
					<td width="64" class="input"><strong>Status</strong></td>
				</tr>
				<tr>
					<td scope="row">&nbsp;<?php echo $linhapedidos['pedcli_cod']; ?></td>
					<td>&nbsp;<?php echo $linhapedidos['pedcli_dt_ped']; ?></td>
					<td>&nbsp;<?php echo $linhapedidos['pedcli_vlr_total']; ?></td>
					<td>&nbsp;
		<? if($linhapedidos['formpag_cod']== '1') { ?>
				<font color='#FF0000'>Boleto Bancário Banco Real</font> 
				<a href='boletophp/boleto_real.php?banco=BRE&pedido=<?php echo $linhapedidos['pedcli_cod']; ?>' target='_blank'>Clique Aqui para visualizar o Boleto</a>

<!--<a href='boleto/boleto.php?banco=bradesco&pedido=<?//php echo $linhapedidos['pedcli_cod']; ?>' target='_blank'><font color='#FF0000'>Boleto Bancário</font></a>-->
		<?
			}else if($linhapedidos['formpag_cod']== '2'){ 
		?>
			<font color='#FF0000'>Boleto Bancário Banco Brasil</font> 
			<a href='boletophp/boleto_real.php?banco=BB&pedido=<?php echo $linhapedidos['pedcli_cod']; ?>' target='_blank'>Clique Aqui para visualizar o Boleto</a>

<!--<a href='boleto/boleto.php?banco=bradesco&pedido=<?//php echo $linhapedidos['pedcli_cod']; ?>' target='_blank'><font color='#FF0000'>Boleto Bancário</font></a>-->
		<?
			}
			else if($linhapedidos['formpag_cod']== "13") { 
		?> 
				<font color='#FF0000'>Cartão de Credito &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Visa </font> 
		<?
			}
		?>
	</td>
	<td>&nbsp;
		<font color="#006600">Em Andamento</font>
	</td>
  </tr>
</table>

<?php } while ($linhapedidos = mysql_fetch_assoc($resultado_pedidos));
				mysql_free_result($resultado_pedidos);

}
################### FIM DA OPCAO 5 ################################################################
########################## OPCAO 6 ################################################################
else if ($_GET['opcao'] == 6) {	
		
		$sql_pedidos= " select * from pedidos_cliente where cli_cod ='". $_SESSION["cli_cod"] ."' and
													pedcli_flag_sit ='4'"; 
		$resultado_pedidos = mysql_query($sql_pedidos) or die(mysql_error());
		$linhapedidos = mysql_fetch_array($resultado_pedidos);
				
		do{?> 	
			<table width="100%" border="0" cellspacing="2" cellpadding="0">
				<tr>
					<td width="64" class="input" scope="row"><strong>N&ordm; Pedido</strong></td>
					<td width="74" class="input"><strong>Data</strong></td>
					<td width="74" class="input"><strong>Total</strong></td>
					<td width="143" class="input"><strong>Forma de Pgto.</strong></td>
					<td width="64" class="input"><strong>Status</strong></td>
				</tr>
				<tr>
					<td scope="row">&nbsp;<?php echo $linhapedidos['pedcli_cod']; ?></td>
					<td>&nbsp;<?php echo $linhapedidos['pedcli_dt_ped']; ?></td>
					<td>&nbsp;<?php echo $linhapedidos['pedcli_vlr_total']; ?></td>
					<td>&nbsp;
		<? if($linhapedidos['formpag_cod']== '1') { ?>
				<font color='#FF0000'>Boleto Bancário Banco Real</font> 
				<a href='boletophp/boleto_real.php?banco=BRE&pedido=<?php echo $linhapedidos['pedcli_cod']; ?>' target='_blank'>Clique Aqui para visualizar o Boleto</a>

<!--<a href='boleto/boleto.php?banco=bradesco&pedido=<?//php echo $linhapedidos['pedcli_cod']; ?>' target='_blank'><font color='#FF0000'>Boleto Bancário</font></a>-->
		<?
			}else if($linhapedidos['formpag_cod']== '2'){ 
		?>
			<font color='#FF0000'>Boleto Bancário Banco Brasil</font> 
			<a href='boletophp/boleto_real.php?banco=BB&pedido=<?php echo $linhapedidos['pedcli_cod']; ?>' target='_blank'>Clique Aqui para visualizar o Boleto</a>

<!--<a href='boleto/boleto.php?banco=bradesco&pedido=<?//php echo $linhapedidos['pedcli_cod']; ?>' target='_blank'><font color='#FF0000'>Boleto Bancário</font></a>-->
		<?
			}
			else if($linhapedidos['formpag_cod']== "13") { 
		?> 
				<font color='#FF0000'>Cartão de Credito &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Visa </font> 
		<?
			}
		?>
	</td>
	<td>&nbsp;
		<font color="#006600">Concluídas</font>
	</td>
  </tr>
</table>

<?php } while ($linhapedidos = mysql_fetch_assoc($resultado_pedidos));
				mysql_free_result($resultado_pedidos);

}
##################### FIM DA OPCAO 6 ################################################################
########################## OPCAO 7 ################################################################
else if ($_GET['opcao'] == 7) {	
		
		$sql_pedidos= " select * from pedidos_cliente where cli_cod ='". $_SESSION["cli_cod"] ."' and
													pedcli_flag_sit ='5'"; 
		$resultado_pedidos = mysql_query($sql_pedidos) or die(mysql_error());
		$linhapedidos = mysql_fetch_array($resultado_pedidos);
				
		do{?> 	
			<table width="100%" border="0" cellspacing="2" cellpadding="0">
				<tr>
					<td width="64" class="input" scope="row"><strong>N&ordm; Pedido</strong></td>
					<td width="74" class="input"><strong>Data</strong></td>
					<td width="74" class="input"><strong>Total</strong></td>
					<td width="143" class="input"><strong>Forma de Pgto.</strong></td>
					<td width="64" class="input"><strong>Status</strong></td>
				</tr>
				<tr>
					<td scope="row">&nbsp;<?php echo $linhapedidos['pedcli_cod']; ?></td>
					<td>&nbsp;<?php echo $linhapedidos['pedcli_dt_ped']; ?></td>
					<td>&nbsp;<?php echo $linhapedidos['pedcli_vlr_total']; ?></td>
					<td>&nbsp;
		<? if($linhapedidos['formpag_cod']== '1') { ?>
				<font color='#FF0000'>Boleto Bancário Banco Real</font> 
				<a href='boletophp/boleto_real.php?banco=BRE&pedido=<?php echo $linhapedidos['pedcli_cod']; ?>' target='_blank'>Clique Aqui para visualizar o Boleto</a>

<!--<a href='boleto/boleto.php?banco=bradesco&pedido=<?//php echo $linhapedidos['pedcli_cod']; ?>' target='_blank'><font color='#FF0000'>Boleto Bancário</font></a>-->
		<?
			}else if($linhapedidos['formpag_cod']== '2'){ 
		?>
			<font color='#FF0000'>Boleto Bancário Banco Brasil</font> 
			<a href='boletophp/boleto_real.php?banco=BB&pedido=<?php echo $linhapedidos['pedcli_cod']; ?>' target='_blank'>Clique Aqui para visualizar o Boleto</a>

<!--<a href='boleto/boleto.php?banco=bradesco&pedido=<?//php echo $linhapedidos['pedcli_cod']; ?>' target='_blank'><font color='#FF0000'>Boleto Bancário</font></a>-->
		<?
			}
			else if($linhapedidos['formpag_cod']== "13") { 
		?> 
				<font color='#FF0000'>Cartão de Credito &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Visa </font> 
		<?
			}
		?>
	</td>
	<td>&nbsp;
		<font color="#A98700">Canceladas</font>
	</td>
  </tr>
</table>

<?php } while ($linhapedidos = mysql_fetch_assoc($resultado_pedidos));
				mysql_free_result($resultado_pedidos);

}
##################### FIM DA OPCAO 7 ################################################################

##################### OPCAO 8 #######################################################################
			 else if ($_GET['opcao'] == 8) {	?>
		<!--- *** Resultado da listagem dos pedidos *** -->
		<span class="link">Meus Pedidos</span><br />
		<!--<form action="meupedido.php" name="form" enctype="application/x-www-form-urlencoded">-->
		<?
		$sql_pedidos= " select * from pedidos_cliente where cli_cod ='". $_SESSION["cli_cod"] ."'"; 
		$resultado_pedidos = mysql_query($sql_pedidos) or die(mysql_error());
		$linhapedidos = mysql_fetch_array($resultado_pedidos);
		//$total_pedidos = mysql_num_rows($resultado);
		?>

		<?php do { ?>
 	
			<table width="100%" border="0" cellspacing="2" cellpadding="0">
				<tr>
					<td width="64" class="input" scope="row"><strong>N&ordm; Pedido</strong></td>
					<td width="74" class="input"><strong>Data</strong></td>
					<td width="74" class="input"><strong>Total</strong></td>
					<td width="143" class="input"><strong>Forma de Pgto.</strong></td>
					<td width="64" class="input"><strong>Status</strong></td>
				</tr>
				<tr>
					<td scope="row">&nbsp;<?php echo $linhapedidos['pedcli_cod']; ?></td>
					<td>&nbsp;<?php echo $linhapedidos['pedcli_dt_ped']; ?></td>
					<td>&nbsp;<?php echo $linhapedidos['pedcli_vlr_total']; ?></td>
					<td>&nbsp;
		<? if($linhapedidos['formpag_cod']== '1') { ?>
				<font color='#FF0000'>Boleto Bancário Banco Real</font> 
				<a href='boletophp/boleto_real.php?banco=BRE&pedido=<?php echo $linhapedidos['pedcli_cod']; ?>' target='_blank'>Clique Aqui para visualizar o Boleto</a>

<!--<a href='boleto/boleto.php?banco=bradesco&pedido=<?//php echo $linhapedidos['pedcli_cod']; ?>' target='_blank'><font color='#FF0000'>Boleto Bancário</font></a>-->
		<?
			}else if($linhapedidos['formpag_cod']== '2'){ 
		?>
			<font color='#FF0000'>Boleto Bancário Banco Brasil</font> 
			<a href='boletophp/boleto_real.php?banco=BB&pedido=<?php echo $linhapedidos['pedcli_cod']; ?>' target='_blank'>Clique Aqui para visualizar o Boleto</a>

<!--<a href='boleto/boleto.php?banco=bradesco&pedido=<?//php echo $linhapedidos['pedcli_cod']; ?>' target='_blank'><font color='#FF0000'>Boleto Bancário</font></a>-->
		<?
			}
			else if($linhapedidos['formpag_cod']== "13") { 
		?> 
				<font color='#FF0000'>Cartão de Credito &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Visa </font> 
		<?
			}
		?>
	</td>
	<td>&nbsp;
		<?	if($linhapedidos['pedcli_flag_sit']== "1") { ?>
				<font color='#FF0000'>Aberto</font>
		<?  } elseif($linhapedidos['pedcli_flag_sit']== "2") { ?> 
				<font color="#006600">Em Análise</font>
		<?  } elseif($linhapedidos['pedcli_flag_sit']== "3") { ?> 
				<font color="#003388">Em Andamento</font>	 
		<?	} elseif($linhapedidos['pedcli_flag_sit']== "4") { ?> 
				<font color="#A98700">Concluído</font> 
		<?	} elseif($linhapedidos['pedcli_flag_sit']== "5") { ?> 
				<font color="#CDE721">Cancelado</font> 
		<?	}?>
	</td>
  </tr>
</table>

<?php } while ($linhapedidos = mysql_fetch_assoc($resultado_pedidos)); ?>

<?php mysql_free_result($resultado_pedidos); ?>
<!--</form>-->
<!--- *** FIM  Resultado da listagem dos pedidos *** -->						
<? }
	############ FIM DA OPCAO 6 #####################################################################
?>
</td>
</tr>
  </table>

</div>
</body>