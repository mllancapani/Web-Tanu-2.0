<?php
class Archivo_controller extends Controller
{
	function __construct()
	{
		parent::__construct();
		if(!isset($_SESSION['COD_PERSONA']))
		{
			$this->salir("Sesión expirada");
		}
	}
	function cargar_icono()
	{
		$tpl = new TemplatePower("views/archivo/cargar_icono.html");
		$tpl->prepare();
		$ruta = $_POST['ruta'];
		$archivos = scandir('img/'.$ruta);
		$salto = 0;
		for($i=0;isset($archivos[$i]);$i++)
		{
			if($archivos[$i] != '' && $archivos[$i] != '.' && $archivos[$i] != '..' && $archivos[$i] != 'originales' && $archivos[$i] != 'Thumbs.db')
			{
				$tpl->newBlock("archivos");
				$tpl->assign("RUTA",$ruta);
				if($salto%5==0)
					$tpl->assign("SALTO","</tr><tr>");
				else
					$tpl->assign("SALTO","");
				$tpl->assign("ARCHIVO",$archivos[$i]);
				$salto++;
			}
		}
		$tpl->printToScreen();
	}
	function eliminar_archivo()
	{
		$ruta = trim($_POST['ruta']);
		unlink($ruta);
	}
	function guardar_archivo()
	{
		$ruta = $_GET['ruta'];
		$filename = $_FILES['archivo']['name'];
		$tmp_name = $_FILES['archivo']['tmp_name'];
		$filesize = $_FILES['archivo']['size'];
		if(!file_exists($ruta))
			mkdir($ruta,'0777');
		$uploaddir = $ruta."/".$filename;
		$exito=false;
		$file=explode(".",$filename);
		$n=count($file);
		$ext=$file[$n-1];
		if($ext=="jpg"||$ext=="jpeg"||$ext=="gif"||$ext=="bmp"||$ext=="JPG"||$ext=="GIF"||$ext=="BMP")
		{
			$tmp_uploaddir="C:/wamp/www/temp/TMP.png";
			$exito=move_uploaded_file($tmp_name,$tmp_uploaddir);
			list($ancho, $altura, $tipo, $atr)=getimagesize($tmp_uploaddir);
			if($ancho > '500' || $altura > '500')
			{
				if($exito)
				{
					$new_altura=(500*$altura)/$ancho;
					$cntU->load($tmp_uploaddir);
					$cntU->resize(500,$new_altura);
					$cntU->save($uploaddir);
				}	
			}
			else
			{
				$exito=move_uploaded_file($tmp_name,$uploaddir);
			}
			unlink($tmp_uploaddir);
		}
		else
		{
			if($ext!="png"||$ext!="PNG")
				$exito=move_uploaded_file($tmp_name,$uploaddir);
		}
		$cntR->ingresar_rastro("INGRESAR","ruta=".$uploaddir);
	}
	function guardar_arch_cam()
	{
		$ruta = $_GET['ruta'];
		$codigo = $_GET['codigo'];
		$nom_archivo = date("Y").date("m").date("d").date("i").date("s")."-".$codigo;
		$filename = $_FILES['archivo']['name'];
		$tmp_name = $_FILES['archivo']['tmp_name'];
		$filesize = $_FILES['archivo']['size'];
		if(!file_exists($ruta))
			mkdir($ruta,'0777');
		$file = explode(".",$filename);
		$n = count($file);
		$ext = $file[$n-1];
		if($ext=="jpg"||$ext=="JPG"||$ext=="jpeg"||$ext=="JPEG"||$ext=="png"||$ext=="PNG")
		{
			$uploaddir = $ruta."/".$nom_archivo.".".$ext;
			$exito = move_uploaded_file($tmp_name,$uploaddir);
		}
	}
	function popup_opcion_archivo()
	{
		$tpl = new TemplatePower("views/archivo/popup_opcion_archivo.html");
		$tpl->prepare();
		$nom_archivo = $_POST['filename'];
		$capa = $_POST['capa'];
		$tpl->assign("RUTA","http://".$_SERVER["HTTP_HOST"]."/outexcel");
		$tpl->assign("NOM_ARCHIVO",$nom_archivo);
		$tpl->assign("CAPA",$capa);
		$tpl->assign("MAIL","edgardo.barria@smart-place.cl");
		$tpl->printToScreen();
	}
	function ver_doc()
	{
		if($_SESSION['ANDROID']==1)
		{
			$tpl = new TemplatePower("views/archivo/ver_doc_android.html");
		}
		else
		{
			$tpl = new TemplatePower("views/archivo/ver_doc.html");
		}
		$tpl->prepare();
		$ruta = $_POST['ruta'];
		$tpl->assign("RUTA",$ruta);
		$tpl->printToScreen();
	}
}

?>