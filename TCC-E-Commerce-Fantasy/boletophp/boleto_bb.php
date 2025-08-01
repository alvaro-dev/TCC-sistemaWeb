<?
session_start();
include ("include/conexao.php");

$pedido = $_GET['pedido'];
$banco = $_GET['banco'];

			$consultap = "select * from pedidos_cliente where pedcli_cod = $pedido";
			//$consulta = "select * from frete where f_desc = '".$_GET['valor']."'";
			$resultadop = mysql_query($consultap)
				or die("Erro na consulta Pedidos_Clientes: ". mysql_error());
	
			while($linhap = mysql_fetch_assoc($resultadop))
			{				
				$end = $linhap["pedcli_end"];
				$num  = $linhap["pedcli_num"];
				$compl = $linhap["pedcli_compl"];			
			}
			
			//BOLETOS/////////////////////////////
			$consulta = "select * from boletos where ped_cli_cod = $pedido";
			//$consulta = "select * from frete where f_desc = '".$_GET['valor']."'";
			$resultado = mysql_query($consulta)
				or die("Erro na consulta BOLETOS DO PEDIDOS: ". mysql_error());
	
			while($linha = mysql_fetch_assoc($resultado))
			{
				$numero_documento = $linha["b_numero_documento"];
				$pedido  = $linha["pedcli_cod"];
				$bc_cod = $linha["bc_cod"];
				$valor_tot = $linha["b_valor_cobrado"];
			}
						
			//DADOS DO BANCO/////////////////////////////////////////////////
			$consulta2 = "select * from boleto_banco where boleto_banco.bc_cod = '$banco'";
			$resultado2 = mysql_query($consulta2)
				or die("Erro na consulta BOLETO BANCO: ". mysql_error());
	
			while($linhab = mysql_fetch_assoc($resultado2))
			{
				$codigobanco = $linhab["bc_codigobanco"];
				$agencia = $linhab["bc_agencia"];
				$agencia_dv = $linhab["bc_agencia_dv"];
				$codigo_cedente = $linhab["bc_codigo_cedente"];
				$codigo_cliente = $linhab["bc_codigo_cliente"];
				$conta = $linhab["bc_conta"];
				$conta_dv = $linhab["bc_conta_dv"];
				$conta_cedente = $linhab["bc_conta_cedente"];
				$conta_cedente_dv = $linhab["bc_conta_cedente_dv"];
				$carteira = $linhab["bc_carteira"];
				$convenio = $linhab["bc_convenio"];
				$contrato = $linhab["bc_contrato"];
				$tipo_cobranca = $linhab["bc_tipo_cobranca"];
				$variacao_carteira = $linhab["bc_variacao_carteira"];
			}
			//FIM BOLETO_BANCO
			
			//Configuraçoes do BANCO REAL
			
			$consulta1 = "select * from boleto_conf where boleto_conf.bc_cod = '$banco'";
			$resultado1 = mysql_query($consulta1)
				or die("Erro na consulta BOLETO_CONF: ". mysql_error());
	
			while($linhac = mysql_fetch_assoc($resultado1))
			{
				//$numero_documento = $linhac["b_numero_documento"];
				$dias_de_prazo_para_pagamento  = $linhac["cb_dias_de_prazo_para_pagamento"];
				$taxa_boleto = $linhac["cb_taxa_boleto"];
				$nosso_numero = $linhac["cb_nosso_numero"];
				$demonstrativo1 = $linhac["cb_demonstrativo1"];
				$demonstrativo2 = $linhac["cb_demonstrativo2"];
				$demonstrativo3 = $linhac["cb_demonstrativo3"];
				$instrucoes1 = $linhac["cb_instrucoes1"];
				$instrucoes2 = $linhac["cb_instrucoes2"];
				$instrucoes3 = $linhac["cb_instrucoes3"];
				$instrucoes4 = $linhac["cb_instrucoes4"];
				$quantidade = $linhac["cb_quantidade"];
				$valor_unitario = $linhac["cb_valor_unitario"];
				$aceite = $linhac["cb_aceite"];
				$uso_banco = $linhac["cb_uso_banco"];
				$especie = $linhac["cb_especie"];
				$especie_doc = $linhac["cb_especie_doc"];
			}
			//FIM BOLETO_CONF


// DADOS DO BOLETO PARA O SEU CLIENTE
//$dias_de_prazo_para_pagamento = 5;
//$taxa_boleto = 2.95;
$data_venc = date("d/m/Y", time() + ($dias_de_prazo_para_pagamento * 86400));  // Prazo de X dias OU informe data: "13/04/2006"; 
$valor_cobrado = $valor_tot; // Valor - REGRA: Sem pontos na milhar e tanto faz com "." ou "," ou com 1 ou 2 ou sem casa decimal
$valor_cobrado = str_replace(",", ".",$valor_cobrado);
$valor_boleto=number_format($valor_cobrado+$taxa_boleto, 2, '.', '');

$dadosboleto["nosso_numero"] = $nosso_numero;
$dadosboleto["numero_documento"] = $numero_documento;	// Num do pedido ou nosso numero
$dadosboleto["data_vencimento"] = $data_venc; // Data de Vencimento do Boleto
$dadosboleto["data_documento"] = date("d/m/Y"); // Data de emissão do Boleto
$dadosboleto["data_processamento"] = date("d/m/Y"); // Data de processamento do boleto (opcional)
$dadosboleto["valor_boleto"] = $valor_boleto; 	// Valor do Boleto - REGRA: Com vírgula e sempre com duas casas depois da virgula

// DADOS DO SEU CLIENTE
$dadosboleto["sacado"] = $_SESSION["cli_nome"];
$dadosboleto["endereco1"] = $end + $num;
$dadosboleto["endereco2"] = $compl;

// INFORMACOES PARA O CLIENTE
$dadosboleto["demonstrativo1"] = $demonstrativo1;
$dadosboleto["demonstrativo2"] = $demonstrativo2.$taxa_boleto;
$dadosboleto["demonstrativo3"] = $demonstrativo3;
$dadosboleto["instrucoes1"] = $instrucoes1;
$dadosboleto["instrucoes2"] = $instrucoes2;
$dadosboleto["instrucoes3"] = $instrucoes3;
$dadosboleto["instrucoes4"] = $instrucoes4;

// DADOS OPCIONAIS DE ACORDO COM O BANCO OU CLIENTE
$dadosboleto["quantidade"] = $quantidade;
$dadosboleto["valor_unitario"] = $valor_unitario;
$dadosboleto["aceite"] = $aceite;
$dadosboleto["uso_banco"] = $uso_banco; 	
$dadosboleto["especie"] = $especie;
$dadosboleto["especie_doc"] = $especie_doc;


// ---------------------- DADOS FIXOS DE CONFIGURAÇÃO DO SEU BOLETO --------------- //


// DADOS DA SUA CONTA - BANCO DO BRASIL
$dadosboleto["agencia"] = $agencia; // Num da agencia, sem digito
$dadosboleto["conta"] = $conta; 	// Num da conta, sem digito

// DADOS PERSONALIZADOS - BANCO DO BRASIL
$dadosboleto["convenio"] = $convenio;  // Num do convênio - REGRA: 6 ou 7 dígitos
$dadosboleto["contrato"] = $contrato; // Num do seu contrato
$dadosboleto["carteira"] = $carteira;  // Código da Carteira 18 - 17 ou 11
$dadosboleto["variacao_carteira"] = $variacao_carteira;  // Variação da Carteira, com traço (opcional)

// TIPO DO BOLETO
$dadosboleto["formatacao_convenio"] = "7"; // REGRA: Informe 7 se for Convênio com 7 dígitos ou 6 se for Convênio com 6 dígitos
$dadosboleto["formatacao_nosso_numero"] = "1"; // REGRA: Se for Convênio com 6 dígitos, informe 1 se for NossoNúmero de até 5 dígitos ou 2 para opção de até 17 dígitos

/*
#################################################
DESENVOLVIDO PARA CARTEIRA 18

- Carteira 18 com Convenio de 7 digitos
  Nosso número: pode ser até 10 dígitos

- Carteira 18 com Convenio de 6 digitos
  Nosso número:
  de 1 a 99999 para opção de até 5 dígitos
  de 1 a 99999999999999999 para opção de até 17 dígitos

#################################################
*/ // SEUS DADOS

			$consultae = "select * from empresa";
			//$consulta = "select * from frete where f_desc = '".$_GET['valor']."'";
			$resultadoe = mysql_query($consultae)
				or die("Erro na consulta da tabela empresa: ". mysql_error());
	
			while($linhae = mysql_fetch_assoc($resultadoe))
			{
				$identificacao = $linhae["e_identificacao"];
				$cpf_cnpj = $linhae["e_cpf_cnpj"];
				$endereco = $linhae["e_endereco"];
				
				$cidade_uf = $linhae["e_cidade_uf"];
				$cedente = $linhae["e_cedente"];										
			}

$dadosboleto["identificacao"] = $identificacao;
$dadosboleto["cpf_cnpj"] = $cpf_cnpj;
$dadosboleto["endereco"] = $endereco;
$dadosboleto["cidade_uf"] = $cidade_uf;
$dadosboleto["cedente"] = $cedente;

// NÃO ALTERAR!
include("include/funcoes_bb.php"); 
include("include/layout_bb.php");
?>
