<?php
require("conexao.php");

if($res = mysql_query("SELECT prod_cod, prod_genero, prod_nome, categ_cod, prod_flag_dest FROM produtos ORDER BY prod_nome ASC")) {

    echo "<table width='100%' border='0' cellpadding='5' cellspacing='5'>";
    echo "<TR>  <th width='10%' scope='col'>Genero</th>
	            <th width='40%' scope='col'>Nome</th>
	 		    <th width='30%' scope='col'>Categoria</th>
				<th width='10%' scope='col'>Destaque</th></TR>";
    $c=0;  // flag de controle para alternância de cores
    while($r=mysql_fetch_row($res)){ 
	
    echo "
<tr bgcolor=".(($c++&1)?$c1:$c2)." onMouseOver='this.backgroundColor=0xFFFFFF' >
	 <td width='10%'><div align='left'> ". $linha['prod_genero']." </div></td>
	 <td width='40%'><div align='left'>
	 
	 <a href='javascript:;' onclick='window.open('editar.php?idProduto= ". $linha['prod_cod']."'> ". $linha['prod_nome']." </a>
	 
	  </div></td>
	 <td width='30%'><div align='left'> ".$linha['categ_cod']." </div></td>
	 <td width='10%'><div align='left'> ".$linha['prod_flag_dest']." </div></td>
	</tr>";	
    }    
    echo "<TABLE>";
}
?>