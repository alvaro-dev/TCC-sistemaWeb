<style type="text/css">
<!--
.style2 {font-size: 14}
-->
</style>

<?
require("conexao.php");
$selecionado = $_GET['id_ped'];

$sqlpedcli="select * from pedidos_cliente where pedcli_cod Like '$selecionado'"; 

$clientes=mysql_query($sqlpedcli) or die ("Problema na Consulta do pedido selecionado");
while($linha=mysql_fetch_array($clientes))
{

	$ID_PEDIDO_CLIENTE=$linha["pedcli_cod"];
	$cliente=$linha["cli_cod"];
	//$email=$linha["email"];
	$telefone=$linha["pedcli_tel"];
	$endereco=$linha["pedcli_end"];
	$cidade=$linha["pedcli_cid"];
	$estado=$linha["pedcli_est"];
	$cep=$linha["pedcli_cep"];
	//$pedidos=$linha["pedcli_dt_ped"];
	$informacoes=$linha["pedcli_info"];
	$data=$linha["pedcli_dt_ped"];
	$valortotal=$linha["pedcli_vlr_total"];

?>
<br>
<table width='500' border='0' style='border: solid 1px black' cellspacing='0' cellpadding='2'>
  <tr>
    <td height='70' colspan='4' style='border: solid 1px black'><img src='logo.jpg'></td>
  </tr>
    <tr>
    <td colspan='4' bgcolor='#EFEBEF' style='border: solid 1px black' ><strong>Or&ccedil;amento n&ordm;: 
      &nbsp;<?=$ID_PEDIDO_CLIENTE?>
    </strong></td>
  </tr>
    <tr>
    <td colspan='4' style='border: solid 1px black' >&nbsp;</td>
  </tr>
  <tr>
    <td colspan='4' bgcolor='#EFEBEF' style='border: solid 1px black' ><strong>Dados do Cliente</strong></td>
  </tr>
  <tr>
    <td width='80' style='border: solid 1px black'><strong>Nome</strong></td>
    <td width='401' colspan='3' style='border: solid 1px black'><span class="azul">
      &nbsp;<?=$cliente?>
    </span></td>
  </tr>
  <!--<tr>
    <td width='80' style='border: solid 1px black'><strong>Email</strong></td>
    <td colspan='3' style='border: solid 1px black'><span class="azul">
      &nbsp;<?=$email?>
    </span></td>
  </tr>-->
    <tr>
    <td width='80' style='border: solid 1px black'><strong>Telefone</strong></td>
    <td colspan='3' style='border: solid 1px black'><span class="azul">
     &nbsp; <?=$telefone?>
    </span></td>
  </tr>
    <tr>
    <td width='80' style='border: solid 1px black'><strong>Endere&ccedil;o</strong></td>
    <td colspan='3' style='border: solid 1px black'><span class="azul">
      &nbsp;<?=$endereco?>
    </span></td>
  </tr>
      <tr>
    <td width='80' style='border: solid 1px black'><strong>Cidade</strong></td>
    <td colspan='3' style='border: solid 1px black'><span class="azul">
     &nbsp; <?=$cidade?>
    </span></td>
  </tr>
      <tr>
    <td width='80' style='border: solid 1px black'><strong>Estado</strong></td>
    <td colspan='3' style='border: solid 1px black'><span class="azul">
      &nbsp;<?=$estado?>
    </span></td>
  </tr>
      <tr>
    <td width='80' style='border: solid 1px black'><strong>Cep</strong></td>
    <td colspan='3' style='border: solid 1px black'><span class="azul">
     &nbsp; <?=$cep?>
    </span></td>
  </tr>
  <tr>
    <td colspan='4' style='border: solid 1px black'><div align='center'></div></td>
  </tr>
  <tr>
    <td colspan='4' bgcolor='#CCCCCC' style='border: solid 1px black'><div align='center'><strong>Lista de Or&ccedil;amento </strong></div></td>
  </tr>
  <!--<tr>
    <td colspan='4' style='border: solid 1px black'><span  class="cinza">
     &nbsp; <?=$pedidos?>
    </span></td>
  </tr>-->
   <tr>
    <td colspan='4' style='border: solid 1px black'><div align='center'><strong>Informa&ccedil;&otilde;es Adicionais </strong></div></td>
  </tr>
  <tr>
    <td colspan='4' style='border: solid 1px black'><div align='left'><span class="azul">
     &nbsp; <?=$informacoes?>
    </span></div></td>
  </tr>
     <tr>
    <td colspan='4' style='border: solid 1px black'><div align='center'><strong>Valor da Compra </strong></div></td>
  </tr>
    <tr>
    <td colspan='4' style='border: solid 1px black'><div align='left'><span class="azul">
     &nbsp; R$ <?=$valortotal?>
    </span></div></td>
  </tr>
  <tr>
    <td colspan='4' style='border: solid 1px black'>&nbsp;<div align='left'>
<strong>Data do Pedido:</strong><span  class="vermelho"> <?=$data?> </span>
    <br /><br />
</div></td>
  </tr>
</table>
 <? } ?>
</body>