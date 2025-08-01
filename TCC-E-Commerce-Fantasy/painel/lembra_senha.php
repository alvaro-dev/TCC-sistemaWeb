<link href="css_senha.css" rel="stylesheet" type="text/css" />
<?PHP 
$email = $_POST["email"];

#Banco de Dados  
require("conexao.php");

$sqlemail = mysql_query("select email from adm where adm.email = '$email'"); 
$registros = mysql_num_rows($sqlemail); 

if($registros ==0) 
echo"<div align='center'><span class='style3'><br><br><br> Atenção !<br>
Este Email não foi  cadastrado<br></span>" ;

else{ 

$sql="SELECT * FROM adm where adm.email='$email'";
$verifica=mysql_query($sql) or die ("problema na inserção");
$linha = mysql_fetch_array($verifica);

$nome = $linha["nome"] ;
$login = $linha["login"] ;
$senha = $linha["senha"] ;


// Email
$assunto = " Solicidação de Senha ";
$site = "Fantasy E-Commerce"; #nome do site
$url_site = "http://www.fantasy.com.br"; #Endereço do seu site
$email_site = "alvaroluiz_rocha@yahoo.com.br"; #e-mail do site
#############################
# Não mexa nestas variaveis #
#############################
$html = "Content-Type: text/html; charset=iso-8859-1\n";
$html.="From:SHOW DE LUZ <adm@showdeluz.com.br>\n";
####################################
# $mem = Mensagem  #
####################################
$men = "<div align=left><br>
<style type='text/css'>
<!--
.style1 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 10px;
}
-->
</style>
  <table width=600 border=0>
    <tr>
      <td width='18%' align='left'>
        <div align='left'></div>
      <div align='left'></div></td>
    </tr>
    <tr>
      <td align='left'><p align='left' class='titulos'>Segue abaixo seu Login e Senha de administração do site Show de Luz</p>
        <p class='titulo'>	 Nome: $nome   <br>
							 Login: $login <br>
						 	 Senha: $senha	<br>
						 
						    </p>
        <p class='style3'>Atenciosamente: Equipe $site<br>
            Visite: $url_site</p></td>
    </tr>
  </table>
</div>";
mail($email,$assunto, $men, $html);

echo"<p align='center' span class='branco'><br><br>Sua senha foi enviado para seu e-mail.<br>

Atenciosamente: Equipe $site<br>
<a href=$url_site target='_blank'>www.fantasy.com.br</a>  </p> ";
  
}
?>
