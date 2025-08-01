<? 	
session_start();

include ("includes/conexao.php"); 

$erro = $_GET['erro'];

include ("includes/configpag.php");
?><head>
<link href="css/css.css" rel="stylesheet" type="text/css" />
<link href="css/formcss.css" rel="stylesheet" type="text/css" />
<script language="JavaScript">
	function validaForm_login_membro(){
		//validar nome
		d = document.login_membro;
		if (d.email_acesso.value == ""){
			alert("O campo " + d.email_acesso.name + " deve ser preenchido!");
			d.email_acesso.focus();
			return false;
		}
		
			//validar senha
		d = document.login_membro;
		if (d.senha.value == ""){
			alert("O campo " + d.senha.name + " deve ser preenchido!");
			d.senha.focus();
			return false;
		}	
		
	
		return true;
	}
</script>
</head>



<div id="centralizar_site">

<table width="113%" border="0"  cellpadding="0" cellspacing="5">
  <tr>
    <td colspan="3" scope="row"><? 	include ("includes/topo.php"); ?></td>
  </tr>
  <tr>
    <td width="159" height="265" valign="top" scope="row"><?//include ("includes/categorias.php"); ?></td>
    <td width="671" valign="top">
  <!--- *** Resultado *** --->
  
  <form name="login_membro" action="login_membros.php" method="post" enctype="application/x-www-form-urlencoded"  >	
 <center>
  <?
		if( $erro == 1){
			echo "<font color='red'>Usu&aacute;rio ou senha inv&aacute;lidos!.</font><br />";
		}
  ?>
 </center>  
        <table width="532" border="0" cellspacing="5" cellpadding="0" style="border: solid 1px  #CCCCCC">
          <tr>
            <td width="35%" height="25" class="input1" scope="row"><div align="center" class="titulo"> <strong>Minha primeira compra.</strong> </div></td>
            <td width="65%" class="input1"><div align="center" class="titulo"> <strong>J&aacute; sou cadastrado</strong></div></td>
          </tr>
          <tr>
            <td height="151" scope="row"><table width="98%" height="135" border="0" cellpadding="0" cellspacing="2" style="border: solid 1px  #CCCCCC">
                <tr>
                  <td height="100" scope="row"><div align="center"> <a href="cadastro.php"><strong><font color="#003366">Clique aqui para se<br />
                    cadastrar agora!</font></strong></a></div></td>
                </tr>
            </table></td>
            <td valign="top"><table width="100%" height="125" border="0" cellpadding="0" cellspacing="2" style="border: solid 1px  #CCCCCC">
                <p>
				<tr>
                  <td width="20%" height="47"><p>&nbsp;</p>
                  <b class="titulo">Email</b></td>
                
                  <td width="70%"><p>&nbsp;</p>
                    <p><strong><font color="#003366">
                      <input name="email_acesso" type="text" class="input_log" id="email_acesso"  value="" size="30" maxlength="40" />
                    </font></strong></p></td>
                </tr>
				
                <tr>
                  <td><b class="titulo">Senha:</b>
                  <td><strong><font color="#003366">
                    <input name="senha" type="password" class="input_log" id="senha"  value="" size="20" maxlength="25" /></font></strong></td>
					</td>
					<td width="1%" align="left"></font></strong></td>
                </tr>
				<tr>
					<td>&nbsp;</td>
                    <td align="center"><strong><font color="#003366">
                    <input name="submit2" type="submit" class="input_log" id="submit2" onclick="return validaForm_login_membro()"  value="Entrar" size="45"/></font></strong>
                    <!--<img src="img/cadiado.jpg" width="27" height="26"/></font></strong></td>-->
                </tr>
            </table>
			<div align="left">
	      <div align="center"><a href="javascript:;" class="link" onClick="window.open('includes/lembrete.php','','width=360,height=80');"""> <span class="azul"> Esqueci minha senha</span><br>
</a>  </div>
        </div>
            </td>
          </tr>
        </table>
	    
</form>	
  
  
  <!--- *** Fim Resultado *** ---></td>
    <!--<td width="180" valign="top"><?//include ("includes/direita.php"); ?></td>-->
  </tr>
  <tr>
    <td colspan="3" scope="row"><? 	include ("includes/rodape.php"); ?></td>
  </tr>
</table>

</div>
