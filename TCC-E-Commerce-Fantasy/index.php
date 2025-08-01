<? 	
session_start();
include ("includes/conexao.php");

include ("includes/configpag.php");
?>

<link href="css/css.css" rel="stylesheet" type="text/css" />

<body>
<div id="centralizar_site">

<table width="100%" border="0"  cellpadding="0" cellspacing="5">
  <tr>
	<td colspan="3" scope="row"><?php include ("includes/topo.php"); ?></td>
  </tr>
  <tr>
    <td valign="top" scope="row"><? include("includes/categorias.php"); ?></td>
	<td valign="top">
		<div align="center" class="borda">
		<? include("i-slideshow.php"); ?>
		</div><br />
		<? include("includes/destaques.php");?> </td>
    <td valign="top" align="right" ><? 	include ("includes/direita.php"); ?></td>
  </tr>
  <tr>
    <td colspan="3" > <?php include("includes/rodape.php") ?> </td>
  </tr>
</table>
</div>
</body>
</html>