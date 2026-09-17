<?php 
require './clases/conexion.php';
session_start();
?>
<?php 
$articulos = consultas::get_datos("select a.id_material,a.descripcion, b.abr from material a,unidad_medida b "
        . "where a.id_unidad = b.id_unidad =" . $_REQUEST['vdep']);
?>
<select class="form-control" name="vdep_cod" id="arti" onclick="datoartis()" onchange="datoartis()">
    <?php 
    if(!empty($articulos)) {
        foreach ($articulos as $articulo) {
            ?>
    <option value="<?php echo $articulo['id_material'];?>">
    <?php echo $articulo['descripcion'] ?></option>
        <?php 
        }
    }else{
        ?>
    <option>Debe insertar al menos un articulo </option>
    <?php }
    ?>
</select>