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
<div id=conteudo>
<?
$sql_pedidos="select * from pedidos_cliente Order by 'pedcli_cod' desc"; 
$resultado_pedidos = mysql_query($sql_pedidos) or die(mysql_error());
$linhapedidos = mysql_fetch_array($resultado_pedidos);
//$total_pedidos = mysql_num_rows($resultado);
$total_linha = mysql_num_rows($resultado_pedidos);
?>	
	
<span class="azul">Total de pedidos:</span><span class="vermelho"> <?php echo $total_linha; ?></span>
<form name="exclusao" action="exec_excluir_pedido.php" method="POST"  id="exclusao" enctype="application/x-www-form-urlencoded" target="_parent" >
  <div align="left">
  	<br>
  	<input name="Deletar" type="submit" class="buttonSubmit" value="Deletar" />
  </div>
  <table width="770" border="0" cellspacing="0" style='border: solid 1px  #CCCCCC' cellpadding="0">
    <tr>
      <td bgcolor="#f4f4f4">
<table width="770" border="1" cellpadding="0" cellspacing="2" bordercolor="#CCCCCC" class="texto">
  <tr>
    <td onMouseOver="mOvr(this,'#ffffff');" onMouseOut="mOut(this,'#F4F4F4');" width="10%" height="25" bgcolor="#F4F4F4">
<div align="left"><strong>Pedido:</strong>&nbsp;</div>
</a></td>

    <td onMouseOver="mOvr(this,'#ffffff');" onMouseOut="mOut(this,'#F4F4F4');" width="19%" bgcolor="#F4F4F4">
<div align="left"> &nbsp;<strong>Data:</strong></div></a></td>

    <td onMouseOver="mOvr(this,'#ffffff');" onMouseOut="mOut(this,'#F4F4F4');" width="21%" bgcolor="#F4F4F4">
	<div align="left"> &nbsp;<strong>Valor:</strong></div></a></td>
    <td onMouseOver="mOvr(this,'#ffffff');" onMouseOut="mOut(this,'#F4F4F4');" width="21%" bgcolor="#F4F4F4"><div align="left"> &nbsp;<strong>Cliente:</strong></div></td>
    <td onMouseOver="mOvr(this,'#ffffff');" onMouseOut="mOut(this,'#F4F4F4');" width="23%" bgcolor="#F4F4F4"><div align="left"> &nbsp;<strong>Situa&ccedil;&atilde;o:</strong></div></td>
    <td onMouseOver="mOvr(this,'#ffffff');" onMouseOut="mOut(this,'#F4F4F4');" width="10%" bgcolor="#F4F4F4"><div align="left"> &nbsp;<strong>Excluir:</strong></div></td>
  </tr>
</table>
  
<?php do { ?>

<table width="770" border="1" cellpadding="0" cellspacing="2" bordercolor="#CCCCCC" class="texto">
  <tr>
    <td onMouseOver="mOvr(this,'#ffffff');" onMouseOut="mOut(this,'#F4F4F4');" width="10%" height="25" bgcolor="#F4F4F4"><div align="left"><?php echo $linhapedidos['pedcli_cod']; ?></div>
      </a></td>
    <td onMouseOver="mOvr(this,'#ffffff');" onMouseOut="mOut(this,'#F4F4F4');" width="19%" bgcolor="#F4F4F4"><div align="left"><?php echo $linhapedidos['pedcli_dt_ped']; ?> </div>
      </a></td>
    <td onMouseOver="mOvr(this,'#ffffff');" onMouseOut="mOut(this,'#F4F4F4');" width="21%" bgcolor="#F4F4F4"><div align="left"><?php echo $linhapedidos['pedcli_vlr_total']; ?></div>
      </a></td>
    <td onMouseOver="mOvr(this,'#ffffff');" onMouseOut="mOut(this,'#F4F4F4');" width="21%" bgcolor="#F4F4F4"><div align="left"><?php echo $linhapedidos['cli_cod']; ?></div></td>
    <td onMouseOver="mOvr(this,'#ffffff');" onMouseOut="mOut(this,'#F4F4F4');" width="23%" bgcolor="#F4F4F4"><div align="left">	
<?
if($linhapedidos['pedcli_flag_sit']== "1") { 
?>
<font color='#FF0000'>Aberto</font>
<?

} elseif($linhapedidos['pedcli_flag_sit']== "2") { 
?> 
<font color="#006600">Concluído</font> 
<?
}
?>	

	</div></td>
    <td onMouseOver="mOvr(this,'#ffffff');" onMouseOut="mOut(this,'#F4F4F4');" width="10%" bgcolor="#F4F4F4">
		<div align="left">
		  <input name="excluir[]" type="checkbox" id="excluir" value="<?php echo $linhapedidos['pedcli_cod'] ?>"   >
		   </div></td>
  </tr>
</table>


<?php } while ($linhapedidos = mysql_fetch_assoc($resultado_pedidos)); ?>

<?php mysql_free_result($resultado_pedidos); ?>	
	  
	  </td>
    </tr>
  </table> 
  <input name="Deletar" type="submit" class="buttonSubmit" value="Deletar" />
</form>	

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