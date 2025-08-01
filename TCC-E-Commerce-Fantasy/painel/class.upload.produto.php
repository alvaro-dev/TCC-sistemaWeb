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

include("conexao.php"); 

$idCategoria=$_POST['idCategoria'];
$nome=$_POST['nome'];
$descricao=$_POST['descricao'];
$flagDestaque=$_POST['flagDestaque'];
$qdtEstoqueMinimo=$_POST['qdtEstoqueMinimo'];
$qdtEstoque=$_POST['qdtEstoque'];
$peso=$_POST['peso'];
$preco=$_POST['preco'];
$precoPromocional=$_POST['precoPromocional'];
$juros = $_POST['juros'];
$flagFrete = $_POST['flagFrete'];
$genero = $_POST['cidade'];

/*echo "ID CAT: $idCategoria <\ br>";
echo "NOME: $nome <\ br>";
echo "DESC: $descricao <\ br>";
echo "FLAG P: $flagDestaque <\ br>";*/
/*echo "EST: $qdtEstoque <\ br>";
echo "MIN EST: $qdtEstoqueMinimo <\ br>";
echo "PESO: $peso <\ br>";
echo "PRECO: $preco <\ br>";
echo "PREC PROMO: $precoPromocional <\ br>";
echo "IMG: $nome_foto <\ br>";
*/
//$genero=$_POST['genero'];

if ($qdtEstoque <= $qdtEstoqueMinimo) {
	$falta_estoq = 1;
}
else{
	$falta_estoq = 0;
}

if ($flagFrete != "S"){
	$flagFrete = "N";
}

$sql="INSERT INTO produtos (categ_cod, prod_nome, prod_desc, prod_qdt_estoq, prod_qdt_estoq_min, prod_peso, prod_preco, prod_preco_promo, prod_flag_dest, prod_img_princ,prod_falta_estoq,prod_porc_juros,prod_flag_frete,prod_genero)
 VALUES ('$idCategoria', '$nome', '$descricao', '$qdtEstoque', '$qdtEstoqueMinimo', '$peso', '$preco', '$precoPromocional', '$flagDestaque','$nome_foto','$falta_estoq','$juros','$flagFrete','$genero')";

/*$sql="INSERT INTO produtos (categ_cod,prod_nome,prod_desc,prod_flag_dest,prod_qtd_estoq,prod_qdt_estoq_min,prod_peso,prod_preco,prod_preco_promo,prod_img_princ,prod_genero) 
		VALUES ('$idCategoria','$nome','$descricao','$flagDestaque','$qtdEstoque','$qdtEstoqueMinimo','$peso','$preco','$precoPromocional','$nome_foto')";*/

//,'$genero'

mysql_query($sql) or die ("problema na inserção do produto");

        }
    }
?>

