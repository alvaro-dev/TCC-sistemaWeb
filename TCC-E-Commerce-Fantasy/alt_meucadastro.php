<?
// Toda página q trabalhe com session é preciso do session_start no topo 
session_start(); 
// Percebem que já uso as variáveis com as novas atribuições $_POST 

// Conectando 
include("includes/conexao.php");

$opc = $_POST['opc'];
$cod = $_SESSION["cli_cod"];

if ($opc == 1) {

	$nome = $_POST['nome_razao'];
	$cpf = $_POST['cpf_cnpj'];
	$rg = $_POST['ie_rg'];
	$dt_nasc = $_POST['datanascimento'];
	$email = $_POST['email_acesso'];
	$emailsec = $_POST['email_secundario'];
	$flagprom = $_POST['flagEnviarPromocao'];
	$end = $_POST['endereco'];
	$num = $_POST['numero'];
	$compl = $_POST['complemento'];
	$bairro = $_POST['bairro'];
	$cid = $_POST['cidade'];
	$est = $_POST['estado'];
	$cep = $_POST['cep'];
	$tel1 = $_POST['telefone_1'];
	$tel2 = $_POST['telefone_2'];
	
	$sqlemail = mysql_query("select cli_email from clientes where cli_email = '$email'"); 
	$registros = mysql_num_rows($sqlemail); 

	if($registros >=2) {
		echo"<div align='center'><span class='style2'>Atencao!<br>
			Este email ja cadastrado por outro usuario<br></span>
			<span class='style2'><a href='cadastro.php' target='_self'>Favor cadastrar outro?</a></span></div>";

	}
	else{

	$sql = "UPDATE clientes	
			SET cli_nome = '$nome',cli_email = '$email',cli_email_sec = '$emailsec',cli_cpf = 		'$cpf',cli_rg = '$rg',cli_dt_nasc = '$dt_nasc',cli_tel1 = '$tel1',cli_tel2 = '$tel2',cli_end = '$end',cli_num ='$num',cli_compl = '$compl',cli_bairro = '$bairro',cli_cep = '$cep',cli_cid = '$cid', cli_est = '$est',cli_flag_env_prom = '$flagprom'
	 	WHERE cli_cod = $cod"; //Altera os campos na tabela		
		/*,cli_senha = '$senha',cli_dica_senha = '$dica'*/
		
		mysql_query($sql) or die ("Ocorreu um Problema na Alteração de seu cadastro. Por favor, entre em contato com o administrador do site.");

//Selecionando a alteração
	$sql1 = "SELECT * FROM clientes where cli_cod = $cod"; 
	$resultado1=mysql_query ($sql1) or die (" Problema na consulta ");
	$linha1 = mysql_fetch_object ( $resultado1 );
	$existe1 = mysql_num_rows($resultado1); 

// Testando a senha. Se estiver OK vai ser resultado 1... 
		if ($existe1 == 1) { 
		
			$_SESSION["cli_cod"] =  $cod;
			$_SESSION["cli_cpf"] =  $cpf;
			$_SESSION["cli_rg"] =  $rg;
			$_SESSION["cli_nome"] =  $nome;
			$_SESSION["cli_dt_nasc"] =  $dt_nasc;
			$_SESSION["cli_tel1"] =  $tel1;
			$_SESSION["cli_tel2"] =  $tel2;
			$_SESSION["cli_email"] =  $email;
			$_SESSION["cli_email_sec"] =  $emailsec;
			$_SESSION["cli_end"] =  $end;
			$_SESSION["cli_num"] =  $num;
			$_SESSION["cli_compl"] =  $compl;
			$_SESSION["cli_bairro"] =  $bairro;
			$_SESSION["cli_cep"] =  $cep;
			$_SESSION["cli_cid"] =  $cid;
			$_SESSION["cli_est"] =  $est;
			$_SESSION["cli_flag_env_prom"] =  $flagprom;	
			$_SESSION["dtlog"] = date("d-m-Y");
			$_SESSION["hrlog"] =  date("H");
			$_SESSION["minlog"] =  date("i");
		}

	echo"<div align='center'><span class='style2'><p align='center' class='titulo'>Obrigado!</p>
<p align='center' class='titulo'>Seu  cadastro foi alterado com sucesso.</p>
  <p align='center' class='titulo'>Atenciosamente,</p>
  </span>
<span class='style2'><a href='index.php' target='_self'>Continuar</a></span></div>";
	}
	

}
else if ($opc == 2) {

	$sen = md5($_POST['sen']);
	$senha = md5($_POST['senha']);
	$dica = $_POST['dica_senha'];
	
	$sqlemail = mysql_query("select cli_senha from clientes where cli_senha = '$sen'"); 
	$registros = mysql_num_rows($sqlemail); 

	if($registros == 0) {
		echo"<div align='center'><span class='style2'>Atencao!<br>
			A sua Senha antiga é Inválida. Volte e digite a senha correta.<br></span>
			<span class='style2'><a href='meucadastro.php?opcao=2' target='_self'>Favor digitar o senha correta?</a></span></div>";

	}
	else{

	$sql = "UPDATE clientes	
			SET cli_senha = '$senha',cli_dica_senha = '$dica' 
			WHERE cli_cod = $cod"; //Altera os campos na tabela		
		
		mysql_query($sql) or die ("Ocorreu um Problema na Alteração de seu cadastro. Por favor, entre em contato com o administrador do site.");

//Selecionando a alteração
	$sql1 = "SELECT * FROM clientes where cli_cod = $cod"; 
	$resultado1=mysql_query ($sql1) or die (" Problema na consulta ");
	$linha1 = mysql_fetch_object ( $resultado1 );
	$existe1 = mysql_num_rows($resultado1); 

	echo"<div align='center'><span class='style2'><p align='center' class='titulo'>Obrigado!</p>
<p align='center' class='titulo'>Sua senha foi alterada com sucesso.</p>
  <p align='center' class='titulo'>Atenciosamente,</p>
  </span>
<span class='style2'><a href='index.php' target='_self'>Continuar</a></span></div>";
	}
	
}
else {
echo"<div align='center'><span class='style2'><p align='center' class='titulo'>Pagina Invélida</p>
<p align='center' class='titulo'>Voltar.</p>
  <p align='center' class='titulo'>Atenciosamente, Web Master.</p>
  </span>
<span class='style2'><a href='index.php' target='_self'>Voltar</a></span></div>";
}
?>