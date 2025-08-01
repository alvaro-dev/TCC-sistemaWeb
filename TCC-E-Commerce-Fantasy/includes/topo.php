<script type="text/javascript" src="stmenu.js"></script><link href="../css/css.css" rel="stylesheet" type="text/css" />

<script src="../js/escreve_flash.js"></script>

<!--<style type="text/css">
body {font-size:76%;} 

/*Credits: CSSpplay */
/*URL: http://www.cssplay.co.uk/menus/pro_seven */

#pro7 ul {margin:0 auto; padding:0; list-style:none; display:table; white-space:nowrap; list-style:none; height:2em; position:relative; font-size:0.9em;}
#pro7 li {display:table-cell; margin:0; padding:0;}
#pro7 li a {display:block; float:left; height:2em; line-height:2em; color:#333; text-decoration:none; font-family:arial, verdana, sans-serif; font-weight:bold; text-align:center; padding:0 0 0 12px; cursor:pointer; background:url(pro_seven_0a.gif) no-repeat;}
#pro7 li a b {float:left; display:block; padding:0 12px 0 0; background:url(pro_seven_0b.gif) no-repeat right top;}
#pro7 li.current a {color:#000; background:url(pro_seven_2a.gif) no-repeat;}
#pro7 li.current a b {background:url(pro_seven_2b.gif) no-repeat right top;}
#pro7 li a:hover {color:#000; background: url(pro_seven_1a.gif) no-repeat;}
#pro7 li a:hover b {background:url(pro_seven_1b.gif) no-repeat right top;}
#pro7 li.current a:hover {color:#000; background: url(pro_seven_2a.gif) no-repeat; cursor:default;}
#pro7 li.current a:hover b {background:url(pro_seven_2b.gif) no-repeat right top;}
</style>
-->
<!--[if IE]>
<style type="text/css">
#pro7 ul {display:inline-block;}
#pro7 ul {display:inline;}
#pro7 ul li {float:left;}
#pro7 {text-align:center;}
</style>
<![endif]-->

<form name="form_b" action="seleciona_busca.php" method="post" enctype="multipart/form-data">

<!--<script>escreve_flash('topo','800','200')</script>-->
<a href="index.php"><img src="img/logo3.jpg" width="800" height="140" /></a>
<!--<table width="100%">-->
<!--<ul>
<li><a href="index.php"><b>Home</b></a></li>
<li><a href="meucadastro.php"><b>Meu Cadastro</b></a></li>
<li><a href="meupedido.php"><b>Meus Pedidos</b></a></li>
<li><a href="central_atend.php"><b>Central de Atendimento</b></a></li>
<li><a href="carrinho.php"><b>Meu Carrinho</b></a></li>
<li><a href="painel/index.php"><b>Administração</b></a></li>
</ul>
-->



<!--<img src="img/Meu carrinho.gif" width="48" height="48" />-->
<!--<td width="100%" align="center" >
<a href="meucadastro.php? opcao=1"><img src="img/meu cadastro.gif" width="48" height="48" /></a>
<a href="meupedido.php?opcao=8"><img src="img/meus pedidos.gif" width="81" height="43" /></a>
<a href="index.php"><img src="img/central atendimento.gif" width="31" height="49" /></a>
<a href="carrinho1.php"><img src="img/Meu carrinho.gif" width="82" height="41" /></a>
</td>-->
<!--</table>-->


<script type="text/javascript">
<!--
stm_bm(["menu1f01",860,"","blank.gif",0,"","",0,1,250,0,100,1,0,0,"","",0,0,1,2,"default","hand",""],this);
stm_bp("p0",[0,4,0,0,4,2,0,0,100,"",-2,"",-2,50,0,0,"#999999","#6699FF","",3,0,0,"#000000"]);
stm_ai("p0i0",[0,"                                    ","","",-1,-1,0,"","_self","","","","",0,0,0,"","",0,0,0,0,1,"#FFFFF7",1,"#FFFFF7",1,"","",3,3,1,1,"#6699FF","#FFFFF7","#FFFFFF","#FFFFFF","9pt Verdana","9pt Verdana",0,0]);
stm_aix("p0i1","p0i0",[0,"Home","","",-1,-1,0,"index.php"]);
stm_ai("p0i2",[6,1,"#0066CC","",-1,-1,0]);
stm_aix("p0i3","p0i0",[0,"Meu Cadastro","","",-1,-1,0,"meucadastro.php"]);
stm_aix("p0i4","p0i2",[]);
stm_aix("p0i5","p0i0",[0,"Meus Pedidos","","",-1,-1,0,"meupedido.php"]);
stm_aix("p0i6","p0i2",[]);
stm_aix("p0i7","p0i0",[0,"Central de Atendimento","","",-1,-1,0,"central_atend.php"]);
stm_aix("p0i8","p0i2",[]);
stm_aix("p0i9","p0i0",[0,"Meu Carrinho","","",-1,-1,0,"carrinho.php"]);
stm_aix("p0i10","p0i0",[]);
stm_ep();
stm_em();
//-->
</script>


<table width="100%" height="20" border="0" cellpadding="0" cellspacing="0" class="input1">
  <tr>
    <td width="32%" scope="row">
	&nbsp;&nbsp;   <?php	if(isset($_SESSION["cli_cod"]) <> 0 ){
	echo "Olá <b>" . $_SESSION["cli_nome"] . " </b>! <a href='logof.php?logof=true'>Sair</a>"; }
	else {?>
		
  	<div align="left" class="link">
  		<a href="cadastro.php">Cadastrar</a>&nbsp;
		<a href="login.php">Login</a>	</div>

	<?php } ?>	</td>
	
<td width="67%" align="right">
  <? //seleciona as categorias e mostra a categoria atual do produto
 $sql= "select * from categorias where categ_cod = '$categoria'"; 

 $resultado=mysql_query ($sql) or die ("Problema na consulta de edição dos produtos");
 while($linha=mysql_fetch_array($resultado)){
    $id_cat = $linha["categ_cod"];
	$cat = $linha["categ_desc"];
 }?>&nbsp;
 <!-- <img src="img/img_busca.jpg" height="30">-->&nbsp;
  <input name="busca" type="text" class="input_busca" id="busca" size="25" value=" -- BUSCAR PRODUTO --" onclick="javascript:this.value='';">
  <select name="idCategoria" id="idCategoria"  class="input_busca">
    <option value="0">Escolha a categoria</option>
    <?
		  $resultado = mysql_query("SELECT * FROM categorias ");
		  while($linha = mysql_fetch_array($resultado)){
		  echo "<option value=\"$linha[categ_cod]\">$linha[categ_desc]
				</option>";
	 	  }
	?>
  </select>
  &nbsp;<strong><font color="#003366">
  <input name="submit" type="submit" class="input_busca" id="submit" value="ok" />
  </font></strong></td>
<td width="1%"  align="right" valign="middle">&nbsp;</td>
  </tr>
</table>
</div>
</form>