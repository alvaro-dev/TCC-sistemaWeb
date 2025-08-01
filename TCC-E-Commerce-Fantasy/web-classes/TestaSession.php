<?
function mataSessao(){
	session_start();
	
	session_unregister($_SESSION["cli_cod"]);
	session_unregister($_SESSION["cli_cpf"]);
	session_unregister($_SESSION["cli_rg"]);
	session_unregister($_SESSION["cli_nome"]);
	session_unregister($_SESSION["cli_dt_nasc"]);
	session_unregister($_SESSION["cli_tel1"]);
	session_unregister($_SESSION["cli_tel2"]);	
	session_unregister($_SESSION["cli_email"]);		
	session_unregister($_SESSION["cli_email_sec"]);			
	session_unregister($_SESSION["cli_senha"]);	
	session_unregister($_SESSION["cli_dica_senha"]);	
	session_unregister($_SESSION["cli_end"]);	
	session_unregister($_SESSION["cli_num"]);	
	session_unregister($_SESSION["cli_compl"]);
	session_unregister($_SESSION["cli_bairro"]);		
	session_unregister($_SESSION["cli_cep"]);
	session_unregister($_SESSION["cli_cid"]);
	session_unregister($_SESSION["cli_est"]);	
	session_unregister($_SESSION["cli_flag_env_prom"]);
	session_unregister($_SESSION["sessao"]);
	session_unregister($_SESSION["dtlog"]);
	session_unregister($_SESSION["hrlog"]);
	session_unregister($_SESSION["minlog"]);

	session_destroy();

	echo "<script> ";
		if( $_SESSION["dirpath"] ){
			$path = "/";
		}
	//echo "window.open('" . $path . "msg_sessao_expira.php','Qualidade','width=400,height=150,top=250,left=250,status=no','_blank'); ";

		echo "window.self.parent.location.href = '". $path ."login.php'; ";
	echo "</script>";	
}

function testaSessao(){

	//session_start();
	$data_pagina = date("d-m-Y");
	$hora_acesso_pagina = date("H") ;
	$minuto_acesso_pagina = date("i") ;
	$tempo_total_pagina = $minuto_acesso_pagina - $_SESSION["minlog"];

	//echo "ID USUARIO LOGADO " . $_SESSION["id_usuario"]."<br>";
	//echo "DATA LOGADO " . $_SESSION["datalogado"]."<br>";
	//echo "HORA LOGADO    " . $_SESSION["horalogado"]."<br>";
	//echo "MINUTO LOGADO    " . $_SESSION["minutologado"]."<br>";
	//echo "DATA PAGINA  " . $data_pagina . "<br>";
	//echo "PAGINA HORA  " . $hora_acesso_pagina . "<br>";
	//echo "PAGINA MINUTO  " . $minuto_acesso_pagina . "<br>";
	//echo "DURAÇÂO TOTAL NA PÁGINA " . $tempo_total_pagina;


	if(isset($_SESSION["cli_cod"]))
	{
		if($_SESSION["dtlog"] < $data_pagina ){
			mataSessao();
		}
		else{
			if($_SESSION["hrlog"] < $hora_acesso_pagina){
				mataSessao();
			}
			else{
				if($tempo_total_pagina >= 300){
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