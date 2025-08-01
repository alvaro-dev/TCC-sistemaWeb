<?php

if (file_exists('init.php'))
{
	require_once 'init.php';
}
else
{
	exit('Não foi possível encontrar o arquivo de inicialização');
}

set_time_limit(300);

$sql = array();

$sql[1] = "
Create Table tdprodutos(
  td_id tinyint(3) Unsigned Not Null auto_increment,
  td_tipo char(1),
  td_nome varchar(40),
  td_clicod int,
  td_email varchar(50),
  td_tel varchar(14),
  td_numped int,
  td_codprod int,
  td_flagconf varchar(3),
  td_mot1 varchar(20),
  td_mot2 varchar(60),
  Primary Key (td_id)
) Type InnoDB Default Character Set latin1 Collate latin1_general_ci;
";


$MySQLi = new MySQLi(BD_SERVIDOR, BD_USUARIO, BD_SENHA, BD_NOME);

for ($i = 1; $i <= count($sql); $i++)
{
	$exec = $MySQLi->query($sql[$i]);
	if (!$exec)
	{
		echo "<p>Erro na SQL <strong>" . $i . "</strong>: " . $MySQLi->error . "</p>";
		exit;
	}
}

/*header("Location: index.php");*/
echo "Tabela criada...";

?>