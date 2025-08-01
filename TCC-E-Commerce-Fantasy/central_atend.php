<? 	

session_start();
require("web-classes/TestaSession.php");
testaSessao();
include ("includes/conexao.php");
//echo "cliente:".$_SESSION["cli_cod"]."<br>";
?>

<head>

<style type="text/css">
body{ 
	  font-family: Tahoma, Arial, Helvetica, sans-serif;
	  font-size: 11px; color:#333;
	  position:relative;
      text-align:center;
	  margin:10px;
	  padding:2px;
}
</style>

<link href="css/css.css" rel="stylesheet" type="text/css" />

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
	
		<!-- ####################### VALIDAÇÃO DO CAMPO NOME ####################################### -->
		if(document.form.nome_razao.value == "" ){
			alert("Campo nome está em branco. Favor preencher!");
			document.form.nome_razao.focus();
			document.form.nome_razao.style.border = "1px solid red";
			document.form.nome_razao.style.background = "#FFE1E1";
			document.form.email_acesso.style.border = "0px solid black";
			document.form.telefone_1.style.border = "0px solid black";
			document.form.numero.style.border = "0px solid black";
			document.form.numero1.style.border = "0px solid black";
			document.form.mot.style.border = "0px solid black";
			document.form.mot1.style.border = "0px solid black";
			
			document.form.email_acesso.style.background = "#FFFFFF";
			document.form.numero1.style.background = "#FFFFFF";
			document.form.telefone_1.style.background = "#FFFFFF";
			document.form.numero.style.background = "#FFFFFF";
			document.form.mot.style.background = "#FFFFFF";
			document.form.mot1.style.background = "#FFFFFF";
			return false;
		}		
<!-- ####################### FIM VALIDAÇÃO DO CAMPO NOME ####################################### -->
		<!-- ####################### VALIDAÇÃO DO CAMPO EMAIL ####################################### -->
		if(document.form.email_acesso.value == ""){
				alert("O campo contendo o seu Email é um campo obrigatório e deve ser preenchido.");
			document.form.email_acesso.focus();
			document.form.email_acesso.style.border = "1px solid red";
			document.form.email_acesso.style.background = "#FFE1E1";
			document.form.nome_razao.style.border = "0px solid black";
			document.form.telefone_1.style.border = "0px solid black";
			document.form.numero.style.border = "0px solid black";
			document.form.numero1.style.border = "0px solid black";
			document.form.mot.style.border = "0px solid black";
			document.form.mot1.style.border = "0px solid black";
			
			document.form.nome_razao.style.background = "#FFFFFF";
			document.form.numero1.style.background = "#FFFFFF";
			document.form.telefone_1.style.background = "#FFFFFF";
			document.form.numero.style.background = "#FFFFFF";
			document.form.mot.style.background = "#FFFFFF";
			document.form.mot1.style.background = "#FFFFFF";
			return false;				
		}
		if(document.form.email_acesso.value != ""){
				var filtro=/^.+@.+\..{2,3}$/;
		  if (filtro.test(document.form.email_acesso.value) == false) {
			alert("O e-mail informado não é válido");
			document.form.email_acesso.focus();
			document.form.email_acesso.style.border = "1px solid red";
			document.form.email_acesso.style.background = "#FFE1E1";
			document.form.nome_razao.style.border = "0px solid black";
			document.form.telefone_1.style.border = "0px solid black";
			document.form.numero.style.border = "0px solid black";
			document.form.numero1.style.border = "0px solid black";
			document.form.mot.style.border = "0px solid black";
			document.form.mot1.style.border = "0px solid black";
			
			document.form.nome_razao.style.background = "#FFFFFF";
			document.form.numero1.style.background = "#FFFFFF";
			document.form.telefone_1.style.background = "#FFFFFF";
			document.form.numero.style.background = "#FFFFFF";
			document.form.mot.style.background = "#FFFFFF";
			document.form.mot1.style.background = "#FFFFFF";
			return false;
		  }
		}
<!-- #################### FIM VALIDAÇÃO DO CAMPO EMAIL ####################################### -->
<!-- ####################### VALIDAÇÃO DO CAMPO Nuemro Pedido ####################################### -->
		if(document.form.numero.value == ""){
			alert("O campo contendo o Numero do Pedido é um campo obrigatório e deve ser preenchido.");
			document.form.numero.focus();
			document.form.numero.style.border = "1px solid red";
			document.form.numero.style.background = "#FFE1E1";
			document.form.nome_razao.style.border = "0px solid black";
			document.form.email_acesso.style.border = "0px solid black";
			document.form.telefone_1.style.border = "0px solid black";
			document.form.numero1.style.border = "0px solid black";
			document.form.mot.style.border = "0px solid black";
			document.form.mot1.style.border = "0px solid black";
			
			document.form.nome_razao.style.background = "#FFFFFF";
			document.form.email_acesso.style.background = "#FFFFFF";
			document.form.telefone_1.style.background = "#FFFFFF";
			document.form.numero1.style.background = "#FFFFFF";
			document.form.mot.style.background = "#FFFFFF";
			document.form.mot1.style.background = "#FFFFFF";
			return false;
		}
<!-- ################### FIM VALIDAÇÃO DO CAMPO Numero Pedido ####################################### -->	
<!-- ####################### VALIDAÇÃO DO CAMPO Codigo Produto ####################################### -->
		if(document.form.numero1.value == ""){
			alert("O campo contendo o Codigo do Produto é um campo obrigatório e deve ser preenchido.");
			document.form.numero1.focus();
			document.form.numero1.style.border = "1px solid red";
			document.form.numero1.style.background = "#FFE1E1";
			document.form.nome_razao.style.border = "0px solid black";
			document.form.email_acesso.style.border = "0px solid black";
			document.form.telefone_1.style.border = "0px solid black";
			document.form.numero.style.border = "0px solid black";
			document.form.mot.style.border = "0px solid black";
			document.form.mot1.style.border = "0px solid black";
			
			document.form.nome_razao.style.background = "#FFFFFF";
			document.form.email_acesso.style.background = "#FFFFFF";
			document.form.telefone_1.style.background = "#FFFFFF";
			document.form.numero.style.background = "#FFFFFF";
			document.form.mot.style.background = "#FFFFFF";
			document.form.mot1.style.background = "#FFFFFF";
			return false;
		}
<!-- ############### FIM VALIDAÇÃO DO CAMPO Codigo Produto ####################################### -->
<!-- ####################### VALIDAÇÃO DO CAMPO Mot ####################################### -->
		if(document.form.mot.value == "selecione"){
			alert("O campo contendo a Seleção do Motivo é um campo obrigatório e deve ser preenchido.");
			document.form.mot.focus();
			document.form.mot.style.border = "1px solid red";
			document.form.mot.style.background = "#FFE1E1";
			document.form.nome_razao.style.border = "0px solid black";
			document.form.email_acesso.style.border = "0px solid black";
			document.form.telefone_1.style.border = "0px solid black";
			document.form.numero.style.border = "0px solid black";
			document.form.numero1.style.border = "0px solid black";
			document.form.mot1.style.border = "0px solid black";
			
			document.form.nome_razao.style.background = "#FFFFFF";
			document.form.email_acesso.style.background = "#FFFFFF";
			document.form.telefone_1.style.background = "#FFFFFF";
			document.form.numero.style.background = "#FFFFFF";
			document.form.numero1.style.background = "#FFFFFF";
			document.form.mot1.style.background = "#FFFFFF";
			return false;
		}
<!-- ################### FIM VALIDAÇÃO DO CAMPO Mot ####################################### -->
<!-- ####################### VALIDAÇÃO DO CAMPO Mot desc ####################################### -->
		if(document.form.mot1.value == ""){
			alert("O campo contendo o Motivo da Devolução é um campo obrigatório e deve ser preenchido.");
			document.form.mot1.focus();
			document.form.mot1.style.border = "1px solid red";
			document.form.mot1.style.background = "#FFE1E1";
			document.form.nome_razao.style.border = "0px solid black";
			document.form.email_acesso.style.border = "0px solid black";
			document.form.telefone_1.style.border = "0px solid black";
			document.form.numero.style.border = "0px solid black";
			document.form.numero1.style.border = "0px solid black";
			document.form.mot.style.border = "0px solid black";
			
			document.form.nome_razao.style.background = "#FFFFFF";
			document.form.email_acesso.style.background = "#FFFFFF";
			document.form.telefone_1.style.background = "#FFFFFF";
			document.form.numero.style.background = "#FFFFFF";
			document.form.numero1.style.background = "#FFFFFF";
			document.form.mot.style.background = "#FFFFFF";
			return false;
		}
<!-- ################### FIM VALIDAÇÃO DO CAMPO Mot desc ####################################### -->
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

<script language="javascript">
	function validaform1(){
	
		<!-- ####################### VALIDAÇÃO DO CAMPO NOME ####################################### -->
		if(document.form1.nome.value == "" ){
			alert("Campo nome está em branco. Favor preencher!");
			document.form1.nome.focus();
			document.form1.nome.style.border = "1px solid red";
			document.form1.nome.style.background = "#FFE1E1";
			document.form1.email.style.border = "0px solid black";
			document.form1.tele.style.border = "0px solid black";
			document.form1.num.style.border = "0px solid black";
			document.form1.num1.style.border = "0px solid black";
			document.form1.moti.style.border = "0px solid black";
			document.form1.moti1.style.border = "0px solid black";
			
			document.form1.email.style.background = "#FFFFFF";
			document.form1.num1.style.background = "#FFFFFF";
			document.form1.tele.style.background = "#FFFFFF";
			document.form1.num.style.background = "#FFFFFF";
			document.form1.moti.style.background = "#FFFFFF";
			document.form1.moti1.style.background = "#FFFFFF";
			return false;
		}		
<!-- ####################### FIM VALIDAÇÃO DO CAMPO NOME ####################################### -->
		<!-- ####################### VALIDAÇÃO DO CAMPO EMAIL ####################################### -->
		if(document.form1.email.value == ""){
				alert("O campo contendo o seu Email é um campo obrigatório e deve ser preenchido.");
			document.form1.email.focus();
			document.form1.email.style.border = "1px solid red";
			document.form1.email.style.background = "#FFE1E1";
			document.form1.nome.style.border = "0px solid black";
			document.form1.tele.style.border = "0px solid black";
			document.form1.num.style.border = "0px solid black";
			document.form1.num1.style.border = "0px solid black";
			document.form1.moti.style.border = "0px solid black";
			document.form1.moti1.style.border = "0px solid black";
			
			document.form1.nome.style.background = "#FFFFFF";
			document.form1.num1.style.background = "#FFFFFF";
			document.form1.tele.style.background = "#FFFFFF";
			document.form1.num.style.background = "#FFFFFF";
			document.form1.moti.style.background = "#FFFFFF";
			document.form1.moti1.style.background = "#FFFFFF";
			return false;				
		}
		if(document.form1.email.value != ""){
				var filtro=/^.+@.+\..{2,3}$/;
		  if (filtro.test(document.form1.email.value) == false) {
			alert("O e-mail inform1ado não é válido");
			document.form1.email.focus();
			document.form1.email.style.border = "1px solid red";
			document.form1.email.style.background = "#FFE1E1";
			document.form1.nome.style.border = "0px solid black";
			document.form1.tele.style.border = "0px solid black";
			document.form1.num.style.border = "0px solid black";
			document.form1.num1.style.border = "0px solid black";
			document.form1.moti.style.border = "0px solid black";
			document.form1.moti1.style.border = "0px solid black";
			
			document.form1.nome.style.background = "#FFFFFF";
			document.form1.num1.style.background = "#FFFFFF";
			document.form1.tele.style.background = "#FFFFFF";
			document.form1.num.style.background = "#FFFFFF";
			document.form1.moti.style.background = "#FFFFFF";
			document.form1.moti1.style.background = "#FFFFFF";
			return false;
		  }
		}
<!-- #################### FIM VALIDAÇÃO DO CAMPO EMAIL ####################################### -->
<!-- ####################### VALIDAÇÃO DO CAMPO Nuemro Pedido ####################################### -->
		if(document.form1.num.value == ""){
			alert("O campo contendo o num do Pedido é um campo obrigatório e deve ser preenchido.");
			document.form1.num.focus();
			document.form1.num.style.border = "1px solid red";
			document.form1.num.style.background = "#FFE1E1";
			document.form1.nome.style.border = "0px solid black";
			document.form1.email.style.border = "0px solid black";
			document.form1.tele.style.border = "0px solid black";
			document.form1.num1.style.border = "0px solid black";
			document.form1.moti.style.border = "0px solid black";
			document.form1.moti1.style.border = "0px solid black";
			
			document.form1.nome.style.background = "#FFFFFF";
			document.form1.email.style.background = "#FFFFFF";
			document.form1.tele.style.background = "#FFFFFF";
			document.form1.num1.style.background = "#FFFFFF";
			document.form1.moti.style.background = "#FFFFFF";
			document.form1.moti1.style.background = "#FFFFFF";
			return false;
		}
<!-- ################### FIM VALIDAÇÃO DO CAMPO Numero Pedido ####################################### -->	
<!-- ####################### VALIDAÇÃO DO CAMPO Codigo Produto ####################################### -->
		if(document.form1.num1.value == ""){
			alert("O campo contendo o Codigo do Produto é um campo obrigatório e deve ser preenchido.");
			document.form1.num1.focus();
			document.form1.num1.style.border = "1px solid red";
			document.form1.num1.style.background = "#FFE1E1";
			document.form1.nome.style.border = "0px solid black";
			document.form1.email.style.border = "0px solid black";
			document.form1.tele.style.border = "0px solid black";
			document.form1.num.style.border = "0px solid black";
			document.form1.moti.style.border = "0px solid black";
			document.form1.moti1.style.border = "0px solid black";
			
			document.form1.nome.style.background = "#FFFFFF";
			document.form1.email.style.background = "#FFFFFF";
			document.form1.tele.style.background = "#FFFFFF";
			document.form1.num.style.background = "#FFFFFF";
			document.form1.moti.style.background = "#FFFFFF";
			document.form1.moti1.style.background = "#FFFFFF";
			return false;
		}
<!-- ################### FIM VALIDAÇÃO DO CAMPO Codigo Produto ####################################### -->
<!-- ####################### VALIDAÇÃO DO CAMPO moti ####################################### -->
		if(document.form1.moti.value == "selecione"){
			alert("O campo contendo a Seleção do motiivo é um campo obrigatório e deve ser preenchido.");
			document.form1.moti.focus();
			document.form1.moti.style.border = "1px solid red";
			document.form1.moti.style.background = "#FFE1E1";
			document.form1.nome.style.border = "0px solid black";
			document.form1.email.style.border = "0px solid black";
			document.form1.tele.style.border = "0px solid black";
			document.form1.num.style.border = "0px solid black";
			document.form1.num1.style.border = "0px solid black";
			document.form1.moti1.style.border = "0px solid black";
			
			document.form1.nome.style.background = "#FFFFFF";
			document.form1.email.style.background = "#FFFFFF";
			document.form1.tele.style.background = "#FFFFFF";
			document.form1.num.style.background = "#FFFFFF";
			document.form1.num1.style.background = "#FFFFFF";
			document.form1.moti1.style.background = "#FFFFFF";
			return false;
		}
<!-- ################### FIM VALIDAÇÃO DO CAMPO moti ####################################### -->
<!-- ####################### VALIDAÇÃO DO CAMPO moti desc ####################################### -->
		if(document.form1.moti1.value == ""){
			alert("O campo contendo o motiivo da Devolução é um campo obrigatório e deve ser preenchido.");
			document.form1.moti1.focus();
			document.form1.moti1.style.border = "1px solid red";
			document.form1.moti1.style.background = "#FFE1E1";
			document.form1.nome.style.border = "0px solid black";
			document.form1.email.style.border = "0px solid black";
			document.form1.tele.style.border = "0px solid black";
			document.form1.num.style.border = "0px solid black";
			document.form1.num1.style.border = "0px solid black";
			document.form1.moti.style.border = "0px solid black";
			
			document.form1.nome.style.background = "#FFFFFF";
			document.form1.email.style.background = "#FFFFFF";
			document.form1.tele.style.background = "#FFFFFF";
			document.form1.num.style.background = "#FFFFFF";
			document.form1.num1.style.background = "#FFFFFF";
			document.form1.moti.style.background = "#FFFFFF";
			return false;
		}
<!-- ################### FIM VALIDAÇÃO DO CAMPO moti desc ####################################### -->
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
</head>

<body>
<div id="centralizar_site">

<table width="100%" border="0"  cellpadding="0" cellspacing="5" align="center">
  <tr>
    <td colspan="3" scope="row"><? include ("includes/topo.php"); ?></td>
  </tr>

  <tr>
    <td width="180" valign="top" scope="row" align="center">
		<?// include ("includes/categorias.php"); ?>	
	</td>
  
    <td>
  	<tr width="180" valign="top" scope="row" align="center">
		<td>
			<a href="central_atend.php?opcao=2">TROCAR PRODUTO</a>
		</td>
		<td>
			<a href="central_atend.php?opcao=3" >DEVOLUÇÃO DE PRODUTO</a>
		</td>
		<td>
			<a href="central_atend.php?opcao=4" >SOLICITAR VALE PRESENTE</a>
		</td>
	</tr>
    </td>
  </tr>

  <tr style="position:relative; left:344px;">
<?
if ($_GET['opcao'] == 2) {
//echo "<br>opcao dois<br>"; ?>
<div id="topo_site" >
<form name="form" action="exe_troca.php" method="post" enctype="multipart/form-data" onsubmit="return validaform()">

	<table width="90%" border="0" align="center" cellpadding="2" cellspacing="0" >
        <tr>
          <td class="tabelaproduto" align="center" valign="middle">
		  	<strong>FORMULARIO PARA A TROCA DE PRODUTO </strong>
		  </td>
		</tr>
		<tr>
		  <td>
	  Campos em <strong class="titulo_menor">NEGRITO</strong> e marcado com asterisco "<strong class="titulo_menor"> * </strong>" s&atilde;o de preenchimento obrigat&oacute;rio e essenciais para processarmos a troca do produto.<br /><br />
	      </td>
        </tr>
     </table>
     <table width="70%" border="0" cellspacing="2" cellpadding="0"  class="borda">
        <tr>
          <td width="120" height="30">
		  	<strong>
				<div id="nome" name="nome">Seu Nome: *</div>
            </strong>
		  </td>
          <td colspan="2">
		  	<strong><font color="#003366">
            	<input name="nome_razao" type="text" class="input" id="razao" size="40" />
          	</font></strong>
		  </td>
        </tr>
	    <tr>
		  <td width="148" height="30">
			<b>Email: *<font color="#FF0000"> </font></b>	 	  </td>
          <td colspan="2">
		  	<strong><font color="#003366">
            	<input name="email_acesso" type="text" class="input" id="email_acesso" size="50" />
          	</font></strong>
		  </td>
        </tr>
		<tr>
		  <td width="148" height="30">
			Telefone 1:		  </td>
          <td width="372">
              <input name="telefone_1" type="text" class="input" id="telefone_1" size="13" maxlength="13" onKeyUp="mascara(this.value, this.id, '(##)####-####', event)"/> &nbsp; &nbsp; DDD + Telefone Fixo
		  </td>
        </tr>
		<tr>
		  <td width="148" height="30">
		  	<strong>N&uacute;mero Pedido:*</strong>		  </td>
          <td>
		  	<!--<strong><font color="#003366">-->
            	<input name="numero" type="text" class="input" id="numero" size="7" onKeyUp="mascara(this.value, this.id, '#######', event)"/>
          	<!--</font></strong> &nbsp; &nbsp; OU  &nbsp; &nbsp;
		    <strong>CPF: * </strong>
		    <input name="cpf_cnpj" type="text" class="input" id="cpf_cnpj" size="14" maxlength="14" onkeyup="mascara(this.value, this.id, '###.###.###-##', event)"/>-->
	      </td>
        </tr>
		<tr>
          <td width="148" height="30">
		  	<strong>Codigo Produto:*</strong>		  </td>
          <td>
		  	<strong><font color="#003366">
               <input name="numero1" type="text" class="input" id="numero1" size="7" onKeyUp="mascara(this.value, this.id, '#######', event)"/>
          	</font></strong> 
		  </td>
        </tr>
		<tr>
          <td height="30" colspan="2">
	  	  <div>
		  <input <?=$check_marcado?> name="flagdev" type="checkbox" class="input" id="flag_email" value="S" />
		  
          <strong class="titulo_menor"> Confirmo que a embalagem esta intacta, sem viola&ccedil;&atilde;o e com todos os acess&oacute;rios e manuais que acompanham o produto. </strong></div>
		  </td>
        </tr>
		<tr>
		  <td width="148" height="30">
		  	<strong>Motivo: *</strong>		  </td>
          <td width="372" height="30">
		  	<select name="mot" id="mot" class="input" >
            	<option value="selecione" selected="selected">
					Selecione um motivo
            	</option>
            	<option value="1" >Produto Avariado</option>
            	<option value="2" >Produto Diferente do Solicitado</option>
 	            <option value="3" >Produto Faltando Acessorio</option>
		  	</select>
		  </td>
		</tr>
		<tr>
		  <td width="148" height="30">
		  	<strong>Motivo da Devolução: *</strong>		  </td>
          <td width="372" height="30">
		  	<input type="text" name="mot1" id="mot1" class="input" size="60" /> 
		  </td>
		  <td width="222" height="30">
		  	<br>
		  	Favor informar o Código do Produto para realizarmos a troca.
		  </td> 
		</tr>
		<tr>
			
		  
		</tr>
		
		<input type="hidden" name="tipo" id="tipo" value="T" >
		<tr>
		  <td height="30" colspan="2" align="center">
		  	<input type="submit" name="sub" id="sub" class="input" value="ENVIAR"  />
		  </td>
		</tr>
	</table>
</form>
</div>
<?
}
else if ($_GET['opcao'] == 3) {
//echo "<br>opcao tres<br>";
?>
<form name="form1" action="exe_devoluc.php" method="post" enctype="multipart/form-data" onsubmit="return validaform1()">
<div id="topo_site">
	<table width="90%" border="0" align="center" cellpadding="2" cellspacing="0">
        <tr>
          <td class="tabelaproduto" align="center" valign="middle"><strong>FORMULARIO PARA A DEVOLUÇÃO DE PRODUTO </strong>
		  </td>
		</tr>
		<tr>
		  <td>
	  Campos em <strong class="titulo_menor">NEGRITO</strong> e marcado com asterisco "<strong class="titulo_menor"> * </strong>" s&atilde;o de preenchimento obrigat&oacute;rio e essenciais para processarmos a troca do produto.<br />
      <br /></td>
        </tr>
      </table>
      <table width="70%" border="0" cellspacing="2" cellpadding="0" class="borda">
        <tr>
          <td width="120" height="30">
		  	<strong>
				<div id="nome" name="nome">Seu Nome: *</div>
            </strong>
		  </td>
          <td colspan="2">
		  	<strong><font color="#003366">
            	<input name="nome" type="text" class="input" id="nome" size="40" />
          	</font></strong>
		  </td>
        </tr>
		<tr>
		  <td width="120" height="30">
			<b>Email: *<font color="#FF0000"> </font></b>
	 	  </td>
          <td colspan="2">
		  	<strong><font color="#003366">
            	<input name="email" type="text" class="input" id="email" size="50" />
          	</font></strong>
		  </td>
        </tr>
		<tr>
		  <td width="120" height="30">
			Telefone 1:
		  </td>
          <td width="243">
              <input name="tele" type="text" class="input" id="tele" size="13" maxlength="13" onKeyUp="mascara(this.value, this.id, '(##)####-####', event)"/> &nbsp; &nbsp; DDD + Telefone Fixo
		  </td>
        </tr>
		<tr>
		  <td width="120" height="30">
		  	<strong>N&uacute;mero Pedido:*</strong> 
		  </td>
          <td>
		  	<!--<strong><font color="#003366">-->
            	<input name="num" type="text" class="input" id="num" size="7" onKeyUp="mascara(this.value, this.id, '#######', event)"/>
          	<!--</font></strong> &nbsp; &nbsp; OU  &nbsp; &nbsp;
		    <strong>CPF: * </strong>
		    <input name="cpf_cnpj" type="text" class="input" id="cpf_cnpj" size="14" maxlength="14" onkeyup="mascara(this.value, this.id, '###.###.###-##', event)"/>-->
		    </td>
        </tr>
		<tr>
          <td width="120" height="30">
		  	<strong>Codigo Produto:*</strong> 
		  </td>
          <td>
		  	<strong><font color="#003366">
               <input name="num1" type="text" class="input" id="num1" size="7" onKeyUp="mascara(this.value, this.id, '#######', event)"/>
          	</font></strong> 
		  </td>
        </tr>
		<tr>
          <td width="450" height="30" colspan="2">
	  	  <div>
		  <input <?=$check_marcado?> name="flagdev1" type="checkbox" class="input" id="flagdev1" value="S" /><br><br><strong class="titulo_menor"> Confirmo que a embalagem esta intacta, sem viola&ccedil;&atilde;o e com todos os acess&oacute;rios e manuais que acompanham o produto. </strong></div>
		  <br><br>
		  </td>
        </tr>
		<tr>
		  <td width="120" height="30">
		  	<strong>Motivo da Devolução: *</strong> 
		  </td>
          <td width="120" height="30">
		  	<input type="text" name="moti1" id="moti1" class="input" size="60" />
		  </td>
		</tr>
		<input type="hidden" name="tipo" id="tipo" value="D" >
		<input type="hidden" name="moti" id="moti" value="NULL" >
		<tr>
		  <td width="450" height="30" colspan="2" align="center">
		  	<input type="submit" name="sub" id="sub" class="input" value="ENVIAR"  />
		  </td>
		</tr>
	</table>
</div>
</form>
<?
}
else if ($_GET['opcao'] == 4) {
	echo "<br>opcao quatro<br>";
}
?>
<!-- <td width="180" valign="top"><?// 	include ("includes/direita.php"); ?></td> -->
  </tr>
  <tr>
    <td colspan="3" scope="row"><? 	include ("includes/rodape.php"); ?></td>
  </tr>
</table>
</div>
</body>