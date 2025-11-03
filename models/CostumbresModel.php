<?php
	
	class Costumbres_model {
		
		private $db;
		private $costumbres;
		
		public function __construct(){
			$this->db = Conectar::conexion();
			$this->costumbres = array();
		}
		
		public function get_costumbres()
		{
			$sql = "SELECT * FROM costumbres";
			$resultado = $this->db->query($sql);
			while($row = $resultado->fetch_assoc())
			{
				$this->costumbres[] = $row;
			}
			return $this->costumbres;
		}
		
		public function insertar($nombre, $descripcion, $region, $fecha_celebracion){
			
			$resultado = $this->db->query("INSERT INTO costumbres (nombre, descripcion, region, fecha_celebracion) VALUES ('$nombre', '$descripcion', '$region', '$fecha_celebracion')");
			
		}
		
		public function modificar($id, $nombre, $descripcion, $region, $fecha_celebracion){
			
			$resultado = $this->db->query("UPDATE costumbres SET nombre='$nombre', descripcion='$descripcion', region='$region', fecha_celebracion='$fecha_celebracion' WHERE id = '$id'");			
		}
		
		public function eliminar($id){
			
			$resultado = $this->db->query("DELETE FROM costumbres WHERE id = '$id'");
			
		}
		
		public function get_costumbre($id)
		{
			$sql = "SELECT * FROM costumbres WHERE id='$id' LIMIT 1";
			$resultado = $this->db->query($sql);
			$row = $resultado->fetch_assoc();

			return $row;
		}
	} 
?>