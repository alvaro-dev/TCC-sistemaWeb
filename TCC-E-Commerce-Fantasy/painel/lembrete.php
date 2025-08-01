<head>
<title>Lembrar Senha</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="css_senha.css" rel="stylesheet" type="text/css" />
<script language="JavaScript">
function verifica() {
  if (document.forms[0].email.value.length == 0) {
    alert('Por favor, preencha o campo Email!');
   return false;
  }
   
  return true;
}
</script>

<style type="text/css">
<!--
body {
	margin-left: 0px;
	margin-top: 0px;
	margin-right: 0px;
	margin-bottom: 0px;
}
-->
</style></head>

<body>
<form name="form1" method="post" action="lembra_senha.php" onSubmit="return (verifica())">
  <table width="360" align="center" cellpadding="0" cellspacing="5" bgcolor="#FFFFFF">
    <tr>
      <td width="100%"></td>
    </tr>
    <tr>
      <td valign="center" bgcolor="#FFFFFF"><div align="center"><span class="titulos">Informe seu e-mail e clique em "Enviar"</span> 
        
      </div></td>
    </tr>
    <tr>
      <td align="middle" bgcolor="#FFFFFF"><p align="left"><span class="azul">E-mail :</span>          
        <input name="email" type="text" class="style3" id="email" size="30">
              <input name="Submit" type="submit" class="style3" value="Enviar ">      
      </td>
    <tr>
      <td bgcolor="#FFFFFF"><div align="center"><span class="usuario">Em alguns instantes voc&ecirc; receber&aacute; um&nbsp;email com sua senha. </span> 
      </div></td>
    </tr>
  </table>

</form>
</body>
</html>
