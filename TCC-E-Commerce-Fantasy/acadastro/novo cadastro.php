<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>

<link href="formcss.css" rel="stylesheet" type="text/css" />
<SCRIPT src="Copy of cadastro_JS.js" type=text/javascript></SCRIPT>
</head>

<body>
<div>
<!--#### INICIO DO CADASTRO DE DADOS DO CLIENTE ##############################-->
<fieldset>
	<legend class="news"><h1>Cadastro de novo cliente</h1></legend>		
	Preencha o formul&aacute;rio abaixo com seus dados corretamente.<br />
      Aten&ccedil;&atilde;o: os campos em <font color="#FF0000">VERMELHO</font> e marcado com asterisco "<strong class="titulo_menor"> * </strong>" s&atilde;o de preenchimento obrigat&oacute;rio e essenciais para processarmos o envio do seu futuro pedido.<br />
      	<br />

<form name="form" action="index.php" method="post" enctype="multipart/form-data" onsubmit="return validaform()">
<fieldset>
	<legend class="news">Dados do Cadastro</legend>
	<br />
	<!--NOME - CAMPO OBRIGATÓRIO-->
	<label class="rot">Nome: *</label>
  	<input name="nome_razao" type="text" id="nome_razao" class="input" size="50" maxlength="40"  />
	<br /><br />
	<!--CPF - CAMPO OBRIGATÓRIO-->
	<label class="rot" >CPF: *</label>
  	<input name="cpf_cnpj" type="text" class="input" id="cpf_cnpj" size="14" maxlength="14" onKeyUp="mascara(this.value, this.id, '###.###.###-##', event)"  />
	<br /><br />
	<!--RG - CAMPO OBRIGATÓRIO-->
	<label class="rot">RG: *</label>
  	<input name="ie_rg" type="text" class="input" id="ie_rg" size="10" maxlength="10" onKeyUp="mascara(this.value, this.id, '##.###.###', event)"  />
	<br /><br />
	<!--DATA DE NASC. - NÃO É UM CAMPO OBRIGATÓRIO-->
  <label class="rot1">Data Nasc.: </label>
  <input name="datanascimento" type="text" class="input" id="datanascimento" size="10" maxlength="10" onKeyUp="mascara(this.value, this.id, '##/##/####', event)"  />
  <br /><br />
    <!--EMAIL - CAMPO OBRIGATÓRIO-->
  <label class="rot" >Email: *</label>
  <input name="email_acesso" type="text" class="input" id="email_acesso" size="60" maxlength="50" />
  <br /><br />
	<!--CONFIRMAÇÃO DO EMAIL - CAMPO OBRIGATÓRIO-->
  <label class="rot" >Confirmar Email: *</label>
  <input name="email_acesso2" type="text" class="input" id="email_acesso2" size="60" maxlength="50" />
  <br /><br />
	<!--EMAIL SECUNDÁRIO - CAMPO NÃO OBRIGATÓRIO-->
  <label class="rot1" >Email Secund&aacute;rio: </label>
  <input name="email_secundario" type="text" class="input" id="email_secundario" size="60" maxlength="50" />
  <br /><br />
	<!--CHECK PARA  RECEBER PROMOÇOES POR EMAIL - CAMPO NÃO OBRIGATÓRIO-->
  <label >&nbsp;</label>
  <input <?=$check_marcado?> name="flagEnviarPromocao" type="checkbox" class="input" id="email" value="S" />
    <strong class="titulo_menor" style="position:relative; left:225px;"> Sim, desejo receber promo&ccedil;&otilde;es e novidades.</strong>
  <br />
</fieldset>
<!--#### FIM DO CADASTRO DE DADOS DO CLIENTE ##############################-->
	<br />
<!--#### INICIO DA DEFINICAO DA SENHA  ####################################-->
<fieldset>
	<legend class="news">INFORMAR SENHA DE ACESSO</legend>
	<br />Cadastre abaixo uma senha para acompanhar seus pedidos, confirmar o pagamento e fazer novas compras. Ela ser&aacute; de uso pessoal e caso voc&ecirc; a esque&ccedil;a poder&aacute; recuper&aacute;-la posteriormente.<br /><br />
	<!--SENHA - CAMPO OBRIGATÓRIO-->
	<label class="rot">Senha: *</label>
	<input name="senha" type="password" class="input" id="senha" size="35" maxlength="25" onKeyUp="TestaSenha(this.value);">
	<br /><br />
	<!--CONFIRMAÇÃO DA SENHA - CAMPO OBRIGATÓRIO-->
	<label class="rot">Confirmar Senha: *</label>
	<input name="senha2" type="password" class="input" id="senha2"  size="35" maxlength="25" />
	<br /><br />
	<!--CONFIRMAÇÃO DA DICA DE SENHA - CAMPO NÃO OBRIGATÓRIO-->
	<label class="rot1">Dica de Senha: </label>
	<input name="dica_senha" type="text" class="input" id="dica_senha" size="65" maxlength="55" />
	<br />
</fieldset>
<!--#### FIM DA DEFINICAO DA SENHA  ######################################-->
<br />
<input type="radio" value="Sim" name="yesend" onClick="document.getElementById('parcialRenda').style.display = 'block';"> Quero Cadastrar Endereço de Entrega Agora &ensp;


<input type="radio" name="noend" value="Não" onClick="document.getElementById('parcialRenda').style.display = 'none';" >Irei Cadastrar Endereço de Entrega ao realizar uma Compra.
<br />
<div id="parcialRenda">
<!--#### INICIO DA DEFINICAO DO ENDEREÇO DO CLIENTE ######################-->
<fieldset>
<legend class="news">Dados do Endere&ccedil;o de Entrega</legend>
	<br />Agora preencha o fomul&aacute;rio abaixo com seu endere&ccedil;o de entrega. Aten&ccedil;&atilde;o: os campos em <strong class="titulo_menor">NEGRITO</strong> e marcado com asterisco "<strong class="titulo_menor"> * </strong>" s&atilde;o de preenchimento obrigat&oacute;rio e essenciais para processarmos o envio do seu futuro pedido. Ap&oacute;s preencher todo o formul&aacute;rio, clique em &quot;<strong>Continuar</strong>&quot; e siga para o fechamento do seu pedido onde voc&ecirc; escolher&aacute; a forma de pagamento.<strong><font color="#003366"><br /><br />
	<!--ENDEREÇO - CAMPO OBRIGATÓRIO-->
	<label class="rot">Endere&ccedil;o: *</label>
	<input name="endereco" type="text" class="input" id="endereco" size="60" maxlength="50"/>
	<br /><br />
	<!--Numero - CAMPO NÃO OBRIGATÓRIO-->
	<label class="rot">N&uacute;mero: *</label>
	<input name="numero" type="text" class="input" id="numero" size="7" maxlength="7" onKeyUp="mascara(this.value, this.id, '#######', event)"/>
	<br /><br />
	<!--Complemento: - CAMPO OBRIGATÓRIO-->
	<label class="rot1">Complemento:</label>
	<input name="complemento" type="text" class="input" id="complemento" size="30" maxlength="20" />
	<br /><br />
	<!--Bairro - CAMPO OBRIGATÓRIO-->
	<label class="rot">Bairro: *</label>
	<input name="bairro" type="text" class="input" id="bairro" size="30" maxlength="20" />
	<br /><br />
	<!--Cidade - CAMPO OBRIGATÓRIO-->
	<label class="rot">Cidade: *</label>
	<input name="cidade" type="text" class="input" size="20" maxlength="30" />
	<br /><br />
	<!--ESTADO - CAMPO OBRIGATÓRIO-->
	<label class="rot">Estado: *</label>
	<select name="estado" class="input" id="estado" value="estado" >
            <option value="MG" selected="selected">MG</option>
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
	</select>
	<br /><br />
	<!--CEP - CAMPO OBRIGATÓRIO-->
	<label class="rot">CEP: *</label>;
	<input name="cep" type="text" class="input" id="cep" size="9" maxlength="9" onKeyUp="mascara(this.value, this.id, '#####-###', event)"/>
	<br /><br />
	<!--TELEFONE1 - CAMPO OBRIGATÓRIO-->
	<label class="rot">Telefone 1: *</label>
	<input name="telefone_1" type="text" class="input" id="telefone_1" size="13" maxlength="13" onKeyUp="mascara(this.value, this.id, '(##)####-####', event)"/>
	<br /><br />
	<!--TELEFONE2 - CAMPO OBRIGATÓRIO-->
	<label class="rot1">Telefone 2: </label>
	<input name="telefone_2" type="text" class="input" id="telefone_2" size="13" maxlength="13" onKeyUp="mascara(this.value, this.id, '(##)####-####', event)"/>
	<br /><br />
</fieldset>
<!--#### FIM DA DEFINICAO DO ENDEREÇO DO CLIENTE ########################-->
</div>
<div align="center">
	<br />
	<input name="Submit" type="submit" class="botao" value="<<< Cadastrar >>>" />
   	<br /><br />
</div>
</form>
</fieldset>
</div>
</body>
</html>
