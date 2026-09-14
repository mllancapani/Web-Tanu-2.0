<?php
include("tcpdf.php");

class TABLASPDF  extends TCPDF
{
	var $widths;
	var $aligns;
	var $institucion;
	var $facultad;
	var $depto;
    var $xheadercolor = array(0,0,200);
    var $xfootertext  = 'Smart Place';
    var $xfooterfont  = PDF_FONT_NAME_MAIN ;
    var $xfooterfontsize = 8 ;
    var $cMargin = 1 ;
    /**
    * Overwrites the default header
    * set the text in the view using
    *    $fpdf->xheadertext = 'YOUR ORGANIZATION';
    * set the fill color in the view using
    *    $fpdf->xheadercolor = array(0,0,100); (r, g, b)
    * set the font in the view using
    *    $fpdf->setHeaderFont(array('YourFont','',fontsize));
    */
    function Header()
    {
        list($r, $b, $g) = $this->xheadercolor;
		$this->setJPEGQuality(247);
		$this->Image('../img/logo_main.png', 5 ,5, 49, 16, '', 'http://smart-place.cl', '', true, 247);
    }
	
    /**
    * Overwrites the default footer
    * set the text in the view using
    * $fpdf->xfootertext = 'Copyright © %d YOUR ORGANIZATION. All rights reserved.';
    */
	function obtener_x()
	{
		return $this->GetX();
	}
	function obtener_y()
	{
		return $this->GetY();
	}
    function Footer()
    {
        $this->SetY(-20);
    }
	function SetWidths($w)
	{
		//Set the array of column widths
		$this->widths=$w;
	}

	function SetAligns($a)
	{
		//Set the array of column alignments
		$this->aligns=$a;
	}

	function Row($data,$tipo,$alinear=null,$border=null)
	{
		//Calculate the height of the row
		$nb=0;
		for($i=0;$i<count($data);$i++)
			$nb=max($nb,$this->NbLines($this->widths[$i],$data[$i]));
		$h=5*$nb;

		//Issue a page break first if needed
		$this->CheckPageBreak2($h);
		//Draw the cells of the row
		for($i=0;$i<count($data);$i++)
		{
			$w=$this->widths[$i];
			if($alinear==null)	$alinear='L';
			$a=isset($this->aligns[$i]) ? $this->aligns[$i] : $alinear;
			//Save the current position
			$x=$this->GetX();
			$y=$this->GetY();
			if($border==null)
			{
				//Draw the border
				$this->Rect($x,$y,$w,$h);
			}
			else
			{
				if($border=='2')
				{
					$this->Line($x, $y, $x, $y + $h);
					$this->Line($x + $w, $y, $x + $w, $y + $h);
				}
				if($border=='3')
				{
					$this->Line($x, $y, $x, $y + $h);
					$this->Line($x + $w, $y, $x + $w, $y + $h);
					$this->Line($x, $y + $h, $x + $w, $y + $h);
				}
			}
			//Print the text
			$this->MultiCell($w,6,$data[$i],0,$a,$tipo);
			//Put the position to the right of the cell
			$this->SetXY($x+$w,$y);
		}
		//Go to the next line
		$this->Ln($h);
	}

	function CheckPageBreak2($h)
	{
		//If the height h would cause an overflow, add a new page immediately
		if($this->GetY()+$h>$this->PageBreakTrigger)
			$this->AddPage($this->CurOrientation);
	}

	function NbLines($w,$txt)
	{
		//Computes the number of lines a MultiCell of width w will take
		$cw=&$this->CurrentFont['cw'];
		if($w==0)
			$w=$this->w-$this->rMargin-$this->x;
		$wmax=($w-2*$this->cMargin)*1000/$this->FontSize;
		$s=str_replace("\r",'',$txt);
		$nb=strlen($s);
		if($nb>0 && $s[$nb-1]=="\n")
			$nb--;
		$sep=-1;
		$i=0;
		$j=0;
		$l=0;
		$nl=1;
		while($i<$nb)
		{
			$c=$s[$i];
			if($c=="\n")
			{
				$i++;
				$sep=-1;
				$j=$i;
				$l=0;
				$nl++;
				continue;
			}
			if($c==' ')
				$sep=$i;

			$numero_l = $this->ANSI($c);
			$l+=$cw[$numero_l];
			if($l>$wmax)
			{
				if($sep==-1)
				{
					if($i==$j)
						$i++;
				}
				else
					$i=$sep+1;
				$sep=-1;
				$j=$i;
				$l=0;
				$nl++;
			}
			else
			{
				$i++;
			}
		}
		return $nl;
	}

	function ANSI($char)
	{
		$n = 0;
		if($char==" ")	$n = 58;
		if($char=="*")	$n = 42;
		if($char=="-")	$n = 45;
		if($char==".")	$n = 46;
		if($char=="/")	$n = 47;

		if($char=="0")	$n = 48;
		if($char=="1")	$n = 49;
		if($char=="2")	$n = 50;
		if($char=="3")	$n = 51;
		if($char=="4")	$n = 52;
		if($char=="5")	$n = 53;
		if($char=="6")	$n = 54;
		if($char=="7")	$n = 55;
		if($char=="8")	$n = 56;
		if($char=="9")	$n = 57;

		if($char=="A")	$n = 65;
		if($char=="B")	$n = 66;
		if($char=="C")	$n = 67;
		if($char=="D")	$n = 68;
		if($char=="E")	$n = 69;
		if($char=="F")	$n = 70;
		if($char=="G")	$n = 71;
		if($char=="H")	$n = 72;
		if($char=="I")	$n = 73;
		if($char=="J")	$n = 74;
		if($char=="K")	$n = 75;
		if($char=="L")	$n = 76;
		if($char=="M")	$n = 77;
		if($char=="N")	$n = 78;
		if($char=="Ñ")	$n = 78;
		if($char=="O")	$n = 79;
		if($char=="P")	$n = 80;
		if($char=="Q")	$n = 81;
		if($char=="R")	$n = 82;
		if($char=="S")	$n = 83;
		if($char=="T")	$n = 84;
		if($char=="U")	$n = 85;
		if($char=="V")	$n = 86;
		if($char=="W")	$n = 87;
		if($char=="X")	$n = 88;
		if($char=="Y")	$n = 89;
		if($char=="Z")	$n = 90;
		if($char=="[")	$n = 91;


		if($char=="a")	$n = 97;
		if($char=="b")	$n = 98;
		if($char=="c")	$n = 99;
		if($char=="d")	$n = 100;
		if($char=="e")	$n = 101;
		if($char=="f")	$n = 102;
		if($char=="g")	$n = 103;
		if($char=="h")	$n = 104;
		if($char=="i")	$n = 105;
		if($char=="j")	$n = 106;
		if($char=="k")	$n = 107;
		if($char=="l")	$n = 108;
		if($char=="m")	$n = 109;
		if($char=="n")	$n = 110;
		if($char=="ñ")	$n = 110;
		if($char=="o")	$n = 111;
		if($char=="p")	$n = 112;
		if($char=="q")	$n = 113;
		if($char=="r")	$n = 114;
		if($char=="s")	$n = 115;
		if($char=="t")	$n = 116;
		if($char=="u")	$n = 117;
		if($char=="v")	$n = 118;
		if($char=="w")	$n = 119;
		if($char=="x")	$n = 120;
		if($char=="y")	$n = 121;
		if($char=="z")	$n = 122;

		return $n;

	}

	/*	Imprime en el pie de la pagina, antes de la firma, la fecha de impresion del certificado	*/
	function imprime_fecha($pdf,$para){
		//es certificado de alumno regular pra tramite interno
		if($para==3){
			$y = 188;	//$y = 190;
		}
		else{
			$y = 188; //$y = 183; 
		}
   	
//		$pdf->SetFont("Arial","",10);
		setlocale(LC_TIME,"es_CL");
		list($dia,$mes,$ano)=split("-",strftime("%d-%B-%Y"));
		//list($dia,$mes,$ano)=split("-","26-Febrero-2010");  // CAMBIAR PORQUE LA SRA. ELBA NO ESTA
		$pdf->SetXY(118,$y);	//$pdf->SetXY(123,$y);
		$pdf->Cell(5, 10,$dia,0,"L",0); 
		$pdf->SetX(135);	//$pdf->SetX(140);
		$pdf->Cell(25, 10,utf8_decode($mes),0,"L",0); 
		$pdf->SetX(200);	//$pdf->SetX(205);
		$pdf->Cell(5, 10,$ano,0,"L",0); 
	}

	/**
	* Imprime cual es el destino del certificado si lo hubiere.
	*/
	function imprime_para($pdf,$para,$para_str,$obs,$lugar_dest)
	{
		if($para==3){
			$y = 153;	//$y = 150;
		}
		else {
			$y = 153;	//$y = 145;
		}
		$pdf->SetXY(127,$y);
		//$pdf->write($INTERLINEADO,utf8_decode($para));

		if(strlen($lugar_dest))
		{
			//$lugar_dest=strtoupper($lugar_dest);
			//$lugar_dest=preg_replace("/(PARA SER PRESENTADO EN|PRESENTADO|PRESENTADO EN|PRESENTADO PARA|PARA)
			///","",$lugar_dest);
			//$lugar_dest=preg_replace("/(SER ENTREGADO|ENTREGADO|SER ENTREGADO EN)/","",$lugar_dest);
			if(strlen($para_str))
				$lugar_dest_para=$lugar_dest.", ".$para_str;	
			else
				$lugar_dest_para=$lugar_dest;	
			if(strlen($lugar_dest_para)<=38)
				$pdf->MultiCell(0,5,utf8_decode($lugar_dest_para),0,"L",0); 
			else{
				$pdf->MultiCell(0,5,utf8_decode($lugar_dest).", ",0,"L",0); 
				$pdf->SetXY(30,159);
				$pdf->MultiCell(0,5,utf8_decode($para_str),0,"L",0); 
			}
		}
		else
			$pdf->MultiCell(0,5,utf8_decode($para_str),0,"L",0); 
	}
}
?>
