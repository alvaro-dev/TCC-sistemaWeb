<? 	
session_start();

include ("includes/conexao.php"); 
include ("includes/configpag.php");

$pagina = $_GET['pagina'];

if (!isset($pagina)) {
$selecionado = $_GET['categ_cod'];
//echo "BUSCAR PELA CATEGORIA: $selecionado";
}
else{
	//echo "PAG: $pagina ";
	$selecionado = $_GET['criterio'];
	//echo "CODIGO DA CATEGORIA: $selecionado";
}
?>
<head>
<link href="css/css.css" rel="stylesheet" type="text/css" />
</head>

<body>
<div id="centralizar_site">
<table width="100%" border="0"  cellpadding="0" cellspacing="5" >
  <tr>
    <td colspan="3" scope="row"> <?php include("includes/topo.php") ?> </td>
  </tr>
  <tr>
    <td width="180" valign="top" scope="row"><?php include("includes/categorias.php") ?></td>
    <td valign="top">
	<!--- *** Resultado *** --->  
<?
################################################## 
/*VARIÁVEIS PARA CONFIGURAÇÃO*/ 
$cols = 3; //Número de Colunas que serão exibidas 
$tabela = "produtos"; // tabela de origem dos dados 
$produto = "prod_cod"; // campo da tabela "$tabela" que será exibido 
$nome = "prod_nome"; // campo da tabela "$tabela" que será exibido 
$imagem = "prod_img_princ"; // campo da tabela "$tabela" que será exibido 
################################################## 
$query="select * from produtos where categ_cod LIKE '%$selecionado%'";
$total_reg = "6"; // n&uacute;mero de registros por p&aacute;gina
// Se a p&aacute;gina n&atilde;o for especificada a vari&aacute;vel "pagina" tomar&aacute; o valor 1 (isso evita de exibir a p&aacute;gina 0 de in&iacute;cio)
if (!$pagina) {
    $pc = "1";
} else {
    $pc = $pagina;
}
// Vamos determinar o valor inicial das buscas limitadas.
$inicio = $pc - 1;
$inicio = $inicio * $total_reg; 
echo mysql_error(); 
 
$limite = mysql_query("$query LIMIT $inicio,$total_reg");
$todos = mysql_query("$query");
$tr = mysql_num_rows($todos); // verifica o número total de registros
$tp = $tr / $total_reg; // verifica o número total de páginas
$x = 1; 

// vamos criar a visualiza&ccedil;&atilde;o
####################################################
if($tr == 0) { 
echo "Nenhum Registro foi encontrado"; 
} else { 
echo"<b> $tr </b> Registro(s) encontrados";

echo("<table width='510' cellspacing='5' cellpadding='0' border='0' class='borda'> "); 
while ($ver = mysql_fetch_array($limite)){
   	$pro=($ver[$produto]); 
	$nom=($ver[$nome]); 
    $img=($ver[$imagem]); 
    if($x == 1){
        echo "<tr>"; 
    } 
     echo "<td valign='baseline' width='32%' style='border: solid 1px #ffffff'>
	 <div align='center' class='link_categorias'>
	 	<br>Código Ref.: $pro</br></br>
	 </div>
	 <div align='center'><a href=seleciona_produto.php?prod_cod=".base64_encode($pro)."><img src=painel/imagens/p/$img ></a>
	 <br>$nom</div>
	 <div align='center'>
	 <br>Preço: <b> "; 
	 					if ($ver['prod_preco_promo'] == 0) {
							echo "R$ ".$ver['prod_preco']." </div>"; 
						}
						else { echo(" De &nbsp;<STRIKE>R$ ".  $ver['prod_preco']. " </STRIKE><br />
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
									 Por 
 							  	<span class='red'>R$ ". $ver['prod_preco_promo']. " </span> </div>");
						}
	  
	  if ($ver['prod_porc_juros'] != 0) {
	  		echo "<div align='center'><br>COM JUROS de ".$ver['prod_porc_juros']."% </div>";
	  }
	  else { echo "<div align='center'><br>SEM JUROS</div>";
	  }
	  
	  if ($ver['prod_flag_frete'] == "N") {
	  		echo "<div align='center'><br><span class='red'>FRETE GRÁTIS</span></div>"; 
	  }
	  ?>
	  <br /><div align="right">
<a class="classe1" href="seleciona_produto.php?prod_cod=<?=base64_encode($pro)?>"><span class='red'>+ Detalhes</span></a></div>
	  <? 
	  echo " </td>";
	 
    if($x == $cols){ 
        echo "</tr>"; 
        $x = 0; 
    } 
    $x++; 
} 
if($x != $cols && $x != 1){ 
    echo "</tr>"; 
    $x = 0; 
} 
echo("</table>"); 

echo"</br></br>"; 

// agora vamos criar os bot&otilde;es "Anterior e pr&oacute;ximo"
/*
echo("<table>
		<td align='right'>
			<a href='seleciona_categoria.php?pagina=$pc+1&categ_cod=$selecionado'>
				<img src='img/prev.gif' width='48' height='48' />
			</a><
		/td>
		<td align='right'>
			<a href='seleciona_categoria.php?pagina=$pc&categ_cod=$selecionado'>
				<img src='img/next.gif' width='81' height='43' />
			</a>
		</td>
	  </table>");
*/ //PAGINACAO CONCLUIDA

echo"</br></br>"; 

if ($tp> 1){
    for ($i = 1; $i <= $tp; $i++){
       if ($pagina == $i)
          //se mostro o índice da página atual, não coloco link
          echo $pagina . " ";
       else
          //se o índice não corresponde com a página mostrada atualmente, coloco o link para ir a essa página
          echo "<a href='seleciona_categoria.php?pagina=" . $i . "&criterio=" . $selecionado . "'>" . $i . "</a> ";
    }
}
}
?>				
<!--- *** Fim Resultado *** --->	</td>

	<td width="180" valign="top" ><? 	include ("includes/direita.php"); ?></td>
  </tr>
  <tr>
    <td colspan="3" scope="row"><? 	include ("includes/rodape.php"); ?></td>
  </tr>
</table>
</div>
</body>