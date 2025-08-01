<? 	
session_start();

include ("includes/conexao.php");
require("web-classes/TestaSession.php");

testaSessao(); 

include ("includes/configpag.php");
?>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title><?=$titulo_site?></title>
<link href="css/css.css" rel="stylesheet" type="text/css" />
</head>

<script>
function TestaSenha(valor) {
var d = document.getElementById('seguranca');
ERaz = /[a-z]/;
ERAZ = /[A-Z]/;
ER09 = /[0-9]/;
ERxx = /[@!#$%&*+=?|-]/;

if(valor.length == ''){
d.innerHTML = '';
} else {
if(valor.length < 5){
d.innerHTML = '<img src=img/baixa.jpg> BAIXA';
} else {
if(valor.length > 7 && valor.search(ERaz) != -1 && valor.search(ERAZ) != -1 && valor.search(ER09) != -1 || valor.length > 7 && valor.search(ERaz) != -1 && valor.search(ERAZ) != -1 && valor.search(ERxx) || valor.length > 7 && valor.search(ERaz) != -1 && valor.search(ERxx) != -1 && valor.search(ER09) || valor.length > 7 && valor.search(ERxx) != -1 && valor.search(ERAZ) != -1 && valor.search(ER09)){
d.innerHTML = '<img src=img/alta.jpg> ALTA';
} else {
if(valor.search(ERaz) != -1 && valor.search(ERAZ) != -1 || valor.search(ERaz) != -1 && valor.search(ER09) != -1 || valor.search(ERaz) != -1 && valor.search(ERxx) != -1 ||valor.search(ERAZ) != -1 && valor.search(ER09) != -1 ||valor.search(ERAZ) != -1 && valor.search(ERxx) != -1 ||valor.search(ER09) != -1 && valor.search(ERxx) != -1){
d.innerHTML = '<img src=img/media.jpg> MÉDIA';
} else {
d.innerHTML = '<img src=img/baixa.jpg> BAIXA';
}
}
}
}
}

//###################################################################################
</script>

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
			document.form.cpf_cnpj.style.border = "0px solid black";
			document.form.ie_rg.style.border = "0px solid black";
			document.form.datanascimento.style.border = "0px solid black";
			document.form.email_acesso.style.border = "0px solid black";
			document.form.endereco.style.border = "0px solid black";
			document.form.numero.style.border = "0px solid black";
			document.form.bairro.style.border = "0px solid black";
			document.form.cidade.style.border = "0px solid black";
			document.form.estado.style.border = "0px solid black";
			document.form.cep.style.border = "0px solid black";
			document.form.telefone_1.style.border = "0px solid black";
			document.form.email_acesso2.style.border = "0px solid black";
			document.form.email_secundario.style.border = "0px solid black";
			return false;
		}		
<!-- ####################### FIM VALIDAÇÃO DO CAMPO NOME ####################################### -->		

<!-- ####################### VALIDAÇÃO DO CAMPO CPF ####################################### -->
		else if(document.form.cpf_cnpj.value == ""){
				alert("O campo contendo o cpf é um campo obrigatório e deve ser preenchido.");
				document.form.cpf_cnpj.focus();
				document.form.cpf_cnpj.style.border = "1px solid red";
				document.form.nome_razao.style.border = "0px solid black";
				document.form.ie_rg.style.border = "0px solid black";
				document.form.datanascimento.style.border = "0px solid black";
				document.form.email_acesso.style.border = "0px solid black";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";
				document.form.email_acesso2.style.border = "0px solid black";
				document.form.email_secundario.style.border = "0px solid black";
			    return false;
		}
		else if(document.form.cpf_cnpj.value.length < 14){
				alert("CPF incompleto. Favor preencher o CPF corretamente");
				document.form.cpf_cnpj.focus();
				document.form.cpf_cnpj.style.border = "1px solid red";
				document.form.nome_razao.style.border = "0px solid black";
				document.form.ie_rg.style.border = "0px solid black";
				document.form.datanascimento.style.border = "0px solid black";
				document.form.email_acesso.style.border = "0px solid black";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";							
				document.form.email_acesso2.style.border = "0px solid black";
				document.form.email_secundario.style.border = "0px solid black";
			    return false;
		}
		else if(document.form.cpf_cnpj.value.length >= 14){
				
			var cpf = document.form.cpf_cnpj.value;
   			var filtro = /^\d{3}.\d{3}.\d{3}-\d{2}$/i;
   			if(!filtro.test(cpf))
			{
     			window.alert("CPF inválido. Tente novamente.");
				document.form.cpf_cnpj.value = "";
				document.form.cpf_cnpj.focus();
	 			return false;
   			}
   
   			cpf = remove(cpf, ".");
   			cpf = remove(cpf, "-");
    
   			if(cpf.length != 11 || cpf == "00000000000" || cpf == "11111111111" ||
	  			cpf == "22222222222" || cpf == "33333333333" || cpf == "44444444444" ||
	  			cpf == "55555555555" || cpf == "66666666666" || cpf == "77777777777" ||
	  			cpf == "88888888888" || cpf == "99999999999"){
	  			window.alert("CPF inválido. Tente novamente.");
				document.form.cpf_cnpj.value = "";
				document.form.cpf_cnpj.focus();
	  			return false;
   			}
   			soma = 0;
   			for(i = 0; i < 9; i++)
   	 			soma += parseInt(cpf.charAt(i)) * (10 - i);
   			resto = 11 - (soma % 11);
   			if(resto == 10 || resto == 11)
		 		resto = 0;
   			if(resto != parseInt(cpf.charAt(9)))
			{
	 			window.alert("CPF inválido. Tente novamente.");
				document.form.cpf_cnpj.value = "";
				document.form.cpf_cnpj.focus();
				return false;
   			}
   			soma = 0;
   			for(i = 0; i < 10; i ++)
	 			soma += parseInt(cpf.charAt(i)) * (11 - i);
   			resto = 11 - (soma % 11);
   			if(resto == 10 || resto == 11)
	 			resto = 0;
   			if(resto != parseInt(cpf.charAt(10)))
			{
     			window.alert("CPF inválido. Tente novamente.");
				document.form.cpf_cnpj.value = " ";
				document.form.cpf_cnpj.focus();
	 			return false;
   			}
   			<!--window.alert("<<<<<< CPF válido >>>>>>.");-->
		}
<!-- ####################### FIM VALIDAÇÃO DO CAMPO CPF ####################################### -->

<!-- ####################### VALIDAÇÃO DO CAMPO RG ####################################### -->
		if(document.form.ie_rg.value == ""){
				alert("O campo contendo o RG é um campo obrigatório e deve ser preenchido.");
				document.form.ie_rg.focus();
				document.form.ie_rg.style.border = "1px solid red";
				document.form.nome_razao.style.border = "0px solid black";
				document.form.cpf_cnpj.style.border = "0px solid black";
				document.form.datanascimento.style.border = "0px solid black";
				document.form.email_acesso.style.border = "0px solid black";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";
				document.form.email_acesso2.style.border = "0px solid black";
				document.form.email_secundario.style.border = "0px solid black";
			    return false;
		}
		if(document.form.ie_rg.value.length < 10){
				alert("RG inválido. Favor preencher um RG válido");
				document.form.ie_rg.focus();
				document.form.ie_rg.style.border = "1px solid red";
				document.form.nome_razao.style.border = "0px solid black";
				document.form.cpf_cnpj.style.border = "0px solid black";
				document.form.datanascimento.style.border = "0px solid black";
				document.form.email_acesso.style.border = "0px solid black";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";				
				document.form.email_acesso2.style.border = "0px solid black";
				document.form.email_secundario.style.border = "0px solid black";
			    return false;
		}
<!-- ####################### FIM VALIDAÇÃO DO CAMPO RG ####################################### -->		

<!-- ####################### VALIDAÇÃO DO CAMPO DATA DE NASCIMENTO ############################## -->
		if(document.form.datanascimento.value == ""){
				alert("O campo contendo a Data de Nascimento é um campo obrigatório e deve ser preenchido.");
				document.form.datanascimento.focus();
				document.form.datanascimento.style.border = "1px solid red";
				document.form.nome_razao.style.border = "0px solid black";
				document.form.cpf_cnpj.style.border = "0px solid black";
				document.form.ie_rg.style.border = "0px solid black";
				document.form.email_acesso.style.border = "0px solid black";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";
				document.form.email_acesso2.style.border = "0px solid black";
				document.form.email_secundario.style.border = "0px solid black";
			    return false;
		}
		if(document.form.datanascimento.value.length < 10){
				alert("Data inválido. Favor preencher uma data válido");
				document.form.datanascimento.focus();
				document.form.datanascimento.style.border = "1px solid red";
				document.form.nome_razao.style.border = "0px solid black";
				document.form.cpf_cnpj.style.border = "0px solid black";
				document.form.ie_rg.style.border = "0px solid black";
				document.form.email_acesso.style.border = "0px solid black";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";
				document.form.email_acesso2.style.border = "0px solid black";
				document.form.email_secundario.style.border = "0px solid black";
			    return false;
		}
<!-- ##################### FIM VALIDAÇÃO DO CAMPO DATA DE NASCIMENTO ########################### -->		

<!-- ####################### VALIDAÇÃO DO CAMPO EMAIL ####################################### -->
		if(document.form.email_acesso.value == ""){
				alert("O campo contendo o seu Email é um campo obrigatório e deve ser preenchido.");
				document.form.email_acesso.focus();
				document.form.email_acesso.style.border = "1px solid red";
				document.form.nome_razao.style.border = "0px solid black";
				document.form.cpf_cnpj.style.border = "0px solid black";
				document.form.ie_rg.style.border = "0px solid black";
				document.form.datanascimento.style.border = "0px solid black";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";
				document.form.email_acesso2.style.border = "0px solid black";
				document.form.email_secundario.style.border = "0px solid black";
			    return false;				
		}
		if(document.form.email_acesso.value != ""){
				var filtro=/^.+@.+\..{2,3}$/;
				if (filtro.test(document.form.email_acesso.value) == false) {
				alert("O e-mail informado não é válido");
				document.form.email_acesso.focus();
				document.form.email_acesso.style.border = "1px solid red";
				document.form.nome_razao.style.border = "0px solid black";
				document.form.cpf_cnpj.style.border = "0px solid black";
				document.form.ie_rg.style.border = "0px solid black";
				document.form.datanascimento.style.border = "0px solid black";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";
				document.form.email_acesso2.style.border = "0px solid black";
				document.form.email_secundario.style.border = "0px solid black";
			    return false;}				
		}
		if(document.form.email_acesso2.value == ""){
				alert("O campo contendo a confrimação do seu email é um campo obrigatório e deve ser preenchido.");
				document.form.email_acesso2.focus();
				document.form.email_acesso2.style.border = "1px solid red";
				document.form.nome_razao.style.border = "0px solid black";
				document.form.cpf_cnpj.style.border = "0px solid black";
				document.form.ie_rg.style.border = "0px solid black";
				document.form.datanascimento.style.border = "0px solid black";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";
				document.form.email_acesso.style.border = "0px solid black";
				document.form.email_secundario.style.border = "0px solid black";
			    return false;
		}
		if(document.form.email_acesso2.value != ""){
				var filtro=/^.+@.+\..{2,3}$/;
				if (filtro.test(document.form.email_acesso2.value) == false) {
				alert("O e-mail informado não é válido");
				document.form.email_acesso2.focus();
				document.form.email_acesso2.style.border = "1px solid red";
				document.form.nome_razao.style.border = "0px solid black";
				document.form.cpf_cnpj.style.border = "0px solid black";
				document.form.ie_rg.style.border = "0px solid black";
				document.form.datanascimento.style.border = "0px solid black";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";
				document.form.email_acesso.style.border = "0px solid black";
				document.form.email_secundario.style.border = "0px solid black";
			    return false;}
				
		}
		if (document.form.email_acesso.value != document.form.email_acesso2.value){
				alert("A confirmação do email está incorreta.");
				document.form.email_acesso2.value = "";
				document.form.email_acesso2.focus();
				document.form.email_acesso.style.border = "1px solid red";
				document.form.email_acesso2.style.border = "1px solid red";
				document.form.email_secundario.style.border = "0px solid black";
				document.form.nome_razao.style.border = "0px solid black";
				document.form.cpf_cnpj.style.border = "0px solid black";
				document.form.ie_rg.style.border = "0px solid black";
				document.form.datanascimento.style.border = "0px solid black";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";
				return false;
		}
		if (document.form.email_secundario.value == ""){
				alert("O campo de email secundário é de preenchimento obrigatório. Favor preencher");
				document.form.email_secundario.value = "";
				document.form.email_secundario.focus();
				document.form.email_secundario.style.border = "1px solid red";
				document.form.nome_razao.style.border = "0px solid black";
				document.form.cpf_cnpj.style.border = "0px solid black";
				document.form.ie_rg.style.border = "0px solid black";
				document.form.datanascimento.style.border = "0px solid black";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";
				document.form.email_acesso.style.border = "0px solid black";
				document.form.email_acesso2.style.border = "0px solid black";
			    return false;
		}
		if(document.form.email_secundario.value != ""){
				var filtro=/^.+@.+\..{2,3}$/;
				if (filtro.test(document.form.email_secundario.value) == false) {
				alert("O e-mail informado não é válido");
				document.form.email_secundario.focus();
				document.form.email_secundario.style.border = "1px solid red";
				document.form.nome_razao.style.border = "0px solid black";
				document.form.cpf_cnpj.style.border = "0px solid black";
				document.form.ie_rg.style.border = "0px solid black";
				document.form.datanascimento.style.border = "0px solid black";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";
				document.form.email_acesso.style.border = "0px solid black";
				document.form.email_acesso2.style.border = "0px solid black";
			    return false;}
				
		}
<!-- #################### FIM VALIDAÇÃO DO CAMPO EMAIL ####################################### -->
		
<!-- ####################### VALIDAÇÃO DO CAMPO ENDEREÇO ####################################### -->
		if(document.form.endereco.value == ""){
				alert("O campo contendo o seu Endereço é um campo obrigatório e deve ser preenchido.");
				document.form.endereco.focus();
				document.form.endereco.style.border = "1px solid red";
				document.form.nome_razao.style.border = "0px solid black";
				document.form.cpf_cnpj.style.border = "0px solid black";
				document.form.ie_rg.style.border = "0px solid black";
				document.form.datanascimento.style.border = "0px solid black";
				document.form.email_acesso.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";
				document.form.email_secundario.style.border = "0px solid black";
			    return false;
		}
<!-- ####################### FIM VALIDAÇÃO ENDERECO ####################################### -->	
	
<!-- ####################### VALIDAÇÃO DO CAMPO NUMERO ####################################### -->
		if(document.form.numero.value == ""){
				alert("O campo contendo o Numero é um campo obrigatório e deve ser preenchido.");
				document.form.numero.focus();
				document.form.numero.style.border = "1px solid red";
				document.form.nome_razao.style.border = "0px solid black";
				document.form.cpf_cnpj.style.border = "0px solid black";
				document.form.ie_rg.style.border = "0px solid black";
				document.form.datanascimento.style.border = "0px solid black";
				document.form.email_acesso.style.border = "0px solid black";
				document.form.endereco.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";
				document.form.email_secundario.style.border = "0px solid black";
			    return false;
		}
<!-- ####################### FIM VALIDAÇÃO NUMERO ####################################### -->

<!-- ####################### VALIDAÇÃO DO CAMPO BAIRRO ####################################### -->
		if(document.form.bairro.value == ""){
				alert("O campo contendo o Bairro é um campo obrigatório e deve ser preenchido.");
				document.form.bairro.focus();
				document.form.bairro.style.border = "1px solid red";
				document.form.nome_razao.style.border = "0px solid black";
				document.form.cpf_cnpj.style.border = "0px solid black";
				document.form.ie_rg.style.border = "0px solid black";
				document.form.datanascimento.style.border = "0px solid black";
				document.form.email_acesso.style.border = "0px solid black";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";
				document.form.email_secundario.style.border = "0px solid black";
			    return false;
		}
<!-- ####################### FIM VALIDAÇÃO DO CAMPO BAIRRO ###################################### -->	
	
<!-- ####################### VALIDAÇÃO DO CAMPO CIDADE ########################################## -->
		if(document.form.cidade.value == ""){
				alert("O campo contendo a Cidade é um campo obrigatório e deve ser preenchido.");
				document.form.cidade.focus();
				document.form.cidade.style.border = "1px solid red";
				document.form.nome_razao.style.border = "0px solid black";
				document.form.cpf_cnpj.style.border = "0px solid black";
				document.form.ie_rg.style.border = "0px solid black";
				document.form.datanascimento.style.border = "0px solid black";
				document.form.email_acesso.style.border = "0px solid black";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";
				document.form.email_secundario.style.border = "0px solid black";
			    return false;
		}
<!-- ####################### FIM VALIDAÇÃO CAMPO CIDADE ####################################### -->
		
<!-- ####################### VALIDAÇÃO DO CAMPO ESTADO ######################################### -->
		if(document.form.estado.value == ""){
				alert("O campo contendo o Estado é um campo obrigatório e deve ser preenchido.");
				document.form.estado.focus();
				document.form.estado.style.border = "1px solid red";
				document.form.nome_razao.style.border = "0px solid black";
				document.form.cpf_cnpj.style.border = "0px solid black";
				document.form.ie_rg.style.border = "0px solid black";
				document.form.datanascimento.style.border = "0px solid black";
				document.form.email_acesso.style.border = "0px solid black";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";
				document.form.email_secundario.style.border = "0px solid black";
			    return false;
		}
<!-- ####################### FIM VALIDAÇAO ESTADO ############################################## -->
		
<!-- ####################### VALIDAÇÃO DO CAMPO CEP ############################################ -->
		if(document.form.cep.value == ""){
				alert("O campo contendo o Cep é um campo obrigatório e deve ser preenchido corretamente.");
				document.form.cep.focus();
				document.form.cep.style.border = "1px solid red";
				document.form.nome_razao.style.border = "0px solid black";
				document.form.cpf_cnpj.style.border = "0px solid black";
				document.form.ie_rg.style.border = "0px solid black";
				document.form.datanascimento.style.border = "0px solid black";
				document.form.email_acesso.style.border = "0px solid black";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";
				document.form.email_secundario.style.border = "0px solid black";
			    return false;
		}
		if(document.form.cep.value.length < 9){
				alert("Cep inválido. Preencha um CEP válido");
				document.form.cep.focus();
				document.form.cep.style.border = "1px solid red";
				document.form.nome_razao.style.border = "0px solid black";
				document.form.cpf_cnpj.style.border = "0px solid black";
				document.form.ie_rg.style.border = "0px solid black";
				document.form.datanascimento.style.border = "0px solid black";
				document.form.email_acesso.style.border = "0px solid black";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";
				document.form.email_secundario.style.border = "0px solid black";
			    return false;
		}
<!-- ####################### FIM VALIDANDO CEP ####################################### -->

<!-- ####################### VALIDAÇÃO DO CAMPO TELEFONE ####################################### -->
		if(document.form.telefone_1.value == ""){
				alert("O campo contendo o Telefone é um campo obrigatório e deve ser preenchido corretamente.");
				document.form.telefone_1.focus();
				document.form.telefone_1.style.border = "1px solid red";
				document.form.nome_razao.style.border = "0px solid black";
				document.form.cpf_cnpj.style.border = "0px solid black";
				document.form.ie_rg.style.border = "0px solid black";
				document.form.datanascimento.style.border = "0px solid black";
				document.form.email_acesso.style.border = "0px solid black";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				document.form.email_secundario.style.border = "0px solid black";
			    return false;
		}
		if(document.form.telefone_1.value.length < 13){
				alert("Telefone inválido. Preencha um Telefone válido");
				document.form.telefone_1.focus();
				document.form.telefone_1.style.border = "1px solid red";
				document.form.nome_razao.style.border = "0px solid black";
				document.form.cpf_cnpj.style.border = "0px solid black";
				document.form.ie_rg.style.border = "0px solid black";
				document.form.datanascimento.style.border = "0px solid black";
				document.form.email_acesso.style.border = "0px solid black";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				document.form.email_secundario.style.border = "0px solid black";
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

<script language="javascript">

	function validaform1(){
	<!-- ####################### VALIDAÇÃO DO CAMPO SENHA ####################################### -->
		if(document.form1.senha.value == ""){
				alert("O campo contendo a definição de sua Senha é um campo obrigatório e deve ser preenchido.");
				document.form1.senha.focus();
				document.form1.senha.style.border = "1px solid red";
				document.form1.senha2.style.border = "0px solid black";
				return false;
		}
		if(document.form1.senha.value.length < 6){
				alert("A senha deverá conter no mínimo 6 digitos.");
				document.form1.senha.focus();
				document.form1.senha.style.border = "1px solid red";
				document.form1.senha2.style.border = "0px solid black";
				return false;
		}
		if(document.form1.senha2.value == ""){
				alert("O campo contendo a confrimação de sua senha é um campo obrigatório e deve ser preenchido.");
				document.form1.senha2.focus();
				document.form1.senha2.style.border = "1px solid red";
				document.form1.senha.style.border = "0px solid black";
				return false;
		}
		if(document.form1.senha2.value.length < 6){
				alert("A senha deverá conter no mínimo 6 digitos.");
				document.form1.senha2.focus();
				document.form1.senha2.style.border = "1px solid red";
				document.form1.senha.style.border = "0px solid black";
				return false;
		}
		if (document.form1.senha.value != document.form1.senha2.value){
				alert("A confirmação da senha está incorreta.");
				document.form1.senha.value = "";
				document.form1.senha2.value = "";
				document.form1.senha.focus();
				document.form1.senha.style.border = "1px solid red";
				document.form1.senha2.style.border = "1px solid red";
				return false;
		}
<!-- ####################### FIM VALIDAÇÃO DO CAMPO SENHA ####################################### -->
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

<table width="100%" border="0"  cellpadding="0" cellspacing="5" >
  <tr>
    <td colspan="3" scope="row"><? 	include ("includes/topo.php"); ?></td>
  </tr>
  <tr>
    <td align="justify" valign="top">
		<a href='meucadastro.php?opcao=1'>
		  <font color='#FF0000'><span class="link">Alterar Dados cadastrais</span><br /><br /></font>	
		</a>
		<a href='meucadastro.php?opcao=2'>
		  <font color='#FF0000'><span class="link">Alterar senha</span><br /><br /></font>
		</a>								
	</td>
	<td width="430" valign="top">
<?php
if ($_GET['opcao'] == 1) { ?>
<span class="link">Dados do Cadastro</span>
<!-- //	========== CONTEUDO ACAO INSERIR OU ALTERAR	 ==============<BR> -->

<form name="form" action="alt_meucadastro.php" method="post" enctype="multipart/form-data" 
  onsubmit="return validaform()">
<table width="100%" border="0" cellpadding="0" cellspacing="0" class="texto">
  <tr>
    <td ><br />
      <table width="100%" border="0" cellspacing="2" cellpadding="0">
        <tr>
          <td width="29%" height="19"><strong>
            <div id="nome" name="nome">Nome:</div>
          </strong></td>
          <td width="71%"><strong><font color="#003366">
            <input name="nome_razao" type="text" class="input" id="razao"  value="<?=$_SESSION["cli_nome"]?>" size="40" />
          </font></strong></td>
        </tr>
        <tr>
          <td><strong>
            <div id="pessoa" name="pessoa">CPF:</div>
          </strong> </td>
          <td><input name="cpf_cnpj" type="text" class="input" id="cpf_cnpj" value="<?=$_SESSION["cli_cpf"]?>" size="27" maxlength="14"  onKeyUp="mascara(this.value, this.id, '###.###.###-##', event)"/>          
		  </td>
        </tr>
        <tr>
          <td><strong>
            <div id="registro" name="registro">RG:</div>
          </strong> </td>
          <td><input name="ie_rg" type="text" class="input" id="ie_rg"   value="<?=$_SESSION["cli_rg"]?>" size="27" maxlength="10" onKeyUp="mascara(this.value, this.id, '##.###.###', event)"/>
		  </td>
        </tr>
        <tr>
          <td height="18">Data Nascimento: </td>
          <td><input name="datanascimento" type="text" class="input" id="datanascimento" value="<?=$_SESSION["cli_dt_nasc"]?>" size="11" maxlength="10" onKeyUp="mascara(this.value, this.id, '##/##/####', event)"/> &nbsp;dd/mm/yyyy 
		  </td>
        </tr>
        <tr>
          <td height="-1"><b>Email:<font color="#FF0000"> </font></b> </td>
          <td><strong><font color="#003366">
            <input name="email_acesso" type="text" class="input" id="email_acesso"  value="<?=$_SESSION["cli_email"]?>" size="60" maxlength="50" />
          </font></strong> </td>
        </tr>
        <tr>
          <td height="2"><b>Repita o Email: </b></td>
          <td><strong><font color="#003366">
            <input name="email_acesso2" type="text" class="input" id="email_acesso2" size="60" value="<?=$_SESSION["cli_email"]?>" maxlength="50">
          </font></strong> </td>
        </tr>
        <tr>
          <td height="-1"><b>Email Secund&aacute;rio:<font color="#FF0000"> </font></b> </td>
          <td><strong><font color="#003366">
            <input name="email_secundario" type="text" class="input" id="email_secundario"  value="<?=$_SESSION["cli_email_sec"]?>" size="60" maxlength="50"/>
          </font></strong> </td>
        </tr>
        <tr>
          <td height="2" colspan="2">&nbsp;</td>
        </tr>
        <tr>

<?
$sql_cliente= " select * from clientes where cli_cod ='". $_SESSION["cli_cod"] ."'"; 
$resultado_cliente = mysql_query($sql_cliente) or die(mysql_error());
$linhacliente = mysql_fetch_array($resultado_cliente);		
		
if($linhacliente['cli_flag_env_prom'] == "S"){
	$flagEnviarPromocao = "checked";
}
?>
          <td height="0" colspan="2"><input <?=$flagEnviarPromocao?> name="flagEnviarPromocao" type="checkbox" class="input" id="email" value="S" />
              <strong class="titulo_menor">Sim, desejo receber promo&ccedil;&otilde;es e novidades.</strong> </td>
        </tr>
        
      </table>
      <strong><font color="#003366"><br />
        <br />
        </font></strong> <strong><font color="#003366"><br />
          </font></strong>
      <table width="100%" border="0" align="center" cellpadding="2" cellspacing="0">
        <tr>
          <td class="tabelaproduto"><strong>Dados do Endere&ccedil;o de Entrega</strong></td>
        </tr>
        <tr>
          <td height="2"></td>
        </tr>
      </table>
      <strong><font color="#003366"> <br />
        </font></strong>Agora preencha o fomul&aacute;rio abaixo com seu endere&ccedil;o de entrega. Aten&ccedil;&atilde;o: os campos em <strong class="titulo_menor">NEGRITO</strong> s&atilde;o de preenchimento obrigat&oacute;rio e essenciais para processarmos o envio do seu futuro pedido. Ap&oacute;s preencher todo o formul&aacute;rio, clique em &quot;<strong>Continuar</strong>&quot; e siga para o fechamento do seu pedido onde voc&ecirc; escolher&aacute; a forma de pagamento.<strong><font color="#003366"><br />
          <br />
          <br />
          </font></strong>
      <table width="100%" border="0" cellpadding="0" cellspacing="4" class="texto">
        <tr>
          <td width="20%"><strong>Endere&ccedil;o: </strong></td>
          <td width="80%"><strong><font color="#003366">
            <input name="endereco" type="text" class="input" id="endereco"  value="<?=$_SESSION["cli_end"]?>" size="60" maxlength="50"/>
          </font></strong> </td>
        </tr>
        <tr>
          <td width="20%"><strong>N&uacute;mero: </strong> </td>
          <td width="80%"><strong><font color="#003366">
            <input name="numero" type="text" class="input" id="numero"  value="<?=$_SESSION["cli_num"]?>" size="10" />
          </font></strong> </td>
        </tr>
        <tr>
          <td> Complemento: </td>
          <td><input name="complemento" type="text" class="input" id="complemento"  value="<?=$_SESSION["cli_compl"]?>" size="27" />
            Ex: Apartamento 1054 </td>
        </tr>
        <tr>
          <td><strong>Bairro: </strong></td>
          <td><strong><font color="#003366">
            <input name="bairro" type="text" class="input" id="bairro"  value="<?=$_SESSION["cli_bairro"]?>" size="27" />
          </font></strong></td>
        </tr>
        <tr>
          <td><strong>Cidade: <br />
          </strong></td>
          <td><input name="cidade" type="text" class="input"  value="<?=$_SESSION["cli_cid"]?>" size="27" /></td>
        </tr>
        <tr>
          <td><strong>Estado: </strong></td>
          <td><select name="estado" class="input"  value="estado" >
            <option value="<?=$_SESSION["cli_est"]?>" selected="selected"><?=$_SESSION["cli_est"]?></option>
            <option value="AC" >AC</option>
            <option value="AL" >AL</option>
            <option value="AM" >AM</option>
            <option value="AP" >AP</option>
            <option value="BA" >BA</option>
            <option value="CE" >CE</option>
            <option value="DF" >DF</option>
            <option value="ES" >ES</option>
            <option value="GO" >GO</option>
            <option value="MA" >MA</option>
            <option value="MG" >MG</option>
            <option value="MS" >MS</option>
            <option value="MT" >MT</option>
            <option value="PA" >PA</option>
            <option value="PB" >PB</option>
            <option value="PE" >PE</option>
            <option value="PI" >PI</option>
            <option value="PR" >PR</option>
            <option value="RJ" >RJ</option>
            <option value="RN" >RN</option>
            <option value="RO" >RO</option>
            <option value="RR" >RR</option>
            <option value="RS" >RS</option>
            <option value="SC" >SC</option>
            <option value="SE" >SE</option>
            <option value="SP" >SP</option>
            <option value="TO" >TO</option>
          </select>          </td>
        </tr>
        <tr>
          <td><strong>CEP: </strong></td>
          <td>
		  	<input name="cep" type="text" class="input" id="cep"  value="<?=$_SESSION["cli_cep"]?>" size="9" maxlength="9" onKeyUp="mascara(this.value, this.id, '#####-###', event)"/>
		  </td>
        </tr>
        <tr>
          <td><strong>Telefone 1: </strong></td>
          <td> <input name="telefone_1" type="text" class="input" id="telefone_1" value="<?=$_SESSION["cli_tel1"]?>" size="15" maxlength="13" onKeyUp="mascara(this.value, this.id, '(##)####-####', event)"/>
            DDD + Telefone Fixo </td>
        </tr>
        <tr>
          <td>Telefone 2: </td>
          <td>
              <input name="telefone_2" type="text" class="input" id="telefone_2" value="<?=$_SESSION["cli_tel2"]?>" size="15" maxlength="13" onKeyUp="mascara(this.value, this.id, '(##)####-####', event)" />
            DDD + Celular, ou  Outro. </td>
        </tr>
      </table>
	  <input type="hidden" name="opc" value="1"/>
      <div align="left">
        <input name="Submit" type="submit" class="input" value="Atualizar Dados" />
        <br />
        <br />
      </div></td>
  </tr>
</table> 
</form>
 <!-- //	========== CONTEUDO ACAO INSERIR OU ALTERAR	 ==============<BR> -->
<?php } 
if ($_GET['opcao'] == 2) { ?>
	<span class="link">ALTERAR SENHA</span>
<form name="form1" action="alt_meucadastro.php" method="post" enctype="multipart/form-data" 
  onsubmit="return validaform1()">
 <table width="100%" border="0" cellpadding="0" cellspacing="0" class="texto">
  <tr>
    <td ><br />
      
        <tr>
          <td width="29%" height="19"><strong>
            <div id="senhaant" name="senhaant">Digite Senha Antiga:</div>
          </strong></td>
          <td width="71%"><strong><font color="#003366">
            <input name="sen" type="password" class="input" id="sen" size="25" maxlength="15"/>
          </font></strong></td>
        </tr>
        <tr>
          <td><strong>
            <div id="novasen" name="novasen">Digite sua nova senha:</div>
          </strong> </td>
          <td><input name="senha" type="password" class="input" id="senha" size="25" maxlength="15"/>
		  </td>
        </tr>
        <tr>
          <td><strong>
            <div id="rsenha" name="rsenha">Digite novamente sua nova senha:</div>
          </strong> </td>
          <td><input name="senha2" type="password" class="input" id="senha2" size="25" maxlength="15"/>          
		  </td>
        </tr>
        <tr>
          <td height="18"><strong>Dica de Senha:</strong></td>
          <td><input name="dica_senha" type="text" class="input" id="dica_senha" value="<?=$_SESSION["cli_dica_senha"]?>" size="60" maxlength="50" />
		  </td>
		</tr>
		<tr>
		  <td>
		    <input type="hidden" name="opc" value="2"/>
		  	<br>
		  	<div align="left">
        		<input name="Submit" type="submit" class="input" value="Atualizar Senha" />
			</div>
	  </td>
	  </tr>  
    </table>
<form>
<?php } ?>
    
  <tr>
    <td colspan="3" scope="row"><? 	include ("includes/rodape.php"); ?> </td>
  </tr>
</table>
</div>
</body>