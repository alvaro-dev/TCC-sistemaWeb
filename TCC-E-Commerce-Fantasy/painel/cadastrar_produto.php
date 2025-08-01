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
   if (document.form1[0].nome.value.length == 0) {
    alert('Por favor, preencha o campo nome!');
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
<?
    require("class.upload.produto.php");
    
    $upload = new Upload();
    $upload->Envia_Arquivo();
?>   
<!-- Cadastro de produtos -->
<table width="770" border="0" cellspacing="0"  style='border: solid 1px  #CCCCCC' cellpadding="0">
  <tr>
    <td bgcolor="#f4f4f4">
	<form  name="form1" id="form1" action="cadastrar_produto.php" method="post" enctype="multipart/form-data" onSubmit="return (verifica())" >
      <table width="100%" align="center" cellpadding="0" cellspacing="5">
        <tr>
          <td width="115"></td>
        </tr>
        <tr>
          <td colspan="2"></td>
        </tr>
        
		<? include("icateg.php"); ?>
		
        <tr>
          <td>Nome</td>
          <td><input name="nome" type="text" class="estatisticas3" id="nome" /></td>
        </tr>
        <tr>
          <td>Descri&ccedil;&atilde;o</td>
          <td><textarea name="descricao" cols="60" rows="10" class="estatisticas3" id="descricao"></textarea>
		  <script language="javascript1.2">editor_generate('descricao');</script>		  </td>
        </tr>
        <tr>
          <td>Destaque</td>
          <td><input name="flagDestaque" type="checkbox" id="flagDestaque" value="1" /></td>
        </tr>
        <tr>
          <td>Estoque </td>
          <td><input name="qdtEstoque" type="text" class="estatisticas3" id="qdtEstoque" /></td>
        <tr>
          <td>Estoque Minimo </td>
          <td><input name="qdtEstoqueMinimo" type="text" class="estatisticas3" id="qdtEstoqueMinimo" /></td>
        </tr>
        <tr>
          <td>Peso(KG)</td>
		  
          <td><select name="peso" class="estatisticas3" id="peso" size="1" >
			  <option value="0.3" selected>0.300</option>
			  <option value="1">1</option>
			  <option value="2">2</option>
 		 	  <option value="3">3</option>
			  <option value="4">4</option>
			  <option value="5">5</option>
			  <option value="6">6</option>
			  <option value="7">7</option>
			  <option value="8">8</option>
			  <option value="9">9</option>
			  <option value="10">10</option>
			  <option value="11">11</option>
			  <option value="12">12</option>
			  <option value="13">13</option>
			  <option value="14">14</option>
			  <option value="15">15</option>
			  <option value="16">16</option>
			  <option value="17">17</option>
			  <option value="18">18</option>
			  <option value="19">19</option>
			  <option value="20">20</option>
			  <option value="21">21</option>
			  <option value="22">22</option>
			  <option value="23">23</option>
			  <option value="24">24</option>
			  <option value="25">25</option>
			  <option value="26">26</option>
			  <option value="27">27</option>
			  <option value="28">28</option>
  			  <option value="29">29</option>
		      <option value="30">30</option>
			</select></td>
<!--<input name="peso" type="text" class="estatisticas3" id="peso" />-->
        </tr>
        <tr>
          <td>Pre&ccedil;o</td>
          <td><input name="preco" type="text" class="estatisticas3" id="preco" /></td>
        </tr>
        <tr>
          <td>Pre&ccedil;o Promocional </td>
          <td><input name="precoPromocional" type="text" class="estatisticas3" id="precoPromocional" /></td>
        </tr>
		<tr>
          <td>Taxa de Juros:</td>
          <td><input name="juros" type="text" class="estatisticas3" id="juros" value="0"/></td>
        </tr>
		<tr>
          <td>Frete:</td>
          <td><input name="flagFrete" type="checkbox" class="estatisticas3" id="flagFrete" value="S" /></td>
        </tr>
        <tr>
          <td>Foto principal </td>
          <td><input type="hidden" name="max_filesize" value="100000" />
            <input name="arquivo" type="file" class="estatisticas3" id="arquivo" /></td>
        </tr>
        <tr>
          <td>&nbsp;</td>
          <td><input name="enviar" type="submit" id="enviar" value="enviar" /></td>
        </tr>
        <tr>
          <td>&nbsp;</td>
          <td>&nbsp;</td>
        </tr>
      </table>
      <input name="send" type="hidden" value="ok" />
    
	</form>
	</td>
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