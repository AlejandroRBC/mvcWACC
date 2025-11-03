<?php
	
	class CostumbresController {
		
		public function __construct(){
			require_once "models/CostumbresModel.php";
		}
		
		public function index(){
			
			
			$costumbres = new Costumbres_model();
			$data["titulo"] = "Costumbres";
			$data["costumbres"] = $costumbres->get_costumbres();
			
			require_once "views/costumbres.php";	
		}
		
		public function nuevo(){
			
			$data["titulo"] = "Costumbres";
			require_once "views/costumbres_nuevo.php";
		}
		
		public function guarda(){
			
			$nombre = $_POST['nombre'];
			$descripcion = $_POST['descripcion'];
			$region = $_POST['region'];
			$fecha_celebracion = $_POST['fecha_celebracion'];
			
			$costumbres = new Costumbres_model();
			$costumbres->insertar($nombre, $descripcion, $region, $fecha_celebracion);
			$data["titulo"] = "Costumbres";
			$this->index();
		}

	public function modificar($id){
			
			$costumbres = new Costumbres_model();

			$data["id"] = $id;
			$data["costumbres"] = $costumbres->get_costumbre($id);
			$data["titulo"] = "Costumbres";
			require_once "views/costumbres_modifica.php";
		}



	public function actualizar(){

			$id = $_POST['id'];
			$nombre = $_POST['nombre'];
			$descripcion = $_POST['descripcion'];
			$region = $_POST['region'];
			$fecha_celebracion = $_POST['fecha_celebracion'];


			$costumbres = new Costumbres_model();
			$costumbres->modificar($id, $nombre, $descripcion, $region, $fecha_celebracion);
			$data["titulo"] = "Costumbres";
			$this->index();
		}
		
		public function eliminar($id){
			
			$costumbres = new Costumbres_model();
			$costumbres->eliminar($id);
			$data["titulo"] = "Costumbres";
			$this->index();
		}	
	}
?>