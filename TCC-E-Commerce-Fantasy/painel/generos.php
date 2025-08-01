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

<script language="Javascript1.2"><!-- // load htmlarea
_editor_url = "";                     // URL to htmlarea files
var win_ie_ver = parseFloat(navigator.appVersion.split("MSIE")[1]);
if (navigator.userAgent.indexOf('Mac')        >= 0) { win_ie_ver = 0; }
if (navigator.userAgent.indexOf('Windows CE') >= 0) { win_ie_ver = 0; }
if (navigator.userAgent.indexOf('Opera')      >= 0) { win_ie_ver = 0; }
if (win_ie_ver >= 5.5) {
  document.write('<scr' + 'ipt src="' +_editor_url+ 'editor.js"');
  document.write(' language="Javascript1.2"></scr' + 'ipt>');  
} else { document.write('<scr'+'ipt>function editor_generate() { return false; }</scr'+'ipt>'); }
// --></script>
<script language="JavaScript">
function verifica() {
   if (document.form1.idCategoria.value == -1) {
    alert('Por favor, escolha uma categoria!');
   return false;
  }
  if (document.form1.categoria.value.length == 0) {
    alert('Por favor, preencha o campo nome do genero!');
   return false;
  }

  
  return true;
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
<!-- Cadastro de produtos -->
<table width="770" border="0" cellspacing="0"  style='border: solid 1px  #CCCCCC' cellpadding="0">
  <tr>
    <td bgcolor="#f4f4f4">
		<form action="cad_genero.php" method="post" enctype="multipart/form-data" name="form1"  onsubmit="return (verifica())" >	
          <table width="100%" align="center" cellpadding="0" cellspacing="5">
            <tr>
          <td>Categoria *</td>
          <td width="636"><select name="idCategoria" id="idCategori">
              <option value="-1">Escolha a categoria</option>
              <?
		  $resultado = mysql_query("SELECT * FROM categorias order by categ_desc");
		  while($linha = mysql_fetch_array($resultado)){
		  echo "<option value=\"$linha[categ_cod]\">$linha[categ_desc] ($linha[categ_cod])</option>";
		  }
		  ?>
            </select><br>
            </td>
        </tr>
			<tr> 
              <td width="100">Gênero: * </td>
              <td><input name="categoria" type="text" class="estatisticas3" id="categoria" /></td>
            </tr>
			<br>
			<tr>
    			<td colspan="2">
					<textarea name="descricao" cols="70" rows="12" class="cinza" ></textarea><script language="javascript1.2">editor_generate('descricao');</script>
				</td>
    		</tr>
            <tr>
              <td>&nbsp;</td>
              <td><input name="enviar" type="submit" id="Cadastrar Genero" value="Cadastrar Genero">
			  </td></tr>
  </table>
</form></td>
  </tr>
</table>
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


<? /*
//Header para evitar cahe

include ("conexao.php");

$gen = $_GET['ID'];

echo "<select name=\"genero\">";
$result = mysql_query("SELECT * FROM generos WHERE cated_cod = $gen ORDER BY 'g_cod'");
while($row = mysql_fetch_array($result)){
echo "<option value=\"$row[g_cod]\">$row[g_desc]</option>";
}
echo "</select>"; */
?>
