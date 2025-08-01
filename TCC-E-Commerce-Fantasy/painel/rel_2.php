<?
require("web-classes/TestaSession.php");

testaSessao();
include("chart\Includes\DBConn.php");
if (empty($_SESSION["id_adm"])){
	header("Location: painel_index.php");
}
$numero_menu = 52;//menu fazer backup
?>

<head>
<link href="css.css" rel="stylesheet" type="text/css" />
<script src="css/escreve_flash.js"></script>
<script src="Scripts/AC_RunActiveContent.js" type="text/javascript"></script>
<link href="niceforms-default.css" rel="stylesheet" type="text/css" />

<style type="text/css">
body{

position:relative;
text-align:center;
}
</style>
</head>
<body id="centralizar">
<div id="site">
<?
/*$cli = "select * from clientes";
			//$consulta = "select * from frete where f_desc = '".$_GET['valor']."'";
			$res = mysql_query($cli)
				or die("Erro na consulta da tabela empresa: ". mysql_error());
	
			while($lin = mysql_fetch_assoc($res))
			{
				echo "Código: ";
				echo $lin["cli_cod"];
				echo "<br>Nome: ";
				echo $lin["cli_nome"];
				echo "<br><br>";
			}*/

//include("chart\Relatorio_php\ArrayExample\arCombination.php");
include("includes/topo.php");
include("back/funcao_perm.php");
if ($l_permisao == '1')
{
//echo "permisao concebida";
?>

<div id="conteudo">
<form action="chart/Relatorio_php/DBExample/BasicDBExample.php" name="chart1" method="post">

	<!-- NOME DO TITULO DO GRAFICO -->
	<input type="hidden" name="Caption" id="Caption" value"NOME DO GRÁFICO"  /><br><br>
	<!-- NOME DO SUB TITULO DO GRAFICO -->
	<input type="hidden" name="subCaption" id="subCaption" value="Lista de Vendas por Forma de Pagamento" /><br><br>
	<!-- NOME DA TABELA 1 -->
	<input type="hidden" name="table1" id="table1" value="formapagamento" /><br><br>
	<!-- NOME DO CAMPO 1 DA TABELA 1 -->
	<input type="hidden" name="campo11" id="campo11" value="formpag_cod" /><br><br>
	<!-- NOME DO CAMPO 2 DA TABELA 1 -->
	<input type="hidden" name="campo12" id="campo12" value="formpag_desc" /><br><br>
	<!-- NOME DA TABELA 1 -->	
	<input type="hidden" name="table2"  id="table2"  value="pedidos_cliente" /><br><br>
	<!-- NOME DO CAMPO 1 DA TABELA 2 -->
	<input type="hidden" name="campo21" id="campo21" value="formpag_cod" /><br><br>
	<!-- NOME DO CAMPO 2 DA TABELA 2 -->
	<input type="hidden" name="campo22" id="campo22" value="formpag_cod" /><br><br>
	<!-- NOME DO CHART -->
	<input type="hidden" name="nomechart" id="nomechart" value="TituloSemEspaço" />
	<!-- TIPO DE GRÁFICO A SER GERADO -->
	<select name="tipochart" id="tipochart">
		<option value="FCF_Column3D.swf">FCF_Column3D.swf</option>
		<option value="FCF_Area2D.swf">FCF_Area2D.swf</option>
		<option value="FCF_Bar2D.swf">FCF_Bar2D.swf</option>
		<option value="FCF_Candlestick.swf">FCF_Candlestick.swf</option>
		<option value="FCF_Column2D.swf">FCF_Column2D.swf</option>
		<option value="FCF_Column3D.swf">FCF_Column3D.swf</option>
		<option value="FCF_Doughnut2D.swf">FCF_Doughnut2D.swf</option>
		<option value="FCF_Funnel.swf">FCF_Funnel.swf</option>
		<option value="FCF_Gantt.swf">FCF_Gantt.swf</option>
		<option value="FCF_Line.swf">FCF_Line.swf</option>
		<option value="FCF_MSArea2D.swf">FCF_MSArea2D.swf</option>
		<option value="FCF_MSBar2D.swf">FCF_MSBar2D.swf</option>
		<option value="FCF_MSColumn2D.swf">FCF_MSColumn2D.swf</option>
		<option value="FCF_MSColumn2DLineDY.swf">FCF_MSColumn2DLineDY.swf</option>
		<option value="FCF_MSColumn3DLineDY.swf">FCF_MSColumn3DLineDY.swf</option>
		<option value="FCF_MSLine.swf">FCF_MSLine.swf</option>
		<option value="FCF_Pie2D.swf">FCF_Pie2D.swf</option>
		<option value="FCF_Pie3D.swf">FCF_Pie3D.swf</option>
		<option value="FCF_StackedArea2D.swf">FCF_StackedArea2D.swf</option>
		<option value="FCF_StackedBar2D.swf">FCF_StackedBar2D.swf</option>
		<option value="FCF_StackedColumn2D.swf">FCF_StackedColumn2D.swf</option>
		<option value="FCF_StackedColumn3D.swf">FCF_StackedColumn3D.swf</option>		
	</select>
	
	<input type="submit" name="submit" value="Gerar Gráfico" />

</form>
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

include("includes/rodape.php");

?>
</div>
</body>