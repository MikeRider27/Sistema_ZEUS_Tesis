<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <link rel="shortcut icon" type="image/x-icon" href="/siecorp/favicon.ico">
        <title>Proveedores</title>
        <!-- Tell the browser to be responsive to screen width -->
        <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

        <?php
        session_start(); /* Reanudar sesion */
        require 'menu/css_lte.php';
        ?><!--ARCHIVOS CSS-->

    </head>
    <body class="hold-transition skin-blue sidebar-mini">
        <div class="wrapper">
            <?php require 'menu/header_lte.php'; ?><!--CABECERA PRINCIPAL-->
            <?php require 'menu/toolbar_lte.php'; ?><!--MENU PRINCIPAL-->
            <div class="content-wrapper">

                <div class="content">
                    <!FILA-!>
                    <div class="row">

                        <div class="col-lg-12 col-md-12 col-xs-12">
                            <?php if (!empty($_SESSION['mensaje'])) { ?>
                                <div class="alert alert-info" role="alert" id="mensaje">
                                    <span class="glyphicon glyphicon-exclamation-sign"></span>
                                    <?php
                                    echo $_SESSION['mensaje'];
                                    $_SESSION['mensaje'] = '';
                                    ?>
                                </div>
                            <?php } ?>
                            <div class=" box box-primary">
                                <div class="box-header">
                                    <i class="ion ion-clipboard"></i>
                                    <h3 class="box-title">Vehiculo</h3>
                                    <div class="box-tools">

                                        <a href="#" data-toggle="modal"
                                           data-target="#registrar" class="btn btn-primary pull-right btn-sm">
                                            <i class="fa fa-plus"></i></a>
                                        <a href="vehiculo_imprimir.php" target="_blank" class="btn btn-primary pull-right btn-sm">
                                            <i class="fa fa-print"></i></a>
                                    </div>
                                </div>
                                <div class="box-body no-padding">
                                    <div class="row">
                                        <div class="col-md-12 col-xs-12 col-lg-12">
                                            <form action="proveedores_index.php" method="post" accept-charset="utf-8" class="form-horizontal">
                                                <div class="box-body">
                                                    <div class="form-group">
                                                        <div class="col-md-12 col-xs-12 col-lg-12">
                                                            <div class="input-group custom-search-form">
                                                                <input type="search" class="form-control"
                                                                       name="buscar" placeholder="Buscar..." autofocus/>
                                                                <span class="input-group-btn">
                                                                    <button type="submit" class="btn btn-primary btn-flat"
                                                                            data-title="Buscar" data-placement="botton"
                                                                            rel="tooltip"><span class="fa fa-search"></span></button>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            </form>
                                            <?php
                                            $valor = '';
                                            if (isset($_REQUEST['buscar'])) {
                                                $valor = $_REQUEST['buscar'];
                                            }
                                            $proveedores = consultas::get_datos("select * from v_vehiculo where (v_vehiculo||trim(upper(mar_des))) "
                                                            . "like trim(upper ('%" . $valor . "%')) order by v_vehiculo");


                                            if (!empty($proveedores)) {
                                                ?>
                                                <div id=" no-more-tables">
                                                    <table class="col-md-12 table-bordered table-striped table-condensed cf">
                                                        <thead class="cf">
                                                            <tr>
                                                                <th> Marca </th>
                                                                <th>
                                                                    Tipo
                                                                </th>
                                                                <th> Año </th>
                                                                <th>
                                                                    Chapa
                                                                </th>
                                                                <th>
                                                                    Chasis
                                                                </th>
                                                                <th>
                                                                    Seguro
                                                                </th>
                                                                <th >
                                                                    Acciones
                                                                </th>

                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php foreach ($proveedores as $proveedor): ?>
                                                                <tr>
                                                                    <td data title="proveedores"><?php echo $proveedor['mar_des'] . "-" . $proveedor['mod_des']; ?> </td>
                                                                    <td data title="proveedores"><?php echo $proveedor['tipo_des']; ?> </td>
                                                                    <td data title="proveedores"><?php echo $proveedor['veh_amo']; ?> </td>
                                                                    <td data title="proveedores"><?php echo $proveedor['veh_chapa']; ?> </td>
                                                                    <td data title="proveedores"><?php echo $proveedor['veh_chasis']; ?> </td>
                                                                    <td data title="proveedores"><?php echo $proveedor['seg_descripcion']; ?> </td>

                                                                    <td data title="Acciones" >
                                                                        <a onclick="editar(<?php echo "'" . $proveedor['id_proveedor'] . "_" . $proveedor['prov_razon_social'] . "_" . $proveedor['prov_ruc'] . "_" . $proveedor['prov_direccion'] . "_" . $proveedor['prov_telefono'] . "_" . $proveedor['id_ciudad'] . "'"; ?>)"
                                                                           class="btn btn-xs btn-primary" role="button" data title="Editar" 
                                                                           data-placement="top" rel="tooltip" data-toggle="modal" data-target="#editar">
                                                                            <span class="glyphicon glyphicon-pencil"></span>
                                                                        </a>

                                                                        <a href="proveedores_borrar.php?vprv_cod=<?php echo $proveedor['prv_cod']; ?>" class="btn btn-xs btn-danger " role="button" 
                                                                           data title="Borrar" data-placement="top" rel="tooltip">
                                                                            <span class="glyphicon glyphicon-trash "></span>
                                                                        </a>

                                                                    </td>
                                                                </tr>
                                                            <?php endforeach ?>
                                                        </tbody>

                                                    </table>
                                                </div>
                                            <?php }else { ?>
                                                <div class="alert alert-info flat">
                                                    <span class="glyphicon glyphicon-info-sign"></span>
                                                    No se ha registrado proveedores

                                                <?php } ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <?php require 'menu/footer_lte.php'; ?><!--ARCHIVOS JS-->  
            </div>  
        </div>   
        <div class="modal fade" id="registrar" role="dialog">
            <div class="modal-dialog" >
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" arial-label="Close">X</button>
                        <h4 class="modal-title"><strong> Registrar Vehiculo </strong></h4>
                    </div>
                    <form action="vehiculo_control.php" method ="post" accept-charset="utf-8" class="form-horizontal">
                        <input  name="accion" value="1" type="hidden"/>
                        <input  name="mar_cod" value="0" type="hidden"/>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="bussines_name" class="col-sm-3 control-label">Chapa</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" id="bussines_name" name="vraz" required="">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="bussines_name" class="col-sm-3 control-label">Chasis</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" id="bussines_name" name="vruc" required="">
                                </div>
                            </div>
                                       <div class="form-group">
                                <label for="bussines_name" class="col-sm-3 control-label">Año</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" id="bussines_name" name="vao" required="">
                                </div>
                            </div>


                            <div class="form-group">
                                <label for="address1" class="col-sm-3 control-label">Marca</label>
                                <div class="col-sm-9">
                                  
                                          <?php $clientes = consultas::get_datos("select * from marca") ?>
                                    <select class="form-control" name="vmar" id="country_id">
                                         <?php
                                            if (!empty($clientes)) {
                                                foreach ($clientes as $cliente):
                                                    ?>
                                                    <option value="<?php echo $cliente['id_marca']; ?>">
        <?php echo $cliente['mar_des']; ?>
                                                    </option>

                                                <?php endforeach ?>
<?php }else { ?>
                                                <option value="0">
                                                    Debe ingresar una ciudad...
                                                </option>

<?php } ?>

                                    </select>
                                </div>
                                </div> 
                             
                            <div class="form-group">
                                <label for="address1" class="col-sm-3 control-label">Modelo</label>
                                <div class="col-sm-9">
                                  
                                          <?php $clientes = consultas::get_datos("select * from modelo") ?>
                                    <select class="form-control" name="vmod" id="country_id">
                                         <?php
                                            if (!empty($clientes)) {
                                                foreach ($clientes as $cliente):
                                                    ?>
                                                    <option value="<?php echo $cliente['id_modelo'].$cliente['vmar']; ?>">
        <?php echo $cliente['mod_des']; ?>
                                                    </option>

                                                <?php endforeach ?>
<?php }else { ?>
                                                <option value="0">
                                                    Debe ingresar una ciudad...
                                                </option>

<?php } ?>

                                    </select>
                                </div>
                                </div>
                             <div class="form-group">
                                <label for="address1" class="col-sm-3 control-label">Tipo</label>
                                <div class="col-sm-9">
                                  
                                          <?php $clientes = consultas::get_datos("select * from tipo_vehiculo") ?>
                                    <select class="form-control" name="vtip" id="country_id">
                                         <?php
                                            if (!empty($clientes)) {
                                                foreach ($clientes as $cliente):
                                                    ?>
                                                    <option value="<?php echo $cliente['id_tipvehiculo']; ?>">
        <?php echo $cliente['tipo_des']; ?>
                                                    </option>

                                                <?php endforeach ?>
<?php }else { ?>
                                                <option value="0">
                                                    Debe ingresar una ciudad...
                                                </option>

<?php } ?>

                                    </select>
                                </div>
                                </div>
                            <div class="form-group">
                                <label for="address1" class="col-sm-3 control-label">Color</label>
                                <div class="col-sm-9">
                                  
                                          <?php $clientes = consultas::get_datos("select * from color") ?>
                                    <select class="form-control" name="vcol" id="country_id">
                                         <?php
                                            if (!empty($clientes)) {
                                                foreach ($clientes as $cliente):
                                                    ?>
                                                    <option value="<?php echo $cliente['id_color']; ?>">
        <?php echo $cliente['col_des']; ?>
                                                    </option>

                                                <?php endforeach ?>
<?php }else { ?>
                                                <option value="0">
                                                    Debe ingresar una ciudad...
                                                </option>

<?php } ?>

                                    </select>
                                </div>
                                </div>
                            <div class="form-group">
                                <label for="address1" class="col-sm-3 control-label">Seguro</label>
                                <div class="col-sm-9">
                                  
                                          <?php $clientes = consultas::get_datos("select * from seguro") ?>
                                    <select class="form-control" name="vseg" id="country_id">
                                         <?php
                                            if (!empty($clientes)) {
                                                foreach ($clientes as $cliente):
                                                    ?>
                                                    <option value="<?php echo $cliente['id_seguro']; ?>">
        <?php echo $cliente['seg_descripcion']; ?>
                                                    </option>

                                                <?php endforeach ?>
<?php }else { ?>
                                                <option value="0">
                                                    Debe ingresar una ciudad...
                                                </option>

<?php } ?>

                                    </select>
                                </div>
                                </div>
                            </div>
                         
                        
                        <div class="box-footer">
                            <button type="reset" data-dismiss="modal" class="btn btn-default">Cerrar</button>
                            <button type="submit" class="btn btn-primary pull-right">Registrar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal face" id="editar" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" arial-label="Close">x</button>
                        <h4 class="modal-title" ><strong> Editar Proveedor </strong></h4>
                    </div>
                    <form action="proveedor_control.php" method="post" accept-charset="utf-8" class="form-horizontal">
                        <input name="accion" value="2" type="hidden"/>
                        <input id="cod" type="hidden" name="vprv_cod"/>
                        <div class="box-body">
                            <div class="form-group">
                                <label for="bussines_name" class="col-sm-3 control-label">Razon Social</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" id="descri" name="vraz" required="">
                                </div>
                            </div>
                            <!--                             <div class="form-group">
                                                            <label for="bussines_name" class="col-sm-3 control-label">RUC</label>
                                                            <div class="col-sm-9">
                                                                <input type="text" class="form-control" id="rucc" name="vruc" required="">
                                                            </div>
                                                        </div>-->
                            <div class="form-group">
                                <label for="bussines_name" class="col-sm-3 control-label">Direccion</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" id="dire" name="vdir" required="">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="bussines_name" class="col-sm-3 control-label">Telefono</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" id="tele" name="vtel" required="">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-3 control-label">Ciudad</label>
                                <div class="col-sm-9">
                                    <div class="input-group">
                                            <?php $clientes = consultas::get_datos("select * from ciudad") ?>
                                        <select class="form-control select2" name="vciu" id="ciud">
                                            <?php
                                            if (!empty($clientes)) {
                                                foreach ($clientes as $cliente):
                                                    ?>
                                                    <option value="<?php echo $cliente['id_ciudad']; ?>">
                                                    <?php echo $cliente['ciu_des']; ?>
                                                    </option>

    <?php endforeach ?>
<?php }else { ?>
                                                <option value="0">
                                                    Debe ingresar una ciudad...
                                                </option>

<?php } ?>

                                        </select>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="box-footer">
                            <button type="reset" data-dismiss="modal" class="btn btn-default">Cerrar</button>
                            <button type="submit" class="btn btn-primary pull-right">Actualizar </button>   
                        </div>

                    </form>
                </div>
            </div>
        </div>   


        <div class="modal face" id="delete" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">x</button>
                        <h4 class="modal-title custom_align" id="Heading">Borrar Cargos</h4>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-warning0 alert" id="confirmacion"></div>
                    </div>
                    <div class="modal-footer">
                        <a id="si" role="button" class="btn btn-primary">
                            <span class="glyphicon glyphicon-ok-sign"><snpan>Si</snpan></a>
                        <button type="button" class="btn btn-default" data-dismiss="modal">
                            <span class="glyphicon glyphicon-remove"></span>No </button>
                    </div>
                </div>
            </div>
        </div>






<?php require 'menu/js_lte.php'; ?><!--ARCHIVOS JS-->
        <script>
            function editar(datos) {
                var dat = datos.split("_");
                $('#cod').val(dat[0]);
                $('#descri').val(dat[1]);
                $('#rucc').val(dat[2]);
                $('#dire').val(dat[3]);
                $('#tele').val(dat[4]);
                $('#ciud').val(dat[5]);
            }
            function borrar(datos) {
                var dat = datos.split("_");
                $('#si').attr('href', 'proveedor_control.php?vcar_cod=' + dat[0] + '&vcar_descri=' + dat[1] + '&accion=3');
                $('#confirmacion').html('<span class="glyphicon glyphicon-warning-sing"></span> \n\
                    Desea borrar el cargo <i><strong>' + dat[1] + '</strong></i>?');
            }
        </script>
        <script>
            $("#mensaje").delay(2000).slideUp(200, function () {
                $(this).alert('close');
            });
        </script>
        <script>
            $('.modal').on('shown.bs.modal', function () {
                $(this).find('input:text:visible:first').focus();
            })
        </script>
    </body>
</html>