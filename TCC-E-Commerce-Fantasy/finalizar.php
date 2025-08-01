<? 	
session_start();

include "includes/conexao.php";
require("web-classes/TestaSession.php");

testaSessao();

include ("includes/configpag.php");

 $total_geral = $_GET["tot_compra"];
 $valor_frete = $_GET["frete"];
 $valordeclarado = $_GET["valordeclarado"];
 $servico_frete = $_GET["servico"];
 $cepdestino = $_GET["cep"];
//echo "TOTAL: $total_geral";
?>

<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title><?=$titulo_site?></title>
<link href="css/css.css" rel="stylesheet" type="text/css" />
<link href="css/formcss.css" rel="stylesheet" type="text/css" />
</head>

<!-- ===================== SCRIPT PARA MASARAR CAMPO ============================================ -->

<script language="javascript">
//Input somente numeros usado: onkeypress="return campo_numerico(event)" 
function campo_numerico(evt)
{
         var charCode = (evt.which) ? evt.which : event.keyCode;
         if (charCode > 31 && (charCode < 48 || charCode > 57))
            return false;
         return true;
}
//Mascaras Uso: onkeyup="mascara(this.value, this.id, '####.##.##.#######-#/#', event)"
function mascara(valor, id, mascara, evento){
//inicializa a variavel que vai conter o valor final
	var valorFinal = "";
//verifica o que foi digitada para que seja verificado se é somente números ou não
	var tecla = evento.keyCode;
//manetem o tamanho original do campo sem retirar a máscara
	var valorOriginal = valor;
//inicializa um array com todos os caracteres que serão retirado
	var arrNaoPermitidos = new Array("-", ".", "/", "\\", "|", "(", ")", ":", " ");
//retira qualquer máscatra que já tenho sido colocada
	for(i1=0;i1<valor.length;i1++)
	{
		for(i2=0;i2<arrNaoPermitidos.length;i2++)
		{
			if(valor.charAt(i1) == arrNaoPermitidos[i2])
			{
				valor = valor.toString().replace( arrNaoPermitidos[i2], "" );
			}
		}
	}
//verifica se foi precionado o backspae
	if(tecla != 8)
	{
//verifica se já não ultrapassou o tamanha máximo da máscara
		if(mascara.length >= valorOriginal.length)
		{
//loop em cima do valor do campo sem a máscara
			jaTemMascara = false;
			for(i=0;i<valor.length;i++)
			{
//verifica se a string já recebeu alguma máscara ou não
			if(jaTemMascara == false)
			{
//verifica se o tipo da entrada de dados tem que ser némerica
				if(mascara.charAt(i) == "#")
				{
//verifica se foi digitado somente números
				if(((tecla > 95) && (tecla < 106)) || ((tecla > 47) && (tecla < 58)) || tecla == 9 || tecla == 16)
				{
//0 = 96 ou 48
//1 = 97 ou 49
//2 = 98 ou 50
//3 = 99 ou 51
//4 = 100 ou 52
//5 = 101 ou 53
//6 = 102 ou 54
//7 = 103 ou 55
//8 = 104 ou 56
//9 = 105 ou 57
//tecla == 9 = tab
					valorFinal = valorFinal+ valor.charAt(i);
				}
				else//se não foi digitado um número é retirado o caracter da string
				{
					valorFinal = valorOriginal.substring(0, valorOriginal.length -1);
				}
			}
			else if(mascara.charAt(i) == "@")//verifica se o tipo da entrada é qualquer caracter
			{
				valorFinal = valorFinal+ valor.charAt(i);
			}
			else//se não for quelaquer caracter é algum elemento da máscara
			{
//verifica se o próxima depois da máscara é númerica 
			if(mascara.charAt(i + 1) == "#")
			{
//verifica se foi digitado somente números
				if(((tecla > 95) && (tecla < 106)) || ((tecla > 47) && (tecla < 58)) || tecla == 9 || tecla == 16)
				{
//0 = 96 ou 48
//1 = 97 ou 49
//2 = 98 ou 50
//3 = 99 ou 51
//4 = 100 ou 52
//5 = 101 ou 53
//6 = 102 ou 54
//7 = 103 ou 55
//8 = 104 ou 56
//9 = 105 ou 57
//tecla == 9 = tab
					valorFinal = valorFinal + mascara.charAt(i + jaTemMascara)+ valor.charAt(i);
					jaTemMascara = jaTemMascara + 1;
				}
				else//se não foi digitado um número é retirado o caracter da string
				{
					valorFinal = valorOriginal.substring(0, valorOriginal.length -1);
				}
			}
			else// se não é númerico então pode ser qualuqer caracter
			{
				valorFinal = valorFinal + mascara.charAt(i + jaTemMascara)+ valor.charAt(i);
				jaTemMascara = jaTemMascara + 1;
			}
		}
	}
	else//else da verificação da máscara
	{
//verifica se foi digitado somente números
	if(mascara.charAt(i + jaTemMascara) == "#")
	{
//verifica se foi digitado somente números
		if(((tecla > 95) && (tecla < 106)) || ((tecla > 47) && (tecla < 58)) || tecla == 9 || tecla == 16)
		{
//0 = 96 ou 48
//1 = 97 ou 49
//2 = 98 ou 50
//3 = 99 ou 51
//4 = 100 ou 52
//5 = 101 ou 53
//6 = 102 ou 54
//7 = 103 ou 55
//8 = 104 ou 56
//9 = 105 ou 57
//tecla == 9 = tab
			valorFinal = valorFinal+ valor.charAt(i);
		}
		else//se não foi digitado um número é retirado o caracter da string
		{
			valorFinal = valorOriginal.substring(0, valorOriginal.length -1);
		}
	}
	else if(mascara.charAt(i + jaTemMascara) == "@")//verifica se o tipo da entrada é qualquer caracter
	{
		valorFinal = valorFinal+ valor.charAt(i);
	}
	else
	{
//verifica se foi digitado somente números
		if(mascara.charAt(i + jaTemMascara +1) == "#")
	{
//verifica se foi digitado somente números
		if(((tecla > 95) && (tecla < 106)) || ((tecla > 47) && (tecla < 58)) || tecla == 9 || tecla == 16)
		{
//0 = 96 ou 48
//1 = 97 ou 49
//2 = 98 ou 50
//3 = 99 ou 51
//4 = 100 ou 52
//5 = 101 ou 53
//6 = 102 ou 54
//7 = 103 ou 55
//8 = 104 ou 56
//9 = 105 ou 57
//tecla == 9 = tab
			valorFinal = valorFinal + mascara.charAt(i + jaTemMascara)+ valor.charAt(i);
			jaTemMascara = jaTemMascara + 1;
		}
		else//se não foi digitado um número é retirado o caracter da string
		{
			valorFinal = valorOriginal.substring(0, valorOriginal.length -1);
		}
	}
	else// se não é númerico então pode ser qualuqer caracter
	{
		valorFinal = valorFinal + mascara.charAt(i + jaTemMascara)+ valor.charAt(i);
		jaTemMascara = jaTemMascara + 1;
	}
	}
	}//fim da verificação da máscara
	}
}
else
{
	valorFinal = valorOriginal.substring(0, mascara.length);
}//final da verificação do tamanha máximo da string
}
else
{
//valorFinal = valorOriginal.substring(0, valorOriginal.length -1)
	valorFinal = valorOriginal.substring(0, valorOriginal.length);
}//final da verificação do backspace
	document.getElementById(id).value = valorFinal;
}
</script>

<!-- ===================== FIM DO SCRIPT PARA VALIDAR MASCARA DE CAMPOS ========================  -->

<script language="javascript">
var res = 1;
</script>

<script language="javascript">
	function validaform(){
<!-- ####################### VALIDAÇÃO DO CAMPO ENDEREÇO ####################################### -->
		if((document.form.idFormaPagamento[2].checked == true)&&(res == 1)){
			res = res + 1;
			alert("Para continuar com esta forma de pagamento, preencha seus dados no seguinte formulário." + res);
			
			window.open('cartao.php?preco=<?= $total_geral ?>','','width=540,height=480');
			return false;
		}
		else if((document.form.idFormaPagamento[0].checked == false)&&
				(document.form.idFormaPagamento[1].checked == false)&&
				(document.form.idFormaPagamento[2].checked == false)) {
			alert("Para continuar selecione uma forma de pagamento válida.");
			return false;
		}
		if(document.form.endereco.value == ""){
				alert("O campo contendo o seu Endereço é um campo obrigatório e deve ser preenchido.");
				document.form.endereco.focus();
				document.form.endereco.style.border = "1px solid red";
				document.form.numero.style.border = "1px solid black";
				document.form.bairro.style.border = "1px solid black";
				document.form.cidade.style.border = "1px solid black";
				document.form.estado.style.border = "1px solid black";
				document.form.cep.style.border = "1px solid black";
				document.form.tel.style.border = "1px solid black";
				return false;
		}
<!-- ####################### FIM VALIDAÇÃO ENDERECO ####################################### -->	

<!-- ####################### VALIDAÇÃO DO CAMPO NUMERO ####################################### -->
		if(document.form.numero.value == ""){
				alert("O campo contendo o Numero é um campo obrigatório e deve ser preenchido.");
				document.form.numero.focus();
				document.form.numero.style.border = "1px solid red";
				document.form.endereco.style.border = "1px solid black";
				document.form.bairro.style.border = "1px solid black";
				document.form.cidade.style.border = "1px solid black";
				document.form.estado.style.border = "1px solid black";
				document.form.cep.style.border = "1px solid black";
				document.form.tel.style.border = "1px solid black";
				return false;
		}
<!-- ####################### FIM VALIDAÇÃO NUMERO ####################################### -->

<!-- ####################### VALIDAÇÃO DO CAMPO BAIRRO ####################################### -->
		if(document.form.bairro.value == ""){
				alert("O campo contendo o Bairro é um campo obrigatório e deve ser preenchido.");
				document.form.bairro.focus();
				document.form.bairro.style.border = "1px solid red";
				document.form.endereco.style.border = "1px solid black";
				document.form.numero.style.border = "1px solid black";
				document.form.cidade.style.border = "1px solid black";
				document.form.estado.style.border = "1px solid black";
				document.form.cep.style.border = "1px solid black";
				document.form.tel.style.border = "1px solid black";
				return false;
		}
<!-- ####################### FIM VALIDAÇÃO DO CAMPO BAIRRO ###################################### -->	

<!-- ####################### VALIDAÇÃO DO CAMPO CEP ############################################ -->
		if(document.form.cep.value == ""){
				alert("O campo contendo o Cep é um campo obrigatório e deve ser preenchido corretamente.");
				document.form.cep.focus();
				document.form.cep.style.border = "1px solid red";
				document.form.endereco.style.border = "1px solid black";
				document.form.numero.style.border = "1px solid black";
				document.form.bairro.style.border = "1px solid black";
				document.form.cidade.style.border = "1px solid black";
				document.form.estado.style.border = "1px solid black";
				document.form.tel.style.border = "1px solid black";
				return false;
		}
		if(document.form.cep.value.length < 9){
				alert("Cep inválido. Preencha um CEP válido");
				document.form.cep.focus();
				document.form.cep.style.border = "1px solid red";
				document.form.endereco.style.border = "1px solid black";
				document.form.numero.style.border = "1px solid black";
				document.form.bairro.style.border = "1px solid black";
				document.form.cidade.style.border = "1px solid black";
				document.form.estado.style.border = "1px solid black";
				document.form.tel.style.border = "1px solid black";
				return false;
		}
<!-- ####################### FIM VALIDANDO CEP ####################################### -->

<!-- ####################### VALIDAÇÃO DO CAMPO CIDADE ########################################## -->
		if(document.form.cidade.value == ""){
				alert("O campo contendo a Cidade é um campo obrigatório e deve ser preenchido.");
				document.form.cidade.focus();
				document.form.cidade.style.border = "1px solid red";
				document.form.endereco.style.border = "1px solid black";
				document.form.numero.style.border = "1px solid black";
				document.form.bairro.style.border = "1px solid black";
				document.form.estado.style.border = "1px solid black";
				document.form.cep.style.border = "1px solid black";
				document.form.tel.style.border = "1px solid black";
				return false;
		}
<!-- ####################### FIM VALIDAÇÃO CAMPO CIDADE ####################################### -->
		
<!-- ####################### VALIDAÇÃO DO CAMPO ESTADO ######################################### -->
		if(document.form.estado.value == ""){
				alert("O campo contendo o Estado é um campo obrigatório e deve ser preenchido.");
				document.form.estado.focus();
				document.form.estado.style.border = "1px solid red";
				document.form.endereco.style.border = "1px solid black";
				document.form.numero.style.border = "1px solid black";
				document.form.bairro.style.border = "1px solid black";
				document.form.cidade.style.border = "1px solid black";
				document.form.cep.style.border = "1px solid black";
				document.form.tel.style.border = "1px solid black";
				return false;
		}
<!-- ####################### FIM VALIDAÇAO ESTADO ############################################## -->

<!-- ####################### VALIDAÇÃO DO CAMPO TELEFONE ####################################### -->
		if(document.form.tel.value == ""){
				alert("O campo contendo o Telefone é um campo obrigatório e deve ser preenchido corretamente.");
				document.form.tel.focus();
				document.form.tel.style.border = "1px solid red";
				document.form.endereco.style.border = "1px solid black";
				document.form.numero.style.border = "1px solid black";
				document.form.bairro.style.border = "1px solid black";
				document.form.cidade.style.border = "1px solid black";
				document.form.estado.style.border = "1px solid black";
				document.form.cep.style.border = "1px solid black";
				return false;
		}
		if(document.form.tel.value.length < 13){
				alert("Telefone inválido. Preencha um Telefone válido");
				document.form.tel.focus();
				document.form.tel.style.border = "1px solid red";
				document.form.endereco.style.border = "1px solid black";
				document.form.numero.style.border = "1px solid black";
				document.form.bairro.style.border = "1px solid black";
				document.form.cidade.style.border = "1px solid black";
				document.form.estado.style.border = "1px solid black";
				document.form.cep.style.border = "1px solid black";
				return false;
		}
<!-- ################### FIM VALIDAÇÃO DO CAMPO TELEFONE ####################################### -->
		return true;
	}
	
	
	function remove(str, sub) {
   i = str.indexOf(sub);
   r = "";
   if (i == -1) return str;
   r += str.substring(0,i) + remove(str.substring(i + sub.length), sub);
   return r;
 }

</script>

<body>

<div id="centralizar_site">

<table width="100%" border="0" cellpadding="0" cellspacing="5">
  <tr>
	<td colspan="3" scope="row"><?php include("includes/topo.php") ?> </td>
  </tr>
  
  <tr>
    <td valign="top">
<!--- ***  Resultado ************************************************************************* --->	
<form name="form" action="confirma.php"  method="post" enctype="multipart/form-data" onSubmit="return validaform()">
<table width="100%" border="0" cellpadding="0" cellspacing="4"> 
  <tr>
    <td width="490" height="25" class="input">Produto</td>
    <td width="90" class="input"><div align="center">Qtd.</div></td>
    <td width="130" class="input"><div align="center">Valor </div></td>
    <td width="130" class="input"><div align="center"> Total </div></td>
  </tr>
</table>

<!-- ///////////// TABELA DE APRESENTAÇÃO DOS DADOS DA COMPRA /////////////////////////////////// -->

<table width="100%" border="0" cellpadding="0" cellspacing="4">
<?
		$banco = mysql_select_db("fantasy_db")
				or die("Não foi possivel selecionar o banco de dados: ". mysql_error());
		
		$consulta = "SELECT * FROM tbl_carrinho WHERE tbl_carrinho.id = '".$_SESSION["cli_cod"]."'";
			//$consulta = "select * from frete where f_desc = '".$_GET['valor']."'";
		$resultado = mysql_query($consulta)
				or die("Erro na consulta: ". mysql_error());
	
		while($linha = mysql_fetch_assoc($resultado))
		{
			$id    = $linha["id"];
			$codp  = $linha["cod"];
			$nome  = $linha["nome"];
			$qtd   = $linha["qtd"];
			$preco = $linha["preco"];
/*echo "<b>ID:</b> $id <br>";echo "<b>COD PROD:</b> $codp <br>";echo "<b>Nome:</b> $nome <br>";			echo "<b>QTD PROD:</b> $qtd <br>";echo "<b>Preco PROD:</b> $preco <br>";*/
?>	
  <tr class="titulo">
    <td width="490" height="22" class="input1"><div align="left">
		
<input name="produto" type="hidden" id="produto"  value="<? echo" $nome " ;  ?> " size="40" />

&nbsp;&nbsp;<? echo" $nome ";  ?>
</div>
</td>
    <td width="90" class="input1">
        <div align="center">
          <input name="qtd" type="hidden"  class="input"  id="qtd"  value="<?= $qtd ?>" size="4" />

          <? echo " $qtd ";?>
          </div>
	</td>
    <td width="130" class="input1">
		<div align="right">
          <input name="preco" type="hidden" class="input" id="preco"  value="<? echo "$preco"; ?> " size="15" />

          <? echo "R$ $preco"; ?> &nbsp;&nbsp;
		</div>
	</td>

    <td width="130" class="input1">
		<div align="right">
    		<? $total = $preco * $qtd;
			   echo "R$ $total";
			?>&nbsp;&nbsp;
		</div>
	</td>
</tr>

<?php
}

?>

<input name="servico" type="hidden" id="servico"  value="<?php	if ($servico_frete == 0 ){
														 			echo "NÃO INCLUSO";
																}
																else if ($servico_frete == 40010 ){
								 									echo "SEDEX";
																}
																else if ($servico_frete == 41106 ){
														 			echo "PAC";
																}																
											 		 		?>">

</table>

<table width="100%" border="0" cellspacing="4" cellpadding="0">
    <tr>
      <td scope="row" class="input">
	  <div align="right"><strong>Valor Total : </div></strong>
      </td>

	  <input name="valordeclarado" type="hidden" id="valordeclar" value="<?= $valordeclarado ?>" > 
      <td width="130" class="input1">
	  	<p>&nbsp;R$ <? echo "$valordeclarado"; ?></p>
	  </td>
    </tr>
	
	<tr>
      <td scope="row" class="input">
	  <div align="right"><strong>Frete : </div></strong>
      </td>

	  <input name="valorfrete" type="hidden" id="valorfrete" value="<?= $valor_frete ?>" > 
      <td width="130" class="input1">
	  	 <p>&nbsp;R$ <? echo "$valor_frete"; ?></p>
	  </td>
    </tr>
	
	<tr>
      <td scope="row" class="input">
	  <div align="right"><span class="link_categorias"><strong>Cupon de Desconto : </strong></span></div></td>
      <td class="input1"><p align="right">&nbsp;R$ </p></td>
    </tr>
    
	<tr>
     <td class="input" scope="row">
	 	<div align="right"><strong>Total de Compras :</strong>
	 </td>
     <td class="input1">
 		<input name="valorTotal" type="hidden" value="<? echo "$total_geral";?>" />
     	<div class="link_categorias" style=" position:relative; left:5px;"><b>&nbsp;R$ <?= "$total_geral"; ?></b></div>
	 </td>
    </tr>
  </table>
  
  <br />
  <table width="100%" border="0" cellpadding="0" cellspacing="5" class="input">
    <tr>
      <td scope="row"><div align="center" class="link"> <strong>Dados para entrega dos produtos </strong></div></td>
    </tr>
  </table>
  
<!-- ///////////// FIM TABELA DE APRESENTAÇÃO DOS DADOS DA COMPRA /////////////////////////////// -->
 
  <br />
  
<!--ATUALIZAR ENDEREÇO DE ENTREGA - FAZENDO A VALIDAÇÃO------------------------------------------->
  
  <table width="100%" border="0" cellpadding="0" cellspacing="4" class="texto">
		<tr> 
			<td width="20%"><strong>Endere&ccedil;o:</strong>
			</td>
			<td width="80%"><strong><font color="#003366"> 
			<input name="endereco" type="text" class="input" id="endereco"  value=" <?=$_SESSION["cli_end"]?>" size="60">
			</font></strong>
			</td>
		</tr>
		<tr> 
			<td width="20%"><strong>N&uacute;mero:</strong>
			</td>
			<td width="80%"><strong><font color="#003366"> 
			<input name="numero" type="text" class="input" id="numero"  value="<?=$_SESSION["cli_num"]?>" size="10">
			</font></strong>
			</td>
		</tr>
		<tr> 
			<td> 
				Complemento:                  
			</td>
			<td><input name="complemento" type="text" class="input" id="complemento"  value="<?=$_SESSION["cli_compl"]?>" size="30"> 
			Ex: Ponto de Referência
			</td>
		</tr>
		<tr> 
			<td><strong>Bairro:</strong></td>
			<td><strong><font color="#003366"> 
			<input name="bairro" type="text" class="input" id="bairro"  value="<?=$_SESSION["cli_bairro"]?>" size="30">
			</font></strong></td>
		</tr>
		<tr> 
			<td><strong>Cep:<br></strong></td>
			<td><input name="cep" type="text" class="input"  id="cep"  
			value="<?php if ($cepdestino != ""){
							echo "$cepdestino";
						 }
						 else{
						 	echo $_SESSION["cli_cep"];
						 }
					?>" size="30" maxlength="9" onKeyUp="mascara(this.value, this.id, '#####-###', event)">
			</td>
		</tr>
		
		<? include("icriarc_e.php"); ?>
		
		<tr> 
			<td><strong>Telefone:</strong></td>
			<td><strong><font color="#003366"> 
			<input name="tel" type="text" class="input" id="tel"  value="<?=$_SESSION["cli_tel1"]?>" size="15" onKeyUp="mascara(this.value, this.id, '(##)####-####', event)">
			</font></strong></td>
		</tr>
		<tr>
          <td>Telefone 2: </td>
          <td>
          	<input name="telefone_2" type="text" class="input" id="telefone_2" size="13" maxlength="13" value="<?=$_SESSION["cli_tel2"]?>" onKeyUp="mascara(this.value, this.id, '(##)####-####', event)"/>
            &nbsp; &nbsp; DDD + Celular, ou  Outro.
		  </td>
        </tr>		
		<tr> 
			<td>&nbsp;</td>
			<td><input name="flagPresente" type="checkbox" class="input" id="flagPresente" value="S" /><strong>&nbsp; Presente</strong></td>
		</tr>
</table>

<!--FIM DA ATUALIZAR DE ENDEREÇO DE ENTREGA DO CLIENTE --------------------------------------------->

<br />

<!-- ********************** ESCOLHA DE FORMA DE PAGAMENTO ****************************************-->

<table width="100%" border="0" cellpadding="0" cellspacing="5" class="input">
    <tr>
      <td scope="row"><div align="center" class="link"> <strong>Selecione a Forma de Pagamento </strong></div></td>
    </tr>
</table>

<?php
	$sql_pagamento= " select * from formapagamento "; 
	$resultado_pagamento = mysql_query($sql_pagamento) or die(mysql_error());
	$linhapagamento = mysql_fetch_array($resultado_pagamento);
//$total_linha = mysql_num_rows($resultado);
?>

<!-- ********************** FIM DA ESCOLHA DA FORMA DE PAGAMENTO ******************************** -->
	
<?php do { ?>
	<input name="idFormaPagamento[]" type="radio" id="idFormaPagamento" value="<?php echo $linhapagamento['formpag_cod']; ?>" />
	
	<!--<input name="idF" type="radio" value="<?php echo $linhapagamento['formpag_cod']; ?>"c onChange="return validaform()"/>-->
	<div align="justify">
	<tr>
	<td>
	<? if ($linhapagamento['formpag_cod'] == 13){ ?>
	<div align="left">
	  <div >
	  	<a href="javascript:;" class="link" onClick="window.open('cartao.php?preco=<?= $total_geral ?>','','width=540,height=480');">
	  	<img src='img/bancos/<?=$linhapagamento['formpag_img']?>' border='0' style='border: solid 1px #FFFFFF' /> 
</a>  <!--
		<a href="cartao.php?preco=<?//= $total_geral ?>'">
	  	<img src='img/bancos/<?//=$linhapagamento['formpag_img']?>' border='0' style='border: solid 1px #FFFFFF' /> 
</a> -->
		</div>
    </div>
		<? }
		else { ?>
			<img src='img/bancos/<?=$linhapagamento['formpag_img']?>' border='0' style='border: solid 1px #FFFFFF' /> 
		<? } ?>
	
		
	<?php echo $linhapagamento['formpag_desc']; ?><br /><br /><br /><br /><br />
			
<?php } while ($linhapagamento = mysql_fetch_assoc($resultado_pagamento)); ?>
	</td>
	</tr>
	<?php
  		mysql_free_result($resultado_pagamento);
  	?>

  	<tr><td align="center">
	 
	<input name="Finalizar" type="submit" class="botao" id="Finalizar" value="Finalizar Pedido" >
			
    </td></tr>
	<br />
	</div>
<!--- *** Fim Resultado *** --->
  </FORM>
	</td>
  </tr>
  
  <tr>
    <td colspan="3" scope="row"> <?php include("includes/rodape.php") ?> </td>
  </tr>
</table>
</div>
</body>