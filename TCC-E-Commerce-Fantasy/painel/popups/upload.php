<?
if ($acao == "enviar") {
	if ($form_imagem_type == "image/pjpeg") {
		$pedacos = explode("/",$form_url);
		$num_pedacos = count($pedacos)-3;
		for ($i=0;$i<$num_pedacos;$i++) {
			$endereco = "$endereco$pedacos[$i]/";
		}
		copy($form_imagem,"../../editor/up/".date("YmdHis").".jpg");
		echo "<script>opener.txtFileName.value='".$endereco."editor/up/".date("YmdHis").".jpg';</script>";
		echo "<script>window.close();</script>";
	}
	elseif ($form_imagem_type == "image/gif") {
		$pedacos = explode("/",$form_url);
		$num_pedacos = count($pedacos)-3;
		for ($i=0;$i<$num_pedacos;$i++) {
			$endereco = "$endereco$pedacos[$i]/";
		}
		copy($form_imagem,"../../editor/up/".date("YmdHis").".gif");
		echo "<script>opener.txtFileName.value='".$endereco."editor/up/".date("YmdHis").".gif';</script>";
		echo "<script>window.close();</script>";
	} else {
		echo "<script>alert('O Formato da imagem deve ser GIF ou JPG! $form_imagem_type');</script>";
	}
}
?>
<html>
<head>
<title>Upload da Imagem</title>
<style>
  html, body, table, button, div, input, select, fieldset {
	font-family: MS Shell Dlg;
	font-size: 8pt;
};
</style>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1"></head>
<body topmargin="6" style="background: threedface; color: windowtext;" scroll=no>
<form name="form1" method="post" action="" enctype="multipart/form-data">
<FIELDSET id=fldLayout style="left: .9em; top: 7.1em; width: 17.08em; height: 6.6em;">
<LEGEND id=lgdLayout>Procure a Imagem</LEGEND>
<table width="100%"  border="0" cellspacing="0" cellpadding="3">
  <tr>
    <td colspan="2"><input name="form_imagem" type="file" id="form_imagem" size="45"></td>
  </tr>
  <tr>
    <td>
	Clique em Procurar e selecione a imagem no seu computador no tamanho exato que ela aparecerá na página, em seguida clique no bot&atilde;o enviar.</td>
    <td align="right"><input name="acao" type="hidden" id="acao" value="enviar">
      <input name="form_url" type="hidden" id="form_url" value="<? echo $url; ?>">
      <input type="submit" name="Submit" value="Enviar"></td>
  </tr>
</table>
</FIELDSET>
</form>
</body>
</html>
