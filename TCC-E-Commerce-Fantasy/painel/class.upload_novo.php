<?php
    set_time_limit(0);
    include "funcoes.php";
    class Upload {
        var $arquivo = "";
        var $erro = array ( "0" => "upload execultado com sucesso!",
                            "1" => "O arquivo é maior que o permitido pelo Servidor",
                            "2" => "O arquivo é maior que o permitido pelo formulario",
                            "3" => "O upload do arquivo foi feito parcialmente", 
                            "4" => "Não foi feito o upload do arquivo");
        
        function Verifica_Upload() {
            $this->arquivo = isset($_FILES['arquivo']) ? $_FILES['arquivo'] : FALSE;
            if(!is_uploaded_file($this->arquivo['tmp_name'])) {
                return false;
            }
            $get = getimagesize($this->arquivo['tmp_name']);
            
            if(($get["mime"] != "image/jpeg") AND ($get["mime"] != "image/gif") AND ($get["mime"] != "image/png")) {
                echo "<span style=\"color: white; border: solid 1px; background: red;\">Esse foto nao é uma imagem valida</span>";
                exit;
            }
            return true;
        }
        
        function Envia_Arquivo() {
            if($this->Verifica_Upload()) {
                $this->gera_fotos();
                return true;
                } else {
                    echo "<span style=\"color: white; border: solid 1px; background: red;\">".$this->erro[$this->arquivo['error']]."</span>";
            }
        }
        
        function gera_fotos() {
            $diretorio = "imagens/"; //
            $diretorio_g = "imagens/g/";
            $diretorio_p = "imagens/p/";
            if(!file_exists($diretorio)) {
                mkdir($diretorio);
            }
            if(!file_exists($diretorio_g)) {
                mkdir($diretorio_g);
            }
            if(!file_exists($diretorio_p)) {
                mkdir($diretorio_p);
            }
            
            $get2 = getimagesize($this->arquivo['tmp_name']); /* Vai servir para verificar se eh GIF ou JPG ou PNG*/
            $aux_tipo_imagem = $get2["mime"]; /* Vai servir para verificar se eh GIF ou JPG ou PNG*/
            
            if ($aux_tipo_imagem == "image/jpeg") {
                $nome_foto  = "imagem_".time().".jpg"; // variavel para BD
                $nome_thumb = "imagem_".time().".jpg"; // variavel para BD REDIZUDA
                //determino uma resolução maxima e se a imagem for maior ela sera reduzida
                reduz_imagem_jpg($this->arquivo['tmp_name'], 168, 230, $diretorio_g.$nome_foto);
                //passo o tamanho da thumbnail
                reduz_imagem_jpg($this->arquivo['tmp_name'], 120, 90, $diretorio_p.$nome_foto);
            }
            
            if ($aux_tipo_imagem == "image/gif") {
                $nome_foto  = "imagem_".time().".gif";
                $nome_thumb = "imagem_".time().".gif";
                //determino uma resolução maxima e se a imagem for maior ela sera reduzida
                reduz_imagem_gif($this->arquivo['tmp_name'], 168, 230, $diretorio_g.$nome_foto);
                //passo o tamanho da thumbnail
                reduz_imagem_gif($this->arquivo['tmp_name'], 120, 90, $diretorio_p.$nome_foto);
            }
            
            if ($aux_tipo_imagem == "image/png") {
                $nome_foto  = "imagem_".time().".png";
                $nome_thumb = "imagem_".time().".png";
                //determino uma resolução maxima e se a imagem for maior ela sera reduzida
                reduz_imagem_png($this->arquivo['tmp_name'], 168, 230, $diretorio_g.$nome_foto);
                //passo o tamanho da thumbnail
                reduz_imagem_png($this->arquivo['tmp_name'], 120, 90, $diretorio_p.$nome_foto);
            }
            
            echo "<span style=\"color: white; border: solid 1px; background: purple;\">".$this->erro[$this->arquivo['error']]."</span>";
            
            // Isso aqui faz gravar o nome do arquivo no banco de dados, lembrando que vc deve fazer a conexao antes... :D
			
$id_pro=$_POST["id_pro"];
$categoria=$_POST['categoria'];
$genero=$_POST['genero'];
$nome=$_POST['nome'];
$descricao=$_POST['descricao'];
$destaque=$_POST['destaque'];
$top10=$_POST['top10'];
$preco=$_POST['preco'];
 
include("conexao.php");

$vatualizar="update produtos set

prod_cod='$id_pro',categ_cod='$categoria',prod_genero='$genero',prod_nome='$nome',prod_desc='$descricao',prod_img_princ='$nome_foto',prod_flag_dest='$destaque',prod_top='$top10',prod_preco='$preco'

where prod_cod='$id_pro'";
	
mysql_query($vatualizar);
        }
    }
?>