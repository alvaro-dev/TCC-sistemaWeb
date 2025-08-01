<?php 
require("conexao.php");

$categoria = $_POST['categoria'];
$desc = $_POST['descricao'];

$sql="insert into categorias (categ_desc,categ_inf) values ('$categoria','$desc')";

mysql_query($sql) or die ("problema na inserção no cadastro de categorias");

echo" <br><br><br><br><div align='center'><span class='style1'>Dados cadastrados com sucesso<br>
<a href='javascript:history.go(-1)'><b>Voltar</b></a></span></div>
 ";
?> 
<!--<script language = 'javascript'>
location.href='cadastrar_categoria.php' 
</script>-->
