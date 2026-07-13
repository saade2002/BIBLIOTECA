<?php
session_start();

if (!isset($_SESSION['libros'])) {
    $_SESSION['libros'] = [];
}

// Agregar libro
if ($_SERVER["REQUEST_METHOD"] == "POST") {
$libro = [
    "nombre" => $_POST["input_nombre"],
    "autor" => $_POST["input_autor"],
    "genero" => $_POST["input_genero"],
    "imagen" => $_POST["input_imagen"],
    "stock" => (int)$_POST["input_stock"],
    "disponibles" => (int)$_POST["input_stock"]
];
    $_SESSION["libros"][] = $libro;
    header("Location: index.php");
    exit();
}

// Eliminar
if (isset($_GET["eliminar"])) {
    unset($_SESSION["libros"][$_GET["eliminar"]]);
    $_SESSION["libros"] = array_values($_SESSION["libros"]);
    header("Location: index.php");
    exit();
}

// Alquilar
if (isset($_GET["alquilar"])) {
    $i = $_GET["alquilar"];
    if ($_SESSION["libros"][$i]["disponibles"] > 0) {
        $_SESSION["libros"][$i]["disponibles"]--;
    }
    header("Location: index.php");
    exit();
}

// Devolver
if (isset($_GET["devolver"])) {
    $i = $_GET["devolver"];
    if ($_SESSION["libros"][$i]["disponibles"] < $_SESSION["libros"][$i]["stock"]) {
        $_SESSION["libros"][$i]["disponibles"]++;
    }
    header("Location: index.php");
    exit();
}

$buscar = $_GET["buscar"] ?? "";

$totalTitulos = count($_SESSION["libros"]);
$totalEjemplares = 0;
$totalDisponibles = 0;

foreach ($_SESSION["libros"] as $l) {
    $totalEjemplares += $l["stock"];
    $totalDisponibles += $l["disponibles"];
}
$totalPrestados = $totalEjemplares - $totalDisponibles;
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Biblioteca</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
<h1 class="text-center mb-4">📚 Biblioteca</h1>

<div class="row mb-4 text-center">
<div class="col-md-3"><div class="alert alert-primary"><h4><?=$totalTitulos?></h4>Títulos</div></div>
<div class="col-md-3"><div class="alert alert-info"><h4><?=$totalEjemplares?></h4>Ejemplares</div></div>
<div class="col-md-3"><div class="alert alert-success"><h4><?=$totalDisponibles?></h4>Disponibles</div></div>
<div class="col-md-3"><div class="alert alert-danger"><h4><?=$totalPrestados?></h4>Prestados</div></div>
</div>

<div class="card mb-4">
<div class="card-header">Agregar Libro</div>
<div class="card-body">
<form method="POST">
<input class="form-control mb-2" name="input_nombre" placeholder="Nombre" required>
<input class="form-control mb-2" name="input_autor" placeholder="Autor" required>
<input class="form-control mb-2" name="input_genero" placeholder="Género" required>
<input class="form-control mb-3" type="text" name="input_imagen" placeholder="URL de la imagen">
<input class="form-control mb-3" type="number" min="1" name="input_stock" placeholder="Stock" required>

<button class="btn btn-primary w-100">Agregar</button>
</form>
</div>
</div>

<form class="mb-4" method="GET">
<input class="form-control" name="buscar" placeholder="Buscar..." value="<?=htmlspecialchars($buscar)?>">
</form>

<div class="row">
<?php foreach($_SESSION["libros"] as $i=>$libro):
if($buscar!="" && stripos($libro["nombre"],$buscar)===false) continue;
?>
<div class="col-md-4 mb-4">
<div class="card h-100 shadow">
<div class="card-body">
<h4><?=$libro["nombre"]?></h4>
<img
    src="<?= htmlspecialchars($libro['imagen']) ?>" class="card-img-top"    alt="<?= htmlspecialchars($libro['nombre']) ?>" onerror="this.src='https://placehold.co/300x400?text=Sin+Portada'">
<p><strong>Autor:</strong> <?=$libro["autor"]?></p>
<p><strong>Género:</strong> <?=$libro["genero"]?></p>
<p><strong>Stock:</strong> <?=$libro["stock"]?></p>
<p><strong>Disponibles:</strong> <?=$libro["disponibles"]?></p>
</div>
<div class="card-footer text-center">
<?php if($libro["disponibles"]>0): ?>
<a class="btn btn-success btn-sm" href="?alquilar=<?=$i?>">Alquilar</a>
<?php else: ?>
<button class="btn btn-secondary btn-sm" disabled>Sin Stock</button>
<?php endif; ?>
<a class="btn btn-info btn-sm" href="?devolver=<?=$i?>">Devolver</a>
<a class="btn btn-warning btn-sm" onclick="return confirm('¿Eliminar libro?')" href="?eliminar=<?=$i?>">Eliminar</a>
</div>
</div>
</div>
<?php endforeach; ?>
</div>
</div>
</body>
</html>
 