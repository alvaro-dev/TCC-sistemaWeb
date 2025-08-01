<link href="../css/formcss.css" rel="stylesheet" type="text/css" />
<link href="../css/css.css" rel="stylesheet" type="text/css" />
<div id="categorias_site">
<input type="button" style="background-color: #3399FF; color:#FFFFFF" value="CATEGORIAS" size="15" />
<br />
<!--	<img src="img/img_bg_tit_cat.gif"  alt="Categorias"/><br /><br />-->
<? 	
$listacategoria = mysql_query("select * from categorias order by 'categ_desc'"); 
while($linhacat=mysql_fetch_array($listacategoria))
{
	$categ_cod=$linhacat["categ_cod"];
	$categ_desc=$linhacat["categ_desc"];
?>

<!-- / MENU -->
</b><br />
<b><a href="seleciona_categoria.php?categ_cod=<?=$categ_cod?>" class="link_categoria"><?=$categ_desc?></a></b><br /><br />
<!-- /MENU -->

<? }  ?>

</div>