<? 
//include("web-classes/TestaSession.php");

//testaSessao();

session_start();

if (empty($_SESSION["id_adm"])){
	header("Location: ../painel_index.php");
}
$numero_menu = 15;//menu fazer backup
?>

<head>
<link href="../css.css" rel="stylesheet" type="text/css" />
<script src="../css/escreve_flash.js"></script>
<script src="../Scripts/AC_RunActiveContent.js" type="text/javascript"></script>
<link href="../niceforms-default.css" rel="stylesheet" type="text/css" />
<script src="css/escreve_flash.js"></script>
<style type="text/css">
body{

position:relative;
text-align:center;
}
</style>
</head>

<script language="javascript">
function validara(){
 	if (document.form.a.value.checked = true){
 		document.getElementById('parcialRenda').style.display = 'block';
		//alert("primeira opcao");
		}
 }
 function validarb(){
	 if(document.form.b.value.checked = true){
		document.getElementById('parcialRenda').style.display = 'none';
		//alert("segunda opcao");
	}
 }
</script>

<?php
/*
echo "tipo de permissao: ".$_SESSION["tipo_perm"]."<br><br>";

$dbh=mysql_connect ("localhost", "alvaro", "admin") or die ('I cannot connect to the database because: ' . mysql_error());
mysql_select_db ("fantasy_db"); 
$p = $_SESSION['tipo_perm'];
			$ce = "select * from mm_items where perm_id = 1 and text = 'Gerar Backup' ";
			$re = mysql_query($ce)
				or die("Erro na consulta de itens: ". mysql_error());
	
			$le = mysql_fetch_assoc($re);
			if($le)
			{
				echo "ooooookkkk <br><br>";
			}else{
				echo "no permission <br><br>";
			}

validação ok*/?>
<body id="centralizar">
<div id="site">
<div id=topo>
<script type="text/javascript">
AC_FL_RunContent( 'codebase','http://download.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=7,0,19,0','width','770','height','83','src','topo','quality','high','pluginspage','http://www.macromedia.com/go/getflashplayer','movie','topo' ); //end AC code
</script>
<noscript>
	<object classid="clsid:D27CDB6E-AE6D-11cf-96B8-444553540000" codebase="http://download.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=7,0,19,0" width="770" height="83">
      	<param name="movie" value="../topo.swf" />
      	<param name="quality" value="high" />
      	<embed src="topo.swf" quality="high" pluginspage="http://www.macromedia.com/go/getflashplayer" type="application/x-shockwave-flash" width="770" height="83"></embed>
	</object>
</noscript>
</div>
<?
include("funcao_perm.php");
//echo "<br>l-permisao: $l_permisao<br>";

if ($l_permisao == '1'){
//echo "permisao concebida";

require "init.php";

if(mysql_connect(SERVIDOR, USUARIO, SENHA)) {
$re = mysql_query("SHOW DATABASES");
} else {
    echo "Nao foi possivel conectar no banco de dados<br />Verifique os dados do config.php";
    exit;
}

if (getenv("REQUEST_METHOD") == "POST") {
    if(isset($_POST["tabelas"])) {    
        $tabela = $_POST["tabelas"];
        $sql  = "-- Sistema de backup Equipe Fantasy E-Commerce\r\n";        $sql .= "-- Servidor: ". SERVIDOR ."\r\n";        
        $sql .= "-- Banco de dados: ". $_POST["db"] ."\r\n";        
        $sql .= "-- Data backup: ". date("d/m/Y H:i:s")."\r\n";        
        $sql .= "-- Versao MySQL: ". mysql_get_server_info()."\r\n";        $sql .= "-- Versao PHP: ". phpversion()."\r\n\r\n";
		
		//imprimindo database no backup se todos as tabelas foram selecionadas
		$sql .= "CREATE DATABASE IF NOT EXISTS `". $_POST["db"] ."`;\n";
		$sql .= "USE `". $_POST["db"] ."`;\n\n";
		
		
        mysql_select_db($_POST["db"]);        
        $re  = mysql_query("SHOW TABLE STATUS");                
        while($l = mysql_fetch_assoc($re)){        
            $tbl_stat[$l["Name"]] = $l["Auto_increment"];        
        }
        for($i = 0; $i < count($tabela); $i++) {
            $re2 = mysql_query("SHOW CREATE TABLE $tabela[$i]");
            $sql .= "-- Estrutura da tabela $tabela[$i]\r\n\r\n";
			$sql .= "DROP TABLE IF EXISTS $tabela[$i];\n"; //excluir tabela se ela existe

            $l2  = mysql_fetch_array($re2);
            if($tbl_stat[$tabela[$i]] != "") {
                $sql .= str_replace("  ", "\t", str_replace("`", "", $l2[1])). " AUTO_INCREMENT=". $tbl_stat[$tabela[$i]] .";\r\n\r\n";                    
            } else {
                $sql .= str_replace("  ", "\t", str_replace("`", "", $l2[1])).";\r\n\r\n";                    
            }            
            $re3 = mysql_query("SHOW COLUMNS FROM $tabela[$i]");    
            $campos = "";    
            while ($row = mysql_fetch_array($re3)) {    
                $campos[] = $row[0];                
            }
            $re4 = mysql_query("SELECT * FROM $tabela[$i]");            
            if(mysql_num_rows($re4)) {                                    
                while($dt = mysql_fetch_row($re4)) {
                    $valores = "";            
                    for($j = 0; $j < sizeof($dt); $j++){
               $valores[] .= "".chr(34)."". $dt[$j] ."".chr(34)."";
                    }
                    $campo = implode(", ", $campos);    
                    $valor = implode(", ", $valores);    
                    $sql  .= "INSERT INTO $tabela[$i] ($campo) VALUES ($valor);\r\n";                                        
                }
            }
            $sql .= "\r\n";    
        }       
		?>


<form name="form" id="form">
<input type="button" name="a" value="Mostrar Detalhes do Backup..." onClick="return validara(this.value)"/>
<input type="button" name="b" value="Ocultar Detalhes do Backup..." onClick="return validarb(this.value)" />
</form>
</div>
       <? echo "<div id='parcialRenda'> <pre>$sql</pre> </div>";
        if(isset($_POST["sql"])) {            
            $fp = fopen($_POST["db"]."".date("dmy_H-i").".sql", "w+");
            if(!fwrite($fp, $sql)) {
                echo "Erro na criação do arquivo, verifique a permissao de escrita";
				echo" <br><br><br><br><div align='center'><span class='style1'>Entrar em contato com o WebMaster!!!<br><a href='javascript:history.go(-1)'><b>Voltar</b></a></span></div>";
                //exit;
            }
            fclose($fp);
			echo" <br><br><br><br><div align='center'><span class='style1'>Backup realizado com sucesso!!!<br><a href='../painel_index.php'><b>Voltar</b></a></span></div>";
        }
		
        exit;
    }
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" 
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Backup</title>
<script>
function seleciona_tudo(retorno){
    var frm = document.form1;
    for(i = 0; i < frm.length; i++) {        
        if(frm.elements[i].type == "select-multiple") {
            for(var j = 0; j < frm.elements[i].options.length; j++) {        
                frm.elements[i].options[j].selected = retorno ? 'selected' : false;        
            }       
        }
     }
}

function envia(val) {
    document.form1.submit();
}
</script>
</head>
<form id="form1" name="form1" method="post" action="">
<table width="35%" border="1" cellspacing="2" cellpadding="1" align="center">
        <tr>
          <td><div>
<label>Escolha o Banco:</label>

<select name="db" id="db" onchange="envia(this.value)">
<?php

while($l = mysql_fetch_array($re)) {    
    if(isset($_POST["db"])) {
        if($_POST["db"] == $l[0]) {
            echo "\t<option value=\"{$l[0]}\" selected=\"selected\">$l[0]</option>\r\n";
        } else {
            echo "\t<option value=\"{$l[0]}\">$l[0]</option>\r\n";
        }
    } else {
        echo "\t<option value=\"{$l[0]}\">$l[0]</option>\r\n";
    }    
} 
?>
</select>
</div>
</td>
</tr><br />
<tr>
<td>
<div>
<input type="checkbox" name="checkbox" value="1" onclick="return seleciona_tudo(this.checked);" /><label>Seleciona tudo</label>
<br />

 <select name="tabelas[]" size="5" multiple>
<?php
if (getenv("REQUEST_METHOD") == "POST") {
    $db = $_POST["db"];
    $re = mysql_query("SHOW TABLES FROM $db");
    while($l = mysql_fetch_array($re)) {
        echo "<option value=\"{$l[0]}\">{$l[0]}</option>\r\n";    
    } 
}
?>
</select>
</div>
</td></tr><br />
<tr>
<td>
<input type="checkbox" name="sql" value="1" checked="checked" /><label>Criar arquivo</label><br />
</td></tr>
<tr><td align="center">
<input type="submit" name="botao" value="Backup" style="cursor:pointer;"/>
</td></tr>
</table>
</form>
<?
}else if ($l_permisao == '0'){
echo " 
		<div align='center'>
			<span style='color:#FF0000'> Página restrita ao usuário!!! Entrar em contato com o admnistrador para obter acesso.</span> </div><br>";
echo "<div align='center'><span class='vermelho'>
		 	<a href=../painel_index.php><b>VOLTAR</b></a>
			<br>";
echo "<div align='center'><b><br>  ------------------------------------------------";
echo "					  <br> --------- PÁGINA RESTRITA AO USUÁRIO -----------<br>";
echo "                         ------------------------------------------------ </b></div>";
}
?>

</body>

</html>