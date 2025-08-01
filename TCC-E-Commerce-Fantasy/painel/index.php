<?php include ("includes/configpag.php"); ?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<link href="css.css" rel="stylesheet" type="text/css" />
<script src="Scripts/AC_RunActiveContent.js" type="text/javascript"></script>
<link href="niceforms-default.css" rel="stylesheet" type="text/css" />
<script src="css/escreve_flash.js"></script>
</head>
<body >
<!-- INICIO DIV SITE -->
<div id=site>
<?php //include ("includes/topo.php"); ?>
<div id=topo>
<script type="text/javascript">
AC_FL_RunContent( 'codebase','http://download.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=7,0,19,0','width','770','height','83','src','topo','quality','high','pluginspage','http://www.macromedia.com/go/getflashplayer','movie','topo' ); //end AC code
</script>
<noscript>
	<object classid="clsid:D27CDB6E-AE6D-11cf-96B8-444553540000" codebase="http://download.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=7,0,19,0" width="770" height="83">
      	<param name="movie" value="topo.swf" />
      	<param name="quality" value="high" />
      	<embed src="topo.swf" quality="high" pluginspage="http://www.macromedia.com/go/getflashplayer" type="application/x-shockwave-flash" width="770" height="83"></embed>
	</object>
</noscript>
</div>
<!-- FIM DIV TOPO -->
<!-- INICIO DIV LOGIN -->
<div id=login align="center">
<div align="center">
<form action="login_adm.php" method="post" enctype="multipart/form-data" name="clientes" id="clientes" >	
	    <table align="center" cellpadding="5" cellspacing="5">
          <tr>
            <td>USUARIO:
            <td><input name="login" type="text" class="textinput"  />
          </tr>
		     <tr>
            <td>SENHA:
            <td><input  name="senha" type="password" class="textinput"  />
          </tr>
      </table>
	   
	      <div align="center">
	        <input name="Submit2" type="submit" class="buttonSubmitHovered" value="Logar" />
	        <br />
          </div>
</form>	



<?
	if( $_GET['erro'] == 1){
echo "<font color='red'>Usu&aacute;rio ou senha inv&aacute;lidos!.</font>";
				   }
?><br />
<br />
<a href="javascript:;" onClick="window.open('lembrete.php','','width=360,height=80');""">Esqueci minha senha </a>
<br />
</div>
</div>	
<!-- FIM DIV LOGIN -->
<!-- INICIO DIV RODAPE -->
<?php include ("includes/rodape.php"); ?>
<!-- FIM DIV RODAPE -->
</div>	
<!-- FIM DIV SITE -->
</body>