<? 
require("conexao.php");
require("web-classes/TestaSession.php");
testaSessao();
include ("includes/configpag.php");

if (empty($_SESSION["id_adm"])){
	header("Location: ../painel_index.php");
}
$numero_menu = 52;//menu fazer backup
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
	
	function check_perm( param ){
		var obj;
		obj = document.exclusao.perm;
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
<?
include("back/funcao_perm.php");
//echo "<br>l-permisao: $l_permisao<br>";

if ($l_permisao == '1')
{
//echo "permisao concebida";
?>

<div id=conteudo>
<!-- Selecao de produtos -->   
<? 
$sql = "SELECT * FROM adm ORDER BY nome ASC";
$resultado = mysql_query($sql) or die(mysql_error());
$linha = mysql_fetch_array($resultado);
$total_linha = mysql_num_rows($resultado);
?> 
<br />
<br />

<span class="azul">Total de clientes cadastrados:</span><span class="vermelho"> <?php echo $total_linha; ?></span>
<form name="exclusao" action="cad_perm.php" method="POST"  id="exclusao" enctype="application/x-www-form-urlencoded" target="_parent" >
  <div align="right">
  <input  type="button" value='Marcar todos!' style="border:1px solid #555555; FONT-SIZE: 10pt; COLOR: #F4F4F4; FONT-FAMILY: Verdana, Arial, Helvetica, sans-serif; background-color:#0099CC " onclick='check( 1 )'>
  &nbsp;
  <input type='button' value='Desmarcar todos!' style="border:1px solid #555555; FONT-SIZE: 10pt; COLOR: #F4F4F4; FONT-FAMILY: Verdana, Arial, Helvetica, sans-serif; background-color:#0099CC " onclick='check( 0 )'>
  <br />
  <br />
  </div>
  
  <table width="770" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td height="30" background="t_atualizacao.jpg"><table width="770" border="0" cellpadding="0" cellspacing="2" bordercolor="#CCCCCC">
      
	  <td width="30%" height="30"><div align="center" class="style1">Codigo</div></td>
        <td width="30%"><div align="center" class="style1">Login</div></td>
        <td width="20%"><div align="center" class="style1">Nome</div></td>
        <td width="20%"><div align="center" class="style1">Selecionar</div></td>
      </tr>
    </table></td>
  </tr>
</table>
<table width="770" border="1" cellpadding="0" cellspacing="2" bordercolor="#CCCCCC" class="texto">
	<?php do { ?>
	<tr>
	  <td onMouseOver="mOvr(this,'#ffffff');" onMouseOut="mOut(this,'#F4F4F4');" width="30%" height="25" bgcolor="#F4F4F4"><div align="left">&nbsp;<?php echo $linha['adm_cod']; ?></div></td>
	  <td onMouseOver="mOvr(this,'#ffffff');" onMouseOut="mOut(this,'#F4F4F4');" width="30%" bgcolor="#F4F4F4">
<div align="left">&nbsp;<?php echo $linha['login']; ?> </div></td>
	  <td onMouseOver="mOvr(this,'#ffffff');" onMouseOut="mOut(this,'#F4F4F4');" width="20%" bgcolor="#F4F4F4"><div align="left">&nbsp;<?php echo $linha['nome']; ?></div></td>
	  <td onMouseOver="mOvr(this,'#ffffff');" onMouseOut="mOut(this,'#F4F4F4');"  width="20%" bgcolor="#F4F4F4">
	    <div align="center"><input name="excluir[]"  type="checkbox" id="excluir" value="<?php echo $linha['adm_cod'] ?>"   ><br>
	   </div></td>
	  </tr>
	<?php } while ($linha = mysql_fetch_assoc($resultado)); ?>
    </table>

<input name="Confirmar" type="submit" class="buttonSubmit" value="Confirmar" />




<!-- PERMISSAO DE USUARIOS NOS PROGRAMAS LISTADOS -->

<? 
$sql1 = "SELECT * FROM mm_menus ORDER BY menuid";
$resultado1 = mysql_query($sql1) or die(mysql_error());
$linha1 = mysql_fetch_array($resultado1);
$total_linha1 = mysql_num_rows($resultado1);
?> 
<br />
<br />

<span class="azul">Total Módulos Cadastrados:</span><span class="vermelho"> <?php echo $total_linha1; ?></span>
<div align="right">
  <input  type="button" value='Marcar todos!' style="border:1px solid #555555; FONT-SIZE: 10pt; COLOR: #F4F4F4; FONT-FAMILY: Verdana, Arial, Helvetica, sans-serif; background-color:#0099CC " onclick='check_perm( 1 )'>
  &nbsp;
  <input type='button' value='Desmarcar todos!' style="border:1px solid #555555; FONT-SIZE: 10pt; COLOR: #F4F4F4; FONT-FAMILY: Verdana, Arial, Helvetica, sans-serif; background-color:#0099CC " onclick='check_perm( 0 )'>
  <br />
  <br />
  </div>


<table width="770" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td height="30" background="t_atualizacao.jpg"><table width="770" border="0" cellpadding="0" cellspacing="2" bordercolor="#CCCCCC">
      
	  <tr>
		  <td width="20%" height="30"><div align="center" class="style1">Codigo do Menu</div></td>
  		  <td width="60%"><div align="center" class="style1">Nome do Menu</div></td>
  		  <td width="20%"><div align="center" class="style1">Permitir</div></td>
      </tr>
    </table></td>
  </tr>
</table>
<table width="770" border="1" cellpadding="0" cellspacing="2" bordercolor="#CCCCCC" class="texto">
<?php do { ?>
	<tr>
	  <td onMouseOver="mOvr(this,'#ffffff');" onMouseOut="mOut(this,'#F4F4F4');" width="30%" height="25" bgcolor="#F4F4F4">
	  	<div style="position:relative; left:10px;" align="left">&nbsp;<?php echo $linha1['menuid']; ?></div>
	  </td>
	  <td onMouseOver="mOvr(this,'#ffffff');" onMouseOut="mOut(this,'#F4F4F4');" width="30%" bgcolor="#F4F4F4">
<div align="center" style="position:relative; left:10px;">&nbsp;<?php echo $linha1['name']; ?> </div></td>
	   <td onMouseOver="mOvr(this,'#ffffff');" onMouseOut="mOut(this,'#F4F4F4');"  width="20%" bgcolor="#F4F4F4">
	    <div align="center"><!--<input name="perm[]"  type="checkbox" id="perm" value="<?// echo $linha1['menuid'] ?>"   ><br>-->&nbsp;
	   </div>
	   </td>
	  </tr>

	  <div align="justify">
<!-- PROGRAMAS PARA PERMISSAO -->
<table width="770" border="0" cellpadding="0" cellspacing="2" bordercolor="#CCCCCC">
	<!--<tr>
		<td width="30%" height="30"><div align="center" class="style1">Nome</div></td>
  		<td width="50%"><div align="center" class="style1">Email</div></td>
  		<td width="20%"><div align="center" class="style1">Permitir</div></td>
  	</tr>-->
  	<? 
	$sql16 = "SELECT * FROM mm_items where mm_items.menuid = ".$linha1['menuid']." ORDER BY text";
	$resultado16 = mysql_query($sql16) or die(mysql_error());
	while($linha16 = mysql_fetch_assoc($resultado16)){ 
	?>
	<tr>
		<td alig onMouseOver="mOvr(this,'#ffffff');" onMouseOut="mOut(this,'#F4F4F4');" width="30%" height="25" bgcolor="#F4F4F4">
			<div align="center">&nbsp;<?php echo $linha16['itemid']; ?></div>
		</td>
	  	<td onMouseOver="mOvr(this,'#ffffff');" onMouseOut="mOut(this,'#F4F4F4');" width="30%" bgcolor="#F4F4F4">
			<div align="left">&nbsp;<?php echo $linha16['text']; ?> </div>
		</td>
	  	<td onMouseOver="mOvr(this,'#ffffff');" onMouseOut="mOut(this,'#F4F4F4');"  width="20%" bgcolor="#F4F4F4">
	    	<div align="center"><input name="perm[]"  type="checkbox" id="perm" value="<?php echo $linha16['itemid'] ?>" 
			<? 
			
	/*		$sqlp = "SELECT * FROM permisao_usu where permisao_usu.cli_cod = ".$linha['adm_cod']." and permisao_usu.itemid  = ".$linha16['itemid']."";
$resultadop = mysql_query($sqlp) or die(mysql_error());
$linhap = mysql_fetch_array($resultadop);

			if($linhap){
			?>  checked="checked" <?
			}
			*/
			 ?> ><br></div>
		</td>
	</tr>	
	<? } ?> 
</table>
</div>
<!-- FIM DE PERMISSAO PARA PROGRAMAS -->
	  
	<?php } while ($linha1 = mysql_fetch_assoc($resultado1)); //fim dos modulos ?>
	
    </table>
	
<input name="Confirmar" type="submit" class="buttonSubmit" value="Confirmar" />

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
</div>
<?
}else if ($l_permisao == '0'){
echo " 
		<div align='center'>
			<span style='color:#FF0000'> Página restrita ao usuário!!! Entrar em contato com o admnistrador para obter acesso.</span> </div><br>";
echo "<div align='center'><span class='vermelho'>
		 	<a href=../painel/painel_index.php><b>VOLTAR</b></a>
			<br>";
echo "<div align='center'><b><br>  ------------------------------------------------";
echo "					  <br> --------- PÁGINA RESTRITA AO USUÁRIO -----------<br>";
echo "                         ------------------------------------------------ </b></div>";
}
?>
<!-- FIM DIV SITE -->
<? include("includes/rodape.php"); ?>
</body>