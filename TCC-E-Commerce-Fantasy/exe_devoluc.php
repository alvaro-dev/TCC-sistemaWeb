<?
session_start();

//echo "cliente:".$_SESSION["cli_cod"]."<br>";

include("includes/conexao.php");// usar conector do banco

$tipo = $_POST['tipo'];
$nome = $_POST['nome'];
$cli_cod = $_SESSION["cli_cod"];//alterar para sessao
$email = $_POST['email'];
$tel = $_POST['tele'];
$numero = $_POST['num'];
$numero1 = $_POST['num1'];
$flag = $_POST['flagdev1'];
$mot1 = $_POST['moti1'];

// isert na tabela de troca e devoluçoes TDPROD

$sql = "INSERT INTO tdprodutos
(	td_tipo,
	td_nome,
	td_clicod,
	td_email,
	td_tel,
	td_numped,
	td_codprod,
	td_flagconf,
	td_mot2)
	VALUES
(	'$tipo',
	'$nome',
	'$cli_cod',
	'$email',
	'$tel',
	'$numero',
	'$numero1',
	'$flag',
	'$mot1')"; //insere os campos na tabela

mysql_query($sql) or die ("problema na inserção da solicitação da devolucao do produto");
echo"<div align='center'><span class='style2'><p align='center' class='titulo'>Solicitação realizada com sucesso!</p>
<p align='center' class='titulo'>Aguarde a anáise de sua solicitação pelo departamento de vendas.</p>
  <p align='center' class='titulo'>Atenciosamente, Equipe Fantasy</p>
  </span>
<span class='style2'>Clique <a href='central_atend.php?opcao=3' target='_self'>VOLTAR</a> para solicitar a devolução de outro produto.</span></div>";
?>