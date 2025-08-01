<? 
require("conexao.php");
require("web-classes/TestaSession.php");

testaSessao();
include ("includes/configpag.php");
?>

<script language="Javascript1.2"><!-- // load htmlarea
_editor_url = "";                     // URL to htmlarea files
var win_ie_ver = parseFloat(navigator.appVersion.split("MSIE")[1]);
if (navigator.userAgent.indexOf('Mac')        >= 0) { win_ie_ver = 0; }
if (navigator.userAgent.indexOf('Windows CE') >= 0) { win_ie_ver = 0; }
if (navigator.userAgent.indexOf('Opera')      >= 0) { win_ie_ver = 0; }
if (win_ie_ver >= 5.5) {
  document.write('<scr' + 'ipt src="' +_editor_url+ 'editor.js"');
  document.write(' language="Javascript1.2"></scr' + 'ipt>');  
} else { document.write('<scr'+'ipt>function editor_generate() { return false; }</scr'+'ipt>'); }
// --></script>
<script language="JavaScript">
function AbreJanelaGaleria(URL) {
	var width = 400;
	var height = 60;
	var left = 50;
	var top = 10
	window.open(URL, 'ema3', 'width='+width+', height='+height+', top='+top+', left='+left+', scrollbars=no, status=no, toolbar=no, location=no, directories=no, menubar=no, resizable=no, fullscreen=no');
}
</script>
<link href="css.css" rel="stylesheet" type="text/css" />
<?
require("conexao.php");
$selecionado = $_GET['idProduto'];

$sql= " select * from produtos where prod_cod = '$selecionado'"; 

$resultado=mysql_query ($sql) or die (" Problema na consulta de edição dos produtos");
while($linha=mysql_fetch_array($resultado))
{

$id_pro=$linha["prod_cod"];
$categoria=$linha["categ_cod"];
$genero=$linha["prod_genero"];
$nome=$linha["prod_nome"];
$descricao=$linha["prod_desc"];
$foto=$linha["prod_img_princ"];
$destaque=$linha["prod_flag_dest"];
$preco=$linha["prod_preco"];

if ($linha["prod_cod"]=="")
{echo " Imagem não encontrado";}
else
{
$id_pro=$linha["prod_cod"];
$categoria=$linha["categ_cod"];
$genero=$linha["prod_genero"];
$nome=$linha["prod_nome"];
$descricao=$linha["prod_desc"];
$foto=$linha["prod_img_princ"];
$destaque=$linha["prod_flag_dest"];
$top10=$linha["prod_top"];
$preco=$linha["prod_preco"];

?>

<?php
 /*seleciona as categorias e mostra a categoria atual do produto
 $sql= " select * from categorias where categ_cod = '$categoria'"; 

 $resultado=mysql_query ($sql) or die (" Problema na consulta de edição dos produtos");
 while($linha=mysql_fetch_array($resultado)){
	$cat=$linha["categ_desc"];
 }
  <select name="idCategoria" id="idCategoria">
 	<option value="#">Escolha a categoria</option>
    <?
		  $resultado = mysql_query("SELECT * FROM categorias ");
		  while($linha = mysql_fetch_array($resultado)){
		  echo "<option value=\"$linha[categ_cod]\">$linha[categ_desc]
	</option>";
	 	  }
	?>
 </select>
 
 */
?>

<form action='editar_exec.php' method='post' enctype="multipart/form-data" name="form" id="form">
<table width="500" border="0" cellspacing="5" cellpadding="0">
  <tr>
    <td width="154"><img src=imagens/p/<?php echo"$foto"; ?>  border='0' />
	<br />
	  <a href=javascript:AbreJanelaGaleria('trocafoto.php?id_pro=<?php echo $linha['prod_cod']; ?>')><img src='bt_procura.gif' width='90' height='22' border='0'  align='absmiddle' /></a>
	
	</td>
    <td width="335"><table width="100%" border="0" cellspacing="5" cellpadding="0">
      <tr>
        <td><span class="cinza">ID:</span></td>
        <td><span class="cinza">
          <input type='text' name='id_pro'  size='15' class 'style1' disabled="disabled" value='<?php echo"$id_pro";?>' />
          <input type='hidden' name='foto' size='30' class='style1' value='<?php echo"$foto";?>' />
        </span></td>
      </tr>
      <tr>
        <td><span class="azul">Genero:</span></td>
        <td><input type='text' name='genero' size='30' class='cinza' value='<?php echo"$genero";?>' /></td>
      </tr>
      <tr>
        <td><span class="azul">Nome:</span></td>
        <td><input type='text' name='nome' size='30' class='cinza' value='<?php echo"$nome";?>' /></td>
      </tr>
      <tr>
        <td><span class="azul">Categoria:</span></td>
        <td><input type='text' name='categoria' size='30' class='cinza' value='<?php echo"$categoria";?>' /></td>
      </tr>
      <tr>
        <td><span class="azul">Pre&ccedil;o:</span>
          </td>
				
        <td><input type='text' name='preco' size='30' class='cinza' value='<?php echo"$preco";?>' /></td>
      </tr>
      <tr>
        <td class="azul">Lan&ccedil;amento:</td>
		<?
if($linha['prod_flag_dest'] == "1"){
	$check_destaque = "checked";
}
if($linha['prod_top'] == "ok"){
	$check_top10 = "checked";
}
?>
        <td><input type='checkbox' name='destaque' size='25' id="destaque" class='texto' <?=$check_destaque?>/></td>
      </tr>
      <tr>
        <td class="azul">Top 10</td>
        <td><input type='checkbox' name='top10' size='25' id="top10" class='texto' <?=$check_top10?>/></td>
      </tr>
    </table></td>
    </tr>
  <tr>
    <td><span class="azul">Descricao:</span></td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td colspan="3"><textarea name="descricao" cols="57" rows="5" class="cinza" ><?php echo $linha['prod_desc']; ?></textarea><script language="javascript1.2">editor_generate('descricao');</script></td>
    </tr>
</table>
<input type='submit' class='vermelho' name='atualizar' value='Atualizar'>
</form>	

  <?
}	}
	
?>