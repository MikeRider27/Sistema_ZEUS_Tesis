<?php 
require './clases/conexion.php';
session_start();
?>
<?php 
$articulos = consultas::get_datos("select a.id_piezas,a.pie_descripcion, a.id_tipvehiculo,b.tipo_des, a.pie_precio, a.id_impuesto"
        . "where a.id_tipvehiculo = b.id_tipvehiculo =" . $_REQUEST['vdep']);
?>
<select class="form-control" name="vdep_cod" id="arti" onclick="datoartis()" onchange="datoartis()">
    <?php 
    if(!empty($articulos)) {
        foreach ($articulos as $articulo) {
            ?>
    <option value="<?php echo $articulo['id_piezas'];?>">
    <?php echo $articulo['pie_descripcion'] ?></option>
        <?php 
        }
    }else{
        ?>
    <option>Debe insertar al menos un articulo </option>
    <?php }
    ?>
</select>