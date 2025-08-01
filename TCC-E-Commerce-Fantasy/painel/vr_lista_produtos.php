<?
include("conexao.php");

$url ="r_lista_produtos.php"; //link para a página do próprio relatório
$titulo = "Lista Produtos"; // Titulo do Relatório
$imagem = "pena.jpg"; // Imagem de Logo da Empresa
$cor = "#D9E6F4"; // Cor do relatório
$qtd_lote = 10; //limite de dados por página do relatório
$paginas = 0; // variável que conta páginas existentes

if ($_GET['op'] == 1){
$inicio = $_GET['ini'];
}
else $inicio = 0;
?>

<html>
<head>
<title><? $titulo_site ?></title>
<STYLE>
TD {
FONT-FAMILY: Arial;
FONT-SIZE: 10pt;
HEIGHT: 15pt;
padding:6px;
margin:2px;
/*TEXT-ALIGN: center*/
}
</STYLE>
</head>
<body>
<? //CABEÇALHO
include("icabec.php");

//CORPO
// Nome dos Campos a serem exibidos
echo "
<table border='0' cellspacing='1' cellpadding='0' width='770'>
<tr>
<th width='50'  height='20' bgcolor='#7BA8D9'><small><font face='Arial' color='#FFFFFF' align='left'>Código</font></small></th>
<th width='70' height='20' bgcolor='#7BA8D9'><small><font face='Arial' color='#FFFFFF' align='left'>Nome</font></small></th>
<th width='80'  height='20' bgcolor='#7BA8D9'><small><font face='Arial' color='#FFFFFF' align='left'>Peso</font></small></th>
<th width='80'  height='20' bgcolor='#7BA8D9'><small><font face='Arial' color='#FFFFFF' align='left'>Quantidade</font></small></th>
<th width='80'  height='20' bgcolor='#7BA8D9'><small><font face='Arial' color='#FFFFFF' align='left'>Preço</font></small></th>
</tr>
";

##############Select do Relatório#######################################

//variavel muda cor da linha do relatorio se tiver valor positivo
$mudarcor = 0; //mudar cor de relevo do relatorio

$ce = "select * from produtos limit $inicio,$qtd_lote";
			//$consulta = "select * from frete where f_desc = '".$_GET['valor']."'";
$re = mysql_query($ce)
		or die("Erro na Consulta da Tabela PRODUTOS: ". mysql_error());

while($le = mysql_fetch_assoc($re))
{

$mudarcor = $mudarcor + 1;

if ($mudarcor % 2 != 0){

echo "
<tr>
<td align='left'>".$le['prod_cod']."</td>
<td align='left'>".$le['prod_nome']."</td>
<td align='right'>".$le['prod_peso']."</td>
<td align='right'>".$le['prod_qdt_estoq']."</td>
<td align='right'>".$le['prod_preco']."</td>
</tr>
";
}
else {
echo "
<tr bgcolor='".$cor."'>
<td align='left'>".$le['prod_cod']."</td>
<td align='left'>".$le['prod_nome']."</td>
<td align='right'>".$le['prod_peso']."</td>
<td align='right'>".$le['prod_qdt_estoq']."</td>
<td align='right'>".$le['prod_preco']."</td>
</tr>
";
} //fim do if
} //fim do while

########FIM DO select ##################################################

echo "</table>";
// Fim do corpo do relatorio

//rodape
include("irodap.php");
?>

</body>
</html>