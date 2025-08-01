<?
// Toda página q trabalhe com session é preciso do session_start no topo 
session_start(); 
// Percebem que já uso as variáveis com as novas atribuições $_POST 

$email_acesso = $_POST['email_acesso']; 
$senha = md5($_POST['senha']);
//echo "senha: $senha"; 
// Conectando 
include("includes/conexao.php");

// Executando a query 
$sql = "SELECT * FROM clientes where cli_email = '$email_acesso' and cli_senha='$senha'"; 
$resultado=mysql_query ($sql) or die (" Problema na consulta ");
$linha = mysql_fetch_object ( $resultado );
$existe = mysql_num_rows($resultado); 

mysql_close(); 
// Testando a senha. Se estiver OK vai ser resultado 1... 
if ($existe == 1) { 
	
	//iniciando a sessão
	session_start();
	
	// registrando a session 
	session_register("cli_cod");
	session_register("cli_cpf");
	session_register("cli_rg");
	session_register("cli_nome");
	session_register("cli_dt_nasc");
	session_register("cli_tel1");
	session_register("cli_tel2");	
	session_register("cli_email");		
	session_register("cli_email_sec");			
	session_register("cli_senha");	
	session_register("cli_dica_senha");	
	session_register("cli_end");	
	session_register("cli_num");	
	session_register("cli_compl");
	session_register("cli_bairro");		
	session_register("cli_cep");
	session_register("cli_cid");
	session_register("cli_est");	
	session_register("cli_flag_env_prom");
	session_register("dtlog");
	session_register("hrlog");
	session_register("minlog");
	
	$_SESSION["cli_cod"] =  $linha->cli_cod;
	$_SESSION["cli_cpf"] =  $linha->cli_cpf;
	$_SESSION["cli_rg"] =  $linha->cli_rg;
	$_SESSION["cli_nome"] =  $linha->cli_nome;
	$_SESSION["cli_dt_nasc"] =  $linha->cli_dt_nasc;
	$_SESSION["cli_tel1"] =  $linha->cli_tel1;
	$_SESSION["cli_tel2"] =  $linha->cli_tel2;
	$_SESSION["cli_email"] =  $linha->cli_email;
	$_SESSION["cli_email_sec"] =  $linha->cli_email_sec;
	$_SESSION["cli_senha"] =  $linha->cli_senha;
	$_SESSION["cli_dica_senha"] =  $linha->cli_dica_senha;
	$_SESSION["cli_end"] =  $linha->cli_end;
	$_SESSION["cli_num"] =  $linha->cli_num;
	$_SESSION["cli_compl"] =  $linha->cli_compl;
	$_SESSION["cli_bairro"] =  $linha->cli_bairro;
	$_SESSION["cli_cep"] =  $linha->cli_cep;
	$_SESSION["cli_cid"] =  $linha->cli_cid;
	$_SESSION["cli_est"] =  $linha->cli_est;
	$_SESSION["cli_flag_env_prom"] =  $linha->cli_flag_env_prom;	
	$_SESSION["dtlog"] = date("d-m-Y");
	$_SESSION["hrlog"] =  date("H");
	$_SESSION["minlog"] =  date("i");
	 
	// tenho que redirecioná-la para outra página para poder usar a session... 
	echo "<script>
		  	window.self.parent.location.href='index.php';
		  </script>";
} else { 
	//login ou senha errada? Retorna pra index 
	echo "<script>
		  	window.self.parent.location.href='login.php?erro=1';
		  </script>";
} 
?>