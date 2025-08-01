<!--

SlideShow with Captions and Cross-Fade
(C)2002 by CodeLifter.com

Shows images and accompanying captions.
Browsers: NS4-7,IE4-6
Fade effect only in IE; degrades gracefully.
NS4 shows default caption only.

INSTRUCTIONS:

Copy this entire script into a completely blank
page.  Follow the commented instructions within.

//-->

<head>

<!-- 
Set up the caption font in the following style.
Place the style script in the head of the page.
//-->

<style>
.Caption {
font-family: Arial;
font-weight: bold;
color: #fff;
}
</style>

<!-- 
Place the following script in the head of the page.
Follow the set-up instructions within the script.
//-->

<script>

// (C) 2002 www.CodeLifter.com
// http://www.codelifter.com
// Free for all users, but leave in this header.

// ==============================
// Set the following variables...
// ==============================

// Set the slideshow speed (in milliseconds)
var SlideShowSpeed = 10000;

// Set the duration of crossfade (in seconds)
var CrossFadeDuration = 3;

var Picture = new Array(); // don't change this
var Caption = new Array(); // don't change this

// ESPECIFIQUE SUAS IMAGENS NOS NOMES ABAIXO
// Specify the image files...
// To add more images, just continue
// the pattern, adding to the array below.
// To use fewer images, remove lines
// starting at the end of the Picture array.
// Caution: The number of Pictures *must*
// equal the number of Captions!
<?
/*
$i = 1;
$ce1 = "select * from produtos where prod_flag_dest = 1";
			//$consulta = "select * from frete where f_desc = '".$_GET['valor']."'";
			$re1 = mysql_query($ce1)
				or die("Erro na consulta de produtos em destaque: ". mysql_error());
	
			while($le1 = mysql_fetch_assoc($re1))
			{
				# Configura寤es do Site
				?>
				Picture[1] = "painel/imagens/p/imagem_1222983941.jpg"; 
				<?
				$i = $i + 1;
				echo $i;
			}
*/
?>
<? /* codigo html
Picture[1]  = 'VITRINA_ML/arrow.gif';
Picture[2]  = 'VITRINA_ML/waiting.gif';
Picture[3]  = 'Image003.jpg';
Picture[4]  = 'Image004.jpg';
Picture[5]  = 'Image005.jpg';
Picture[6]  = 'Image006.jpg';
Picture[7]  = 'Image007.jpg';
Picture[8]  = 'Image008.jpg';
Picture[9]  = 'Image009.jpg';
Picture[10] = 'Image010.jpg';
*/
?>
Picture[1]  = 'painel/imagens/g/imagem_1227568397.jpg';
Picture[2]  = 'painel/imagens/g/imagem_1227568705.jpg';
Picture[3]  = 'painel/imagens/g/imagem_1227573041.jpg';
Picture[4]  = 'painel/imagens/g/imagem_1227586621.jpg';
Picture[5]  = 'painel/imagens/g/imagem_1227586988.jpg';
Picture[6]  = 'painel/imagens/g/imagem_1227587784.jpg';
Picture[7]  = 'painel/imagens/g/imagem_1227587600.jpg';
Picture[8]  = 'painel/imagens/g/imagem_1227587881.jpg';
Picture[9]  = 'painel/imagens/g/imagem_1227588127.jpg';
Picture[10] = 'painel/imagens/g/imagem_1227588177.jpg';
// ESPECIFIQUE A LEGENDA DE CADA IMAGEM
// Specify the Captions...
// To add more captions, just continue
// the pattern, adding to the array below.
// To use fewer captions, remove lines
// starting at the end of the Caption array.
// Caution: The number of Captions *must*
// equal the number of Pictures!

Caption[1]  = "APROVEITE AS PROMO합ES DE FIM DE ANO.";
Caption[2]  = "APROVEITE AS PROMO합ES DE FIM DE ANO.";
Caption[3]  = "APROVEITE AS PROMO합ES DE FIM DE ANO.";
Caption[4]  = "APROVEITE AS PROMO합ES DE FIM DE ANO.";
Caption[5]  = "APROVEITE AS PROMO합ES DE FIM DE ANO.";
Caption[6]  = "APROVEITE AS PROMO합ES DE FIM DE ANO.";
Caption[7]  = "APROVEITE AS PROMO합ES DE FIM DE ANO.";
Caption[8]  = "APROVEITE AS PROMO합ES DE FIM DE ANO.";
Caption[9]  = "APROVEITE AS PROMO합ES DE FIM DE ANO.";
Caption[10] = "APROVEITE AS PROMO합ES DE FIM DE ANO.";

// =====================================
// Do not edit anything below this line!
// =====================================

var tss;
var iss;
var jss = 1;
var pss = Picture.length-1;

var preLoad = new Array();
for (iss = 1; iss < pss+1; iss++){
preLoad[iss] = new Image();
preLoad[iss].src = Picture[iss];}

function runSlideShow(){
if (document.all){
document.images.PictureBox.style.filter="blendTrans(duration=3)";
document.images.PictureBox.style.filter="blendTrans(duration=CrossFadeDuration)";
document.images.PictureBox.filters.blendTrans.Apply();}
document.images.PictureBox.src = preLoad[jss].src;
if (document.getElementById) document.getElementById("CaptionBox").innerHTML= Caption[jss];
if (document.all) document.images.PictureBox.filters.blendTrans.Play();
jss = jss + 1;
if (jss > (pss)) jss=1;
tss = setTimeout('runSlideShow()', SlideShowSpeed);
}

</script>

</head>

<!--
Add the onload=runSlideShow() event call to the body tag.
//-->

<body onLoad="runSlideShow()" bgcolor="#F0F0F7">

<!--
The following table holds the images and captions.
Place the table in your page where you want the slideshow
to appear.  Follow the instructions for each table cell.
//-->

<table border="2" cellpadding="0" cellspacing="0">
  <tr>
    <!--
    The next table cell holds the images.
    Set cell and image width and height the same.
    The img src must have name=PictureBox in its
    tag.  Usually the first image in the Picture
    array in the script is used here.
    //-->
    <td width="500" height="243" align="center" valign="middle" bordercolordark="#333333">
    <img src="painel/imagens/topo-bg.jpg" name="PictureBox" width="230" height="230" >
    </td>
  </tr>
  <tr>
    <!-- 
    The next table cell holds the captions.
    This table cell must have id=CaptionBox and
    class=Caption in its tag. The default caption
    shows whilst loading in all browsers; NS4
    will show only the default caption, throughout.
    //-->
    <td id="CaptionBox" class="Caption" align="center" bgcolor="#BBBBFF">
    APROVEITE AS PROMO합ES DE FIM DE ANO.
    </td>
  </tr>
</table>
</body>