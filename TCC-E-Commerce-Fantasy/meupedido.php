<? 	
session_start();

include ("includes/conexao.php");
require("web-classes/TestaSession.php");

testaSessao(); 

include ("includes/configpag.php");

?>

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

<script language="javascript">
	function validaform(){
<!-- ####################### VALIDAÇÃO DO CAMPO ENDEREÇO ####################################### -->
		if(document.form.endereco.value == ""){
				alert("O campo contendo o seu Endereço é um campo obrigatório e deve ser preenchido.");
				document.form.endereco.focus();
				document.form.endereco.style.border = "1px solid red";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";
				return false;
		}
<!-- ####################### FIM VALIDAÇÃO ENDERECO ####################################### -->	
	
<!-- ####################### VALIDAÇÃO DO CAMPO NUMERO ####################################### -->
		if(document.form.numero.value == ""){
				alert("O campo contendo o Numero é um campo obrigatório e deve ser preenchido.");
				document.form.numero.focus();
				document.form.numero.style.border = "1px solid red";
				document.form.endereco.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";
				return false;
		}
<!-- ####################### FIM VALIDAÇÃO NUMERO ####################################### -->

<!-- ####################### VALIDAÇÃO DO CAMPO BAIRRO ####################################### -->
		if(document.form.bairro.value == ""){
				alert("O campo contendo o Bairro é um campo obrigatório e deve ser preenchido.");
				document.form.bairro.focus();
				document.form.bairro.style.border = "1px solid red";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";
				return false;
		}
<!-- ####################### FIM VALIDAÇÃO DO CAMPO BAIRRO ###################################### -->	
	
<!-- ####################### VALIDAÇÃO DO CAMPO CIDADE ########################################## -->
		if(document.form.cidade.value == ""){
				alert("O campo contendo a Cidade é um campo obrigatório e deve ser preenchido.");
				document.form.cidade.focus();
				document.form.cidade.style.border = "1px solid red";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";
				return false;
		}
<!-- ####################### FIM VALIDAÇÃO CAMPO CIDADE ####################################### -->
		
<!-- ####################### VALIDAÇÃO DO CAMPO ESTADO ######################################### -->
		if(document.form.estado.value == ""){
				alert("O campo contendo o Estado é um campo obrigatório e deve ser preenchido.");
				document.form.estado.focus();
				document.form.estado.style.border = "1px solid red";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";
				return false;
		}
<!-- ####################### FIM VALIDAÇAO ESTADO ############################################## -->
		
<!-- ####################### VALIDAÇÃO DO CAMPO CEP ############################################ -->
		if(document.form.cep.value == ""){
				alert("O campo contendo o Cep é um campo obrigatório e deve ser preenchido corretamente.");
				document.form.cep.focus();
				document.form.cep.style.border = "1px solid red";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";
				return false;
		}
		if(document.form.cep.value.length < 9){
				alert("Cep inválido. Preencha um CEP válido");
				document.form.cep.focus();
				document.form.cep.style.border = "1px solid red";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";
				return false;
		}
<!-- ####################### FIM VALIDANDO CEP ####################################### -->

<!-- ####################### VALIDAÇÃO DO CAMPO TELEFONE ####################################### -->
		if(document.form.telefone_1.value == ""){
				alert("O campo contendo o Telefone é um campo obrigatório e deve ser preenchido corretamente.");
				document.form.telefone_1.focus();
				document.form.telefone_1.style.border = "1px solid red";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				return false;
		}
		if(document.form.telefone_1.value.length < 13){
				alert("Telefone inválido. Preencha um Telefone válido");
				document.form.telefone_1.focus();
				document.form.telefone_1.style.border = "1px solid red";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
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

<link href="css/css.css" rel="stylesheet" type="text/css" />

<body>
<div id="centralizar_site">

<table width="100%" border="0"  cellpadding="0" cellspacing="5">
  <tr>
    <td colspan="3" scope="row"><? 	include ("includes/topo.php"); ?></td>
  </tr>
  <tr>
  	<td align="top" valign="top">
<!--	<BODY vLink=white aLink=white link=white>-->
<SCRIPT language=JavaScript>

// Rollover dos menus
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
 if(event.srcElement.tagName=='td'){
  src.children.tags('A')[0].click();
 }
}
<!--// -->

</SCRIPT>
<!--
<TABLE style="WIDTH: 100px; BORDER-COLLAPSE: collapse; HEIGHT: 409px" 
borderColor=#c0ffff cellSpacing=0 cellPadding=0 width=100 bgColor=#c0ffff 
background="" border=0>
  <TBODY align="left" valign="top">
  <TR bgColor=#041c47>
    <TD onmouseover="mOvr(this,'#2b4ab1');" onclick=mClk(this); 
    onmouseout="mOut(this,'#041C47');" bgColor=#041c47><IMG height=15 
      src="imagens/chama.gif" width=11 align=middle border=0><FONT 
      face="Arial, Helvetica, sans-serif" color=#ffffff size=2>&nbsp;<A 
      class=menu href='meupedido.php?opcao=1'>Pedidos por número</A></FONT><BR><IMG height=3 
      src="imagens/linha_menu.gif" width="100%" border=0></TD></TR>
  <TR bgColor=#041c47>
    <TD onmouseover="mOvr(this,'#2b4ab1');" onclick=mClk(this); 
    onmouseout="mOut(this,'#041C47');" bgColor=#041c47><IMG height=15 
      src="imagens/chama.gif" width=11 align=middle border=0><FONT 
      face="Arial, Helvetica, sans-serif" color=#ffffff size=2>&nbsp;<A 
      class=menu href='meupedido.php?opcao=2'>Pedidos por Data</A></FONT><BR><IMG height=3 
      src="imagens/linha_menu.gif" width="100%" border=0></TD></TR>
  <TR bgColor=#041c47>
    <TD onmouseover="mOvr(this,'#2b4ab1');" onclick=mClk(this); 
    onmouseout="mOut(this,'#041C47');" bgColor=#041c47><IMG height=15 
      src="imagens/chama.gif" width=11 align=middle border=0><FONT 
      face="Arial, Helvetica, sans-serif" color=#ffffff size=2>&nbsp;<A 
      class=menu href='meupedido.php?opcao=3'>Pedidos em Aberto</A></FONT><BR><IMG height=3 
      src="imagens/linha_menu.gif" width="100%" border=0></TD></TR>
  <TR bgColor=#041c47>
    <TD onmouseover="mOvr(this,'#2b4ab1');" onclick=mClk(this); 
    onmouseout="mOut(this,'#041C47');" bgColor=#041c47><IMG height=15 
      src="imagens/chama.gif" width=11 align=middle border=0><FONT 
      face="Arial, Helvetica, sans-serif" color=#ffffff size=2>&nbsp;<A 
      class=menu href='meupedido.php?opcao=4'>Pedidos em Análise</A></FONT><BR><IMG height=3 
      src="imagens/linha_menu.gif" width="100%" border=0></TD></TR>
  <TR bgColor=#041c47>
    <TD onmouseover="mOvr(this,'#2b4ab1');" onclick=mClk(this); 
    onmouseout="mOut(this,'#041C47');" bgColor=#041c47><IMG height=15 
      src="imagens/chama.gif" width=11 align=middle border=0><FONT 
      face="Arial, Helvetica, sans-serif" color=#ffffff size=2>&nbsp;<A 
      class=menu href='meupedido.php?opcao=5'>Pedidos em Andamento</A></FONT><BR><IMG height=3 
      src="imagens/linha_menu.gif" width="100%" border=0></TD></TR>
  <TR bgColor=#041c47>
    <TD onmouseover="mOvr(this,'#2b4ab1');" onclick=mClk(this); 
    onmouseout="mOut(this,'#041C47');" bgColor=#041c47><IMG height=15 
      src="imagens/chama.gif" width=11 align=middle border=0><FONT 
      face="Arial, Helvetica, sans-serif" color=#ffffff size=2>&nbsp;<A 
      class=menu href='meupedido.php?opcao=6'>Pedidos Entregues</A></FONT><BR><IMG height=3 
      src="imagens/linha_menu.gif" width="100%" border=0></TD></TR>
  <TR bgColor=#041c47>
    <TD onmouseover="mOvr(this,'#2b4ab1');" onclick=mClk(this); 
    onmouseout="mOut(this,'#041C47');" bgColor=#041c47><IMG height=15 
      src="imagens/chama.gif" width=11 align=middle border=0><FONT 
      face="Arial, Helvetica, sans-serif" color=#ffffff size=2>&nbsp;<A 
      class=menu href='meupedido.php?opcao=7'>Pedidos Cancelados</A></FONT><BR><IMG height=3 
      src="imagens/linha_menu.gif" width="100%" border=0></TD></TR>
  <TR bgColor=#041c47>
    <TD onmouseover="mOvr(this,'#2b4ab1');" onclick=mClk(this); 
    onmouseout="mOut(this,'#041C47');" bgColor=#041c47><IMG height=15 
      src="imagens/chama.gif" width=11 align=middle border=0><FONT 
      face="Arial, Helvetica, sans-serif" color=#ffffff size=2>&nbsp;<A 
      class=menu href='meupedido.php?opcao=8'>Todos os Meus Pedidos</A></FONT><BR><IMG height=3 
      src="imagens/linha_menu.gif" width="100%" border=0></TD></TR>
  <TR bgColor=#041c47>
    <TD onmouseover="mOvr(this,'#2b4ab1');" onclick=mClk(this); 
    onmouseout="mOut(this,'#041C47');" bgColor=#041c47><IMG height=15 
      src="imagens/chama.gif" width=11 align=middle border=0><FONT 
      face="Arial, Helvetica, sans-serif" color=#ffffff size=2>&nbsp;<A 
      class=menu href='meupedido.php?opcao=9'>Alterar Endereco Entrega</A></FONT><BR><IMG height=3 
      src="imagens/linha_menu.gif" width="100%" border=0></TD></TR></TR>  
  </TR>
	-->  
	  <!--         <tr bgcolor="#041C47"> 
          <TD onmouseover="on(this,'#2b4ab1');" onclick=mclick(this); onmouseout="off(this,'#041C47');">&nbsp;<A href="#" class="menu"><b>Link</b></A>&nbsp;</TD>
        </tr> -->
  <!--<TR bgColor=#041c47>
    <TD align=middle bgColor=#041c47><BR></TD></TR></TBODY></TABLE></BODY>-->
	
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
		<a href='meupedido.php?opcao=9'>
		   <font color='#FF0000'><span class="link">Alterar Endereco Entrega</span><br /><br /><br /></font>
		</a>
	</td>
    <td valign="top" align="justify">
<?php ############# OPCAO 1 ################################################################

if ($_GET['opcao'] == 10) { ?>

	<TABLE width="500">
  <TBODY>
    <TR bgColor="#ff8002">
      <TD height="25" bgColor="#8DBAB9"><STRONG>&nbsp;ITENS DO   PEDIDO NÚMERO: <div id="categorias_site" align="center"> <font face="Verdana, Arial, Helvetica, sans-serif" color="#FF0000"><? echo $_GET['nrpedido'] ?></font></div></STRONG>
        <DIV align="center"></DIV>        <DIV align="center"></DIV></TD>
    </TR>

				<tr>
					<td width="160" class="input" scope="row"><strong>Nome</strong></td>
					<td width="80" class="input"><strong>Imagem</strong></td>
					<td width="74" class="input"><strong>Qtd</strong></td>
					<td width="90" class="input"><strong>Preco Unit.</strong></td>
					<td width="90" class="input"><strong>Preco Total</strong></td>
					<td width="90" class="input"><strong>% Juros</strong></td>
					<td width="90" class="input"><strong>Frete</strong></td>
				</tr>
				<tr>
	
	<TR>
      <TD>
	    <?php
		$link = mysql_connect("localhost","alvaro","admin")
				or die("Não foi possivel conectar: ". mysql_error());
	
		$banco = mysql_select_db("fantasy_db", $link)
				or die("Não foi possivel selecionar o banco de dados: ". mysql_error());
		
		$consulta = "SELECT * from detalhe_pedidos where detalhe_pedidos.pedcli_cod =". $_GET['nrpedido'] ."";
			//$consulta = "select * from frete where f_desc = '".$_GET['valor']."'";
		$resultado = mysql_query($consulta)
				or die("Erro na consulta DA TABELA DETALHE DOS PEDIDOS: ". mysql_error());
		
		while($linha = mysql_fetch_assoc($resultado))
		{
			$sql_prod= " select * from produtos where produtos.prod_cod ='". $linha['prod_cod'] ."'"; 
		    $res_prod = mysql_query($sql_prod) or die(mysql_error());
			while($res = mysql_fetch_assoc($res_prod))
			{
			$nome = $res["prod_nome"];
			$img = $res["prod_img_princ"];
			
			$qtd = $linha["detped_qtd"];
			$preco = $linha["detped_preco"];
			$preco_tot = $linha["detped_preco_tot"];
			$juros = $res["prod_porc_juros"];
			$fret = $res["prod_flag_frete"];
			
		?>
  		<tr class="titulo">
    		<td height="22" bgcolor="#F1F4F8"><div align="left">
			<font face="Verdana, Arial, Helvetica, sans-serif" color="#FF0000">
				&nbsp;&nbsp;<? echo" $nome "; ?>
				</font></div>
			<td height="22" bgcolor="#F1F4F8"><div align="left">
			<img src='painel/imagens/p/<?=$img?>' border='0' style='border: solid 1px #FFFFFF' /></div>
			<td height="22" bgcolor="#F1F4F8"><div align="left">
			<font face="Verdana, Arial, Helvetica, sans-serif" color="#FF0000">
				&nbsp;&nbsp;<? echo" $qtd "; ?></font></div>
			<td height="22" bgcolor="#F1F4F8"><div align="left">
			<font face="Verdana, Arial, Helvetica, sans-serif" color="#FF0000">
				&nbsp;&nbsp;<? echo" $preco "; ?></font></div>
			<td height="22" bgcolor="#F1F4F8"><div align="left">
			<font face="Verdana, Arial, Helvetica, sans-serif" color="#FF0000">
				&nbsp;&nbsp;<? echo" $preco_tot "; ?></font></div>
			<td height="22" bgcolor="#F1F4F8"><div align="left">
			<font face="Verdana, Arial, Helvetica, sans-serif" color="#FF0000">
				&nbsp;&nbsp;<? echo" $juros "; ?></font></div>
			<td height="22" bgcolor="#F1F4F8"><div align="left">
			<font face="Verdana, Arial, Helvetica, sans-serif" color="#FF0000">
				&nbsp;&nbsp;<? echo" $fret "; ?></font></div>
<?		}	}	
	?>
	</div>
			</td></td></td></td></td>
		</tr>
	  </TD>
    </TR>
  </TBODY>
</TABLE>
<?
}
else if ($_GET['opcao'] == 1) {
   		
	 if (isset($_GET['nrpedido'])) {
	  	$sql_pedidos= " select * from pedidos_cliente where cli_cod ='". $_SESSION["cli_cod"] ."' and
														 pedcli_cod ='". $_GET['nrpedido'] ."'"; 
		$resultado_pedidos = mysql_query($sql_pedidos) or die(mysql_error());
		$linhapedidos = mysql_fetch_array($resultado_pedidos);
				
		if (!isset($linhapedidos['pedcli_cod'])){
			echo "NÃO HÁ PEDIDOS PARA ESTA CLASSIFICAÇÃO";
		}
		else 
		{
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
					<TD onMouseOver="mOvr(this,'#EEEEEE');" onclick=mClk(this); 
    onmouseout="mOut(this,'#FFFFFF');" bgColor='#CCCCCC'>
	<IMG height=15 src="imagens/chama.gif" width=11 align=middle border=0 alt="Clique para detalhar o pedido">
	<FONT face="Arial, Helvetica, sans-serif" color="#9999CC" size='2'>&nbsp;
	<A class=menu href="meupedido.php?opcao=10&nrpedido=<?= $linhapedidos['pedcli_cod']?>">&nbsp;<?php echo $linhapedidos['pedcli_cod']; ?></A>
	</FONT><BR>
	<IMG height=3 src="imagens/linha_menu.gif" width="100%" border=0 alt="Clique para detalhar o pedido">
					</TD>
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
			<a href='boletophp/boleto_bb.php?banco=BB&pedido=<?php echo $linhapedidos['pedcli_cod']; ?>' target='_blank'>Clique Aqui para visualizar o Boleto</a>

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
} //fim do prod_cod vazio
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
				
		if (!isset($linhapedidos['pedcli_cod'])){
			echo "NÃO HÁ PEDIDOS PARA ESTA CLASSIFICAÇÃO";
		}
		else 
		{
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
					<TD onMouseOver="mOvr(this,'#EEEEEE');" onclick=mClk(this); 
    onmouseout="mOut(this,'#FFFFFF');" bgColor='#CCCCCC'>
	<IMG height=15 src="imagens/chama.gif" width=11 align=middle border=0 alt="Clique para detalhar o pedido">
	<FONT face="Arial, Helvetica, sans-serif" color="#9999CC" size='2'>&nbsp;
	<A class=menu href="meupedido.php?opcao=10&nrpedido=<?= $linhapedidos['pedcli_cod']?>">&nbsp;<?php echo $linhapedidos['pedcli_cod']; ?></A>
	</FONT><BR>
	<IMG height=3 src="imagens/linha_menu.gif" width="100%" border=0 alt="Clique para detalhar o pedido">
					</TD>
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
} //fim do prod_cod_ vazio
 } else{ //if (isset($_GET['nrpedido']) == 0) { echo "Pedido Não Cadastrado. Verifique o número correto."; } ?>
		<form name="pedido" method="get" action="meupedido.php" enctype="multipart/form-data">
			<br><br><font color='#FF0000'>Digite a Data da Solicitação do Pedido:</font>
			<p><input name="nrpedido" type="text" class="input_busca" value="<?= date("d/m/Y") ?>"> dd/mm/aaaa</p>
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
				
		if (!isset($linhapedidos['pedcli_cod'])){
			echo "NÃO HÁ PEDIDOS PARA ESTA CLASSIFICAÇÃO";
		}
		else 
		{		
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
					<TD onMouseOver="mOvr(this,'#EEEEEE');" onclick=mClk(this); 
    onmouseout="mOut(this,'#FFFFFF');" bgColor='#CCCCCC'>
	<IMG height=15 src="imagens/chama.gif" width=11 align=middle border=0 alt="Clique para detalhar o pedido">
	<FONT face="Arial, Helvetica, sans-serif" color="#9999CC" size='2'>&nbsp;
	<A class=menu href="meupedido.php?opcao=10&nrpedido=<?= $linhapedidos['pedcli_cod']?>">&nbsp;<?php echo $linhapedidos['pedcli_cod']; ?></A>
	</FONT><BR>
	<IMG height=3 src="imagens/linha_menu.gif" width="100%" border=0 alt="Clique para detalhar o pedido">
					</TD>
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
} //fim do prod_cod vazio
}
		############ FIM DA OPCAO 3 ################################################################
		############ OPCAO 4 ################################################################
else if ($_GET['opcao'] == 4) {	
		
		$sql_pedidos= " select * from pedidos_cliente where cli_cod ='". $_SESSION["cli_cod"] ."' and
													pedcli_flag_sit ='2'"; 
		$resultado_pedidos = mysql_query($sql_pedidos) or die(mysql_error());
		$linhapedidos = mysql_fetch_array($resultado_pedidos);
		
		if (!isset($linhapedidos['pedcli_cod'])){
			echo "NÃO HÁ PEDIDOS PARA ESTA CLASSIFICAÇÃO";
		}
		else 
		{		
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
					<TD onMouseOver="mOvr(this,'#EEEEEE');" onclick=mClk(this); 
    onmouseout="mOut(this,'#FFFFFF');" bgColor='#CCCCCC'>
	<IMG height=15 src="imagens/chama.gif" width=11 align=middle border=0 alt="Clique para detalhar o pedido">
	<FONT face="Arial, Helvetica, sans-serif" color="#9999CC" size='2'>&nbsp;
	<A class=menu href="meupedido.php?opcao=10&nrpedido=<?= $linhapedidos['pedcli_cod']?>">&nbsp;<?php echo $linhapedidos['pedcli_cod']; ?></A>
	</FONT><BR>
	<IMG height=3 src="imagens/linha_menu.gif" width="100%" border=0 alt="Clique para detalhar o pedido">
					</TD>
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
} //fim do prod_cod vazio
}
################### FIM DA OPCAO 4 ################################################################
########################## OPCAO 5 ################################################################
else if ($_GET['opcao'] == 5) {	
		
		$sql_pedidos= " select * from pedidos_cliente where cli_cod ='". $_SESSION["cli_cod"] ."' and
													pedcli_flag_sit ='3'"; 
		$resultado_pedidos = mysql_query($sql_pedidos) or die(mysql_error());
		$linhapedidos = mysql_fetch_array($resultado_pedidos);
		
		if (!isset($linhapedidos['pedcli_cod'])){
			echo "NÃO HÁ PEDIDOS PARA ESTA CLASSIFICAÇÃO.";
		}
		else 
		{		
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
					<TD onMouseOver="mOvr(this,'#EEEEEE');" onclick=mClk(this); 
    onmouseout="mOut(this,'#FFFFFF');" bgColor='#CCCCCC'>
	<IMG height=15 src="imagens/chama.gif" width=11 align=middle border=0 alt="Clique para detalhar o pedido">
	<FONT face="Arial, Helvetica, sans-serif" color="#9999CC" size='2'>&nbsp;
	<A class=menu href="meupedido.php?opcao=10&nrpedido=<?= $linhapedidos['pedcli_cod']?>">&nbsp;<?php echo $linhapedidos['pedcli_cod']; ?></A>
	</FONT><BR>
	<IMG height=3 src="imagens/linha_menu.gif" width="100%" border=0 alt="Clique para detalhar o pedido">
					</TD>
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
} //fim prod_cod vazio
}
################### FIM DA OPCAO 5 ################################################################
########################## OPCAO 6 ################################################################
else if ($_GET['opcao'] == 6) {	
		
		$sql_pedidos= " select * from pedidos_cliente where cli_cod ='". $_SESSION["cli_cod"] ."' and
													pedcli_flag_sit ='4'"; 
		$resultado_pedidos = mysql_query($sql_pedidos) or die(mysql_error());
		$linhapedidos = mysql_fetch_array($resultado_pedidos);
		
		if (!isset($linhapedidos['pedcli_cod'])){
			echo "NÃO HÁ PEDIDOS PARA ESTA CLASSIFICAÇÃO";
		}
		else 
		{		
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
					<TD onMouseOver="mOvr(this,'#EEEEEE');" onclick=mClk(this); 
    onmouseout="mOut(this,'#FFFFFF');" bgColor='#CCCCCC'>
	<IMG height=15 src="imagens/chama.gif" width=11 align=middle border=0 alt="Clique para detalhar o pedido">
	<FONT face="Arial, Helvetica, sans-serif" color="#9999CC" size='2'>&nbsp;
	<A class=menu href="meupedido.php?opcao=10&nrpedido=<? echo $linhapedidos['pedcli_cod']?>">&nbsp;<?php echo $linhapedidos['pedcli_cod']; ?></A>
	</FONT><BR>
	<IMG height=3 src="imagens/linha_menu.gif" width="100%" border=0 alt="Clique para detalhar o pedido">
					</TD>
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
} //fim do prod_cod vazio
}
##################### FIM DA OPCAO 6 ################################################################
########################## OPCAO 7 ################################################################
else if ($_GET['opcao'] == 7) {	
		
		$sql_pedidos= " select * from pedidos_cliente where cli_cod ='". $_SESSION["cli_cod"] ."' and
													pedcli_flag_sit ='5'"; 
		$resultado_pedidos = mysql_query($sql_pedidos) or die(mysql_error());
		$linhapedidos = mysql_fetch_array($resultado_pedidos);
				
		if (!isset($linhapedidos['pedcli_cod'])){
			echo "NÃO HÁ PEDIDOS PARA ESTA CLASSIFICAÇÃO";
		}
		else 
		{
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
					<TD onMouseOver="mOvr(this,'#EEEEEE');" onclick=mClk(this); 
    onmouseout="mOut(this,'#FFFFFF');" bgColor='#CCCCCC'>
	<IMG height=15 src="imagens/chama.gif" width=11 align=middle border=0 alt="Clique para detalhar o pedido">
	<FONT face="Arial, Helvetica, sans-serif" color="#9999CC" size='2'>&nbsp;
	<A class=menu href="meupedido.php?opcao=10&nrpedido=<?= $linhapedidos['pedcli_cod']?>">&nbsp;<?php echo $linhapedidos['pedcli_cod']; ?></A>
	</FONT><BR>
	<IMG height=3 src="imagens/linha_menu.gif" width="100%" border=0 alt="Clique para detalhar o pedido">
					</TD>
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
} //fim do prod_cod vazio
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
		 
		 if (!isset($linhapedidos['pedcli_cod'])){
			echo "NÃO HÁ PEDIDOS PARA ESTA CLASSIFICAÇÃO";
		}
		else 
		{
		 do { ?>
 	
			<table width="100%" border="0" cellspacing="2" cellpadding="0">
				<tr>
					<td width="64" class="input" scope="row"><strong>N&ordm; Pedido</strong></td>
					<td width="74" class="input"><strong>Data</strong></td>
					<td width="74" class="input"><strong>Total</strong></td>
					<td width="143" class="input"><strong>Forma de Pgto.</strong></td>
					<td width="64" class="input"><strong>Status</strong></td>
				</tr>
				<tr>
					<TD onMouseOver="mOvr(this,'#EEEEEE');" onclick=mClk(this); 
    onmouseout="mOut(this,'#FFFFFF');" bgColor='#CCCCCC'>
	<IMG height=15 src="imagens/chama.gif" width=11 align=middle border=0 alt="Clique para detalhar o pedido">
	<FONT face="Arial, Helvetica, sans-serif" color="#9999CC" size='2'>&nbsp;
	<A class=menu href="meupedido.php?opcao=10&nrpedido=<?= $linhapedidos['pedcli_cod']?>">&nbsp;<?php echo $linhapedidos['pedcli_cod']; ?></A>
	</FONT><BR>
	<IMG height=3 src="imagens/linha_menu.gif" width="100%" border=0 alt="Clique para detalhar o pedido">
					</TD>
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

<?php } while ($linhapedidos = mysql_fetch_assoc($resultado_pedidos));

 mysql_free_result($resultado_pedidos); 
 } //fim do prod_cod vazio
 }
################ FIM DA OPCAO 8 #####################################################################

##################### OPCAO 9 #######################################################################
else if ($_GET['opcao'] == 9) {	

	$sql_pedido= " select * from pedidos_cliente where cli_cod ='". $_SESSION["cli_cod"] ."'"; 
	$resultado_pedido = mysql_query($sql_pedido) or die(mysql_error());
	$linhaped = mysql_fetch_array($resultado_pedido);
	//$total_pedidos = mysql_num_rows($resultado);
?>

<form name="form" action="alt_meupedido.php" method="post" enctype="multipart/form-data" onsubmit="return validaform()">
	<table width="100%" border="0" align="center" cellpadding="2" cellspacing="0">
        <tr>
          <td class="tabelaproduto"><strong>Dados do Endere&ccedil;o de Entrega</strong></td>
        </tr>
        <tr>
          <td height="2"></td>
        </tr>
      </table>
      <strong><font color="#003366"> <br />
        </font></strong>Agora preencha o fomul&aacute;rio abaixo com seu endere&ccedil;o de entrega. Aten&ccedil;&atilde;o: os campos em <strong class="titulo_menor">NEGRITO</strong> e marcado com asterisco "<strong class="titulo_menor"> * </strong>" s&atilde;o de preenchimento obrigat&oacute;rio e essenciais para processarmos o envio do seu futuro pedido. Ap&oacute;s preencher todo o formul&aacute;rio, clique em &quot;<strong>Continuar</strong>&quot; e siga para o fechamento do seu pedido onde voc&ecirc; escolher&aacute; a forma de pagamento.<strong><font color="#003366"><br />
        <br /><br /></font></strong>
      <table width="100%" border="0" cellpadding="0" cellspacing="4" class="texto">
        <tr>
          <td width="20%">
		  	<strong>Endere&ccedil;o: *</strong>
		  </td>
          <td width="80%">
		  	<strong><font color="#003366">
            	<input name="endereco" type="text" class="input" id="endereco" size="50" value="<?php echo $linhaped['pedcli_end'] ?>"/>
          	</font></strong> 
		  </td>
        </tr>
        <tr>
          <td width="20%">
		  	<strong>N&uacute;mero: *</strong> 
		  </td>
          <td width="80%">
		  	<strong><font color="#003366">
            	<input name="numero" type="text" class="input" id="numero" size="5" onKeyUp="mascara(this.value, this.id, '#######', event)" value="<?php echo $linhaped['pedcli_num'] ?>"/>
          	</font></strong> 
		  </td>
        </tr>
        <tr>
          <td> Complemento: </td>
          <td>
		  	<input name="complemento" type="text" class="input" id="complemento" size="15" value="<?php echo $linhaped['pedcli_compl'] ?>"/>
            &nbsp; &nbsp; Ex: Apartamento 1054 
		  </td>
        </tr>
        <tr>
          <td>
		  	<strong>Bairro: *</strong></td>
          <td>
		  	<strong><font color="#003366">
            	<input name="bairro" type="text" class="input" id="bairro" size="15" value="<?php echo $linhaped['pedcli_bairro'] ?>"/>
          	</font></strong>
		  </td>
        </tr>
        <? include('icriarc_e.php'); ?>
        <tr>
          <td>
		  	<strong>CEP: *</strong>
		  </td>
          <td>
		  	<input name="cep" type="text" class="input" id="cep" size="9" maxlength="9" onKeyUp="mascara(this.value, this.id, '#####-###', event)" value="<?php echo $linhaped['pedcli_cep'] ?>"/>
          </td>
        </tr>
        <tr>
          <td><strong>Telefone 1: *</strong></td>
          <td>
              <input name="telefone_1" type="text" class="input" id="telefone_1" size="13" maxlength="13" onKeyUp="mascara(this.value, this.id, '(##)####-####', event)" value="<?php echo $linhaped['pedcli_tel'] ?>"/>
            &nbsp; &nbsp; DDD + Telefone Fixo </td>
        </tr>
      </table>
      	<div align="left">
        	<input name="Submit" type="submit" class="input" value="Atualizar Endereço de Entrega" />
        	<br /><br />
      	</div>
	</td>
  </tr>
</table>
</form>
<? }
	############ FIM DA OPCAO 9 #####################################################################
?>
</td>
</tr>
  </table>

</div>
</body>