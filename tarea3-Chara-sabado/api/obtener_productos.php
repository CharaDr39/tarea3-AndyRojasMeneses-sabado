<?php
require_once("../includes/conexion.php");
$resultado = $mysqli->query("SELECT id_producto,codigo,nombre,descripcion,precio_compra,precio_venta,stock,estado FROM productos");
if($resultado && $resultado->num_rows >0){
    while($producto = $resultado->fetch_assoc()){
        $descripcion = htmlspecialchars($producto['descripcion']);
        echo "<tr>";
        echo "<td>" . htmlspecialchars($producto['codigo']) . "</td>";
        echo "<td>" . htmlspecialchars($producto['nombre']) . "</td>";
        echo "<td>" . $descripcion . "</td>";
        echo "<td>" . htmlspecialchars($producto['precio_compra']) . "</td>";
        echo "<td>" . htmlspecialchars($producto['precio_venta']) . "</td>";
        echo "<td>" . htmlspecialchars($producto['stock']) . "</td>";
        echo "<td>" . htmlspecialchars($producto['estado']) . "</td>";
        echo "<td>";
        echo "<a href='#' data-id='{$producto['id_producto']}' data-codigo='{$producto['codigo']}' data-nombre='{$producto['nombre']}' data-descripcion='" . addslashes($producto['descripcion']) . "' data-precio_compra='{$producto['precio_compra']}' data-precio_venta='{$producto['precio_venta']}' data-stock='{$producto['stock']}' data-estado='{$producto['estado']}' class='btn btn-warning btn-sm btnEditarProducto'>Editar</a> ";
        echo "<a href='#' data-id='{$producto['id_producto']}' class='btn btn-danger btn-sm btnEliminarProducto'>Eliminar</a>";
        echo "</td>";
        echo "</tr>";
    }
}
$mysqli->close();
?>