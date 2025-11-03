<?php
	
?>

<!DOCTYPE html>
<html>
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
		<title><?php echo $data["titulo"]; ?></title>
		<link rel="stylesheet" href="assets/css/bootstrap.min.css">
		<script src="assets/js/bootstrap.min.js" ></script>
	</head>
	
	<body>
		<div class="container">
			
			<h2><?php echo $data["titulo"]; ?></h2>
			
			<form id="nuevo" name="nuevo" method="POST" action="index.php?c=costumbres&a=actualizar" autocomplete="off">
				
				<input type="hidden" id="id" name="id" value="<?php echo $data["id"]; ?>" />
				
				<div class="form-group">
					<label for="nombre">Nombre</label>
					<input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo $data["costumbres"]["nombre"]?>" />
				</div>
				
				<div class="form-group">
					<label for="descripcion">Descripción</label>
					<input type="text" class="form-control" id="descripcion" name="descripcion" value="<?php echo $data["costumbres"]["descripcion"]?>" />
				</div>
				
				<div class="form-group">
					<label for="region">Región</label>
					<input type="text" class="form-control" id="region" name="region" value="<?php echo $data["costumbres"]["region"]?>" />
				</div>
				
				<div class="form-group">
					<label for="fecha_celebracion">Fecha de celebración</label>
					<input type="date" class="form-control" id="fecha_celebracion" name="fecha_celebracion" value="<?php echo $data["costumbres"]["fecha_celebracion"]?>" />
				</div>
				
				<button id="guardar" name="guardar" type="submit" class="btn btn-primary">Guardar</button>
				
			</form>
		</body>
	</html>		