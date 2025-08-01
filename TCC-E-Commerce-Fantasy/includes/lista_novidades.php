<link href="../css/formcss.css" rel="stylesheet" type="text/css" />
<link href="../css/css.css" rel="stylesheet" type="text/css" />


<div id="maisvendidos_site" >

<div align="center">
<input type="button" style="background-color: #3399FF; color:#FFFFFF" value=" + VENDIDOS" size="15" />
<!--<img src="img/img_tit_mais_vendidos.gif"  alt="Categorias" /> -->
    <br /> 
    <? 	
  
$produtos = mysql_query("select * from produtos where prod_flag_dest LIKE '1' order by rand() LIMIT 3"); 
while($linhapro=mysql_fetch_array($produtos))
{
	$prod_cod=$linhapro["prod_cod"];
	$nome=$linhapro["prod_nome"];
	$imagemPrincipal=$linhapro["prod_img_princ"];

?>
</div>
<p align="center">
			<a class="classe1" href="seleciona_produto.php?prod_cod=<?=base64_encode($prod_cod)?>"><img src="painel/imagens/p/<?=$imagemPrincipal?>" width="90" border="0" style='border: solid 1px #FFCC00' /></a><br />
  <? echo "$nome
  	<div align='center'>
	 <br>Preço: <b> "; 
	 					if ($linhapro['prod_preco_promo'] == 0) {
							echo "R$ ".$linhapro['prod_preco']." </div>"; 
						}
						else { echo(" De &nbsp;<STRIKE>R$ ".$linhapro['prod_preco']." </STRIKE><br />
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
									 Por 
 							  	<span class='red'>R$ ".$linhapro['prod_preco_promo']."</span></div>");
						}
	  
	  if ($linhapro['prod_porc_juros'] != 0) {
	  		echo "<div align='center'><br>COM JUROS de ".$linhapro['prod_porc_juros']."% </div>";
	  }
	  else { echo "<div align='center'><br>SEM JUROS</div>";
	  }
	  
	  if ($linhapro['prod_flag_frete'] == "N") {
	  		echo "<div align='center'><br><span class='red'>FRETE GRÁTIS</span></div>"; 
	  }
  ?>
<br /><div align="right">
<a class="classe1" href="seleciona_produto.php?prod_cod=<?=base64_encode($prod_cod)?>"><span class='red'>+ Detalhes</span></a></div>
</p>
<div align="center">
  <? }  ?>
</div>
</div>