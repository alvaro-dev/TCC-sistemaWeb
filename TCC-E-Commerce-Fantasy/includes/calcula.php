<?php
// cep de origem e cep de destino
$srv = $_GET["servico"];
$cepOrigem = $_GET["origem"];
$cepDestino = $_GET["destino"];
// altere aqui o peso
$peso = $_GET["peso"];
// esta é a URL dos correios
$url = "http://www.correios.com.br/encomendas/precos/calculo.cfm?servico=".$srv."&cepOrigem=".$cepOrigem."&cepDestino=".$cepDestino."&peso=".$peso."&MaoPropria=N&avisoRecebimento=N&resposta=xml";
// captura as linhas da URL retornada
$fonte = file($url);
// varro as linhas e procuro o valor do frete, no caso está na linha 660
// caso não retorne descomene a linha dentro do foreach e veja qual a linha que retorna o valor
foreach ($fonte as $www) {
	
	$bsc = "/\<preco_postal>(.*)\<\/preco_postal>/";
	
	if(preg_match($bsc,$www,$retorno)){
		
		echo number_format($retorno[1],2,',','.');
		
	}
}
?>