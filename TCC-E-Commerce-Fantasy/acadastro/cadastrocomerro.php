<? 	

include ("../includes/conexao.php"); 
$selecionado = $_GET['categ_cod'];
?>
<head>
<style type="text/css">
body {font-size:76%;} 

/*Credits: CSSpplay */
/*URL: http://www.cssplay.co.uk/menus/pro_seven */
#pro7 ul {margin:0 auto; padding:0; list-style:none; display:table; white-space:nowrap; list-style:none; height:2em; position:relative; font-size:0.9em;}
#pro7 li {display:table-cell; margin:0; padding:0;}
#pro7 li a {display:block; float:left; height:2em; line-height:2em; color:#333; text-decoration:none; font-family:arial, verdana, sans-serif; font-weight:bold; text-align:center; padding:0 0 0 12px; cursor:pointer; background:url(pro_seven_0a.gif) no-repeat;}
#pro7 li a b {float:left; display:block; padding:0 12px 0 0; background:url(pro_seven_0b.gif) no-repeat right top;}
#pro7 li.current a {color:#000; background:url(pro_seven_2a.gif) no-repeat;}
#pro7 li.current a b {background:url(pro_seven_2b.gif) no-repeat right top;}
#pro7 li a:hover {color:#000; background: url(pro_seven_1a.gif) no-repeat;}
#pro7 li a:hover b {background:url(pro_seven_1b.gif) no-repeat right top;}
#pro7 li.current a:hover {color:#000; background: url(pro_seven_2a.gif) no-repeat; cursor:default;}
#pro7 li.current a:hover b {background:url(pro_seven_2b.gif) no-repeat right top;}

</style>

<!--[if IE]>
<style type="text/css">
#pro7 ul {display:inline-block;}
#pro7 ul {display:inline;}
#pro7 ul li {float:left;}
#pro7 {text-align:center;}
</style>
<![endif]-->

<script language="javascript">
	function validaform(){
<!-- ####################### VALIDAÇÃO DO CAMPO NOME ####################################### -->
		if(document.form.nome_razao.value == "" ){
			alert("Campo nome está em branco. Favor preencher!");
			document.form.nome_razao.focus();
			document.form.nome_razao.style.border = "1px solid red";
			document.form.nome_razao.style.background = "#FFE1E1";
			document.form.cpf_cnpj.style.border = "0px solid black";
			document.form.ie_rg.style.border = "0px solid black";
			document.form.datanascimento.style.border = "0px solid black";
			document.form.email_acesso.style.border = "0px solid black";
			document.form.senha.style.border = "0px solid black";
			document.form.endereco.style.border = "0px solid black";
			document.form.numero.style.border = "0px solid black";
			document.form.bairro.style.border = "0px solid black";
			document.form.cidade.style.border = "0px solid black";
			document.form.estado.style.border = "0px solid black";
			document.form.cep.style.border = "0px solid black";
			document.form.telefone_1.style.border = "0px solid black";
			document.form.email_acesso2.style.border = "0px solid black";
			document.form.email_secundario.style.border = "0px solid black";
			document.form.senha2.style.border = "0px solid black";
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
				document.form.senha.style.border = "0px solid black";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";
				document.form.email_acesso2.style.border = "0px solid black";
				document.form.email_secundario.style.border = "0px solid black";
			    document.form.senha2.style.border = "0px solid black";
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
				document.form.senha.style.border = "0px solid black";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";							
				document.form.email_acesso2.style.border = "0px solid black";
				document.form.email_secundario.style.border = "0px solid black";
			    document.form.senha2.style.border = "0px solid black";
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
				document.form.senha.style.border = "0px solid black";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";
				document.form.email_acesso2.style.border = "0px solid black";
				document.form.email_secundario.style.border = "0px solid black";
			    document.form.senha2.style.border = "0px solid black";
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
				document.form.senha.style.border = "0px solid black";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";				
				document.form.email_acesso2.style.border = "0px solid black";
				document.form.email_secundario.style.border = "0px solid black";
			    document.form.senha2.style.border = "0px solid black";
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
				document.form.senha.style.border = "0px solid black";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";
				document.form.email_acesso2.style.border = "0px solid black";
				document.form.email_secundario.style.border = "0px solid black";
			    document.form.senha2.style.border = "0px solid black";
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
				document.form.senha.style.border = "0px solid black";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";
				document.form.email_acesso2.style.border = "0px solid black";
				document.form.email_secundario.style.border = "0px solid black";
			    document.form.senha2.style.border = "0px solid black";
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
				document.form.nome_razao.style.border = "0px solid black";
				document.form.cpf_cnpj.style.border = "0px solid black";
				document.form.ie_rg.style.border = "0px solid black";
				document.form.email_acesso.style.border = "0px solid black";
				document.form.senha.style.border = "0px solid black";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";
				document.form.email_acesso2.style.border = "0px solid black";
				document.form.email_secundario.style.border = "0px solid black";
			    document.form.senha2.style.border = "0px solid black";
				return false;
		}
		if (ano%4!=0 && mes==02 && dia>28){
				alert("Data incorreta!! O mês especificado contém no máximo 28 dias.");
				document.form.datanascimento.focus();
				document.form.datanascimento.style.border = "1px solid red";
				document.form.nome_razao.style.border = "0px solid black";
				document.form.cpf_cnpj.style.border = "0px solid black";
				document.form.ie_rg.style.border = "0px solid black";
				document.form.email_acesso.style.border = "0px solid black";
				document.form.senha.style.border = "0px solid black";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";
				document.form.email_acesso2.style.border = "0px solid black";
				document.form.email_secundario.style.border = "0px solid black";
			    document.form.senha2.style.border = "0px solid black";
				return false;
			}
	if (ano%4!=0 && mes==02 && dia>29){
				alert("Data incorreta!! O mês especificado contém no máximo 29 dias.");
				document.form.datanascimento.focus();
				document.form.datanascimento.style.border = "1px solid red";
				document.form.nome_razao.style.border = "0px solid black";
				document.form.cpf_cnpj.style.border = "0px solid black";
				document.form.ie_rg.style.border = "0px solid black";
				document.form.email_acesso.style.border = "0px solid black";
				document.form.senha.style.border = "0px solid black";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";
				document.form.email_acesso2.style.border = "0px solid black";
				document.form.email_secundario.style.border = "0px solid black";
			    document.form.senha2.style.border = "0px solid black";
				return false;
			}
			if (ano < 1940 || ano > 1996){
				alert("O ano especificado não é valido.");
				document.form.datanascimento.focus();
				document.form.datanascimento.style.border = "1px solid red";
				document.form.nome_razao.style.border = "0px solid black";
				document.form.cpf_cnpj.style.border = "0px solid black";
				document.form.ie_rg.style.border = "0px solid black";
				document.form.email_acesso.style.border = "0px solid black";
				document.form.senha.style.border = "0px solid black";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";
				document.form.email_acesso2.style.border = "0px solid black";
				document.form.email_secundario.style.border = "0px solid black";
			    document.form.senha2.style.border = "0px solid black";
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
				document.form.nome_razao.style.border = "0px solid black";
				document.form.cpf_cnpj.style.border = "0px solid black";
				document.form.ie_rg.style.border = "0px solid black";
				document.form.datanascimento.style.border = "0px solid black";
				document.form.senha.style.border = "0px solid black";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";
				document.form.email_acesso2.style.border = "0px solid black";
				document.form.email_secundario.style.border = "0px solid black";
			    document.form.senha2.style.border = "0px solid black";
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
				document.form.senha.style.border = "0px solid black";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";
				document.form.email_acesso2.style.border = "0px solid black";
				document.form.email_secundario.style.border = "0px solid black";
			    document.form.senha2.style.border = "0px solid black";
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
				document.form.senha.style.border = "0px solid black";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";
				document.form.email_acesso.style.border = "0px solid black";
				document.form.email_secundario.style.border = "0px solid black";
			    document.form.senha2.style.border = "0px solid black";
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
				document.form.senha.style.border = "0px solid black";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";
				document.form.email_acesso.style.border = "0px solid black";
				document.form.email_secundario.style.border = "0px solid black";
			    document.form.senha2.style.border = "0px solid black";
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
				document.form.senha.style.border = "0px solid black";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";
				document.form.senha2.style.border = "0px solid black";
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
				document.form.senha.style.border = "0px solid black";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";
				document.form.email_acesso.style.border = "0px solid black";
				document.form.email_acesso2.style.border = "0px solid black";
			    document.form.senha2.style.border = "0px solid black";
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
				document.form.senha.style.border = "0px solid black";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";
				document.form.email_acesso.style.border = "0px solid black";
				document.form.email_acesso2.style.border = "0px solid black";
			    document.form.senha2.style.border = "0px solid black";
				return false;}
				
		}
<!-- #################### FIM VALIDAÇÃO DO CAMPO EMAIL ####################################### -->
		
<!-- ####################### VALIDAÇÃO DO CAMPO SENHA ####################################### -->
		if(document.form.senha.value == ""){
				alert("O campo contendo a definição de sua Senha é um campo obrigatório e deve ser preenchido.");
				document.form.senha.focus();
				document.form.senha.style.border = "1px solid red";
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
				document.form.telefone_1.style.border = "0px solid black";
				document.form.email_acesso2.style.border = "0px solid black";
				document.form.email_secundario.style.border = "0px solid black";
			    document.form.senha2.style.border = "0px solid black";
				return false;
		}
		if(document.form.senha.value.length < 6){
				alert("A senha deverá conter no mínimo 6 digitos.");
				document.form.senha.focus();
				document.form.senha.style.border = "1px solid red";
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
				document.form.telefone_1.style.border = "0px solid black";
				document.form.email_secundario.style.border = "0px solid black";
			    document.form.senha2.style.border = "0px solid black";
				return false;
		}
		if(document.form.senha2.value == ""){
				alert("O campo contendo a confrimação de sua senha é um campo obrigatório e deve ser preenchido.");
				document.form.senha2.focus();
				document.form.senha2.style.border = "1px solid red";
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
				document.form.telefone_1.style.border = "0px solid black";
				document.form.email_secundario.style.border = "0px solid black";
			    document.form.senha.style.border = "0px solid black";
				return false;
		}
		if(document.form.senha2.value.length < 6){
				alert("A senha deverá conter no mínimo 6 digitos.");
				document.form.senha2.focus();
				document.form.senha2.style.border = "1px solid red";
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
				document.form.telefone_1.style.border = "0px solid black";
				document.form.email_secundario.style.border = "0px solid black";
			    document.form.senha.style.border = "0px solid black";
				return false;
		}
		if (document.form.senha.value != document.form.senha2.value){
				alert("A confirmação da senha está incorreta.");
				document.form.senha.value = "";
				document.form.senha2.value = "";
				document.form.senha.focus();
				document.form.senha.style.border = "1px solid red";
				document.form.senha2.style.border = "1px solid red";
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
				document.form.telefone_1.style.border = "0px solid black";
				document.form.email_secundario.style.border = "0px solid black";
			    return false;
		}
<!-- ####################### FIM VALIDAÇÃO DO CAMPO SENHA ####################################### -->
		
<!-- ####################### VALIDAÇÃO DO CAMPO ENDEREÇO ####################################### -->
		if((document.form.endereco.value == "")&&
 	       (document.form.yesend.value.checked = true)) {
				alert("O campo contendo o seu Endereço é um campo obrigatório e deve ser preenchido. dashkdhsakdhask");
				document.form.endereco.focus();
				document.form.endereco.style.border = "1px solid red";
				document.form.nome_razao.style.border = "0px solid black";
				document.form.cpf_cnpj.style.border = "0px solid black";
				document.form.ie_rg.style.border = "0px solid black";
				document.form.datanascimento.style.border = "0px solid black";
				document.form.email_acesso.style.border = "0px solid black";
				document.form.senha.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";
				document.form.email_secundario.style.border = "0px solid black";
			    document.form.senha2.style.border = "0px solid black";
				return false;
		}
<!-- ####################### FIM VALIDAÇÃO ENDERECO ####################################### -->	
	
<!-- ####################### VALIDAÇÃO DO CAMPO NUMERO ####################################### -->
		if((document.form.numero.value == "")&&
 	       (document.form.yesend.value.checked = true)){
				alert("O campo contendo o Numero é um campo obrigatório e deve ser preenchido.");
				document.form.numero.focus();
				document.form.numero.style.border = "1px solid red";
				document.form.nome_razao.style.border = "0px solid black";
				document.form.cpf_cnpj.style.border = "0px solid black";
				document.form.ie_rg.style.border = "0px solid black";
				document.form.datanascimento.style.border = "0px solid black";
				document.form.email_acesso.style.border = "0px solid black";
				document.form.senha.style.border = "0px solid black";
				document.form.endereco.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";
				document.form.email_secundario.style.border = "0px solid black";
			    document.form.senha2.style.border = "0px solid black";
				return false;
		}
<!-- ####################### FIM VALIDAÇÃO NUMERO ####################################### -->

<!-- ####################### VALIDAÇÃO DO CAMPO BAIRRO ####################################### -->
		if((document.form.bairro.value == "")&&
 	       (document.form.yesend.value.checked = true)){
				alert("O campo contendo o Bairro é um campo obrigatório e deve ser preenchido.");
				document.form.bairro.focus();
				document.form.bairro.style.border = "1px solid red";
				document.form.nome_razao.style.border = "0px solid black";
				document.form.cpf_cnpj.style.border = "0px solid black";
				document.form.ie_rg.style.border = "0px solid black";
				document.form.datanascimento.style.border = "0px solid black";
				document.form.email_acesso.style.border = "0px solid black";
				document.form.senha.style.border = "0px solid black";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";
				document.form.email_secundario.style.border = "0px solid black";
			    document.form.senha2.style.border = "0px solid black";
				return false;
		}
<!-- ####################### FIM VALIDAÇÃO DO CAMPO BAIRRO ###################################### -->	
	
<!-- ####################### VALIDAÇÃO DO CAMPO CIDADE ########################################## -->
		if((document.form.cidade.value == "")&&
 	       (document.form.yesend.value.checked = true)){
				alert("O campo contendo a Cidade é um campo obrigatório e deve ser preenchido.");
				document.form.cidade.focus();
				document.form.cidade.style.border = "1px solid red";
				document.form.nome_razao.style.border = "0px solid black";
				document.form.cpf_cnpj.style.border = "0px solid black";
				document.form.ie_rg.style.border = "0px solid black";
				document.form.datanascimento.style.border = "0px solid black";
				document.form.email_acesso.style.border = "0px solid black";
				document.form.senha.style.border = "0px solid black";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";
				document.form.email_secundario.style.border = "0px solid black";
			    document.form.senha2.style.border = "0px solid black";
				return false;
		}
<!-- ####################### FIM VALIDAÇÃO CAMPO CIDADE ####################################### -->
		
<!-- ####################### VALIDAÇÃO DO CAMPO ESTADO ######################################### -->
		if((document.form.estado.value == "")&&
 	       (document.form.yesend.value.checked = true)){
				alert("O campo contendo o Estado é um campo obrigatório e deve ser preenchido.");
				document.form.estado.focus();
				document.form.estado.style.border = "1px solid red";
				document.form.nome_razao.style.border = "0px solid black";
				document.form.cpf_cnpj.style.border = "0px solid black";
				document.form.ie_rg.style.border = "0px solid black";
				document.form.datanascimento.style.border = "0px solid black";
				document.form.email_acesso.style.border = "0px solid black";
				document.form.senha.style.border = "0px solid black";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";
				document.form.email_secundario.style.border = "0px solid black";
			    document.form.senha2.style.border = "0px solid black";
				return false;
		}
<!-- ####################### FIM VALIDAÇAO ESTADO ############################################## -->
		
<!-- ####################### VALIDAÇÃO DO CAMPO CEP ############################################ -->
		if((document.form.cep.value == "")&&
 	       (document.form.yesend.value.checked = true)){
				alert("O campo contendo o Cep é um campo obrigatório e deve ser preenchido corretamente.");
				document.form.cep.focus();
				document.form.cep.style.border = "1px solid red";
				document.form.nome_razao.style.border = "0px solid black";
				document.form.cpf_cnpj.style.border = "0px solid black";
				document.form.ie_rg.style.border = "0px solid black";
				document.form.datanascimento.style.border = "0px solid black";
				document.form.email_acesso.style.border = "0px solid black";
				document.form.senha.style.border = "0px solid black";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";
				document.form.email_secundario.style.border = "0px solid black";
			    document.form.senha2.style.border = "0px solid black";
				return false;
		}
		if((document.form.cep.value.length < 9)&&
 	       (document.form.yesend.value.checked = true)){
				alert("Cep inválido. Preencha um CEP válido");
				document.form.cep.focus();
				document.form.cep.style.border = "1px solid red";
				document.form.nome_razao.style.border = "0px solid black";
				document.form.cpf_cnpj.style.border = "0px solid black";
				document.form.ie_rg.style.border = "0px solid black";
				document.form.datanascimento.style.border = "0px solid black";
				document.form.email_acesso.style.border = "0px solid black";
				document.form.senha.style.border = "0px solid black";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.telefone_1.style.border = "0px solid black";
				document.form.email_secundario.style.border = "0px solid black";
			    document.form.senha2.style.border = "0px solid black";
				return false;
		}
<!-- ####################### FIM VALIDANDO CEP ####################################### -->

<!-- ####################### VALIDAÇÃO DO CAMPO TELEFONE ####################################### -->
		if((document.form.telefone_1.value == "")&&
 	       (document.form.yesend.value.checked = true)){
				alert("O campo contendo o Telefone é um campo obrigatório e deve ser preenchido corretamente.");
				document.form.telefone_1.focus();
				document.form.telefone_1.style.border = "1px solid red";
				document.form.nome_razao.style.border = "0px solid black";
				document.form.cpf_cnpj.style.border = "0px solid black";
				document.form.ie_rg.style.border = "0px solid black";
				document.form.datanascimento.style.border = "0px solid black";
				document.form.email_acesso.style.border = "0px solid black";
				document.form.senha.style.border = "0px solid black";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				document.form.email_secundario.style.border = "0px solid black";
			    document.form.senha2.style.border = "0px solid black";
				return false;
		}
		if((document.form.telefone_1.value.length < 13)&&
 	       (document.form.yesend.value.checked = true)){
				alert("Telefone inválido. Preencha um Telefone válido");
				document.form.telefone_1.focus();
				document.form.telefone_1.style.border = "1px solid red";
				document.form.nome_razao.style.border = "0px solid black";
				document.form.cpf_cnpj.style.border = "0px solid black";
				document.form.ie_rg.style.border = "0px solid black";
				document.form.datanascimento.style.border = "0px solid black";
				document.form.email_acesso.style.border = "0px solid black";
				document.form.senha.style.border = "0px solid black";
				document.form.endereco.style.border = "0px solid black";
				document.form.numero.style.border = "0px solid black";
				document.form.bairro.style.border = "0px solid black";
				document.form.cidade.style.border = "0px solid black";
				document.form.estado.style.border = "0px solid black";
				document.form.cep.style.border = "0px solid black";
				document.form.email_secundario.style.border = "0px solid black";
			    document.form.senha2.style.border = "0px solid black";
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
	function visend(){
		if (document.form.visual.value.checked = true){
			alert("checked");
		}
		else{
			alert("uncheked");
		}
	}
</script>

<!--<link href="css/css.css" rel="stylesheet" type="text/css" />-->
<SCRIPT src="cadastro_JS.js" type=text/javascript></SCRIPT>
</head>

<body>
<div id="centralizar_site">

<table width="100%" border="0"  cellpadding="0" cellspacing="5">
  <tr>
    <td colspan="3" scope="row"><? include ("includes/topo.php"); ?></td>
	
<!-----------  COMEÇO DO MENU ------------------------------->
<div id="pro7">
<ul>
<li><a href="index.php"><b>Home</b></a></li>
<li class="current"><a href="#nogo"><b>Meu Cadastro</b></a></li>
<li><a href="#nogo"><b>Meus Pedidos</b></a></li>
<li><a href="#nogo"><b>Where to find us</b></a></li>
<li><a href="#nogo"><b>Central de Atendimento</b></a></li>
<li><a href="#nogo"><b>Meu Carrinho</b></a></li>
</ul>
</div>
<!-----------  FIM DO MENU ------------------------------->
  </tr>
  <!--
  <tr>
    <td width="180" valign="top" scope="row"><?// include ("includes/categorias.php"); ?></td>
    <td>
  -->
  <!--- *** Resultado *** --->  
<!--<form name="form" action="enviar_cadastro.php" method="post" enctype="multipart/form-data" 
  onsubmit="return validaform()"> -->
<form name="form" action="enviar_cadastro.php" method="post" enctype="multipart/form-data" onSubmit="return valida_enviar(this)">
	  
      <table width="100%" border="0" cellpadding="0" cellspacing="0" class="texto">
  <tr>
  	<td>
    &nbsp;&nbsp;
	</td>
		<br><h1>Cadastro de novo cliente</h1>
    <td height="357" >
	Preencha o formul&aacute;rio abaixo com seus dados corretamente.<br />
        <br />
      Aten&ccedil;&atilde;o: os campos em <strong class="titulo_menor">NEGRITO</strong> e marcado com asterisco "<strong class="titulo_menor"> * </strong>" s&atilde;o de preenchimento obrigat&oacute;rio e essenciais para processarmos o envio do seu futuro pedido.<br />
      <br /></td>
      <table width="100%" border="0" align="center" cellpadding="2" cellspacing="0">
        <tr>
          <td class="tabelaproduto"><strong>Dados do Cadastro</strong></td>
        </tr>
        <tr>
          <td height="3"></td>
        </tr>
      </table>
      <table width="100%" border="0" cellspacing="2" cellpadding="0">
        <tr>
          <td width="69" height="19">
		  	<strong>
				<div id="nome" name="nome">Nome: *</div>
            </strong>
		  </td>
          <td colspan="2">
		  	<strong><font color="#003366">
            	<input name="nome_razao" type="text" class="input" id="nome_razao" size="40" onFocus="informa('nome_razao')" />
          	</font></strong>
		  </td>
		  <TD width="39%">
            <DIV id=respostanome_razao style="COLOR: red"></DIV>
		  </TD>
        </tr>
        <tr>
          <td>
		  	<strong>
            	<div id="pessoa" name="pessoa">CPF: *</div>
          	</strong>
		  </td>
          <td colspan="2">
		  	<input name="cpf_cnpj" type="text" class="input" id="cpf_cnpj" size="14" maxlength="14" onKeyUp="mascara(this.value, this.id, '###.###.###-##', event)" onFocus="informa('cpf_cnpj')" /> 
		  </td>
		  <td width="39%">
			<DIV id=respostacpf_cnpj style="COLOR: red"></DIV>
		  </td>
        </tr>
        <tr>
          <td>
		  	<strong>
            	<div id="registro" name="registro">RG: *</div>
          	</strong>
		  </td>
          <td colspan="2">
		  	<input name="ie_rg" type="text" class="input" id="ie_rg" size="10" maxlength="10" onKeyUp="mascara(this.value, this.id, '##.###.###', event)" onFocus="informa('ie_rg')" /> 
		  </td>
		  <TD width="39%">
			<DIV id=respostaie_rg style="COLOR: red"></DIV>
		  </TD>
		</tr>
        <tr>
          <td height="18">
		  	<b>Data Nascimento: *<font color="#FF0000"> </font></b>
		  </td>
          <td colspan="2">
		  	<input name="datanascimento" type="text" class="input" id="datanascimento" size="10" maxlength="10" onKeyUp="mascara(this.value, this.id, '##/##/####', event)" onFocus="informa('cpf_cnpj')" /> &nbsp;dd/mm/yyyy
		  </td>
		  <td width="39%">
			<DIV id=respostadatanascimento style="COLOR: red"></DIV>
		  </td>
        </tr>
        <tr>
          <td height="-1">
		  	<b>Email: *<font color="#FF0000"> </font></b>
		  </td>
          <td colspan="2">
		  	<strong><font color="#003366">
            	<input name="email_acesso" type="text" class="input" id="email_acesso" size="50" />
          	</font></strong>
		  </td>
        </tr>
        <tr>
          <td height="2">
		  	<b>Repita o Email: *</b>
		  </td>
          <td colspan="2">
		  	<strong><font color="#003366">
            	<input name="email_acesso2" type="text" class="input" id="email_acesso2" size="50" />
          	</font></strong>
		  </td>
        </tr>
        <tr>
          <td height="-1"><b>Email Secund&aacute;rio: *<font color="#FF0000"> </font></b> </td>
          <td colspan="2"><strong><font color="#003366">
            <input name="email_secundario" type="text" class="input" id="email_secundario" size="50" />
          </font></strong> </td>
          </tr>
        <tr>
          <td height="2" colspan="3">&nbsp;</td>
        </tr>
        <tr>
          <td height="0" colspan="3">
		  	<input <?=$check_marcado?> name="flagEnviarPromocao" type="checkbox" class="input" id="email" value="S" />
            <strong class="titulo_menor">
				Sim, desejo receber promo&ccedil;&otilde;es e novidades.
			</strong>
		  </td>
        </tr>
        <tr>
          <td height="-1" colspan="3">
		  	<br />Cadastre abaixo uma senha para acompanhar seus pedidos, confirmar o pagamento e fazer novas compras. Ela ser&aacute; de uso pessoal e caso voc&ecirc; a esque&ccedil;a poder&aacute; recuper&aacute;-la posteriormente.<br />
		  </td>
        </tr>
        <tr>
          <td height="18">
		  	<strong class="titulo_menor">Senha: *</strong>
		  </td>
          <td width="154">
		  	<input name="senha" type="password" class="input" id="senha" size="25" maxlength="15" onKeyUp="TestaSenha(this.value);"> </td>
          <td width="189">
		  	<div align="left"><div  id='seguranca'></div></div>
		  </td>
        </tr>
        <tr>
          <td height="18">
		  	<strong class="titulo_menor">Repita a Senha: *</strong>
		  </td>
          <td>
		  <input name="senha2" type="password" class="input" id="senha2"  size="25" maxlength="15" />   		  </td>
          <td>&nbsp;</td>
        </tr>
        <tr>
          <td height="18">
		  	Dica de Senha:
		  </td>
          <td colspan="2">
		  	<input name="dica_senha" type="text" class="input" id="dica_senha" size="35" maxlength="55" />
		  </td>
        </tr>
      </table>
      <!--<strong><font color="#003366"><br />-->
	  <!--	<input type="checkbox" name="visual" id="visual" onBlur=" return  visend()"/>-->
<input type="radio" value="Sim" name="yesend" onClick="document.getElementById('parcialRenda').style.display = 'block';"> Quero Cadastrar Endereço de Entrega Agora &ensp;


<input type="radio" name="noend" id="noend" value="Não" onClick="document.getElementById('parcialRenda').style.display = 'none';" >Irei Cadastrar Endereço de Entrega ao realizar uma Compra.
<!--</font></strong>-->      
<!--<br>
<input type="radio" value="Sim" checked name="strRendaComprometida" onclick="document.getElementById('parcialRenda').disabled = false;"> 

<input type="radio" name="strRendaComprometida" value="Não" onclick="document.getElementById('parcialRenda').disabled = true;" checked="checked">
-->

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
        </font></strong>Agora preencha o fomul&aacute;rio abaixo com seu endere&ccedil;o de entrega. Aten&ccedil;&atilde;o: os campos em <strong class="titulo_menor">NEGRITO</strong> e marcado com asterisco "<strong class="titulo_menor"> * </strong>" s&atilde;o de preenchimento obrigat&oacute;rio e essenciais para processarmos o envio do seu futuro pedido. Ap&oacute;s preencher todo o formul&aacute;rio, clique em &quot;<strong>Continuar</strong>&quot; e siga para o fechamento do seu pedido onde voc&ecirc; escolher&aacute; a forma de pagamento.<strong><font color="#003366"><br />
        <br /><br /></font></strong>
      <table width="100%" border="0" cellpadding="0" cellspacing="4" class="texto">
        <tr>
          <td width="20%">
		  	<strong>Endere&ccedil;o: *</strong>
		  </td>
          <td width="80%">
		  	<strong><font color="#003366">
            	<input name="endereco" type="text" class="input" id="endereco" size="50" />
          	</font></strong> 
		  </td>
        </tr>
        <tr>
          <td width="20%">
		  	<strong>N&uacute;mero: *</strong> 
		  </td>
          <td width="80%">
		  	<strong><font color="#003366">
            	<input name="numero" type="text" class="input" id="numero" size="5" onKeyUp="mascara(this.value, this.id, '#######', event)"/>
          	</font></strong> 
		  </td>
        </tr>
        <tr>
          <td> Complemento: </td>
          <td>
		  	<input name="complemento" type="text" class="input" id="complemento" size="15" />
            &nbsp; &nbsp; Ex: Apartamento 1054 
		  </td>
        </tr>
        <tr>
          <td>
		  	<strong>Bairro: *</strong></td>
          <td>
		  	<strong><font color="#003366">
            	<input name="bairro" type="text" class="input" id="bairro" size="15" />
          	</font></strong>
		  </td>
        </tr>
        <tr>
		  	<? include("index.php") ?>
		</tr>
		<tr>
          <td>
		  	<strong>CEP: *</strong>
		  </td>
          <td>
		  	<input name="cep" type="text" class="input" id="cep" size="9" maxlength="9" onKeyUp="mascara(this.value, this.id, '#####-###', event)"/>
          </td>
        </tr>
        <tr>
          <td>
		  	<strong>Telefone 1: *</strong></td>
          <td>
              <input name="telefone_1" type="text" class="input" id="telefone_1" size="13" maxlength="13" onKeyUp="mascara(this.value, this.id, '(##)####-####', event)"/>
            &nbsp; &nbsp; DDD + Telefone Fixo </td>
        </tr>
        <tr>
          <td>Telefone 2: </td>
          <td>
          	<input name="telefone_2" type="text" class="input" id="telefone_2" size="13" maxlength="13" onKeyUp="mascara(this.value, this.id, '(##)####-####', event)"/>
            &nbsp; &nbsp; DDD + Celular, ou  Outro.
		  </td>
        </tr>
      </table>
</div><!--div rendaparcial -->
      	<div align="left">
        	<input name="Submit" type="submit" class="input" value="Cadastrar" />
        	<br /><br />
      	</div>
	</td>
  </tr>
</table>
	</form>
<!--- *** Fim Resultado *** --->
	
	</td>
   <!-- <td width="180" valign="top"><?// 	include ("includes/direita.php"); ?></td> -->
  </tr>
  <tr>
    <td colspan="3" scope="row"><? 	include ("includes/rodape.php"); ?></td>
  </tr>
</table>

</div>
</body>