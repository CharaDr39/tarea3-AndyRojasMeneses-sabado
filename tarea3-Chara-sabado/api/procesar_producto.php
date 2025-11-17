<?php
require_once("../includes/conexion.php");
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $id = $_POST['producto_id'];
    $codigo = $_POST['codigo'];
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio_compra = $_POST['precio_compra'];
    $precio_venta = $_POST['precio_venta'];
    $stock = $_POST['stock'];
    $estado = $_POST['estado'];
    if(!empty($id)){
        $sql = "UPDATE productos SET codigo=?, nombre=?, descripcion=?, precio_compra=?, precio_venta=?, stock=?, estado=? WHERE id_producto=?";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param('sssddiii',$codigo,$nombre,$descripcion,$precio_compra,$precio_venta,$stock,$estado,$id);
        $stmt->execute();
        if($stmt->sqlstate == '00000'){
            echo "Producto actualizado correctamente";
        }elseif($stmt->sqlstate > 0){
            echo "Advertencia, producto actualizado con el código de advertencia: " . $stmt->sqlstate;
        }else{
            echo "Error, producto no actualizado, código de error: " . $stmt->sqlstate;
        }
        $stmt->close();
    }else{
        $sql = 'INSERT INTO productos (codigo,nombre,descripcion,precio_compra,precio_venta,stock,estado) VALUES (?,?,?,?,?,?,?)';
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param('sssddii',$codigo,$nombre,$descripcion,$precio_compra,$precio_venta,$stock,$estado);
        $stmt->execute();
        if($stmt->sqlstate == '00000'){
            echo "Producto creado correctamente";
        }elseif($stmt->sqlstate > 0 ){
            echo "Advertencia, producto creado pero dio un mensaje: " . $stmt->sqlstate;
        }else{
            echo "Error, el producto no se pudo crear, código de error: " . $stmt->sqlstate;
        }
        $stmt->close();
    }
    $mysqli->close();
    exit();
}
if(isset($_GET['eliminar'])){
    $id = $_GET['eliminar'];
    $sql= "DELETE FROM productos WHERE id_producto = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("i",$id);
    $stmt->execute();
    $stmt->close();
    $mysqli->close();
    exit();
}
?>