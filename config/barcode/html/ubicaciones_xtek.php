<?php
define('IN_CB', true);
include_once('include/function.php');
include_once('../../clases/xtek.php');
$filetype = 'PNG';
$dpi = 72;
$scale = 1;
$rotation = 0;
$font_family = 'Arial.ttf';
$font_size = 8;
$checksum = '';
$img='default.png';

registerImageKey('filetype', $filetype);
registerImageKey('dpi', $dpi);
registerImageKey('scale', $scale);
registerImageKey('rotation', $rotation);
registerImageKey('font_family', $font_family);
registerImageKey('font_size', $font_size);

$cntX = new xtek();

$ubicaciones=$cntX->listado_ubicaciones();
$characters = array('0', '1', '2', '3', '4', '5', '6', '7', '8', '9', 'A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z', '-', '.', '&nbsp;', '$', '/', '+', '%');
echo "<input id='checksum' name='checksum' value='1' type='hidden'></input>";
registerImageKey('checksum', $checksum);
registerImageKey('code', 'BCGcode39');
if(isset($ubicaciones['0']))
{
	echo "<div class='output'>";
	foreach($ubicaciones AS $u):
		registerImageKey('text', stripslashes($u['codubicacion']));
		$text = convertText($u['codubicacion']);
		echo "<table>";
		echo "<tr>";
		echo "<td style='border: solid 1px;font-size: 13px; font-family: Arial;'><b>CALLE:</b> ".$u['calle']."</td>";
		echo "<td style='border: solid 1px;font-size: 13px; font-family: Arial;'><b>TORRE:</b> ".$u['torre']."</td>";
		echo "<td style='border: solid 1px;font-size: 13px; font-family: Arial;'><b>PISO:</b> ".$u['piso']."</td>";
		echo "</tr><tr>";
		echo "<td colspan='3'>";
		echo "<section class='output' align='center'>";
		$finalRequest = '';
		foreach (getImageKeys() as $key => $value) 
		{
			$finalRequest .= '&' . $key . '=' . urlencode($value);
		}
		if (strlen($finalRequest) > 0) 
		{
			$finalRequest[0] = '?';
		}
		echo "<div id='imageOutput'>";
		if ($imageKeys['text'] !== '') 
		{ 
			echo "<img src='image.php".$finalRequest."' alt='Barcode Image' />";
		}
		echo "</div>";
		echo "</section>";
		echo "</td>";
		echo "</tr>";
		echo "</table>";
		echo "<br>";
	endforeach;
	echo "</div>";
}

