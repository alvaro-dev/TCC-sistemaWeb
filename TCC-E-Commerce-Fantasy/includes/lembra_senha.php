<link href="../css/css_senha.css" rel="stylesheet" type="text/css" />
<?PHP 

#Banco de Dados  
include("conexao.php");

$email = $_POST['email'];

$sqlemail = mysql_query("select cli_email from clientes where cli_email = '$email'"); 
$registros = mysql_num_rows($sqlemail); 

if($registros ==0) 
echo"<div align='center'><span class='style3'><br><br><br> Atencao !<br>
Este Email não foi cadastrado<br></span>" ;

else{ 

$sql="SELECT * FROM clientes where cli_email='$email'";
$verifica=mysql_query($sql) or die ("problema na inserção");
$linha = mysql_fetch_array($verifica);

$cliente = $linha["cli_nome"] ;
$senha = $linha["cli_senha"] ;

// Email
$assunto = " Solicidação de Senha ";
//$site = "Fantasy E-Commerce"; #nome do site
//$url_site = "www.fantasy.com"; #Endereço do seu site
//$email_site = "alvaroluiz_rocha@yahoo.com.br"; #e-mail do site
#############################
# Não mexa nestas variaveis #
#############################
$html = "Content-Type: text/html; charset=iso-8859-1\n";
$html.="From:Web Loja <alvaroluiz_rocha@yahoo.com.br>\n";
####################################
# $mem = Mensagem  #
####################################
$men = "<div align=center><br>
<style type='text/css'>
<!--
.style1 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 10px;
}
-->
</style>
  <table width=300 border=0>
    <tr>
      <td width='18%' align='left'>
        <div align='left'></div>
      <div align='left'></div></td>
    </tr>
    <tr>
      <td align='left'><p align='left' class='titulos'>Segue abaixo seu Login e Senha da Loja Virtual Web Loja</p>
        <p class='titulo'>Cliente: $cliente <br>
                          Email: $email   <br>
						  Senha: $senha	  </p>
        <p class='style3'>Atenciosamente: Equipe $site<br>
            Visite: $url_site</p></td>
    </tr>
  </table>
</div>";

//if (
mail($email,$assunto, $men, $html);//{
	echo"<p align='center' span class='branco'><br><br>Sua senha foi enviado para seu e-mail.<br>
		 Atenciosamente: Equipe $site<br>
     	 <a href=$url_site target='_blank'>$url_site</a>  </p> ";
//} 
//else{
	// echo "<p align='center' span class='branco'><br><br>Ocorreu um erro durante o envio do email.<br>
		//   Atenciosamente: Equipe $site<br>
     	  // <a href=$url_site target='_blank'>www.fantasy.com</a>  </p> ";
//}
  
}

?>
<!--<a href=$url_site target='_blank'>www.fantasy.com</a>  </p> "-->

