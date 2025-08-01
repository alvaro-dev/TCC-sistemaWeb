<?
session_start(); 
// Percebem que já uso as variáveis com as novas atribuições $_POST 
// Conectando 
include("includes/conexao.php");

	$cod = $_SESSION["cli_cod"];
	$end = $_POST['endereco'];
	$num = $_POST['numero'];
	$compl = $_POST['complemento'];
	$bairro = $_POST['bairro'];
	$cid = $_POST['cidade'];
	$est = $_POST['estado'];
	$cep = $_POST['cep'];
	$tel1 = $_POST['telefone_1'];
	
	$sql = "UPDATE pedidos_cliente
			SET pedcli_tel = '$tel1',pedcli_end = '$end',pedcli_num ='$num',pedcli_compl = '$compl',pedcli_bairro = '$bairro',pedcli_cep = '$cep',pedcli_cid = '$cid', pedcli_est = '$est'
	 	WHERE cli_cod = $cod"; //Altera os campos na tabela		
		
	mysql_query($sql) or die ("Ocorreu um Problema na Alteração de seu cadastro. Por favor, entre em contato com o administrador do site.");

	echo"<div align='center'><span class='style2'><p align='center' class='titulo'>Obrigado!</p>
<p align='center' class='titulo'>Seu endereco de entrega para este pedido foi alterado com sucesso.</p>
  <p align='center' class='titulo'>Atenciosamente,</p>
  </span>
<span class='style2'><a href='index.php' target='_self'>Continuar</a></span></div>";
?>