<? 	

include ("includes/conexao.php"); 
$selecionado = $_GET['categ_cod'];

//include ("includes/configpag.php");
?>

<head>
<link href="css/formcss.css" rel="stylesheet" type="text/css" />
<SCRIPT src="js/Copy of cadastro_JS.js" type=text/javascript></SCRIPT>
<script language="javascript">
	flag = 2;
</script>

<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1"><script type="text/javascript" src="stmenu.js"></script></head>

<body>

<table width="830" border="0"  cellpadding="0" cellspacing="5" align="center" bgcolor="#FFFFFF" bordercolor="#FFFFFF">
  <tr>
    <td colspan="3" scope="row" >
	<? //include("includes/topo.php"); ?>
	
<div>
<a href="index.php" ><img src="img/logo3.jpg" width="840" height="160" /></a>
</div>

<!--	<style type="text/css">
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
-->
<!--[if IE]>
<style type="text/css">
#pro7 ul {display:inline-block;}
#pro7 ul {display:inline;}
#pro7 ul li {float:left;}
#pro7 {text-align:center;}
</style>
<![endif]-->

<script type="text/javascript">
<!--
stm_bm(["menu1f01",860,"","blank.gif",0,"","",0,1,250,0,100,1,0,0,"","",0,0,1,2,"default","hand",""],this);
stm_bp("p0",[0,4,0,0,4,2,0,0,100,"",-2,"",-2,50,0,0,"#999999","#6699FF","",3,0,0,"#000000"]);
stm_ai("p0i0",[0,"                                    ","","",-1,-1,0,"","_self","","","","",0,0,0,"","",0,0,0,0,1,"#FFFFF7",1,"#FFFFF7",1,"","",3,3,1,1,"#6699FF","#FFFFF7","#FFFFFF","#FFFFFF","9pt Verdana","9pt Verdana",0,0]);
stm_aix("p0i1","p0i0",[0,"Home","","",-1,-1,0,"index.php"]);
stm_ai("p0i2",[6,1,"#0066CC","",-1,-1,0]);
stm_aix("p0i3","p0i0",[0,"Meu Cadastro","","",-1,-1,0,"meucadastro.php"]);
stm_aix("p0i4","p0i2",[]);
stm_aix("p0i5","p0i0",[0,"Meus Pedidos","","",-1,-1,0,"meupedido.php"]);
stm_aix("p0i6","p0i2",[]);
stm_aix("p0i7","p0i0",[0,"Central de Atendimento","","",-1,-1,0,"central_atend.php"]);
stm_aix("p0i8","p0i2",[]);
stm_aix("p0i9","p0i0",[0,"Meu Carrinho","","",-1,-1,0,"carrinho.php"]);
stm_aix("p0i10","p0i0",[]);
stm_ep();
stm_em();
//-->
</script>

<!--
<table width="100%" >
<div id="pro7">
<ul>
<li><a href="index.php"><b>Home</b></a></li>
<li><a href="meucadastro.php"><b>Meu Cadastro</b></a></li>
<li><a href="meupedido.php"><b>Meus Pedidos</b></a></li>
<li><a href="central_atend.php"><b>Central de Atendimento</b></a></li>
<li><a href="carrinho.php"><b>Meu Carrinho</b></a></li>
<li><a href="painel/index.php"><b>Administração</b></a></li>
</ul>
</div>

</table>-->
</td>
  </tr>

  <tr>
   <!-- <td width="180" valign="top" scope="row" align="center"><?// include ("includes/categorias.php"); ?></td>-->
    <td>
<table width="840" align="center"  >
<br />
<div>
<!--#### INICIO DO CADASTRO DE DADOS DO CLIENTE ##############################-->
<fieldset style="border: ridge; background-color: #F5F5F5">
	<legend class="news" style="font:16px;"><b>Cadastro de novo cliente</b></legend>
	<p>
	Preencha o formul&aacute;rio abaixo com seus dados corretamente.
	</p><p>
    Aten&ccedil;&atilde;o: os campos em <b>NEGRITO</b> e marcado com asterisco "<b> * </b>" s&atilde;o de preenchimento obrigat&oacute;rio e essenciais para processarmos o envio do seu futuro pedido.
	</p><br /><br />
<form name="form" action="enviar_cadastro.php" method="post" enctype="multipart/form-data" onSubmit="return validaform()">
<fieldset style="border: ridge">
	<legend class="news">Dados do Cadastro</legend>
	<br />
	<!--NOME - CAMPO OBRIGATÓRIO-->
	<label class="rot"><b>Nome: *</b></label>
  	<input name="nome_razao" type="text" id="nome_razao" class="input_cad" size="50" maxlength="40" onFocus="informa('nome_razao')" />
	<b><div align="justify" style="position:absolute; left: 605px; background-color:#F5F5F5; padding: 1px;"><DIV id=respostanome_razao style="COLOR: blue"></DIV></div></b>
	<br /><br />
	<!--CPF - CAMPO OBRIGATÓRIO-->
	<label class="rot" ><b>CPF: *</b></label>
  	<input name="cpf_cnpj" type="text" class="input_cad" id="cpf_cnpj" size="14" maxlength="14" onKeyUp="mascara(this.value, this.id, '###.###.###-##', event)"  onFocus="informa('cpf_cnpj')"/>
	<b><div align="justify" style="position:absolute; left: 390px; background-color:#F5F5F5; padding: 1px;"><DIV id=respostacpf_cnpj style="COLOR: blue"></DIV></div></b>
	<br /><br />
	<!--RG - CAMPO OBRIGATÓRIO-->
	<label class="rot"><b>RG: *</b></label>
  	<input name="ie_rg" type="text" class="input_cad" id="ie_rg" size="10" maxlength="10" onKeyUp="mascara(this.value, this.id, '##.###.###', event)" onFocus="informa('ie_rg')"/>
	<b><div align="justify" style="position:absolute; left: 390px; background-color:#F5F5F5; padding: 1px;"><DIV id=respostaie_rg style="COLOR: blue"></DIV></div></b>
	<br /><br />
	<!--DATA DE NASC. - NÃO É UM CAMPO OBRIGATÓRIO-->
  <label class="rot"><b>Data Nasc.: *</b></label>
  <input name="datanascimento" type="text" class="input_cad" id="datanascimento" size="10" maxlength="10" onKeyUp="mascara(this.value, this.id, '##/##/####', event)" onFocus="informa('datanascimento')"/>
	<b><div align="justify" style="position:absolute; left: 390px; background-color:#F5F5F5; padding: 1px;"><DIV id=respostadatanascimento style="COLOR: blue"></DIV></div></b>
  <br /><br />
    <!--EMAIL - CAMPO OBRIGATÓRIO-->
  <label class="rot" ><b>Email: *</b></label>
  <input name="email_acesso" type="text" class="input_cad" id="email_acesso" size="60" maxlength="50" onFocus="informa('email')"/>
	<b><div align="justify" style="position:absolute; left: 670px; background-color:#F5F5F5; padding: 1px;"><DIV id=respostaemail style="COLOR: blue"></DIV></div></b>
  <br /><br />
	<!--CONFIRMAÇÃO DO EMAIL - CAMPO OBRIGATÓRIO-->
  <label class="rot" ><b>Confirmar Email: *</b></label>
  <input name="email_acesso2" type="text" class="input_cad" id="email_acesso2" size="60" maxlength="50" onFocus="informa('emailc')"/>
	<b><div align="justify" style="position:absolute; left: 670px; background-color:#F5F5F5; padding: 1px;"><DIV id=respostaemailc style="COLOR: blue"></DIV></div></b>
  <br /><br />
	<!--EMAIL SECUNDÁRIO - CAMPO NÃO OBRIGATÓRIO-->
  <label class="rot1" >Email Secund&aacute;rio: </label>
  <input name="email_secundario" type="text" class="input_cad" id="email_secundario" size="60" maxlength="50" />
  <br /><br />
	<!--CHECK PARA  RECEBER PROMOÇOES POR EMAIL - CAMPO NÃO OBRIGATÓRIO-->
  <label >&nbsp;</label>
  <input <?=$check_marcado?> name="flagEnviarPromocao" type="checkbox" class="input_cad" id="email" value="S" />
    <strong class="titulo_menor" style="position:relative; left:225px;"> Sim, desejo receber promo&ccedil;&otilde;es e novidades.</strong>
  <br /><br />
</fieldset>
<!--#### FIM DO CADASTRO DE DADOS DO CLIENTE ##############################-->
	<br />
<!--#### INICIO DA DEFINICAO DA SENHA  ####################################-->
<fieldset style="border: ridge; ">
	<legend class="news">INFORMAR SENHA DE ACESSO</legend>
	<p>
	Cadastre abaixo uma senha para acompanhar seus pedidos, confirmar o pagamento e fazer novas compras.
	</p><p>
	Ela ser&aacute; de uso pessoal e caso voc&ecirc; a esque&ccedil;a poder&aacute; recuper&aacute;-la posteriormente.
	</p><br /><br />
	<!--SENHA - CAMPO OBRIGATÓRIO-->
	<label class="rot"><b>Senha: *</b></label>
	
	<input name="senha" type="password" class="input_cad" id="senha" size="35" maxlength="25" onKeyUp="TestaSenha(this.value);" onFocus="informa('senha')" />
	<div align="justify" class="input_cad" style="left:520; background-color: #9691CA; border:1px solid #036; font-style:italic font-size:12px;
color:#fff;"><div  id='seguranca'></div></div>
<b><div align="justify" style="position:absolute; left: 630px; background-color:#F5F5F5; padding: 1px;"><DIV id='respostasenha' style="COLOR: blue"></DIV></div></b>
	<br /><br />
	<!--CONFIRMAÇÃO DA SENHA - CAMPO OBRIGATÓRIO-->
	<label class="rot"><b>Confirmar Senha: *</b></label>
	<input name="senha2" type="password" class="input_cad" id="senha2"  size="35" maxlength="25" onFocus="informa('senhac')" />
	<b><div align="justify" style="position:absolute; left: 520px; background-color:#F5F5F5; padding: 1px;"><DIV id='respostasenhac' style="COLOR: blue"></DIV></div></b>
	<br /><br />
	<!--CONFIRMAÇÃO DA DICA DE SENHA - CAMPO NÃO OBRIGATÓRIO-->
	<label class="rot1">Dica de Senha: </label>
	<input name="dica_senha" type="text" class="input_cad" id="dica_senha" size="65" maxlength="55" />
	<br /><br />
</fieldset>
<!--#### FIM DA DEFINICAO DA SENHA  ######################################-->
<br />
Cadastrar Endereço de Entrega ?.
<input type="button" name="a" value="Quero Cadastrar" onClick="return validara(this.value)"/>
<input type="button" name="b" value="Mais Tarde" onClick="return validarb(this.value)" />
<br /><br />
<div id="parcialRenda" style="display:none">
<!--#### INICIO DA DEFINICAO DO ENDEREÇO DO CLIENTE ######################-->
<fieldset style="border:ridge">
<legend class="news">Dados do Endere&ccedil;o de Entrega</legend>
	<p>
	Agora preencha o fomul&aacute;rio abaixo com seu endere&ccedil;o de entrega.
	</p><p>
	Aten&ccedil;&atilde;o: os campos em <b>NEGRITO</b> e marcado com asterisco "<b> * </b>" s&atilde;o de preenchimento obrigat&oacute;rio e essenciais para processarmos o envio do seu futuro pedido.
	</p><p>
	Ap&oacute;s preencher todo o formul&aacute;rio, clique em &quot;<strong><font color="#003366">Cadastrar</font></strong>&quot; e siga para o fechamento do seu pedido onde voc&ecirc; escolher&aacute; a forma de pagamento.
	</p><br /><br />
	<!--ENDEREÇO - CAMPO OBRIGATÓRIO-->
	<label class="rot">Endere&ccedil;o: *</label>
	<input name="endereco" type="text" class="input_cad" id="endereco" size="60" maxlength="50" onFocus="informa('end')" />
	<b><div align="justify" style="position:absolute; left: 670px; background-color:#F5F5F5; padding: 1px;"><DIV id='respostaend' style="COLOR: blue"></DIV></div></b>
	<br /><br />
	<!--Numero - CAMPO NÃO OBRIGATÓRIO-->
	<label class="rot">N&uacute;mero: *</label>
	<input name="numero" type="text" class="input_cad" id="numero" size="7" maxlength="7" onKeyUp="mascara(this.value, this.id, '#######', event)"/>
	<br /><br />
	<!--Complemento: - CAMPO OBRIGATÓRIO-->
	<label class="rot1" >Complemento:</label>
	<input name="complemento" type="text" class="input_cad" id="complemento" size="30" maxlength="20" onFocus="informa('complemento')" />
	<b><div align="justify" style="position:absolute; left: 490px; background-color:#F5F5F5; padding: 1px;"><DIV id='respostacomplemento' style="COLOR: blue"></DIV></div></b>
	<br /><br />
	<!--Bairro - CAMPO OBRIGATÓRIO-->
	<label class="rot">Bairro: *</label>
	<input name="bairro" type="text" class="input_cad" id="bairro" size="30" maxlength="20" />
	<br /><br />
	<!--ESTADO e CIDADE - CAMPO OBRIGATÓRIO-->
	<? include("iestados.php"); ?>
	<br /><br />
	<!--CEP - CAMPO OBRIGATÓRIO-->
	<label class="rot">CEP: *</label>
	<input name="cep" type="text" class="input_cad" id="cep" size="9" maxlength="9" onKeyUp="mascara(this.value, this.id, '#####-###', event)" onFocus="informa('cep')" />
	<b><div align="justify" style="position:absolute; left: 370px; background-color:#F5F5F5; padding: 1px;"><DIV id='respostacep' style="COLOR: blue"></DIV></div></b>
	<br /><br />
	<!--TELEFONE1 - CAMPO OBRIGATÓRIO-->
	<label class="rot">Telefone 1: *</label>
	<input name="telefone_1" type="text" class="input_cad" id="telefone_1" size="13" maxlength="13" onKeyUp="mascara(this.value, this.id, '(##)####-####', event)" onFocus="informa('tel')" />
	<b><div align="justify" style="position:absolute; left: 390px; background-color:#F5F5F5; padding: 1px;"><DIV id='respostatel' style="COLOR: blue"></DIV></div></b>
	<br /><br />
	<!--TELEFONE2 - CAMPO OBRIGATÓRIO-->
	<label class="rot1">Telefone 2: </label>
	<input name="telefone_2" type="text" class="input_cad" id="telefone_2" size="13" maxlength="13" onKeyUp="mascara(this.value, this.id, '(##)####-####', event)" onFocus="informa('tel2')" />
	<b><div align="justify" style="position:absolute; left: 390px; background-color:#F5F5F5; padding: 1px;"><DIV id='respostatel2' style="COLOR: blue"></DIV></div></b>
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
</table>
</td>
 <!-- <td width="180" valign="top"><?// include ("includes/direita.php"); ?></td>-->
  </tr>
  <tr>
    <td colspan="3" scope="row">
	
	<? 	//include("includes/rodape.php"); ?>
	
<style type="text/css">
<!--
#L-rodape {
	padding: 10px;
	background-color: #CACACA;
	background-image:url(img/branco.gif);
	background-repeat: repeat-x;
	}
	
#Layer2 {
	margin:30;
	padding:inherit;
	top:auto;
	width:42px;
	height:27px;
	z-index:2;
	left: 89px;
	top: 3px;
}
#L-desc {
    margin:auto;
	width:500px;
	height:30px;
	z-index:3;
	left: 89px;
	top: 3px;
}
-->
</style>
	<div id="L-rodape">
 		<div id="L_bolet"> <img src="img/boleto_pg.gif" width="41" height="26" align="left"/></div>
  		<div id="L-desc">
  			Copyrigth &copy; 2008 | Todos os Direitos Liberados.<br />
	    </div>
    </div>
	</td>
  </tr>
  <tr>
  <td bgcolor="#F4F4F4">
  <div align="center">
  <strong>Colaboradores:</strong> Alvaro Luiz da Rocha - Paulo Henrique da Silveira
			<br /><br />
  			<span class="link">
				Caso deseje entrar em contato, envie um email para: fantasy@hotmail.com
			</span><br />
  			<em>Créditos: Equipe Fantasy e-commerce. </em>
  </div>
  </td>
  </tr>
</table>
</body>
</html>
