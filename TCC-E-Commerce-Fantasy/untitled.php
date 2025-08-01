<!--'<html>
<head><title>Informações sobre o navegador</title></head>
<body>
<?php// echo $_SERVER["HTTP_USER_AGENT"]; ?>
</body>
</html>
-->
<?
/*
$curso = "PHP";
$tmp = '---$curso--\n';
echo "$tmp<br>";
*/
?> <!--// a saída é "---$curso--\n".<br><br>-->
<?
/*
$curso = "PHP";
$tmp = "---$curso---\n<br>";
echo "$tmp";
*/
?> <!--// a saída é "---PHP--\n".-->

<?
/*
define ("pi", 3.14159);
$raio = 1;
$areaCirc= pi*$raio*$raio;
echo $areaCirc;
*/
?>

<?
/*
$var = 1;

if ($var == 1){
	echo "variável var = $var";
}
*/
?>

<?
$a = 5;
$b = 3;
if ($a > $b) {
$maior = $a; 
echo "variavel a ($a) maior que b ($b)";
}
else {
$maior = $b; 
echo "variavel b ($b) maior que a ($a)";
}
?>
