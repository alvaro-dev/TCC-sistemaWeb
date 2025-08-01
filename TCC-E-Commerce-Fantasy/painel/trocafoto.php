<STYLE type="text/css">
  A:link {text-decoration:none;color:#666666;font:Verdana, Arial, Helvetica, sans-serif;font-size: 12px}
  A:visited {text-decoration:none;color:#666666;font:Verdana, Arial, Helvetica, sans-serif;font-size: 12px}
  A:active {text-decoration:none;color:#333333;font:Verdana, Arial, Helvetica, sans-serif;font-size: 12px}
  A:hover {text-decoration:none;color:#ff6600;font:Verdana, Arial, Helvetica, sans-serif;font-size: 10px}

</STYLE>
<link href="css.css" rel="stylesheet" type="text/css" />
<style type="text/css">
<!--
body {
	margin-left: 0px;
	margin-top: 0px;
	margin-right: 0px;
	margin-bottom: 0px;
}
.style4 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 12px;
	color: #009900;
}
.style5 {
	color: #000066;
	font-weight: bold;
}
.style7 {color: #000066}
-->
</style>
  <title>Alterar Foto</title>
  <?
include("conexao.php");
$selecionado = $_GET['id_pro'];

$sql= " select * from produtos where prod_cod = '$selecionado'"; 
$resultado = mysql_query($sql) or die(mysql_error());
$linha = mysql_fetch_array($resultado);
$total_linha = mysql_num_rows($resultado);

?>
<?php do { ?>
<?php
    require("class.upload_novo.php");
    
    $upload = new Upload();
    $upload->Envia_Arquivo();
?>  
<script language='JavaScript'> 
function atualizar() 
{ 
window.close(); 
} 
--> 
</script>
<form method='post' action='trocafoto.php' enctype="multipart/form-data" name="form1" >
<table width='400' border='0' cellpadding='0' cellspacing='0' class='estatisticas3'>
      <tr><span class='style2'> </span>
          <td colspan="3"><span class='style2'>
          <input type='hidden' name='id_pro'  size='15' class 'style1' value='<?php echo $linha['prod_cod']; ?>' />
          <input type='hidden' name='categoria' size='30' class='style1' value='<?php echo $linha['categ_cod']; ?>' />
		  <input type='hidden' name='genero' size='30' class='style1' value='<?php echo $linha['prod_genero']; ?>' />
          <input type='hidden' name='nome' size='30' class='style1' value='<?php echo $linha['prod_nome']; ?>' />
		  <input type='hidden' name='descricao' size='30' class='style1' value='<?php echo $linha['prod_desc']; ?>' />
		  <input type='hidden' name='testef' size='25' class='texto' value='<?php echo $linha['prod_img_princ']; ?>' />
          <input type='hidden' name='destaque' size='30' class='style1' value='<?php echo $linha['prod_flag_dest']; ?>' />
		  <input type='hidden' name='top10' size='25' class='texto' value='<?php echo $linha['prod_top']; ?>' />
          <input type='hidden' name='preco' size='25' class='texto' value='<?php echo $linha['prod_preco']; ?>' />
 
          </span></td>
      </tr>
  <tr><td width="10">&nbsp;</td>
      <td width="83">&nbsp;</td>
      <td width="307">&nbsp;</td>
  </tr><tr>
    <td> </td>
    <td><span class='azul'>Nova Foto:</span></td>
    <td><input type="hidden" name="max_filesize" value="100000" />
    <input name='arquivo' type='file' class='texto' size='20'>
    </font></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>      <input name='atualizar' type="submit" class="style4" value='Atualizar' ></td>
  </tr>
    </table>
</form>
	<?php } while ($linha = mysql_fetch_assoc($resultado)); ?>
<?php

mysql_free_result($resultado);

?>