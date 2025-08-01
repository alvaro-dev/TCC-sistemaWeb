<?php
//We've included ../Includes/FusionCharts.php and ../Includes/DBConn.php, which contains
//functions to help us easily embed the charts and connect to a database.
include("../../Includes/FusionChartss.php");
include("../../Includes/DBConn.php");

$nomegraf = $_POST['Caption'];
$subCaption = $_POST['subCaption'];
$tipochart = $_POST['tipochart'];
$table1 = $_POST['table1'];

$campo11 = $_POST['campo11'];
$campo12 = $_POST['campo12'];
$table2 = $_POST['table2'];
$campo21 = $_POST['campo21'];
$campo22 = $_POST['campo22'];
$nomechart = $_POST['nomechart'];

/*echo "table1: ".$table1."<br>";
echo "campo11: ".$campo11."<br>";
echo "campo12: ".$campo12."<br>";
echo "table2: ".$table2."<br>";
echo "campo21: ".$campo21."<br>";
echo "campo22: ".$campo22."<br>";
echo "Nome Chart: ".$nomechart."<br>";
*/
?>
<HTML>
<HEAD>
	<TITLE>
	<? echo $nomegraf ?>
	</TITLE>
	<?php
	//You need to include the following JS file, if you intend to embed the chart using JavaScript.
	//Embedding using JavaScripts avoids the "Click to Activate..." issue in Internet Explorer
	//When you make your own charts, make sure that the path to this JS file is correct. Else, you would get JavaScript errors.
	?>	
	<SCRIPT LANGUAGE="Javascript" SRC="../../FusionCharts/FusionCharts.js"></SCRIPT>
	<style type="text/css">
	<!--
	body {
		font-family: Arial, Helvetica, sans-serif;
		font-size: 12px;
	}
	.text{
		font-family: Arial, Helvetica, sans-serif;
		font-size: 12px;
	}
	-->
	</style>
</HEAD>
<BODY>

<CENTER>
<h2><? echo $nomegraf ?></h2>


<?php
	//In this example, we show how to connect FusionCharts to a database.
	//For the sake of ease, we've used an MySQL databases containing two
	//tables.

	// Connect to the DB
	$link = connectToDB();

	//$strXML will be used to store the entire XML document generated
	//Generate the graph element
	$strXML = "<graph caption= '$Caption' subCaption='$subCaption' pieSliceDepth='30' showBorder='1' showNames='1' formatNumberScale='0' numberSuffix=' Units' decimalPrecision='0'>";

	// Fetch all factory records
	$strQuery = "select * from ".$table1."";
	$result = mysql_query($strQuery) or die(mysql_error());
    
	//Iterate through each factory
	if ($result) {
		while($ors = mysql_fetch_array($result)) {
			//Now create a second query to get details for this factory
		$strQuery = "select sum(".$campo21.") as TotOutput from ".$table2." where ".$campo22."=" . $ors["".$campo11.""]."";
			$result2 = mysql_query($strQuery) or die(mysql_error()); 
			$ors2 = mysql_fetch_array($result2);
			//Generate <set name='..' value='..' />        
			$strXML .= "<set name='" . $ors["".$campo12.""] . "' value='" . $ors2['TotOutput'] . "' />";
			//free the resultset
			mysql_free_result($result2);
		}
	}
	mysql_close($link);

	//Finally, close <graph> element
	$strXML .= "</graph>";
	
	//Create the chart - Pie 3D Chart with data from $strXML
	echo renderChart("../../FusionCharts/".$tipochart."", "", $strXML, $nomechart, 650, 450, false, false);
?>
<BR><BR>
<H5 ><a href='../../../rel_2.php'>&laquo; Voltar Para Escolher outro tipo de gráfico</a></h5>
</CENTER>
</BODY>
</HTML>