<?
//CONECTA AO MYSQL                     
include("conexao.php");           

//RECEBE PARÃMETRO                     
$pEstado = $_POST["estado"];           

//QUERY  
$sql = " 
       SELECT a.g_cod, a.g_desc    
        FROM  generos a                    
		WHERE a.cated_cod = ".$pEstado."  
		ORDER BY a.g_desc";            

//EXECUTA A QUERY
$sql = mysql_query($sql)or die ("problema na inserção");

$row = mysql_num_rows($sql);

//VERIFICA SE VOLTOU ALGO
if($row) {
   //XML
   $xml  = "<?xml version=\"1.0\" encoding=\"ISO-8859-1\"?>\n";
   $xml .= "<cidades>\n";

   //PERCORRE ARRAY
   for($i=0; $i<$row; $i++) {
      $codigo    = mysql_result($sql, $i, "g_cod");
	  $descricao = mysql_result($sql, $i, "g_desc");
      $xml .= "<cidade>\n";
      $xml .= "<codigo>".$codigo."</codigo>\n";
      $xml .= "<descricao>".$descricao."</descricao>\n";         
      $xml .= "</cidade>\n";    
   }//FECHA FOR                 
   
   $xml.= "</cidades>\n";
   
   //CABEÇALHO
   Header("Content-type: application/xml; charset=iso-8859-1"); 
}//FECHA IF (row)                                               

//PRINTA O RESULTADO  
echo $xml;            
?>
