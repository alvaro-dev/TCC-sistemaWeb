<?php
header("Content-Type: text/html; charset=ISO-8859-1",true);
include("../includes/conexao.php");
//Sentença sql, não use limit aqui, o script de paginação irá tratar para você
$_pagi_sql = "SELECT prod_cod, prod_nome, prod_preco FROM produtos order by prod_cod";
/*$_pagi_sql = "SELECT cli_cod, cli_nome, cli_tel1 FROM clientes order by cli_nome";*/

//Estas variaveis são opcionais
$_pagi_cuantos = 2;            //quantidade de registros por pagina
$_pagi_nav_num_enlaces = 3;// aqui você escolha a quantidade
$_pagi_nav_anterior = "anterior";    //string para anterior
$_pagi_nav_siguiente = "seguinte";    //string para seguinte
$_pagi_nav_primera = "primeira";    //string para primeira
$_pagi_nav_ultima = "última";        //string para última
$_pagi_nav_estilo = "paginacao";    //aqui é a classe do CSS para a barra de paginação

//requeremos o arquivo que realiza todo o processo de paginação
require_once("paginator.inc.php");

//criamos uma tabela para organizar um pouco mais os dados, os adeptos do tableless que me perdoe rsrsr
echo "<table border=\"0\" cellpadding=\"3\" cellspacing=\"3\">";
echo "<tr bgcolor=\"#DDDDDD\"><th>Nome</th><th>Sobrenome</th><th>Fone</th>";
while($l = mysql_fetch_array($_pagi_result)){
    $nome        = ucfirst($l[0]);
    $sobrenome    = ucfirst($l[1]);
    $fone        = ucfirst($l[2]);
    echo "<tr bgcolor=\"#EEEEEE\"><td>$nome</td><td>$sobrenome</td><td>$fone</td>";
}
echo "</table>";

//incluimos a paginação
echo"<p>".$_pagi_navegacion."</p>";
?>