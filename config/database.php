<?php
	
	class Conectar {
		
		public static function conexion(){
			
			$conexion = new mysqli("localhost", "root", "", "mvcExamen");
			return $conexion;
			
		}
	}
?>