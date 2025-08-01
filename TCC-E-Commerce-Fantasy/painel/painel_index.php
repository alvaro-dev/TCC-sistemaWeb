<? 
require("conexao.php");

require("web-classes/TestaSession.php");
testaSessao();

include ("includes/configpag.php");
//echo "tipo de permissao: ".$_SESSION["tipo_perm"]."<br><br>";
?>
<!--<head>
<script type="text/javascript" src="milonic_src.js"></script> 
<noscript><a href="http://www.milonic.com/">JavaScript Menus and DHTML Menus Powered by Milonic</a></noscript>
<script type="text/javascript">
<!-- 
if(ns4)_d.write("<script language=JavaScript src=mmenuns4.js><\/script>"); 
else _d.write("<script language=JavaScript src=mmenudom.js><\/script>"); 
-->
<!--
</script>
<script type="text/javascript" src="menu_data.js"></script>
</head>
-->


<link href="css.css" rel="stylesheet" type="text/css" />
<script src="Scripts/AC_RunActiveContent.js" type="text/javascript"></script>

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
 <!--<div id=menu>
	<script type="text/javascript">
AC_FL_RunContent( 'codebase','http://download.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=7,0,19,0','width','770','height','120','src','menu','quality','high','pluginspage','http://www.macromedia.com/go/getflashplayer','movie','menu' ); //end AC code
</script><noscript><object classid="clsid:D27CDB6E-AE6D-11cf-96B8-444553540000" codebase="http://download.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=7,0,19,0" width="770" height="120">
      <param name="movie" value="menu.swf" />
      <param name="quality" value="high" />
      <embed src="menu.swf" quality="high" pluginspage="http://www.macromedia.com/go/getflashplayer" type="application/x-shockwave-flash" width="770" height="120"></embed>
    </object></noscript>
</div>-->

<!--<div id="menu">-->
<? include("includes/topo.php") ?>
<!-- FIM DIV MENU -->
<!-- INICIO DIV CONTEUDO -->	
<div id=conteudo>
  <div align="center" style="color: #666666"><p>
    </p>Bem Vindo ao Painel de Gerenciamento da Web Loja 1.0
    <br />
    <br />
    No Menu acima est&atilde;o as op&ccedil;&otilde;es para gerenciamento da sua Loja Virtual.<br />
    <br />
    <br />
  Sinta-se em casa!
   </div>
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
