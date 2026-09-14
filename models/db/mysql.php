<?php
/**
* @author Eduardo Acevedo Farje
* @version 1.2.3 
* @web http://www.eduardoaf.com/blog-programacion/programacion-php/php-conectar-con-sql-server-utilizando-clase-singleton-cbasedatos/
* Clase tipo SINGLETON para interactuar con bases de datos sqlserver y mysql
*/
class CBaseDatos
{
    private $_sServidor;
    private $_sNombreBD;
    private $_sUsuario;
    private $_sClave;
    private $_sTipoBD;
   
    private $_oLinkId;
    private $_sMensaje;
    private $_isError;
    private $_iRowsAffected;
   
    /**
    * @var CBaseDatos
    */
    private static $_oSelf = null;
   
    private function __construct($sServidorBD="",$sNombreBD="",$sUserBD="",$sClaveBD="",$sTipoBD="")
    {
        $this->_sServidor = $sServidorBD;
        $this->_sNombreBD = $sNombreBD;
        $this->_sUsuario = $sUserBD;
        $this->_sClave = $sClaveBD;
        $this->_sTipoBD = $sTipoBD;

        if(empty($sServidorBD))$this->_sServidor = TFW_DB_SERVER;
        if(empty($sNombreBD))$this->_sNombreBD = TFW_DB_NAME;
        if(empty($sUserBD))$this->_sUsuario = TFW_DB_USER;
        if(empty($sClaveBD))$this->_sClave = TFW_DB_PASSWORD;
        if(empty($sTipoBD))$this->_sTipoBD = TFW_DB_TYPE;

        //object con Id de ConexiÃ³n
        $this->_oLinkId = null;
        $this->_sMensaje = "";
        $this->_isError = false;
    }
   
    /**
    * Este es el pseudo constructor singleton
    * Comprueba si la variable privada $_oSelf tiene un objeto
    * de esta misma clase, sino lo tiene lo crea y lo guarda en dicha variable
    * @return CBaseDatos
    */
    public static function get_instancia($sServidorBD="",$sNombreBD="",$sUserBD="",$sClaveBD="",$sTipo="")
    {
        if(!self::$_oSelf instanceof self)
        {
            self::$_oSelf = new self($sServidorBD,$sNombreBD,$sUserBD,$sClaveBD,$sTipo);
        }
        return self::$_oSelf;
    }
    //=================== CONECTAR ===========================
	private function conectar()
    {
        $sNombreBD = $this->_sNombreBD;
        if($this->_oLinkId==0 || $this->_oLinkId==null)
        {
            $oConnect = mysqli_connect($this->_sServidor,$this->_sUsuario,$this->_sClave);
            mysqli_set_charset($oConnect,'utf8');
            if(!$oConnect)
            {
                $this->_sMensaje = "ERROR 0003: No se puede conectar a la base de datos..! ".$this->_sNombreBD;
                $this->_isError = true;
                return false;
            }
            $isExisteBD  = mysqli_select_db($oConnect, $this->_sNombreBD);
            if(!$isExisteBD)
            {
                $this->_sMensaje = "ERROR 0004: La base de datos \"$sNombreBD\" ";
                $this->_isError = true;
                return false;
            }
            else
            {
                $this->_oLinkId = $oConnect;
                $this->_sMensaje = "ConexiÃ³n realizada con la bd: \"$sNombreBD\"";  
            }
        }
        return true;
    }
    //=================== FIN CONECTAR ===========================

    //==================== QUERY==================================
	public function query($sSQL, $sNombreTabla="table")
    {
		if(!$this->_oLinkId)
			$this->conectar();
        $arFilas = array();
        $id = 0;
		if(($oResource = mysqli_query($this->_oLinkId,$sSQL)))
		{
            if(($id = mysqli_insert_id($this->_oLinkId))==0)
            {
                while($arFila = @mysqli_fetch_assoc($oResource))
                {
                    $arFilas[] = $arFila;
                    unset($arFila);
                }
                @mysqli_free_result($oResource);
                return $arFilas;
            }
			else
            {
                return $id;
            }
		}
		else
		{
			return $id;
		} 
    }
    public function formatear($string)
    {
        if(!$this->_oLinkId)
            $this->conectar();
        return @mysqli_real_escape_string($this->_oLinkId, $string);
    }
    public function afectadas()
    {
		return @mysqli_rows_affected($this->_oLinkId);
    }
	public function cerrar_mysql()
    {
		return @mysqli_close($this->_oLinkId);
    }
    //==================== FIN QUERY ================================
}