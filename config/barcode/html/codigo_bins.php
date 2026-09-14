<?php
define('IN_CB', true);
include_once('include/function.php');
$filetype = 'PNG';
$dpi = 72;
$scale = 2;
$rotation = 0;
$font_family = 'Arial.ttf';
$font_size = 8;
$codigo = isset($_GET['codigo']) ? $_GET['codigo'] : '11111111';
$color = isset($_GET['color']) ? $_GET['color'] : 'S/C';
$checksum = '';
$img='default.png';
registerImageKey('filetype', $filetype);
registerImageKey('dpi', $dpi);
registerImageKey('scale', $scale);
registerImageKey('rotation', $rotation);
registerImageKey('font_family', $font_family);
registerImageKey('font_size', $font_size);
registerImageKey('text', stripslashes($codigo));
$text = convertText($codigo);

registerImageKey('checksum', $checksum);
registerImageKey('code', 'BCGcode39');

$characters = array('0', '1', '2', '3', '4', '5', '6', '7', '8', '9', 'A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z', '-', '.', '&nbsp;', '$', '/', '+', '%');
?>
<input id='checksum' name='checksum' value='1' type='hidden'></input>
<?php
if (!defined('IN_CB')) { die('You are not allowed to access to this page.'); }
?>
	<div class="output">
	<img src='../../img/sna_logo_art.png' width='200'/><br>
	<table>
	<td style="padding-left: 2px;">
	<span style="font-size: 14px; font-family: Arial;">NRO. BINS : <b><?php echo (int)$codigo; ?></b></span><br>
	<span style="font-size: 14px; font-family: Arial;">COLOR : <b><?php echo $color; ?></b></span>
		<br>
				<section class="output" align='center'>
					<?php
						$finalRequest = '';
						foreach (getImageKeys() as $key => $value) {
							$finalRequest .= '&' . $key . '=' . urlencode($value);
						}
						if (strlen($finalRequest) > 0) {
							$finalRequest[0] = '?';
						}
					?>
					<div id="imageOutput">
						<?php if ($imageKeys['text'] !== '') { ?><img src="image.php<?php echo $finalRequest; ?>" alt="Barcode Image" /><?php }
						else { ?><?php } ?>
					</div>
				</section>
	</td>
	</table>
	</div>
    </body>
</html>