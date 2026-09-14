<?php
define('IN_CB', true);
include_once('include/function.php');

$filetype = 'PNG';
$dpi = 72;
$scale = 1;
$rotation = 0;
$font_family = 'Arial.ttf';
$font_size = 8;
$cod_persona = isset($_GET['cod_persona']) ? $_GET['cod_persona'] : '11111111';
$cod_empresa = isset($_GET['cod_empresa']) ? $_GET['cod_empresa'] : '10';
$nombre = isset($_GET['nombre']) ? $_GET['nombre'] : 'ERROR';
$checksum = '';
$img='default.png';
registerImageKey('filetype', $filetype);
registerImageKey('dpi', $dpi);
registerImageKey('scale', $scale);
registerImageKey('rotation', $rotation);
registerImageKey('font_family', $font_family);
registerImageKey('font_size', $font_size);
registerImageKey('text', stripslashes($cod_persona));
$text = convertText($cod_persona);

registerImageKey('checksum', $checksum);
registerImageKey('code', 'BCGcode39');

$characters = array('0', '1', '2', '3', '4', '5', '6', '7', '8', '9', 'A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z', '-', '.', '&nbsp;', '$', '/', '+', '%');
?>
<input id='checksum' name='checksum' value='1' type='hidden'></input>
<?php
if (!defined('IN_CB')) { die('You are not allowed to access to this page.'); }
?>
	<div class="output">
	<table>
	<td><?php 
			if(file_exists("../../img/img_usuarios/IMG".$cod_empresa."/".$cod_persona.".jpg"))
				$img="IMG".$cod_empresa."/".$cod_persona.".jpg";
		?>
		<img src='../../img/img_usuarios/<?php echo $img; ?>' width='100'/>
	</td>
	<td>
	<img src='../../img/sna_logo_art.png' width='180'/><br>
	<span style="font-size: 12px; font-family: Arial;"><b><?php echo $nombre; ?><b></span>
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