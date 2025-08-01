<? 
require("conexao.php");
require("web-classes/TestaSession.php");
testaSessao();
include ("includes/configpag.php");
?>
<head>
<link href="css.css" rel="stylesheet" type="text/css" />
<script src="css/escreve_flash.js"></script>
<script src="Scripts/AC_RunActiveContent.js" type="text/javascript"></script>
<link href="niceforms-default.css" rel="stylesheet" type="text/css" />

<script>
	function check( param ){
		var obj;
		obj = document.exclusao.excluir;
		var i;
		for(i=0 ; obj.length > i; i++){
			if( param == 1 ){
				obj[i].checked = true;
			}
			else{
				obj[i].checked = false;
			}
		}
	}

</script>
<style type="text/css">
<!--
.style1 {
	font-size: 14px;
	color: #006699;
	font-weight: bold;
}
-->
</style>
</head>

<body>
<script> 
<!-- 

function mOvr(src,clrOver) { 
if (!src.contains(event.fromElement)) { 
src.style.cursor = 'hand'; 
src.bgColor = clrOver; 
} 
} 
function mOut(src,clrIn) { 
if (!src.contains(event.toElement)) { 
src.style.cursor = 'default'; 
src.bgColor = clrIn; 
} 
} 
function mClk(src) { 
if(event.srcElement.tagName=='TD') 
src.children.tags('A')[0].click(); 
} 
// --> 
</script>  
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
<div id=conteudo>
<!-- Selecao de produtos -->   
<? 
$sql = "SELECT * FROM clientes ORDER BY cli_nome DESC";
$resultado = mysql_query($sql) or die(mysql_error());
$linha = mysql_fetch_array($resultado);
$total_linha = mysql_num_rows($resultado);
?> 
<br />
<br />

<span class="azul">Total de clientes cadastrados:</span><span class="vermelho"> <?php echo $total_linha; ?>
</span>

<form name="exclusao" action="exec_excluir_cliente.php" method="POST"  id="exclusao" enctype="application/x-www-form-urlencoded" target="_parent" >
  <div align="right">
	<input  type="button" value='Marcar todos!' style="border:1px solid #555555; FONT-SIZE: 10pt; COLOR: #F4F4F4; FONT-FAMILY: Verdana, Arial, Helvetica, sans-serif; background-color:#0099CC " onclick='check( 1 )'>&nbsp;
  	<input type='button' value='Desmarcar todos!' style="border:1px solid #555555; FONT-SIZE: 10pt; COLOR: #F4F4F4; FONT-FAMILY: Verdana, Arial, Helvetica, sans-serif; background-color:#0099CC " onclick='check( 0 )'>
	<br /><br />
  </div>
  <div align="left">
  	<input name="Deletar" type="submit" class="buttonSubmit" value="Deletar" />
  </div>
  
  <table width="770" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td height="30" background="t_atualizacao.jpg"><table width="770" border="0" cellpadding="0" cellspacing="2" bordercolor="#CCCCCC">
      <tr>
        <td width="40%" height="30"><div align="center" class="style1">Nome</div></td>
        <td width="35%"><div align="center" class="style1">Email</div></td>
        <td width="15%"><div align="center" class="style1">Telefone</div></td>
        <td width="10%"><div align="center" class="style1">Excuir</div></td>
      </tr>
    </table></td>
  </tr>
</table>

<table width="770" border="1" cellpadding="0" cellspacing="2" bordercolor="#CCCCCC" class="texto">
   <?php do { ?>
	<tr>
	  <td onMouseOver="mOvr(this,'#ffffff');" onMouseOut="mOut(this,'#F4F4F4');" width="40%" height="25" bgcolor="#F4F4F4">
	  	<div align="left">
			&nbsp;<?php echo $linha['cli_nome']; ?>
	  	</div>
	  </td>
	  <td onMouseOver="mOvr(this,'#ffffff');" onMouseOut="mOut(this,'#F4F4F4');" width="35%" bgcolor="#F4F4F4">
		<div align="left">
			&nbsp;<?php echo $linha['cli_email']; ?>
		</div>
	  </td>
	  <td onMouseOver="mOvr(this,'#ffffff');" onMouseOut="mOut(this,'#F4F4F4');" width="15%" bgcolor="#F4F4F4">
	  	<div align="left">
			&nbsp;<?php echo $linha['cli_tel1']; ?>
		</div>
	  </td>
	  <td onMouseOver="mOvr(this,'#ffffff');" onMouseOut="mOut(this,'#F4F4F4');"  width="10%" bgcolor="#F4F4F4">
	    <div align="center">
			&nbsp;<input name="excluir[]" type="checkbox" id="excluir" value="<?php echo $linha['cli_cod'] ?>" ><br>
	    </div>
	  </td>
	 </tr>
	<?php } while ($linha = mysql_fetch_assoc($resultado)); ?>
</table>  
<input name="Deletar" type="submit" class="buttonSubmit" value="Deletar" />
</form>

<?php
mysql_free_result($resultado);
?>     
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