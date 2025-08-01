<?
include ("includes/conexao.php"); //aqui inserimos as váriaveis da página de configuração

	$nome = $_POST['nome_razao'];
	$cpf = $_POST['cpf_cnpj'];
	$rg = $_POST['ie_rg'];
	$dt_nasc = $_POST['datanascimento'];
	$email = $_POST['email_acesso'];
	$emailsec = $_POST['email_secundario'];
	$flagprom = $_POST['flagEnviarPromocao'];
	$senha = md5($_POST['senha']);
	$dica = $_POST['dica_senha'];
	$end = $_POST['endereco'];
	$num = $_POST['numero'];
	$compl = $_POST['complemento'];
	$bairro = $_POST['bairro'];
	$cid = $_POST['cidade'];
	$est = $_POST['estado'];
	$cep = $_POST['cep'];
	$tel1 = $_POST['telefone_1'];
	$tel2 = $_POST['telefone_2'];

//echo "senha: $senha <br />";

/*echo "Name: $_POST[nome] <br />";
echo "Nome: $nome <br />";
echo "Nome: $rg <br />";
echo "Nome: $cpf <br />";
echo "Nome: $dt_nasc <br />";
echo "Nome: $end <br />";
echo "Nome: $compl <br />";
echo "Nome: $num <br />";
echo "Nome: $cid <br />";
echo "Nome: $est <br />";
echo "Nome: $bairro <br />";
echo "Nome: $senha <br />";
echo "Nome: $email <br />";
echo "Nome: $emailsec <br />";
echo "Nome: $dica <br />";
echo "Nome: $cep <br />";
echo "Nome: $tel1 <br />";
echo "Nome: $tel2 <br />";
echo "Nome: $flagprom <br />";
*/
$sqlemail = mysql_query("select cli_email from clientes where cli_email = '$email'"); 
$registros = mysql_num_rows($sqlemail); 

if($registros >=1) {
echo"<div align='center'><span class='style2'>Atencao!<br>
Este email ja se encontra cadastrado em nossa base de dados. <br>
Favor Cadastrar outro email?<br></span>";

print "<font color=\"#000000\"><span class='style2'><br>Clique em <a href=\"javascript:history.back(-1);\">Voltar</a></span> para corrigir.";
}
else{

 $sql = "INSERT INTO clientes (cli_cod,cli_nome,cli_email,cli_email_sec,cli_senha,cli_dica_senha,cli_cpf,cli_rg,cli_dt_nasc,cli_tel1,cli_tel2,cli_end,cli_num,cli_compl,cli_bairro,cli_cep,cli_cid,cli_est,cli_flag_env_prom) VALUES(0,'$nome','$email','$emailsec','$senha','$dica','$cpf','$rg','$dt_nasc','$tel1','$tel2','$end','$num','$compl','$bairro','$cep','$cid','$est','$flagprom')"; //insere os campos na tabela

mysql_query($sql) or die ("problema na inserção");
echo"<div align='center'><span class='style2'><p align='center' class='titulo'>Obrigado!</p>
<p align='center' class='titulo'>Seu  cadastro foi efetuado com sucesso.</p>
  <p align='center' class='titulo'>Atenciosamente, Equipe Fantasy</p>
  </span>
<span class='style2'>Clique <a href='index.php' target='_self'>aqui para Continuar</a></span></div>";

}

?>