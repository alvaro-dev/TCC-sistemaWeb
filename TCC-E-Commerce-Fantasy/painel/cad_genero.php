<?php 
require("conexao.php");

$genero = $_POST['categoria'];
$categoria = $_POST['idCategoria'];
$desc = $_POST['descricao'];
//echo $genero;
//echo $categoria;

$sql="insert into generos (cated_cod,g_desc,g_inf) values ('$categoria','$genero','$desc')";

mysql_query($sql) or die ("problema na inserção no cadastro de categorias");

echo" <br><br><br><br><div align='center'><span class='style1'>Dados cadastrados com sucesso!!<br>
<br>Cadastrado do Gênero: $genero referente à Categoria do Código: $categoria.<br><br>
<a href='javascript:history.go(-1)'><b>Voltar</b></a></span></div>
 ";
?> 
<!--<script language = 'javascript'>
location.href='cadastrar_categoria.php' 
</script>-->
