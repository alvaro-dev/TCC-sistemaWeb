<?
function mataSessao(){
	session_start();

	session_unregister($_SESSION["datalogado"]);
	session_unregister($_SESSION["horalogado"]);
	session_unregister($_SESSION["minutologado"]);

	

	echo "<script> ";
		if( $_SESSION["dirpath"] ){
			$path = "http://localhost/Fantasy/painel/index.php";
		}
//		echo "window.open('" . $path . "msg_sessao_expira.php','Qualidade','width=400,height=150,top=250,left=250,status=no','_blank'); ";

		echo "window.self.parent.location.href = '". $path ."index.php'; ";
	echo "</script>";
	
	session_destroy();
}


function testaSessao(){

	session_start();

	$data_pagina = date("d-m-Y");
	$hora_acesso_pagina = date("H") ;
	$minuto_acesso_pagina = date("i") ;
	$tempo_total_pagina = $minuto_acesso_pagina - $_SESSION["minutologado"];

	/*echo "ID USUARIO LOGADO " . $_SESSION["id_usuario"]."<br>";
	echo "DATA LOGADO " . $_SESSION["datalogado"]."<br>";
	echo "HORA LOGADO    " . $_SESSION["horalogado"]."<br>";
	echo "MINUTO LOGADO    " . $_SESSION["minutologado"]."<br>";
	echo "DATA PAGINA  " . $data_pagina . "<br>";
	echo "PAGINA HORA  " . $hora_acesso_pagina . "<br>";
	echo "PAGINA MINUTO  " . $minuto_acesso_pagina . "<br>";
	echo "DURAÇÂO TOTAL NA PÁGINA " . $tempo_total_pagina;*/


	if(isset($_SESSION["id_adm"]))
	{
		if($_SESSION["datalogado"] < $data_pagina ){
			mataSessao();
		}
		else{
			if($_SESSION["horalogado"] < $hora_acesso_pagina){
				mataSessao();
			}
			else{
				if($tempo_total_pagina >= 500){
					mataSessao();
				}
			}
		}
	}
	else{
		mataSessao();
	}

	return true;
}
?>