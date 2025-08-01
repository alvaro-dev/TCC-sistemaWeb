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
 
<!--'<script>
function mudarcateg(valor){
	window.alert(valor.text);-->
	
	<!--var meu_select= document.getElementById(’valor.value’);-->
    <!--alert( categoria.options[categoria.selectedIndex].text)-->
<!--}-->
<!--</script>-->
<link href="css.css" rel="stylesheet" type="text/css" />
<?
require("conexao.php");

$selecionado = $_GET['idProduto'];

$sql= " select * from produtos where prod_cod = '$selecionado'"; 

$resultado=mysql_query ($sql) or die (" Problema na consulta de edição dos produtos");
while($linha=mysql_fetch_array($resultado))
{

$id_pro		   = $linha["prod_cod"];
$categoria	   = $linha["categ_cod"];
$genero		   = $linha["prod_genero"];
$nome		   = $linha["prod_nome"];
$descricao     = $linha["prod_desc"];
$foto          = $linha["prod_img_princ"];
$destaque      = $linha["prod_flag_dest"];
$preco         = $linha["prod_preco"];

$preco_promo   = $linha["prod_preco_promo"];
$peso          = $linha["prod_peso"];
$qdt_estoq     = $linha["prod_qdt_estoq"];
$qdt_estoq_min = $linha["prod_qdt_estoq_min"];

$frete         = $linha['prod_flag_frete'];
$juros         = $linha['prod_porc_juros'];

if ($linha["prod_cod"]=="")
{echo " Imagem não encontrado";}
else
{
$id_pro	       =$linha["prod_cod"];
$categoria	   =$linha["categ_cod"];
$genero		   =$linha["prod_genero"];
$nome		   =$linha["prod_nome"];
$descricao	   =$linha["prod_desc"];
$foto		   =$linha["prod_img_princ"];
$destaque 	   =$linha["prod_flag_dest"];
$top10         =$linha["prod_top"];
$preco		   =$linha["prod_preco"];

$preco_promo   = $linha["prod_preco_promo"];
$peso          = $linha["prod_peso"];
$qdt_estoq     = $linha["prod_qdt_estoq"];
$qdt_estoq_min = $linha["prod_qdt_estoq_min"];
$frete         = $linha['prod_flag_frete'];
$juros         = $linha['prod_porc_juros'];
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
          <input type='text' name='id_pro'  size='15' class 'style1' value='<?php echo"$id_pro";?>' readonly="" />
          <input type='hidden' name='foto' size='30' class='style1' value='<?php echo"$foto";?>' />
        </span></td>
      </tr>
      <tr>
        <td><span class="azul">Nome:</span></td>
        <td><input type='text' name='nome' size='30' class='cinza' value='<?php echo"$nome";?>' /></td>
      </tr>
      <tr>
        <td><span class="azul">Pre&ccedil;o:</span>
          </td>
				
        <td><input type='text' name='preco' size='30' class='cinza' value='<?php echo"$preco";?>' /></td>
      </tr>
	  <!-------------------------------------mudanca-------------------------------->
	  <tr>
        <td><span class="azul">Peso:</span></td>
        	<td>
			<select name="peso" id="peso" class="cinza" >
    		  <option selected="selected" value="<?php echo $peso ?>"><?php echo $peso ?></option>
    		  <option value="0.3">0.300</option>
			  <option value="1">1</option>
			  <option value="2">2</option>
 		 	  <option value="3">3</option>
			  <option value="4">4</option>
			  <option value="5">5</option>
			  <option value="6">6</option>
			  <option value="7">7</option>
			  <option value="8">8</option>
			  <option value="9">9</option>
			  <option value="10">10</option>
			  <option value="11">11</option>
			  <option value="12">12</option>
			  <option value="13">13</option>
			  <option value="14">14</option>
			  <option value="15">15</option>
			  <option value="16">16</option>
			  <option value="17">17</option>
			  <option value="18">18</option>
			  <option value="19">19</option>
			  <option value="20">20</option>
			  <option value="21">21</option>
			  <option value="22">22</option>
			  <option value="23">23</option>
			  <option value="24">24</option>
			  <option value="25">25</option>
			  <option value="26">26</option>
			  <option value="27">27</option>
			  <option value="28">28</option>
  			  <option value="29">29</option>
		      <option value="30">30</option>
			</select>
	  	</td>
		<!--<td><input type='text' name='peso' size='30' class='cinza' value='<?php echo"$peso";?>' /></td>-->
      </tr>
	  
	  <tr>
        <td><span class="azul">Preco Promocional:</span></td>
        <td><input type='text' name='precopromo' size='30' class='cinza' value='<?php echo"$preco_promo";?>' /></td>
      </tr>
	  
	  <tr>
        <td><span class="azul">Quantidade:</span></td>
        <td><input type='text' name='qtd' size='30' class='cinza' value='<?php echo"$qdt_estoq";?>' /></td>
      </tr>
	  
	  <tr>
        <td><span class="azul">Qtd Min:</span></td>
        <td><input type='text' name='qtdmin' size='30' class='cinza' value='<?php echo"$qdt_estoq_min";?>' /></td>
      </tr>
	  
	  <!---------------------------fim---------------------------------------------->
      <tr>
        <td class="azul">Lan&ccedil;amento:</td>
		<?
if($linha['prod_flag_dest'] == "1"){
	$check_destaque = "checked";
}
if($linha['prod_top'] == "ok"){
	$check_top10 = "checked";
}
if($linha['prod_flag_frete'] == "S"){
	$check_frete = "checked";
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
	<tr>
        <td><span class="azul">Categoria:</span></td>
 <!--<tr>
				<?// include("icategorias.php") ?>
            </tr>-->
 <?php
 
 //seleciona as categorias e mostra a categoria atual do produto
 $sql1= " select * from categorias where categ_cod = '$categoria'"; 

 $resultado1=mysql_query ($sql1) or die (" Problema na consulta de edição dos produtos");
 while($linha1=mysql_fetch_array($resultado1)){
    $id_cat = $linha1["categ_cod"];
	$cat = $linha1["categ_desc"];
 } 
 
 ?>
		<td><select name="categoria" id="categoria" class="cinza" >
    			<option value="<?php echo $id_cat ?>"><?php echo $cat ?></option>
    			<?
					$resultado4 = mysql_query("SELECT * FROM categorias where categ_cod != '$categoria'");
		  			while($linha4 = mysql_fetch_array($resultado4)){
		  				echo "<option value=\"$linha4[categ_cod]\">$linha4[categ_desc]
				</option>";
	 	  			}
				?>
  			</select>
		</td>
      </tr>
	  <tr>
        <td><span class="azul">Genero:</span></td>
		<?php
		
 //seleciona as categorias e mostra a categoria atual do produto
 $sql2= " select * from generos where g_cod = '$genero'"; 

 $resultado2=mysql_query ($sql2) or die (" Problema na consulta de edição dos generos");
 while($linha2=mysql_fetch_array($resultado2)){
    $id_gen = $linha2["g_cod"];
	$gen = $linha2["g_desc"];
 } 
 
 ?>
		<td><select name="genero" class="cinza" >
    			<option value="<?php echo $id_gen ?>"><?php echo $gen ?></option>
    			<?
					$resultado3 = mysql_query("SELECT * FROM generos where cated_cod = '$categoria' and g_cod != '$genero' ");
		  			while($linha3 = mysql_fetch_array($resultado3)){
		  				echo "<option value=\"$linha3[g_cod]\">$linha3[g_desc]
				</option>";
	 	  			}
				?>
  			</select>
		</td>
      </tr>
	  <tr>
          <td>Taxa de Juros:</td>
          <td><input name="juros" type="text" class="estatisticas3" id="juros" value="<?= $juros ?>"/></td>
      </tr>
	  <tr>
          <td>Frete:</td>
          <td>
		  	<input name="frete" type="checkbox" id="frete" class="estatisticas3" <?=$check_frete?> />
		  </td>
      </tr>
      
</table>
<input type='submit' class='vermelho' name='atualizar' value='Atualizar'>
</form>	

  <?
}	}
	
?>