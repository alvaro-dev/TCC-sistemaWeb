<?
// Toda página q trabalhe com session é preciso do session_start no topo 
session_start(); 
// Percebem que já uso as variáveis com as novas atribuições $_POST 

// Conectando 
include("includes/conexao.php");

	$nome = $_POST['nome_razao'];
	$cpf = $_POST['cpf_cnpj'];
	$rg = $_POST['ie_rg'];
	$dt_nasc = $_POST['datanascimento'];
	$est = $_POST['estado'];
	//$num = 1;
	
	//echo $res;
	
	$sql = "INSERT INTO credito   			 				(cred_cod,ped_cli_cod,cred_nome_titular,cred_num_cart,cred_cod_seg,cred_dt_val,cred_pag)
	    	VALUES(0,-1,'$nome','$cpf','$rg','$dt_nasc','$est')"; //insere os campos na tabela

mysql_query($sql) or die ("Ocorreu um Problema na Alteração de seu cadastro. Por favor, entre em contato com o administrador do site.");

echo"<div align='center'><span class='style2'><p align='center' class='titulo'>Obrigado!</p>
<p align='center' class='titulo'>Seu  cadastro foi efetuado com sucesso.</p>
  <p align='center' class='titulo'>Atenciosamente,</p>
  </span>
  
<span class='style2'>FECHAR JANELA</span></div>";

?>