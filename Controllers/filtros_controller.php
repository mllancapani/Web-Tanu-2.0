<?php
include("models/modulos.php");
include("models/usuarios.php");
class Filtros_controller extends Controller
{
	function __construct()
	{
		parent::__construct();
		if(!isset($_SESSION['COD_PERSONA']))
		{
			$this->salir("Sesión expirada");
		}
	}
	function filtro()
	{
		$codigo = $_POST['codigo'];
		$variable = trim($_POST['variable']);
		$titulo = trim($_POST['titulo']);
		$destino = trim($_POST['destino']);
		$dialog = trim($_POST['dialog']);
		$tipo = $_POST['tipo'];
		switch($tipo)
		{
			case '0'	:	$tpl = new TemplatePower("views/filtros/filtro.html");
							break;
			case '1'	:	$tpl = new TemplatePower("views/filtros/filtro.html");
							break;
			case '2'	:	$tpl = new TemplatePower("views/filtros/filtro.html");
							break;
			case '3'	:	$tpl = new TemplatePower("views/filtros/filtro_fecha.html");
							break;
			case '4'	:	$tpl = new TemplatePower("views/filtros/filtro_fecha_hora.html");
							break;
			case '5'	:	$tpl = new TemplatePower("views/filtros/filtro_vigente.html");
							break;
			case '6'	:	$tpl = new TemplatePower("views/filtros/filtro_fecha_simple.html");
							break;
			case '7'	:	$tpl = new TemplatePower("views/filtros/filtro.html");
							break;
		}
		$tpl->prepare();
		$tpl->assign("JS_CODIGO",$codigo);
		$tpl->assign("JS_CHECK_RADIO_".$codigo,"checked");
		$tpl->assign("JS_TITULO",$titulo);
		$tpl->assign("JS_VARIABLE",$variable);
		$tpl->assign("JS_DESTINO",$destino);
		$tpl->assign("JS_DIALOG",$dialog);
		$tpl->assign("JS_TIPO",$tipo);
		if($codigo!="-99" && strpos($codigo, '-'))
		{
			list($desde,$hasta)=explode("-",$codigo);
			if(strpos($desde, ' ') && $codigo!="-99")
			{
				list($hdesde,$mdesde,$sdesde)=explode(":",$hr_desde);
				list($fhasta,$hr_hasta)=explode(" ",$hasta);
				list($hhasta,$mhasta)=explode(":",$hr_hasta);

				$tpl->assign("FDESDE",$fdesde);
				$tpl->assign("MDESDE",$hdesde);
				$tpl->assign("FHASTA",$fhasta);
				$tpl->assign("MHASTA",$mhasta);
				$desc_hora_d = "";
				for($i='0';$i<24;$i++)
				{
					$tpl->newBlock("horas_d");
					if($i < '10')
						$desc_hora_d="0".$i;
					else
						$desc_hora_d=$i;
					$tpl->assign("HORA_D",$desc_hora_d);
					if($hdesde==$desc_hora_d)
						$tpl->assign("OPC_HDESDE","selected");
					else
						$tpl->assign("OPC_HDESDE","");
				}
				$desc_hora_h = "";
				for($i='0';$i<24;$i++)
				{
					$tpl->newBlock("horas_h");
					if($i < '10')
						$desc_hora_h="0".$i;
					else
						$desc_hora_h=$i;
					$tpl->assign("HORA_H",$desc_hora_h);
					if($hhasta==$desc_hora_h)
						$tpl->assign("OPC_HHASTA","selected");
					else
						$tpl->assign("OPC_HHASTA","");
				}
			}
			else
			{
				$tpl->assign("FDESDE",$desde);
				$tpl->assign("FHASTA",$hasta);
			}
		}
		else
		{
			$tpl->assign("FDESDE",date("d")."/".date("m")."/".date("Y"));
			$tpl->assign("FHASTA",date("d")."/".date("m")."/".date("Y"));
			$tpl->assign("MDESDE","00");
			$tpl->assign("MHASTA","59");
			for($i='0';$i<24;$i++)
			{
				$tpl->newBlock("horas_d");
				if($i < '10')
					$desc_hora_d="0".$i;
				else
					$desc_hora_d=$i;
				$tpl->assign("HORA_D",$desc_hora_d);
				if($desc_hora_d=="00")
					$tpl->assign("OPC_HDESDE","selected");
				else
					$tpl->assign("OPC_HDESDE","");
			}
			$desc_hora_h = "";
			for($i='0';$i<24;$i++)
			{
				$tpl->newBlock("horas_h");
				if($i < '10')
					$desc_hora_h="0".$i;
				else
					$desc_hora_h=$i;
				$tpl->assign("HORA_H",$desc_hora_h);
				if($desc_hora_h=="23")
					$tpl->assign("OPC_HHASTA","selected");
				else
					$tpl->assign("OPC_HHASTA","");
			}
		}
		if($tipo=='9')
		{
			for($i=0; $i < 5; $i++)
			{
				$tpl->newBlock("anhos");
				$tpl->assign("ANHO",($codigo-$i));
			}
		}
		$tpl->printToScreen();
	}
	function filtro_lineas()
	{
		$codigo = $_POST['codigo'];
		$base = trim($_POST['base']);
		$tipo = trim($_POST['tipo']);
		$variable = $_POST['variable'];
		$dialog = trim($_POST['dialog']);
		$texto = $_POST['texto'];
		switch($tipo)
		{
			case '0'	:	$tpl = new TemplatePower("views/filtros/filtro_lineas.html");
							break;
			case '1'	:	$tpl = new TemplatePower("views/filtros/filtro_lineas_img.html");
							break;
			case '2'	:	$tpl = new TemplatePower("views/filtros/filtro_lineas_estilo.html");
							break;
			case '7'	:	$tpl = new TemplatePower("views/filtros/filtro_unico.html");
							break;
			default 	:	$tpl = new TemplatePower("views/filtros/filtro_lineas.html");
							break;
		}
		$tpl->prepare();
		$busqueda = '0';
		if($texto != "" && $texto != "Buscar...")
		{
			$busqueda = '1';
		}
		if($base != "")
		{
			if($codigo=='-99')
				$seleccionados = '0';
			else
				$seleccionados = explode(",",$codigo);

			$array_base = array();
			if($busqueda == '1')
			{
				$array_search = array_unique(explode(",",trim($base,",")));
				$array_match = array();
				$array_resto = array();
				$codigo = "";
				$nombre = "";
				$ruta = "";
				$estilo = "";
				foreach($array_search AS $s):
					switch($tipo)
					{
						case '0'	:	list($nombre,$codigo) = explode("|",$s);
										break;
						case '1'	:	list($nombre,$codigo,$ruta) = explode("|",$s);
										break;
						case '2'	:	list($nombre,$codigo,$estilo) = explode("|",$s);
										break;
						case '7'	:	list($nombre,$codigo) = explode("|",$s);
										break;
					}
					if (preg_match("/".trim($texto)."/i",trim($nombre)))
						$array_match[] = $s;
					else
						$array_resto[] = $s;
				endforeach;
				sort(array_unique($array_match));
				sort(array_unique($array_resto));
				$final = array_merge($array_match,$array_resto);
				$array_base = $final;
			}
			else
			{
				$array_base = array_unique(explode(",",trim($base,",")));
			}
			$match = '0';
			$i = 0;
			$codigo = "";
			$nombre = "";
			$ruta = "";
			$estilo = "";
			foreach($array_base AS $b):
				switch($tipo)
				{
					case '0'	:	list($nombre,$codigo) = explode("|",$b);
									break;
					case '1'	:	list($nombre,$codigo,$ruta) = explode("|",$b);
									break;
					case '2'	:	list($nombre,$codigo,$estilo) = explode("|",$b);
									break;
					case '7'	:	list($nombre,$codigo) = explode("|",$b);
									break;
				}
				if(is_array($seleccionados))
				{
					$match='0';
					foreach($seleccionados AS $s)
					{
						if($s==$codigo)
						{
							$match='1';
							break;
						}
					}
				}
				$tpl->newBlock("lineas");
				if($i%2==0)
				{
					$tpl->assign("STYLE","lectura1");
					$tpl->assign("STYLE_I","lectura1_i");
				}
				else
				{
					$tpl->assign("STYLE","lectura2");
					$tpl->assign("STYLE_I","lectura2_i");
				}
				if($tipo=='1')
				{
					if(file_exists("../".$ruta))
						$tpl->assign("IMGURL",$ruta);
					else
						$tpl->assign("IMGURL", "img/sin_imagen.png");
				}
				if($tipo=='2')
				{
					$tpl->assign("STYLE_E",$estilo);
				}
				if($match=='1')
					$tpl->assign("CHECKED","checked");
				else
					$tpl->assign("CHECKED","");
				$tpl->assign("JS_DIALOG",($dialog+1));
				$tpl->assign("VARIABLE",$variable);
				$tpl->assign("CODIGO",$codigo);
				$tpl->assign("NOMBRE",$nombre);
				$codigo = "";
				$nombre = "";
				$ruta = "";
				$estilo = "";
				$match='0';
				$i++;
			endforeach;
		}
		$tpl->printToScreen();
	}
}

?>