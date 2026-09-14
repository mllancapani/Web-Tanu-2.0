<?php
	include("db/cnt_localhost.php");
	class personas
	{
		private $db = null;
		function __construct()
		{
			$this->db = CBaseDatos::get_instancia();
		}
		function lista_calidades_prs()
		{
			return $this->db->query("SELECT * FROM prs_calidad ORDER BY cod_calidad;");
		}
		function select_simple($cod_persona)
		{
			return $this->db->query("SELECT cod_persona,p.cod_empresa,nombre,nom_cargo,cod_cco
										FROM personas p
										LEFT JOIN prs_cargo c ON c.cod_cargo=p.cod_cargo
										WHERE cod_persona='$cod_persona';");
		}
		function select_general($cod_persona)
		{
			return $this->db->query("SELECT cod_persona,rut,cod_sede,nombre,apellidos,direccion,cod_salud,cod_afp,cod_cco,cod_cargo,cod_estado_prs,n.cod_pais AS cod_pais_nac, cod_ciudad_nac, r.cod_pais AS cod_pais_res, cod_ciudad_res,
                                        pn.iso AS ISO_NAC,pr.iso AS ISO_RES, n.nom_ciudad AS NOM_CIUDAD_NAC, r.nom_ciudad AS NOM_CIUDAD_RES,
                                        DATE_FORMAT(fecha_nac,'%d/%m/%Y') AS FEC_NAC
                                        FROM personas p
                                        LEFT JOIN ciudades n ON n.cod_ciudad=p.cod_ciudad_nac
                                        LEFT JOIN ciudades r ON r.cod_ciudad=p.cod_ciudad_res
                                        LEFT JOIN paises pn ON pn.cod_pais=n.cod_pais
                                        LEFT JOIN paises pr ON pr.cod_pais=r.cod_pais
                                        WHERE cod_persona='$cod_persona';");
		}
		function select_persona($cod_persona)
		{
			return $this->db->query("SELECT *, DATE_FORMAT(fecha_registro,'%d/%m/%Y') AS fecha
									FROM personas p
									INNER JOIN prs_estado e ON e.cod_estado_prs=p.cod_estado_prs
									LEFT JOIN prs_vinculacion v ON v.cod_persona=p.cod_persona AND v.vigente='1'
									LEFT JOIN prs_calidad q ON q.cod_prs_calidad=v.cod_prs_calidad AND q.vigente='1'
									LEFT JOIN centro_costo a ON a.cod_cco=p.cod_cco AND a.vigente='1'
									LEFT JOIN prs_cargo c ON c.cod_cargo=p.cod_cargo
									LEFT JOIN sedes s ON s.cod_sede=p.cod_sede
									LEFT JOIN empresas m ON m.cod_empresa=p.cod_empresa
									WHERE p.cod_persona='$cod_persona';");
		}
		function listado_total_personas()
		{
			return $this->db->query("SELECT * FROM personas p
									INNER JOIN centro_costo a ON a.cod_cco=p.cod_cco AND a.vigente='1'
									INNER JOIN empresa e ON e.cod_empresa=p.cod_empresa
									WHERE cod_estado_persona!='0'
									ORDER BY nombre;");
		}
		function buscar_persona($texto)
		{
			$query="";
			if($texto!='')
			{
				if(is_numeric($texto))
				{
					$query .= " AND p.cod_persona LIKE '".$texto."%'";
				}
				else
				{
					$arr = explode(' ',$texto);
					for($i=0,$cont=0;isset($arr[$i]);$i++)
					{
						if ($arr[$i] != '')
							$palabras[$cont++]=$arr[$i];
					}					
					for($i=0;isset($palabras[$i]);$i++)
					{
						$query .= " AND concat(nombre,apellidos) LIKE '%".utf8_decode($palabras[$i])."%'";
					}
				}
			}
			return $this->db->query("SELECT * FROM personas p
									WHERE cod_estado_prs NOT IN (-1,0)
									".$query."
									ORDER BY nombre;");
		}
		function listado_personas($cod_persona,$cod_cargo,$cod_prs_calidad,$cod_cco,$cod_estado_prs,$texto=null)
		{
			$query="";
			if($texto!=''&& $texto!='Buscar...')
			{
				if(is_numeric($texto))
				{
					$query .= " AND cod_persona LIKE '".$texto."%'";
				}
				else
				{
					$arr = explode(' ',$texto);
					for($i=0,$cont=0;isset($arr[$i]);$i++)
					{
						if ($arr[$i] != '')
							$palabras[$cont++]=$arr[$i];
					}
					
					for($i=0;isset($palabras[$i]);$i++)
					{
						$query .= "AND nombre LIKE '%".utf8_decode($palabras[$i])."%'";
					}
				}
			}
			if($cod_persona!='-99')
				$query .= " AND cod_persona IN (".$cod_persona.")";
			if($cod_cargo!='-99')
				$query .= " AND COD_CARGO IN (".$cod_cargo.")";
			if($cod_prs_calidad!='-99')
					$query .= " AND COD_PRS_CAL IN (".$cod_prs_calidad.")";
			if($cod_cco!='-99')
				$query .= " AND COD_CCO IN (".$cod_cco.")";
			if($cod_estado_prs!='-99')
				$query .= " AND cod_estado_prs IN (".$cod_estado_prs.")";

			return $this->db->query("SELECT * FROM (SELECT p.cod_persona,rut,nombre,apellidos,
										p.cod_estado_prs, nom_estado_prs, css_estado_prs,
										CASE WHEN v.cod_persona IS NULL THEN 0 ELSE v.cod_prs_calidad END AS COD_PRS_CAL,
										CASE WHEN v.cod_persona IS NULL THEN 'SIN VÍNCULO' ELSE nom_prs_calidad END AS NOM_PRS_CAL,
										CASE WHEN v.cod_persona IS NULL THEN 'bg_gris' ELSE css_prs_calidad END AS CSS_CALIDAD,
										p.cod_cargo AS COD_CARGO,
										nom_cargo AS NOM_CARGO,
										p.cod_cco AS COD_CCO,
										CASE WHEN p.cod_cco=0 THEN nom_cco ELSE CONCAT(p.cod_cco,' ',nom_cco) END AS NOM_CCO,	
										DATE_FORMAT(fecha_registro,'%d/%m/%Y') AS FECHA_REGISTRO,
                                        DATE_FORMAT(fecha_nac,'%d/%m/%Y') AS FECHA_NAC
                                        FROM personas p
                                        INNER JOIN prs_estado e ON e.cod_estado_prs=p.cod_estado_prs
                                        LEFT JOIN sedes s ON s.cod_sede=p.cod_sede
                                        LEFT JOIN prs_vinculacion v ON v.cod_persona=p.cod_persona
                                        LEFT JOIN prs_calidad q ON q.cod_prs_calidad=v.cod_prs_calidad
                                        LEFT JOIN centro_costo a ON a.cod_cco=p.cod_cco AND a.vigente='1'
                                        LEFT JOIN prs_cargo c ON c.cod_cargo=p.cod_cargo) AS T
                                        WHERE 1=1
										".$query."
                                        ORDER BY nombre;");
		}
		function buscar_pais($texto)
		{
			return $this->db->query("SELECT *,LOWER(iso) AS FLAG FROM paises WHERE nom_pais LIKE '".$texto."%' ORDER BY nom_pais;");
		}
		function listado_paises()
		{
			return $this->db->query("SELECT * FROM paises ORDER BY nom_pais;");
		}
		function listado_ciudades($cod_pais)
		{
			return $this->db->query("SELECT * FROM ciudades WHERE cod_pais='$cod_pais' ORDER BY nom_ciudad;");
		}
		function buscar_ciudades($cod_pais,$texto)
		{
			return $this->db->query("SELECT *,LOWER(iso) AS FLAG 
										FROM ciudades c
										INNER JOIN paises p ON p.cod_pais=c.cod_pais
										WHERE c.cod_pais='$cod_pais'
										AND UPPER(nom_ciudad) LIKE '".strtoupper($texto)."%'
										ORDER BY nom_ciudad;");
		}
		function listado_empresas()
		{
			return $this->db->query("SELECT * FROM empresas ORDER BY nom_empresa;");
		}
		function listado_sedes()
		{
			return $this->db->query("SELECT * FROM sedes ORDER BY nom_sede;");
		}
		function listado_cargos()
		{
			return $this->db->query("SELECT * FROM prs_cargo ORDER BY prs_cargo;");
		}
		function listado_ccos()
		{
			return $this->db->query("SELECT * FROM centro_costo ORDER BY cod_cco;");
		}
		function listado_salud()
		{
			return $this->db->query("SELECT * FROM prs_salud ORDER BY cod_salud;");
		}
		function listado_afp()
		{
			return $this->db->query("SELECT * FROM prs_afp ORDER BY nom_afp;");
		}
		function esta_persona($cod_persona)
		{
			$tmp=$this->db->query("SELECT * FROM personas WHERE cod_persona='$cod_persona';");
			if(isset($tmp['0']))
				return 1;
			else
				return 0;
		}
		function mi_sede()
		{
			return $this->db->query("SELECT * FROM sedes
										INNER JOIN empresa e ON e.cod_empresa=s.cod_empresa 
										WHERE cod_sede='".$_SESSION['COD_SEDE']."';");
		}
		function crear_base_persona($cod_persona,$rut,$cod_estado_prs,$nombre,$apellidos,$fecha_nac,$cod_ciudad_nac,$cod_ciudad_res,$direccion)
		{
			$existe=0;
			if($this->esta_persona($cod_persona)==0)
			{
				list($dia,$mes,$ano)=explode("/",$fecha_nac);
				$dt_nac = $ano."-".$mes."-".$dia." 00:00:00";
				$tmp=$this->db->query("INSERT INTO personas (cod_persona,rut,cod_estado_prs,nombre,apellidos,fecha_nac,cod_ciudad_nac,cod_ciudad_res,direccion,cod_usuario,registro)
				VALUES('$cod_persona','$rut','$cod_estado_prs','".$nombre."','".$apellidos."','".$dt_nac."','$cod_ciudad_nac','$cod_ciudad_res','$direccion','".$_SESSION['COD_PERSONA']."',NOW());");
			}
			else
			{
				$existe=1;
			}
			return $existe;
		}
		function modificar_persona($cod_persona,$rut,$cod_estado_prs,$nombre,$apellidos,$fecha_nac,$cod_ciudad_nac,$cod_ciudad_res,$direccion)
		{
			list($dia,$mes,$ano)=explode("/",$fecha_nac);
			$dt_nac = $ano."-".$mes."-".$dia." 00:00:00";
			$this->db->query("UPDATE personas SET rut='$rut',cod_estado_prs='$cod_estado_prs',nombre='".$nombre."',apellidos='".$apellidos."',fecha_nac='".$dt_nac."',cod_ciudad_nac='$cod_ciudad_nac',cod_ciudad_res='$cod_ciudad_res',direccion='$direccion',cod_usuario='".$_SESSION['COD_PERSONA']."',registro=NOW()
								WHERE cod_persona='$cod_persona';");
		}
		function eliminar_persona($cod_persona)
		{
			$this->db->query("UPDATE personas SET cod_estado_prs='-1' WHERE cod_persona='$cod_persona';");
		}
		function begin_tran()
		{
		  return $this->db->query("START TRANSACTION;");
		}

		function commit_tran()
		{
		  return $this->db->query("COMMIT;");
		}
	}
?>
