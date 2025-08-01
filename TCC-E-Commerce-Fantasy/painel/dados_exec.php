<? 
require("conexao.php");
require("web-classes/TestaSession.php");

testaSessao();
include ("includes/configpag.php");
?>

<head>
<link href="css.css" rel="stylesheet" type="text/css" />
<script src="Scripts/AC_RunActiveContent.js" type="text/javascript"></script>
<link href="niceforms-default.css" rel="stylesheet" type="text/css" />
<script language='JavaScript' type='text/JavaScript'>
<!--
function verifica_senha() {
 if (document.form1.senha.value.length < 6) {
	    alert('ATENÇÃO!\n\n A senha deve conter no mínimo 6 caracteres!');
	} else {
	    document.form1.submit();
    }
}
//-->
</script>

<style type="text/css">
<!--
.style1 {font-size: 13px}
-->
</style>
</head>

<body>
<!-- INICIO DIV SITE -->
<div id=site>
<!-- INICIO DIV TOPO -->
<!--<div id=topo>
<script type="text/javascript">
AC_FL_RunContent( 'codebase','http://download.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=7,0,19,0','width','770','height','83','src','topo','quality','high','pluginspage','http://www.macromedia.com/go/getflashplayer','movie','topo' ); //end AC code
</script><noscript><object classid="clsid:D27CDB6E-AE6D-11cf-96B8-444553540000" codebase="http://download.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=7,0,19,0" width="770" height="83">
      <param name="movie" value="topo.swf" />
      <param name="quality" value="high" />
      <embed src="topo.swf" quality="high" pluginspage="http://www.macromedia.com/go/getflashplayer" type="application/x-shockwave-flash" width="770" height="83"></embed>
    </object></noscript>
	
</div>-->	
<!-- FIM DIV TOPO -->
<!-- INICIO DIV MENU -->
<? include("includes/topo.php") ?>
<!-- FIM DIV MENU -->
<!-- INICIO DIV CONTEUDO -->	
<? 

$id_adm = $_POST['id_adm'];
$administrador = $_POST['administrador'];
$email = $_POST['email'];
$login = $_POST['login'];
$senha = $_POST['senha'];
$atualizar = $_POST['atualizar'];

$vatualizar="update adm set
			adm_cod='$id_adm',nome='$administrador',email='$email',login='$login',senha='$senha'
			where adm_cod='$id_adm'";

if ($atualizar=="Atualizar")
	    { mysql_query($vatualizar);
}

echo "<span style=\"color: white; border: solid 1px; background: purple;\">Dados Atualizado sucesso com sucesso!</span>"; 
?>   

<?
$sql= " select * from adm where email LIKE '" . $_SESSION["email"] . "'  "; 

$resultado=mysql_query ($sql) or die (" Problema na consulta dos dados do admininstrador");
while($linha=mysql_fetch_array($resultado))
{
$id_adm=$linha["adm_cod"];
$administrador=$linha["nome"];
$email=$linha["email"];
$login=$linha["login"];
$senha=$linha["senha"];

if ($linha["adm_cod"]=="")
{echo " Não encontrado";}

else
{
$id_adm=$linha["adm_cod"];
$administrador=$linha["nome"];
$email=$linha["email"];
$login=$linha["login"];
$senha=$linha["senha"];
?>

<br />
<form id='form1' name='form1' method='post' action='dados_exec.php' enctype='application/x-www-form-urlencoded' >
  <p>
    <input type='hidden' name='id_adm' size='7' class 'titulo' value='<?=$id_adm?>'>
   
    </p>
  <table width="770" border="0" cellspacing="0" style='border: solid 1px  #CCCCCC' cellpadding="0">
    <tr>
      <td bgcolor="#f4f4f4"><table width="770" border="0" cellspacing="5" cellpadding="0">
        <tr>
          <td height="30" colspan="2" class="vermelho style1"><div align="center">Altera&ccedil;&atilde;o de Dados </div></td>
          </tr>
        <tr>
          <td width="80" class="azul">Nome</td>
          <td width="675"><input type='text' name='administrador' size='30' class='azul' value='<?=$administrador?>' /></td>
        </tr>
        <tr>
          <td class="azul">Email</td>
          <td><input type='text' name='email' size='30' class='azul' value='<?=$email?>' /></td>
        </tr>
        <tr>
          <td class="azul">Login</td>
          <td><input type='text' name='login' size='30' class='azul' value='<?=$login?>' /></td>
        </tr>
        <tr>
          <td class="vermelho">Senha</td>
          <td><input name='senha' type='password' class='vermelho' value='<?=$senha?>' size='30' maxlength="10" /> *(sua senha deve conter 6 ou mais caracteres ) </td>
        </tr>
        <tr>
          <td>&nbsp;</td>
          <td><input name='atualizar' type='submit' class='buttonSubmit' id="atualizar"  onmouseup='verifica_senha()' value='Atualizar' /></td>
        </tr>
      </table></td>
    </tr>
  </table>
  </form>
	
<?	
	}	}
	
?>
<br />
</div>
<!-- FIM DIV CONTEUDO -->
<!-- INICIO DIV RODAPE -->
<!--<div id=rodape>
<script type="text/javascript">
AC_FL_RunContent( 'codebase','http://download.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=7,0,19,0','width','770','height','50','src','rodape','quality','high','pluginspage','http://www.macromedia.com/go/getflashplayer','movie','rodape' ); //end AC code
</script><noscript><object classid="clsid:D27CDB6E-AE6D-11cf-96B8-444553540000" codebase="http://download.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=7,0,19,0" width="770" height="50">
      <param name="movie" value="rodape.swf" />
      <param name="quality" value="high" />
      <embed src="rodape.swf" quality="high" pluginspage="http://www.macromedia.com/go/getflashplayer" type="application/x-shockwave-flash" width="770" height="50"></embed> </object></noscript>
</div>-->
<!-- FIM DIV RODAPE -->
  <? include("includes/rodape.php"); ?>
<!-- FIM DIV SITE -->
</body>