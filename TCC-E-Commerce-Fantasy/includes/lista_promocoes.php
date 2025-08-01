<link href="../css/formcss.css" rel="stylesheet" type="text/css" />
<link href="../css/css.css" rel="stylesheet" type="text/css" />
<div id="maisvendidos_site">

<div align="center">
<input type="button" style="background-color: #3399FF; color:#FFFFFF" value="PROMOÇÕES" size="15" />
<!--<img src="img/img_tit_promocoes.gif"  alt="Categorias" />-->
    <br />

<? 	
include ("conexao.php");
$produtos = mysql_query("select * from produtos where prod_preco_promo != '' order by rand() LIMIT 3"); 
while($linhapro=mysql_fetch_array($produtos))
{
?>
</div>
<style type="text/css">
<!--
.red { color:#990000;
}
-->
</style>  
<div align="center" >
<a class="classe1" href="seleciona_produto.php?prod_cod=<?=base64_encode($linhapro["prod_cod"])?>"><img src="painel/imagens/p/<?=$linhapro["prod_img_princ"]?>" width="90" border="0" style='border: solid 1px #FFCC00' /></a><br />
  <?=$linhapro["prod_nome"]?><br />
 de   <STRIKE><?=$linhapro["prod_preco"]?></STRIKE><br />
 por 
 <span class='red'><?=$linhapro["prod_preco_promo"]?></span>
<br /><br />
<div align="right">
	<a class="classe1" href="seleciona_produto.php?prod_cod=<?=base64_encode($prod_cod)?>">
		<span class='red'>+ Detalhes</span>
	</a>
</div><br>
  <? }  ?>
</div>
</div>