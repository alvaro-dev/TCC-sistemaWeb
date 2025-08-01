<?

// Toda página q trabalhe com session é preciso do session_start no topo 
session_start(); 
// Percebem que já uso as variáveis com as novas atribuições $_POST 

$login = $_POST['login']; 
//$senha = md5($_POST['senha']); proximo passo faze cadastro de admnistrador
$senha = $_POST['senha'];
//echo "login: $login <br>";
//echo "senha: $senha";

// Conectando 
include("conexao.php");

// Executando a query 
$sql = "SELECT * FROM adm where login='$login' and senha='$senha'"; 
$resultado=mysql_query ($sql) or die (" Problema na consulta ");
$linha = mysql_fetch_object ( $resultado );
$existe = mysql_num_rows($resultado); 

mysql_close(); 
// Testando a senha. Se estiver OK vai ser resultado 1... 
if ($existe == 1) { 
	
	// registrando a session 
	session_register("id_adm");
	session_register("administrador");
	session_register("login");
	session_register("email");
	session_register("tipo_perm");
	session_register("horalogado");
	session_register("minutologado");
	
	$_SESSION["id_adm"] =  $linha->adm_cod;
	$_SESSION["administrador"] =  $linha->nome;
	$_SESSION["login"] =  $linha->login;
	$_SESSION["email"] =  $linha->email;
	$_SESSION["tipo_perm"] =  $linha->tipo_perm;
	$_SESSION["datalogado"] = date("d-m-Y");
	$_SESSION["horalogado"] =  date("H");
	$_SESSION["minutologado"] =  date("i");
	 
	// tenho que redirecioná-la para outra página para poder usar a session... 
    echo "<script>
		  	window.self.parent.location.href='painel_index.php';
		  </script>";
} else { 
	//login ou senha errada? Retorna pra index 
	echo "<script>
		  	window.self.parent.location.href='index.php?erro=1';
		  </script>"; 
} 

?>
