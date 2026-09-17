<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <link rel="shortcut icon" type="image/x-icon" href="/siecorp/favicon.ico">
        <title>Detalle pedido ventas</title>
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
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-xs-12">
                            <div class="box box-primary">
                                <div class="box-header">
                                    <i class="fa fa-clipboard"></i>
                                    <h3 class="box-title">Datos de la Recepcion </h3>
                                    <a href="recepcion_index.php" class="btn btn-primary pull-right"> 
                                        <i class="fa fa-arrow-left"></i></a>
                                </div>
                                <div class="box-body">
                                    <div class="row">
                                        <div class="col-lg-12 col-md-12 col-xs-12">          
                                            <?php
                                            $pedidos = consultas::get_datos("select * from vrecep "
                                                            . "where id_recepcion=" . $_REQUEST['vcod_ped']);
                                            if (!empty($pedidos)) {
                                                ?>
                                                <div id="no-more-tables">
                                                    <div class="panel panel-primary">
                                                        <div class="panel-heading">Recepcion</div>
                                                        <div class="panel-body">
                                                            <table class="col-lg-12 col-md-12 col-xs-12 table-bordered table-striped table-condensed">
                                                                <thead>
                                                                    <tr>
                                                                        <th> Nro.</th>
                                                                        <th>Fecha</th>
                                                                        <th>Funcionario</th>
                                                                        <th>Sucursal</th>
                                                                        <th>Estado</th>
                                                                    </tr>

                                                                </thead>

                                                        </div>
                                                    </div>
                                                    <tbody>
                                                        <?php foreach ($pedidos as $pedido) { ?>
                                                            <tr>
                                                                <td data-title="Nro.">
                                                                    <?php echo $pedido['id_recepcion']; ?></td>
                                                                <td data-title="Fecha">
                                                                    <?php echo $pedido['fecha']; ?></td>
                                                                <td data-title="Funciuonario">
                                                                    <?php echo $pedido['fun']; ?></td>
                                                                <td data-title="Sucursal">
                                                                    <?php echo $pedido['suc_des']; ?></td>
                                                            </td><td data-title="Estado">
                                                            <?php echo $pedido['est_des']; ?></td>
                                                        </td>
                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                            </table>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-xs-12">          
                            <?php
                            $pedidos = consultas::get_datos("select * from vrecep "
                                            . "where id_recepcion=" . $_REQUEST['vcod_ped']);
                            if (!empty($pedidos)) {
                                ?>
                                <div id="no-more-tables">
                                    <div class="panel panel-primary">
                                        <div class="panel-heading">Datos del Cliente</div>
                                        <div class="panel-body">
                                            <table class="col-lg-12 col-md-12 col-xs-12 table-bordered table-striped table-condensed">
                                                <thead>
                                                    <tr>
                                                        <th> C.I.</th>
                                                        <th>Cliente</th>
                                                        <th>Direccion</th>
                                                        <th>Telefono</th>
                                                    </tr>

                                                </thead>

                                        </div>
                                    </div>
                                    <tbody>
                                        <?php foreach ($pedidos as $pedido) { ?>
                                            <tr>
                                                <td data-title="C.I">
                                                    <?php echo $pedido['cli_ci']; ?></td>
                                                <td data-title="Nombre y Apellido">
                                                    <?php echo $pedido['clie']; ?></td>
                                                <td data-title="Direccion">
                                                    <?php echo $pedido['cli_direccion']; ?></td>
                                                <td data-title="Telefono">
                                                    <?php echo $pedido['cli_telefono']; ?></td>
                                                </td>
                                            <?php } ?>
                                    </tbody>
                                    </table>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 col-md-12 col-xs-12">          
                    <?php
                    $pedidos = consultas::get_datos("select * from vrecep "
                                    . "where id_recepcion=" . $_REQUEST['vcod_ped']);
                    if (!empty($pedidos)) {
                        ?>
                        <div id="no-more-tables">
                            <div class="panel panel-primary">
                                <div class="panel-heading">Datos del Vehiculo</div>
                                <div class="panel-body">
                                    <table class="col-lg-12 col-md-12 col-xs-12 table-bordered table-striped table-condensed">
                                        <thead>
                                            <tr>
                                                <th> Chapa.</th>
                                                <th>Vehiculo</th>
                                                <th>Chasis</th>
                                                <th>Color</th>
                                            </tr>
                                        </thead>
                                </div>
                            </div>
                            <tbody>
                                <?php foreach ($pedidos as $pedido) { ?>
                                    <tr>
                                        <td data-title="Chapa Nro.">
                                            <?php echo $pedido['veh_chapa']; ?></td>
                                        <td data-title="Vehiculo">
                                            <?php echo $pedido['vehi']; ?></td>
                                        <td data-title="Chasis">
                                            <?php echo $pedido['veh_chasis']; ?></td>
                                        <td data-title="Color">
                                            <?php echo $pedido['col_des']; ?></td>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                            </table>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
        <div class="col-lg-12 col-md-12 col-xs-12">          
            <?php
            $pedidos = consultas::get_datos("select * from vrecep "
                            . "where id_recepcion=" . $_REQUEST['vcod_ped']);
            if (!empty($pedidos)) {
                ?>
                <div id="no-more-tables">
                    <div class="panel panel-primary">
                        <div class="panel-heading">Datos Secundarios del Vehiculo</div>
                        <div class="panel-body">
                            <table class="col-lg-12 col-md-12 col-xs-12 table-bordered table-striped table-condensed">
                                <thead>
                                    <tr>
                                        <th> Combustible</th>
                                        <th>Nivel</th>
                                        <th>Kilometraje</th>
                                    </tr>
                                </thead>

                        </div>
                    </div>
                    <tbody>
                        <?php foreach ($pedidos as $pedido) { ?>
                            <tr>
                                <td data-title="Combustible">
                                    <?php echo $pedido['comb_des']; ?></td>
                                <td data-title="Nivel">
                                    <?php echo $pedido['niv_des']; ?></td>
                                <td data-title="Kilometraje">
                                    <?php echo $pedido['kilometraje']; ?></td>
                                </td>
                            </tr>
                        <thead>
                            <tr>
                                <th> Llave</th>
                                <th> Gato</th>
                                <th> Radio</th>
                                <th> Herramientas</th>
                                <th> Auxilio</th>
                                                           </tr>
                        </thead>
                        <tr>
                            <td data-title="Llave">
                                <?php echo $pedido['key']; ?></td>
                            <td data-title="Gato">
                                <?php echo $pedido['gato']; ?></td>
                            <td data-title="Radio">
                                <?php echo $pedido['radio']; ?></td>
                            <td data-title="Herramientas">
                                <?php echo $pedido['herramientas']; ?></td>

                            <td data-title="Auxilio">
                                <?php echo $pedido['auxilio']; ?></td> 
                          


                        </tr>
                        <thead>
                            <tr>
                                <th> Extintor</th>
                                <th> Tazas</th>
                                <th> Balizas</th>
                                <th> Equipo de Sonido</th>
                            </tr>
                        </thead>
                        <tr>
                            
                            <td data-title="Extintor">
                                <?php echo $pedido['extintor']; ?></td>
                            <td data-title="Tazas">
                                <?php echo $pedido['tazas']; ?></td>
                            <td data-title="Balizas">
                                <?php echo $pedido['balizas']; ?></td>
                            <td data-title="Equipo">
                                <?php echo $pedido['eq_sonido']; ?></td>


                        </tr>
                    <?php } ?>
                    </tbody>
                    </table>
                </div>
            <?php } ?>
        </div>
    </div>
</div>



</div>
</div>
</div>
<?php require 'menu/footer_lte.php'; ?><!--ARCHIVOS JS-->  
</div>                  
<?php require 'menu/js_lte.php'; ?><!--ARCHIVOS JS-->
<script>
    jQuery("document").ready(
            function () {
                jQuery('#depo').bind('click', function () {
                    jQuery.ajax({
                        type: "GET",
                        url: "/lp3/lista_articulo.php?vdep=" + jQuery('#depo').val(),
                        beforeSend: function () {
                            jQuery('#div_subcategorias').html('<div><strong>Cargando...</strong>\n\
                                                    <img src=""></div>');
                        },
                        success: function (msg) {
                            jQuery('#div_subcategorias').html(msg);
                        }
                    });
                });
            }
    );
</script>
<script>
    function datoartis() {
        var dato = jQuery('#arti').val().split('_');
        $('#vprecio').val(dato[1]);
    }
</script>
</body>
</html>



