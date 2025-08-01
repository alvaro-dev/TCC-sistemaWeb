<link href="css.css" rel="stylesheet" type="text/css" />
<script src="css/escreve_flash.js"></script>
<script src="Scripts/AC_RunActiveContent.js" type="text/javascript"></script>
<link href="niceforms-default.css" rel="stylesheet" type="text/css" />

<!-- INICIO DIV TOPO -->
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

<? include('menu.php') ?>

<div style="position:relative; left:05px;"><p align="left">
<?
if(isset($_SESSION["id_adm"])){
	echo "Olá <b>" . $_SESSION["administrador"] . " </b>! <a style='color:#CC0033' href='logof.php?logof=true'>Sair</a>"; }
?>
</p></div>
</div>