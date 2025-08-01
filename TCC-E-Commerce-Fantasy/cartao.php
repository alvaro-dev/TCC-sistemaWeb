<? 	
session_start();

include ("includes/conexao.php"); 
include ("includes/configpag.php");
?>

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
			alert("Campo Nome do Titular está em branco. Favor preencher!");
			document.form.nome_razao.focus();
			document.form.nome_razao.style.border = "1px solid red";
			document.form.cpf_cnpj.style.border = "0px solid black";
			document.form.ie_rg.style.border = "0px solid black";
			document.form.datanascimento.style.border = "0px solid black";
			document.form.estado.style.border = "0px solid black";
			return false;
		}		
<!-- ####################### FIM VALIDAÇÃO DO CAMPO NOME ####################################### -->
<!-- ####################### VALIDAÇÃO DO CAMPO CPF ####################################### -->
		else if(document.form.cpf_cnpj.value == ""){
				alert("O campo contendo o Número do cartão é um campo obrigatório e deve ser preenchido.");
				document.form.cpf_cnpj.focus();
				document.form.cpf_cnpj.style.border = "1px solid red";
				document.form.nome_razao.style.border = "0px solid black";
				document.form.ie_rg.style.border = "0px solid black";
				document.form.datanascimento.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				return false;
		}
		else if(document.form.cpf_cnpj.value.length < 16){
				alert("Número do Cartão incompleto. Favor preencher o Número corretamente");
				document.form.cpf_cnpj.focus();
				document.form.cpf_cnpj.style.border = "1px solid red";
				document.form.nome_razao.style.border = "0px solid black";
				document.form.ie_rg.style.border = "0px solid black";
				document.form.datanascimento.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				return false;
		}
<!-- ####################### FIM VALIDAÇÃO DO CAMPO CPF ####################################### -->
<!-- ####################### VALIDAÇÃO DO CAMPO RG ####################################### -->
		if(document.form.ie_rg.value == ""){
				alert("O campo contendo o Código de Segurança é um campo obrigatório e deve ser preenchido.");
				document.form.ie_rg.focus();
				document.form.ie_rg.style.border = "1px solid red";
				document.form.nome_razao.style.border = "0px solid black";
				document.form.cpf_cnpj.style.border = "0px solid black";
				document.form.datanascimento.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				return false;
		}
		if(document.form.ie_rg.value.length < 3){
				alert("Código de Segurança inválido. Favor preencher o campo Código de Segurança válido");
				document.form.ie_rg.focus();
				document.form.ie_rg.style.border = "1px solid red";
				document.form.nome_razao.style.border = "0px solid black";
				document.form.cpf_cnpj.style.border = "0px solid black";
				document.form.datanascimento.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				return false;
		}
<!-- ####################### FIM VALIDAÇÃO DO CAMPO RG ####################################### -->		
<!-- ####################### VALIDAÇÃO DO CAMPO DATA DE NASCIMENTO ############################## -->
		if(document.form.datanascimento.value == ""){
				alert("O campo contendo a Data de Vencimento do Cartão é um campo obrigatório e deve ser preenchido.");
				document.form.datanascimento.focus();
				document.form.datanascimento.style.border = "1px solid red";
				document.form.nome_razao.style.border = "0px solid black";
				document.form.cpf_cnpj.style.border = "0px solid black";
				document.form.ie_rg.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				return false;
		}
		if(document.form.datanascimento.value.length < 7){
				alert("Data de Vencimento do Cartão inválido. Favor preencher uma Data de Vencimento do Cartão válido");
				document.form.datanascimento.focus();
				document.form.datanascimento.style.border = "1px solid red";
				document.form.nome_razao.style.border = "0px solid black";
				document.form.cpf_cnpj.style.border = "0px solid black";
				document.form.ie_rg.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				return false;
		}
<!-- ##################### FIM VALIDAÇÃO DO CAMPO DATA DE NASCIMENTO ########################### -->		
<!-- ####################### VALIDAÇÃO DO CAMPO ESTADO ######################################### -->
		if(document.form.estado.value == ""){
				alert("O campo contendo a Forma de Pagamento Estado é um campo obrigatório e deve ser preenchido.");
				document.form.estado.focus();
				document.form.estado.style.border = "1px solid red";
				document.form.nome_razao.style.border = "0px solid black";
				document.form.cpf_cnpj.style.border = "0px solid black";
				document.form.ie_rg.style.border = "0px solid black";
				document.form.datanascimento.style.border = "0px solid black";
				return false;
		}
<!-- ####################### FIM VALIDAÇAO ESTADO ############################################## -->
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

<script src="web-classes/func_padrao.js"></script>
<script src="web-classes/ajax.js"></script>
</head>

<?
//$res = $_GET['res'];
//echo "Resultado: ".$res."<br><br>";

$preco = $_GET['preco'];
echo $preco;
?>

<body>
<div id="centralizar_site">

<!--<table width="100%" border="0"  cellpadding="0" cellspacing="5">
  <tr>
    <td colspan="3" scope="row"><? //include ("includes/topo.php"); ?></td>
  </tr>
	-->
	<form name="form" action="exec_cartao.php" method="post" enctype="multipart/form-data" 
  onsubmit="return validaform()">
	
	<table width="100%" border="0" cellspacing="2" cellpadding="0" align="center">
        <tr>
          <td >
		  	<strong>
				<div id="nome" name="nome">Nome do Titular: </div>
            </strong>
		  </td>
          <td colspan="2">
		  	<strong><font color="#003366">
            	<input name="nome_razao" type="text" class="input" id="razao" size="40" /> Identico ao nome escrito no cartão.
          	</font></strong></td>
          </tr>
        <tr>
          <td>
		  	<strong>
            	<div id="pessoa" name="pessoa">Número do Cartão: </div>
          	</strong>
		  </td>
          <td colspan="2">
		  	<input name="cpf_cnpj" type="text" class="input" id="cpf_cnpj" size="18" maxlength="16" onKeyUp="mascara(this.value, this.id, '################', event)"/> </td>
          </tr>
        <tr>
          <td>
		  	<strong>
            	<div id="registro" name="registro">Código de Segurança: </div>
          	</strong>
		  </td>
          <td colspan="2">
		  	<input name="ie_rg" type="text" class="input" id="ie_rg" size="5" maxlength="3" onKeyUp="mascara(this.value, this.id, '###', event)" />
		  </td>
        </tr>
		<tr>
          <td height="18">
		  	<b>Data Vencimento:<font color="#FF0000"> </font></b>
		  </td>
          <td colspan="2">
		  	<input name="datanascimento" type="text" class="input" id="datanascimento" size="10" maxlength="10" onKeyUp="mascara(this.value, this.id, '##/####', event)"/> &nbsp;mm/yyyy
		  </td>
          </tr>
		
        
		  <tr>
          <td>
		  	<strong>Parcelar em: </strong>
		  </td>
          <td>
		  
		  	<select name="estado" class="input"  value="estado" >
            	<?php 
					$i = 1;
					$j = 12;
					do{
					if (($preco / $j )>= 6) {
						$fim = $j;
						break;
					}
					$j = $j - 1;
					}while ($j >= 1);
					
					echo "<br><br>Valor de parcelas: $j por preco: $preco";
					
					do { ?>
							<option value="<? echo "$i X sem juros de R$ ".number_format($preco / $i,2,",",".")." reais"; ?>" >
							<? echo $i ?>X sem juros de $	
							<?= number_format($preco / $i,2,",",".") ?> reais
							</option>
					<?php	$i = $i + 1;
					} while ($i <= $j ); 
				?>
            </select>
          </td>
        </tr>
		<tr>
		<td>
		<div align="left">
        	<input name="Submit" type="submit" class="input" value="Proseguir" />
        	<br /><br />
      	</div>
		</td>
		</tr>
	</table>
	</form>
	<!--<tr>
    <td colspan="3" scope="row"><? 	include ("includes/rodape.php"); ?></td>
  </tr>
</table>-->
</div>
</body>