<?
include ("includes/conexao.php");

$cod = $_GET['prod_cod'];

$sql_produto= " select prod_img_princ from produtos where prod_cod = '$cod' "; 
$resultado_produto = mysql_query($sql_produto) or die(mysql_error());
$linhaproduto = mysql_fetch_array($resultado_produto);
?>

<!--
Exemplo de Menu com Abas
Andreia_Sp - http://scriptbrasil.com.br/forum/index.php?showuser=7818
2007
-->

<style>
.div
{
font-family: verdana;
font-size: 11px;
border:1px solid #000000;
width:300px;
height: 200px;
}

td
{
font-family: verdana;
font-size: 11px;
}
</style>

<script>
function AbreAba(nome_div)
{
var total_divs = document.getElementsByTagName('div').length;
var div = "";
var td = "";

for (var i=1; i < total_divs+1; i++)
{
div = "div"+i;
td = "td"+i;
document.getElementById(div).style.display = "none"; 
document.getElementById(td).style.backgroundColor = "";
document.getElementById(div).className="div"; 

if (div == nome_div)
{
document.getElementById(nome_div).style.display = "block"; 
document.getElementById(td).style.backgroundColor = "#CCCCCC";
}
}
}
</script>

<body onload="AbreAba('div1')">
<table border="1" width="300" cellspacing="0" bordercolordark="#000000">
	<tr>
		<td id="td1"><a href="#" onclick="AbreAba('div1')">Imagem 1</a></td>
		<td id="td2"><a href="#" onclick="AbreAba('div2')">Imagem 2</a></td>
		<td id="td3"><a href="#" onclick="AbreAba('div3')">Imagem 3</a></td>
	</tr>
</table>

<div id="div1"><br><br>
<div align="center" dir="ltr" title="Imagem Ampliada">
<img src='painel/imagens/g/<?=$linhaproduto['prod_img_princ']?>' border='0' style='border: solid 1px #FFFFFF' />
</div>

<div id="div2"><br><br>
INFORMAÇÕES PARA A DIV 2
</div>

<div id="div3"><br><br>
INFORMAÇÕES PARA A DIV 3
</div>
