<?
include("conexao.php");

$titulo = "Lista Produtos"; // Titulo do Relatório
$imagem = "pena_vi.jpg"; // Imagem de Logo da Empresa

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
<table border='0' cellspacing='1' cellpadding='0' width='640'>
<tr>
<th width='50'  height='20' align='left'><small><font face='Arial' color='#000000' align='left'>Código</font></small></th>
<th width='100' height='20' align='left'><small><font face='Arial' color='#000000' align='left'>Nome</font></small></th>
<th width='80'  height='20' align='right'><small><font face='Arial' color='#000000' align='left'>Peso</font></small></th>
<th width='80'  height='20' align='right'><small><font face='Arial' color='#000000' align='left'>Qtd.</font></small></th>
<th width='80'  height='20' align='right'><small><font face='Arial' color='#000000' align='left'>Preço</font></small></th>
</tr>
<tr>
<th><hr></th><th><hr></th><th><hr></th><th><hr></th><th><hr></th>
</tr>
";

##############Select do Relatório#######################################
$ce = "select * from produtos";
			//$consulta = "select * from frete where f_desc = '".$_GET['valor']."'";
$re = mysql_query($ce)
		or die("Erro na Consulta da Tabela PRODUTOS: ". mysql_error());

while($le = mysql_fetch_assoc($re))
{
echo "
<tr>
<td align='left'>".$le['prod_cod']."</td>
<td align='left'>".$le['prod_nome']."</td>
<td align='right'>".$le['prod_peso']."</td>
<td align='right'>".$le['prod_qdt_estoq']."</td>
<td align='right'>".$le['prod_preco']."</td>
</tr>
";
} //fim do while
########FIM DO select ##################################################

echo "</table>";
// Fim do corpo do relatorio
?>

</body>
</html>