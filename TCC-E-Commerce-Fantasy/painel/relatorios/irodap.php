<?
//Rodapé
echo "
<center>
\n<table>\n
\n<tr>
<td align='right'>Página <b>";

$ce1 = "select * from produtos";

$re1 = mysql_query($ce1)
			or die("Erro na Consulta da Tabela PRODUTOS: ". mysql_error());

$nr_total = mysql_affected_rows(); //conta linhas existentes da query

$paginas = Round($nr_total / $qtd_lote + 0.4); //gera contador de páginas

for($i=1;$i<=$paginas;$i++){
 if ($i == 1){
 	$vl = 0;
 }else if($i == 2){
 	$vl = $qtd_lote;
 }else if(($i == $paginas) and ($qtd_lote % 2 == 1)){
 	$vl = $vl + $qtd_lote;
 }else if($qtd_lote % 2 == 0){
 	
	if ($i % 2 == 0){
	$vl = $qtd_lote + $i;
	}else $vl = $qtd_lote + $i - 1;
	
 }else if($qtd_lote % 2 == 1){
	
	if ($i % 2 == 1){
		$vl = $qtd_lote + $i - 2;
	}else $vl = $qtd_lote + $i - 2;

 } 
 echo "<a href='$url?ini=$vl&op=1'>".$i."</a> | ";
}

echo "
</b> de <b>".$paginas."</b></td></tr>\n
\n</table>\n
</center>";
?>