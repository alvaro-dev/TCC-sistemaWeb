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


function validaform(){
<!-- ####################### VALIDAÇÃO DO CAMPO NOME ####################################### -->
		if(document.form.nome_razao.value == "" ){
			alert("Campo nome está em branco. Favor preencher!");
			document.form.nome_razao.focus();
			document.form.nome_razao.style.border = "1px solid red";
			document.form.cpf_cnpj.style.border = "1px solid black";
			document.form.ie_rg.style.border = "1px solid black";
			document.form.datanascimento.style.border = "1px solid black";
			document.form.email_acesso.style.border = "1px solid black";
			document.form.senha.style.border = "1px solid black";
			document.form.endereco.style.border = "1px solid black";
			document.form.numero.style.border = "1px solid black";
			document.form.bairro.style.border = "1px solid black";
			document.form.cidade.style.border = "1px solid black";
			document.form.estado.style.border = "1px solid black";
			document.form.cep.style.border = "1px solid black";
			document.form.telefone_1.style.border = "1px solid black";
			document.form.email_acesso2.style.border = "1px solid black";
			document.form.email_secundario.style.border = "1px solid black";
			document.form.senha2.style.border = "1px solid black";
			return false;
		}		
<!-- ####################### FIM VALIDAÇÃO DO CAMPO NOME ####################################### -->		

<!-- ####################### VALIDAÇÃO DO CAMPO CPF ####################################### -->
		else if(document.form.cpf_cnpj.value == ""){
				alert("O campo contendo o cpf é um campo obrigatório e deve ser preenchido.");
				document.form.cpf_cnpj.focus();
				document.form.cpf_cnpj.style.border = "1px solid red";
				document.form.nome_razao.style.border = "1px solid black";
				document.form.ie_rg.style.border = "1px solid black";
				document.form.datanascimento.style.border = "1px solid black";
				document.form.email_acesso.style.border = "1px solid black";
				document.form.senha.style.border = "1px solid black";
				document.form.endereco.style.border = "1px solid black";
				document.form.numero.style.border = "1px solid black";
				document.form.bairro.style.border = "1px solid black";
				document.form.cidade.style.border = "1px solid black";
				document.form.estado.style.border = "1px solid black";
				document.form.cep.style.border = "1px solid black";
				document.form.telefone_1.style.border = "1px solid black";
				document.form.email_acesso2.style.border = "1px solid black";
				document.form.email_secundario.style.border = "1px solid black";
			    document.form.senha2.style.border = "1px solid black";
				return false;
		}
		else if(document.form.cpf_cnpj.value.length < 14){
				alert("CPF incompleto. Favor preencher o CPF corretamente");
				document.form.cpf_cnpj.focus();
				document.form.cpf_cnpj.style.border = "1px solid red";
				document.form.nome_razao.style.border = "1px solid black";
				document.form.ie_rg.style.border = "1px solid black";
				document.form.datanascimento.style.border = "1px solid black";
				document.form.email_acesso.style.border = "1px solid black";
				document.form.senha.style.border = "1px solid black";
				document.form.endereco.style.border = "1px solid black";
				document.form.numero.style.border = "1px solid black";
				document.form.bairro.style.border = "1px solid black";
				document.form.cidade.style.border = "1px solid black";
				document.form.estado.style.border = "1px solid black";
				document.form.cep.style.border = "1px solid black";
				document.form.telefone_1.style.border = "1px solid black";							
				document.form.email_acesso2.style.border = "1px solid black";
				document.form.email_secundario.style.border = "1px solid black";
			    document.form.senha2.style.border = "1px solid black";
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
				document.form.nome_razao.style.border = "1px solid black";
				document.form.cpf_cnpj.style.border = "1px solid black";
				document.form.datanascimento.style.border = "1px solid black";
				document.form.email_acesso.style.border = "1px solid black";
				document.form.senha.style.border = "1px solid black";
				document.form.endereco.style.border = "1px solid black";
				document.form.numero.style.border = "1px solid black";
				document.form.bairro.style.border = "1px solid black";
				document.form.cidade.style.border = "1px solid black";
				document.form.estado.style.border = "1px solid black";
				document.form.cep.style.border = "1px solid black";
				document.form.telefone_1.style.border = "1px solid black";
				document.form.email_acesso2.style.border = "1px solid black";
				document.form.email_secundario.style.border = "1px solid black";
			    document.form.senha2.style.border = "1px solid black";
				return false;
		}
		if(document.form.ie_rg.value.length < 10){
				alert("RG inválido. Favor preencher um RG válido");
				document.form.ie_rg.focus();
				document.form.ie_rg.style.border = "1px solid red";
				document.form.nome_razao.style.border = "1px solid black";
				document.form.cpf_cnpj.style.border = "1px solid black";
				document.form.datanascimento.style.border = "1px solid black";
				document.form.email_acesso.style.border = "1px solid black";
				document.form.senha.style.border = "1px solid black";
				document.form.endereco.style.border = "1px solid black";
				document.form.numero.style.border = "1px solid black";
				document.form.bairro.style.border = "1px solid black";
				document.form.cidade.style.border = "1px solid black";
				document.form.estado.style.border = "1px solid black";
				document.form.cep.style.border = "1px solid black";
				document.form.telefone_1.style.border = "1px solid black";				
				document.form.email_acesso2.style.border = "1px solid black";
				document.form.email_secundario.style.border = "1px solid black";
			    document.form.senha2.style.border = "1px solid black";
				return false;
		}
<!-- ####################### FIM VALIDAÇÃO DO CAMPO RG ####################################### -->		

<!-- ####################### VALIDAÇÃO DO CAMPO DATA DE NASCIMENTO ############################## -->
		if(document.form.datanascimento.value == ""){
				alert("O campo contendo a Data de Nascimento é um campo obrigatório e deve ser preenchido.");
				document.form.datanascimento.focus();
				document.form.datanascimento.style.border = "1px solid red";
				document.form.nome_razao.style.border = "1px solid black";
				document.form.cpf_cnpj.style.border = "1px solid black";
				document.form.ie_rg.style.border = "1px solid black";
				document.form.email_acesso.style.border = "1px solid black";
				document.form.senha.style.border = "1px solid black";
				document.form.endereco.style.border = "1px solid black";
				document.form.numero.style.border = "1px solid black";
				document.form.bairro.style.border = "1px solid black";
				document.form.cidade.style.border = "1px solid black";
				document.form.estado.style.border = "1px solid black";
				document.form.cep.style.border = "1px solid black";
				document.form.telefone_1.style.border = "1px solid black";
				document.form.email_acesso2.style.border = "1px solid black";
				document.form.email_secundario.style.border = "1px solid black";
			    document.form.senha2.style.border = "1px solid black";
				return false;
		}
		if(document.form.datanascimento.value.length < 10){
				alert("Data inválido. Favor preencher uma data válido");
				document.form.datanascimento.focus();
				document.form.datanascimento.style.border = "1px solid red";
				document.form.nome_razao.style.border = "1px solid black";
				document.form.cpf_cnpj.style.border = "1px solid black";
				document.form.ie_rg.style.border = "1px solid black";
				document.form.email_acesso.style.border = "1px solid black";
				document.form.senha.style.border = "1px solid black";
				document.form.endereco.style.border = "1px solid black";
				document.form.numero.style.border = "1px solid black";
				document.form.bairro.style.border = "1px solid black";
				document.form.cidade.style.border = "1px solid black";
				document.form.estado.style.border = "1px solid black";
				document.form.cep.style.border = "1px solid black";
				document.form.telefone_1.style.border = "1px solid black";
				document.form.email_acesso2.style.border = "1px solid black";
				document.form.email_secundario.style.border = "1px solid black";
			    document.form.senha2.style.border = "1px solid black";
				return false;
		}
		else {
<!--alert("Data: " + document.form.datanascimento.value);-->
<!--alert("DIA: " + document.form.datanascimento.value.substring(0,2));-->
<!--alert("MES: " + document.form.datanascimento.value.substring(3,5));-->
<!--alert("ANO: " + document.form.datanascimento.value.substring(6,10));-->

var dia = document.form.datanascimento.value.substring(0,2);
var mes = document.form.datanascimento.value.substring(3,5);
var ano = document.form.datanascimento.value.substring(6,10);
	
		if(((mes==04 || mes==06 || mes==09 || mes==11) && (dia > 30))					        || ((mes==01 || mes==03 || mes==05 || mes==07 || mes==08 || mes==10 || mes==12) && (dia > 31))
		|| (dia < 01) || (mes < 01) || (mes > 12)){
			    alert("O mês especificado deve obdecer a faixa de 01 à 12 e conter no máximo 30 dias e no mínimo começar com dia 01.");
				document.form.datanascimento.focus();
				document.form.datanascimento.style.border = "1px solid red";
				document.form.nome_razao.style.border = "1px solid black";
				document.form.cpf_cnpj.style.border = "1px solid black";
				document.form.ie_rg.style.border = "1px solid black";
				document.form.email_acesso.style.border = "1px solid black";
				document.form.senha.style.border = "1px solid black";
				document.form.endereco.style.border = "1px solid black";
				document.form.numero.style.border = "1px solid black";
				document.form.bairro.style.border = "1px solid black";
				document.form.cidade.style.border = "1px solid black";
				document.form.estado.style.border = "1px solid black";
				document.form.cep.style.border = "1px solid black";
				document.form.telefone_1.style.border = "1px solid black";
				document.form.email_acesso2.style.border = "1px solid black";
				document.form.email_secundario.style.border = "1px solid black";
			    document.form.senha2.style.border = "1px solid black";
				return false;
		}
		if (ano%4!=0 && mes==02 && dia>28){
				alert("Data incorreta!! O mês especificado contém no máximo 28 dias.");
				document.form.datanascimento.focus();
				document.form.datanascimento.style.border = "1px solid red";
				document.form.nome_razao.style.border = "1px solid black";
				document.form.cpf_cnpj.style.border = "1px solid black";
				document.form.ie_rg.style.border = "1px solid black";
				document.form.email_acesso.style.border = "1px solid black";
				document.form.senha.style.border = "1px solid black";
				document.form.endereco.style.border = "1px solid black";
				document.form.numero.style.border = "1px solid black";
				document.form.bairro.style.border = "1px solid black";
				document.form.cidade.style.border = "1px solid black";
				document.form.estado.style.border = "1px solid black";
				document.form.cep.style.border = "1px solid black";
				document.form.telefone_1.style.border = "1px solid black";
				document.form.email_acesso2.style.border = "1px solid black";
				document.form.email_secundario.style.border = "1px solid black";
			    document.form.senha2.style.border = "1px solid black";
				return false;
			}
	if (ano%4!=0 && mes==02 && dia>29){
				alert("Data incorreta!! O mês especificado contém no máximo 29 dias.");
				document.form.datanascimento.focus();
				document.form.datanascimento.style.border = "1px solid red";
				document.form.nome_razao.style.border = "1px solid black";
				document.form.cpf_cnpj.style.border = "1px solid black";
				document.form.ie_rg.style.border = "1px solid black";
				document.form.email_acesso.style.border = "1px solid black";
				document.form.senha.style.border = "1px solid black";
				document.form.endereco.style.border = "1px solid black";
				document.form.numero.style.border = "1px solid black";
				document.form.bairro.style.border = "1px solid black";
				document.form.cidade.style.border = "1px solid black";
				document.form.estado.style.border = "1px solid black";
				document.form.cep.style.border = "1px solid black";
				document.form.telefone_1.style.border = "1px solid black";
				document.form.email_acesso2.style.border = "1px solid black";
				document.form.email_secundario.style.border = "1px solid black";
			    document.form.senha2.style.border = "1px solid black";
				return false;
			}
			if (ano < 1940 || ano > 1996){
				alert("O ano especificado não é valido.");
				document.form.datanascimento.focus();
				document.form.datanascimento.style.border = "1px solid red";
				document.form.nome_razao.style.border = "1px solid black";
				document.form.cpf_cnpj.style.border = "1px solid black";
				document.form.ie_rg.style.border = "1px solid black";
				document.form.email_acesso.style.border = "1px solid black";
				document.form.senha.style.border = "1px solid black";
				document.form.endereco.style.border = "1px solid black";
				document.form.numero.style.border = "1px solid black";
				document.form.bairro.style.border = "1px solid black";
				document.form.cidade.style.border = "1px solid black";
				document.form.estado.style.border = "1px solid black";
				document.form.cep.style.border = "1px solid black";
				document.form.telefone_1.style.border = "1px solid black";
				document.form.email_acesso2.style.border = "1px solid black";
				document.form.email_secundario.style.border = "1px solid black";
			    document.form.senha2.style.border = "1px solid black";
				return false;
			}
				<!--alert("OK");-->
				<!--return false;-->
		}
<!-- ##################### FIM VALIDAÇÃO DO CAMPO DATA DE NASCIMENTO ########################### -->		

<!-- ####################### VALIDAÇÃO DO CAMPO EMAIL ####################################### -->
		if(document.form.email_acesso.value == ""){
				alert("O campo contendo o seu Email é um campo obrigatório e deve ser preenchido.");
				document.form.email_acesso.focus();
				document.form.email_acesso.style.border = "1px solid red";
				document.form.nome_razao.style.border = "1px solid black";
				document.form.cpf_cnpj.style.border = "1px solid black";
				document.form.ie_rg.style.border = "1px solid black";
				document.form.datanascimento.style.border = "1px solid black";
				document.form.senha.style.border = "1px solid black";
				document.form.endereco.style.border = "1px solid black";
				document.form.numero.style.border = "1px solid black";
				document.form.bairro.style.border = "1px solid black";
				document.form.cidade.style.border = "1px solid black";
				document.form.estado.style.border = "1px solid black";
				document.form.cep.style.border = "1px solid black";
				document.form.telefone_1.style.border = "1px solid black";
				document.form.email_acesso2.style.border = "1px solid black";
				document.form.email_secundario.style.border = "1px solid black";
			    document.form.senha2.style.border = "1px solid black";
				return false;				
		}
		if(document.form.email_acesso.value != ""){
				var filtro=/^.+@.+\..{2,3}$/;
				if (filtro.test(document.form.email_acesso.value) == false) {
				alert("O e-mail informado não é válido");
				document.form.email_acesso.focus();
				document.form.email_acesso.style.border = "1px solid red";
				document.form.nome_razao.style.border = "1px solid black";
				document.form.cpf_cnpj.style.border = "1px solid black";
				document.form.ie_rg.style.border = "1px solid black";
				document.form.datanascimento.style.border = "1px solid black";
				document.form.senha.style.border = "1px solid black";
				document.form.endereco.style.border = "1px solid black";
				document.form.numero.style.border = "1px solid black";
				document.form.bairro.style.border = "1px solid black";
				document.form.cidade.style.border = "1px solid black";
				document.form.estado.style.border = "1px solid black";
				document.form.cep.style.border = "1px solid black";
				document.form.telefone_1.style.border = "1px solid black";
				document.form.email_acesso2.style.border = "1px solid black";
				document.form.email_secundario.style.border = "1px solid black";
			    document.form.senha2.style.border = "1px solid black";
				return false;}				
		}
		if(document.form.email_acesso2.value == ""){
				alert("O campo contendo a confrimação do seu email é um campo obrigatório e deve ser preenchido.");
				document.form.email_acesso2.focus();
				document.form.email_acesso2.style.border = "1px solid red";
				document.form.nome_razao.style.border = "1px solid black";
				document.form.cpf_cnpj.style.border = "1px solid black";
				document.form.ie_rg.style.border = "1px solid black";
				document.form.datanascimento.style.border = "1px solid black";
				document.form.senha.style.border = "1px solid black";
				document.form.endereco.style.border = "1px solid black";
				document.form.numero.style.border = "1px solid black";
				document.form.bairro.style.border = "1px solid black";
				document.form.cidade.style.border = "1px solid black";
				document.form.estado.style.border = "1px solid black";
				document.form.cep.style.border = "1px solid black";
				document.form.telefone_1.style.border = "1px solid black";
				document.form.email_acesso.style.border = "1px solid black";
				document.form.email_secundario.style.border = "1px solid black";
			    document.form.senha2.style.border = "1px solid black";
				return false;
		}
		if(document.form.email_acesso2.value != ""){
				var filtro=/^.+@.+\..{2,3}$/;
				if (filtro.test(document.form.email_acesso2.value) == false) {
				alert("O e-mail informado não é válido");
				document.form.email_acesso2.focus();
				document.form.email_acesso2.style.border = "1px solid red";
				document.form.nome_razao.style.border = "1px solid black";
				document.form.cpf_cnpj.style.border = "1px solid black";
				document.form.ie_rg.style.border = "1px solid black";
				document.form.datanascimento.style.border = "1px solid black";
				document.form.senha.style.border = "1px solid black";
				document.form.endereco.style.border = "1px solid black";
				document.form.numero.style.border = "1px solid black";
				document.form.bairro.style.border = "1px solid black";
				document.form.cidade.style.border = "1px solid black";
				document.form.estado.style.border = "1px solid black";
				document.form.cep.style.border = "1px solid black";
				document.form.telefone_1.style.border = "1px solid black";
				document.form.email_acesso.style.border = "1px solid black";
				document.form.email_secundario.style.border = "1px solid black";
			    document.form.senha2.style.border = "1px solid black";
				return false;}
				
		}
		if (document.form.email_acesso.value != document.form.email_acesso2.value){
				alert("A confirmação do email está incorreta.");
				document.form.email_acesso2.value = "";
				document.form.email_acesso2.focus();
				document.form.email_acesso.style.border = "1px solid red";
				document.form.email_acesso2.style.border = "1px solid red";
				document.form.email_secundario.style.border = "1px solid black";
				document.form.nome_razao.style.border = "1px solid black";
				document.form.cpf_cnpj.style.border = "1px solid black";
				document.form.ie_rg.style.border = "1px solid black";
				document.form.datanascimento.style.border = "1px solid black";
				document.form.senha.style.border = "1px solid black";
				document.form.endereco.style.border = "1px solid black";
				document.form.numero.style.border = "1px solid black";
				document.form.bairro.style.border = "1px solid black";
				document.form.cidade.style.border = "1px solid black";
				document.form.estado.style.border = "1px solid black";
				document.form.cep.style.border = "1px solid black";
				document.form.telefone_1.style.border = "1px solid black";
				document.form.senha2.style.border = "1px solid black";
				return false;
		}
		if (document.form.email_secundario.value == ""){
				alert("O campo de email secundário é de preenchimento obrigatório. Favor preencher");
				document.form.email_secundario.value = "";
				document.form.email_secundario.focus();
				document.form.email_secundario.style.border = "1px solid red";
				document.form.nome_razao.style.border = "1px solid black";
				document.form.cpf_cnpj.style.border = "1px solid black";
				document.form.ie_rg.style.border = "1px solid black";
				document.form.datanascimento.style.border = "1px solid black";
				document.form.senha.style.border = "1px solid black";
				document.form.endereco.style.border = "1px solid black";
				document.form.numero.style.border = "1px solid black";
				document.form.bairro.style.border = "1px solid black";
				document.form.cidade.style.border = "1px solid black";
				document.form.estado.style.border = "1px solid black";
				document.form.cep.style.border = "1px solid black";
				document.form.telefone_1.style.border = "1px solid black";
				document.form.email_acesso.style.border = "1px solid black";
				document.form.email_acesso2.style.border = "1px solid black";
			    document.form.senha2.style.border = "1px solid black";
				return false;
		}
		if(document.form.email_secundario.value != ""){
				var filtro=/^.+@.+\..{2,3}$/;
				if (filtro.test(document.form.email_secundario.value) == false) {
				alert("O e-mail informado não é válido");
				document.form.email_secundario.focus();
				document.form.email_secundario.style.border = "1px solid red";
				document.form.nome_razao.style.border = "1px solid black";
				document.form.cpf_cnpj.style.border = "1px solid black";
				document.form.ie_rg.style.border = "1px solid black";
				document.form.datanascimento.style.border = "1px solid black";
				document.form.senha.style.border = "1px solid black";
				document.form.endereco.style.border = "1px solid black";
				document.form.numero.style.border = "1px solid black";
				document.form.bairro.style.border = "1px solid black";
				document.form.cidade.style.border = "1px solid black";
				document.form.estado.style.border = "1px solid black";
				document.form.cep.style.border = "1px solid black";
				document.form.telefone_1.style.border = "1px solid black";
				document.form.email_acesso.style.border = "1px solid black";
				document.form.email_acesso2.style.border = "1px solid black";
			    document.form.senha2.style.border = "1px solid black";
				return false;}
				
		}
<!-- #################### FIM VALIDAÇÃO DO CAMPO EMAIL ####################################### -->
		
<!-- ####################### VALIDAÇÃO DO CAMPO SENHA ####################################### -->
		if(document.form.senha.value == ""){
				alert("O campo contendo a definição de sua Senha é um campo obrigatório e deve ser preenchido.");
				document.form.senha.focus();
				document.form.senha.style.border = "1px solid red";
				document.form.nome_razao.style.border = "1px solid black";
				document.form.cpf_cnpj.style.border = "1px solid black";
				document.form.ie_rg.style.border = "1px solid black";
				document.form.datanascimento.style.border = "1px solid black";
				document.form.email_acesso.style.border = "1px solid black";
				document.form.endereco.style.border = "1px solid black";
				document.form.numero.style.border = "1px solid black";
				document.form.bairro.style.border = "1px solid black";
				document.form.cidade.style.border = "1px solid black";
				document.form.estado.style.border = "1px solid black";
				document.form.cep.style.border = "1px solid black";
				document.form.telefone_1.style.border = "1px solid black";
				document.form.email_acesso2.style.border = "1px solid black";
				document.form.email_secundario.style.border = "1px solid black";
			    document.form.senha2.style.border = "1px solid black";
				return false;
		}
		if(document.form.senha.value.length < 6){
				alert("A senha deverá conter no mínimo 6 digitos.");
				document.form.senha.focus();
				document.form.senha.style.border = "1px solid red";
				document.form.nome_razao.style.border = "1px solid black";
				document.form.cpf_cnpj.style.border = "1px solid black";
				document.form.ie_rg.style.border = "1px solid black";
				document.form.datanascimento.style.border = "1px solid black";
				document.form.email_acesso.style.border = "1px solid black";
				document.form.endereco.style.border = "1px solid black";
				document.form.numero.style.border = "1px solid black";
				document.form.bairro.style.border = "1px solid black";
				document.form.cidade.style.border = "1px solid black";
				document.form.estado.style.border = "1px solid black";
				document.form.cep.style.border = "1px solid black";
				document.form.telefone_1.style.border = "1px solid black";
				document.form.email_secundario.style.border = "1px solid black";
			    document.form.senha2.style.border = "1px solid black";
				return false;
		}
		if(document.form.senha2.value == ""){
				alert("O campo contendo a confrimação de sua senha é um campo obrigatório e deve ser preenchido.");
				document.form.senha2.focus();
				document.form.senha2.style.border = "1px solid red";
				document.form.nome_razao.style.border = "1px solid black";
				document.form.cpf_cnpj.style.border = "1px solid black";
				document.form.ie_rg.style.border = "1px solid black";
				document.form.datanascimento.style.border = "1px solid black";
				document.form.email_acesso.style.border = "1px solid black";
				document.form.endereco.style.border = "1px solid black";
				document.form.numero.style.border = "1px solid black";
				document.form.bairro.style.border = "1px solid black";
				document.form.cidade.style.border = "1px solid black";
				document.form.estado.style.border = "1px solid black";
				document.form.cep.style.border = "1px solid black";
				document.form.telefone_1.style.border = "1px solid black";
				document.form.email_secundario.style.border = "1px solid black";
			    document.form.senha.style.border = "1px solid black";
				return false;
		}
		if(document.form.senha2.value.length < 6){
				alert("A senha deverá conter no mínimo 6 digitos.");
				document.form.senha2.focus();
				document.form.senha2.style.border = "1px solid red";
				document.form.nome_razao.style.border = "1px solid black";
				document.form.cpf_cnpj.style.border = "1px solid black";
				document.form.ie_rg.style.border = "1px solid black";
				document.form.datanascimento.style.border = "1px solid black";
				document.form.email_acesso.style.border = "1px solid black";
				document.form.endereco.style.border = "1px solid black";
				document.form.numero.style.border = "1px solid black";
				document.form.bairro.style.border = "1px solid black";
				document.form.cidade.style.border = "1px solid black";
				document.form.estado.style.border = "1px solid black";
				document.form.cep.style.border = "1px solid black";
				document.form.telefone_1.style.border = "1px solid black";
				document.form.email_secundario.style.border = "1px solid black";
			    document.form.senha.style.border = "1px solid black";
				return false;
		}
		if (document.form.senha.value != document.form.senha2.value){
				alert("A confirmação da senha está incorreta.");
				document.form.senha.value = "";
				document.form.senha2.value = "";
				document.form.senha.focus();
				document.form.senha.style.border = "1px solid red";
				document.form.senha2.style.border = "1px solid red";
				document.form.nome_razao.style.border = "1px solid black";
				document.form.cpf_cnpj.style.border = "1px solid black";
				document.form.ie_rg.style.border = "1px solid black";
				document.form.datanascimento.style.border = "1px solid black";
				document.form.email_acesso.style.border = "1px solid black";
				document.form.endereco.style.border = "1px solid black";
				document.form.numero.style.border = "1px solid black";
				document.form.bairro.style.border = "1px solid black";
				document.form.cidade.style.border = "1px solid black";
				document.form.estado.style.border = "1px solid black";
				document.form.cep.style.border = "1px solid black";
				document.form.telefone_1.style.border = "1px solid black";
				document.form.email_secundario.style.border = "1px solid black";
			    return false;
		}
<!-- ####################### FIM VALIDAÇÃO DO CAMPO SENHA ####################################### -->
		
<!-- ####################### VALIDAÇÃO DO CAMPO ENDEREÇO ####################################### -->
		if((document.form.endereco.value == "")&&
 	       (document.form.yesend.value.checked = true)) {
				alert("O campo contendo o seu Endereço é um campo obrigatório e deve ser preenchido. dashkdhsakdhask");
				document.form.endereco.focus();
				document.form.endereco.style.border = "1px solid red";
				document.form.nome_razao.style.border = "1px solid black";
				document.form.cpf_cnpj.style.border = "1px solid black";
				document.form.ie_rg.style.border = "1px solid black";
				document.form.datanascimento.style.border = "1px solid black";
				document.form.email_acesso.style.border = "1px solid black";
				document.form.senha.style.border = "1px solid black";
				document.form.numero.style.border = "1px solid black";
				document.form.bairro.style.border = "1px solid black";
				document.form.cidade.style.border = "1px solid black";
				document.form.estado.style.border = "1px solid black";
				document.form.cep.style.border = "1px solid black";
				document.form.telefone_1.style.border = "1px solid black";
				document.form.email_secundario.style.border = "1px solid black";
			    document.form.senha2.style.border = "1px solid black";
				return false;
		}
<!-- ####################### FIM VALIDAÇÃO ENDERECO ####################################### -->	
	
<!-- ####################### VALIDAÇÃO DO CAMPO NUMERO ####################################### -->
		if((document.form.numero.value == "")&&
 	       (document.form.yesend.value.checked = true)){
				alert("O campo contendo o Numero é um campo obrigatório e deve ser preenchido.");
				document.form.numero.focus();
				document.form.numero.style.border = "1px solid red";
				document.form.nome_razao.style.border = "1px solid black";
				document.form.cpf_cnpj.style.border = "1px solid black";
				document.form.ie_rg.style.border = "1px solid black";
				document.form.datanascimento.style.border = "1px solid black";
				document.form.email_acesso.style.border = "1px solid black";
				document.form.senha.style.border = "1px solid black";
				document.form.endereco.style.border = "1px solid black";
				document.form.bairro.style.border = "1px solid black";
				document.form.cidade.style.border = "1px solid black";
				document.form.estado.style.border = "1px solid black";
				document.form.cep.style.border = "1px solid black";
				document.form.telefone_1.style.border = "1px solid black";
				document.form.email_secundario.style.border = "1px solid black";
			    document.form.senha2.style.border = "1px solid black";
				return false;
		}
<!-- ####################### FIM VALIDAÇÃO NUMERO ####################################### -->

<!-- ####################### VALIDAÇÃO DO CAMPO BAIRRO ####################################### -->
		if((document.form.bairro.value == "")&&
 	       (document.form.yesend.value.checked = true)){
				alert("O campo contendo o Bairro é um campo obrigatório e deve ser preenchido.");
				document.form.bairro.focus();
				document.form.bairro.style.border = "1px solid red";
				document.form.nome_razao.style.border = "1px solid black";
				document.form.cpf_cnpj.style.border = "1px solid black";
				document.form.ie_rg.style.border = "1px solid black";
				document.form.datanascimento.style.border = "1px solid black";
				document.form.email_acesso.style.border = "1px solid black";
				document.form.senha.style.border = "1px solid black";
				document.form.endereco.style.border = "1px solid black";
				document.form.numero.style.border = "1px solid black";
				document.form.cidade.style.border = "1px solid black";
				document.form.estado.style.border = "1px solid black";
				document.form.cep.style.border = "1px solid black";
				document.form.telefone_1.style.border = "1px solid black";
				document.form.email_secundario.style.border = "1px solid black";
			    document.form.senha2.style.border = "1px solid black";
				return false;
		}
<!-- ####################### FIM VALIDAÇÃO DO CAMPO BAIRRO ###################################### -->	
	
<!-- ####################### VALIDAÇÃO DO CAMPO CIDADE ########################################## -->
		if((document.form.cidade.value == "")&&
 	       (document.form.yesend.value.checked = true)){
				alert("O campo contendo a Cidade é um campo obrigatório e deve ser preenchido.");
				document.form.cidade.focus();
				document.form.cidade.style.border = "1px solid red";
				document.form.nome_razao.style.border = "1px solid black";
				document.form.cpf_cnpj.style.border = "1px solid black";
				document.form.ie_rg.style.border = "1px solid black";
				document.form.datanascimento.style.border = "1px solid black";
				document.form.email_acesso.style.border = "1px solid black";
				document.form.senha.style.border = "1px solid black";
				document.form.endereco.style.border = "1px solid black";
				document.form.numero.style.border = "1px solid black";
				document.form.bairro.style.border = "1px solid black";
				document.form.estado.style.border = "1px solid black";
				document.form.cep.style.border = "1px solid black";
				document.form.telefone_1.style.border = "1px solid black";
				document.form.email_secundario.style.border = "1px solid black";
			    document.form.senha2.style.border = "1px solid black";
				return false;
		}
<!-- ####################### FIM VALIDAÇÃO CAMPO CIDADE ####################################### -->
		
<!-- ####################### VALIDAÇÃO DO CAMPO ESTADO ######################################### -->
		if((document.form.estado.value == "")&&
 	       (document.form.yesend.value.checked = true)){
				alert("O campo contendo o Estado é um campo obrigatório e deve ser preenchido.");
				document.form.estado.focus();
				document.form.estado.style.border = "1px solid red";
				document.form.nome_razao.style.border = "1px solid black";
				document.form.cpf_cnpj.style.border = "1px solid black";
				document.form.ie_rg.style.border = "1px solid black";
				document.form.datanascimento.style.border = "1px solid black";
				document.form.email_acesso.style.border = "1px solid black";
				document.form.senha.style.border = "1px solid black";
				document.form.endereco.style.border = "1px solid black";
				document.form.numero.style.border = "1px solid black";
				document.form.bairro.style.border = "1px solid black";
				document.form.cidade.style.border = "1px solid black";
				document.form.cep.style.border = "1px solid black";
				document.form.telefone_1.style.border = "1px solid black";
				document.form.email_secundario.style.border = "1px solid black";
			    document.form.senha2.style.border = "1px solid black";
				return false;
		}
<!-- ####################### FIM VALIDAÇAO ESTADO ############################################## -->
		
<!-- ####################### VALIDAÇÃO DO CAMPO CEP ############################################ -->
		if((document.form.cep.value == "")&&
 	       (document.form.yesend.value.checked = true)){
				alert("O campo contendo o Cep é um campo obrigatório e deve ser preenchido corretamente.");
				document.form.cep.focus();
				document.form.cep.style.border = "1px solid red";
				document.form.nome_razao.style.border = "1px solid black";
				document.form.cpf_cnpj.style.border = "1px solid black";
				document.form.ie_rg.style.border = "1px solid black";
				document.form.datanascimento.style.border = "1px solid black";
				document.form.email_acesso.style.border = "1px solid black";
				document.form.senha.style.border = "1px solid black";
				document.form.endereco.style.border = "1px solid black";
				document.form.numero.style.border = "1px solid black";
				document.form.bairro.style.border = "1px solid black";
				document.form.cidade.style.border = "1px solid black";
				document.form.estado.style.border = "1px solid black";
				document.form.telefone_1.style.border = "1px solid black";
				document.form.email_secundario.style.border = "1px solid black";
			    document.form.senha2.style.border = "1px solid black";
				return false;
		}
		if((document.form.cep.value.length < 9)&&
 	       (document.form.yesend.value.checked = true)){
				alert("Cep inválido. Preencha um CEP válido");
				document.form.cep.focus();
				document.form.cep.style.border = "1px solid red";
				document.form.nome_razao.style.border = "1px solid black";
				document.form.cpf_cnpj.style.border = "1px solid black";
				document.form.ie_rg.style.border = "1px solid black";
				document.form.datanascimento.style.border = "1px solid black";
				document.form.email_acesso.style.border = "1px solid black";
				document.form.senha.style.border = "1px solid black";
				document.form.endereco.style.border = "1px solid black";
				document.form.numero.style.border = "1px solid black";
				document.form.bairro.style.border = "1px solid black";
				document.form.cidade.style.border = "1px solid black";
				document.form.estado.style.border = "1px solid black";
				document.form.telefone_1.style.border = "1px solid black";
				document.form.email_secundario.style.border = "1px solid black";
			    document.form.senha2.style.border = "1px solid black";
				return false;
		}
<!-- ####################### FIM VALIDANDO CEP ####################################### -->

<!-- ####################### VALIDAÇÃO DO CAMPO TELEFONE ####################################### -->
		if((document.form.telefone_1.value == "")&&
 	       (document.form.yesend.value.checked = true)){
				alert("O campo contendo o Telefone é um campo obrigatório e deve ser preenchido corretamente.");
				document.form.telefone_1.focus();
				document.form.telefone_1.style.border = "1px solid red";
				document.form.nome_razao.style.border = "1px solid black";
				document.form.cpf_cnpj.style.border = "1px solid black";
				document.form.ie_rg.style.border = "1px solid black";
				document.form.datanascimento.style.border = "1px solid black";
				document.form.email_acesso.style.border = "1px solid black";
				document.form.senha.style.border = "1px solid black";
				document.form.endereco.style.border = "1px solid black";
				document.form.numero.style.border = "1px solid black";
				document.form.bairro.style.border = "1px solid black";
				document.form.cidade.style.border = "1px solid black";
				document.form.estado.style.border = "1px solid black";
				document.form.cep.style.border = "1px solid black";
				document.form.email_secundario.style.border = "1px solid black";
			    document.form.senha2.style.border = "1px solid black";
				return false;
		}
		if((document.form.telefone_1.value.length < 13)&&
 	       (document.form.yesend.value.checked = true)){
				alert("Telefone inválido. Preencha um Telefone válido");
				document.form.telefone_1.focus();
				document.form.telefone_1.style.border = "1px solid red";
				document.form.nome_razao.style.border = "1px solid black";
				document.form.cpf_cnpj.style.border = "1px solid black";
				document.form.ie_rg.style.border = "1px solid black";
				document.form.datanascimento.style.border = "1px solid black";
				document.form.email_acesso.style.border = "1px solid black";
				document.form.senha.style.border = "1px solid black";
				document.form.endereco.style.border = "1px solid black";
				document.form.numero.style.border = "1px solid black";
				document.form.bairro.style.border = "1px solid black";
				document.form.cidade.style.border = "1px solid black";
				document.form.estado.style.border = "1px solid black";
				document.form.cep.style.border = "1px solid black";
				document.form.email_secundario.style.border = "1px solid black";
			    document.form.senha2.style.border = "1px solid black";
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


function visend(){
	if (document.form.visual.value.checked = true){
		alert("checked");
	}
	else{
		alert("uncheked");
	}
}