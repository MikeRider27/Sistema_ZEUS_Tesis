<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <link rel="shortcut icon" type="image/x-icon" href="/Lp3/favicon.ico">
        <title>Pedidos</title>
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
            <div class="content-wrapper" style="min-height: 385px;">
                <!-- Content Header (Page header) -->
                <section class="content-header">
                    <div class="row">
                        <div class="col-xs-3">
                            <div class="input-group">
                                <div class="input-group-addon">
                                    <i class="fa fa-calendar"></i>
                                </div>
                                <input type="text" class="form-control pull-right" value="01/09/2019 - 14/09/2019" id="range" readonly="">

                            </div><!-- /input-group -->
                        </div>

                        <div class="col-xs-2">
                            <select id="status" class="form-control" onchange="load(1);">
                                <option value="">Estado </option>
                                <option value="0">Pendiente </option>
                                <option value="1">Aceptada </option>
                                <option value="2">Rechazada </option>
                            </select>

                        </div>
                        <div class="col-xs-4">
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Buscar por nombre del funcionario" id="q" onkeyup="load(1);">
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" onclick="load(1);"><i class="fa fa-search"></i></button>
                                </span>
                            </div><!-- /input-group -->

                        </div>


                        <div class="col-xs-3 ">
                            <div class="btn-group pull-right">
                                <a href="pedido_agregar.php" class="btn btn-default"><i class="fa fa-plus"></i> Nuevo</a>
                                <button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Mostrar
                                    <span class="caret"></span>
                                </button>
                                <ul class="dropdown-menu pull-right">
                                    <li class="active" onclick="per_page(15);" id="15"><a href="#">15</a></li>
                                    <li onclick="per_page(25);" id="25"><a href="#">25</a></li>
                                    <li onclick="per_page(50);" id="50"><a href="#">50</a></li>
                                    <li onclick="per_page(100);" id="100"><a href="#">100</a></li>
                                    <li onclick="per_page(1000000);" id="1000000"><a href="#">Todos</a></li>
                                </ul>


                            </div>
                        </div>
                        <div class="col-xs-12">
                            <div id="loader" class="text-center"></div>

                        </div>
                        <input type="hidden" id="per_page" value="15">

                    </div>


                </section>

                <!-- Main content -->
                <section class="content">
                    <div id="resultados_ajax"></div>
                    <div class="outer_div">


                        <div class="row">
                            <div class="col-md-12">
                                <div class="box">
                                    <div class="box-header with-border">
                                        <h3 class="box-title">Listado de Nota de Debito-Compra</h3>
                                    </div><!-- /.box-header -->
                                    <?php
                                    $valor = '';
                                    if (isset($_REQUEST['buscar'])) {
                                        $valor = $_REQUEST['buscar'];
                                    }
                                    $pedidos = consultas::get_datos("select * from vpedido "
                                                    . " where (id_pedido||''||empleado) "
                                                    . "ilike '%" . $valor . "%' order by id_pedido");
                                    if (!empty($pedidos)) {
                                        ?>
                                        <div class="box-body">
                                            <div class="table-responsive">
                                                <table class="table  table-condensed table-hover table-striped ">
                                                    <tbody>
                                                        <tr>
                                                            <th>Pedido Nro. </th>
                                                            <th>Fecha </th>
                                                            <th>Funcionario </th>
                                                            <th>sucursal </th>
                                                            <th>Observacion </th>
                                                            <th>Estado</th>
                                                            <th class="text-center">Acciones</th>
                                                        </tr>

                                                                <?php foreach ($pedidos as $pedido) { ?>
                                                            <tr>
                                                                <td data-title="Pedido nro.">
                                                                    <?php echo $pedido['id_pedido']; ?>
                                                                </td>
                                                                <td data-title="Marca">
                                                                    <?php echo $pedido['fecha']; ?>
                                                                </td>
                                                                <td data-title="Funcionario">
                                                                    <?php echo $pedido['empleado']; ?>
                                                                </td>
                                                                <td data-title="Sucursal" >
                                                                    <?php echo $pedido['suc_des']; ?>
                                                                </td>
                                                                <td data-title="Observacion">
                                                                    <?php echo $pedido['observacion']; ?>
                                                                </td> 
                                                                <td data-title="Estado">
        <?php echo $pedido['est_des']; ?>
                                                                </td>

                                                                <td data-title="Acciones" class="text-center">
        <?php if ($pedido['id_estado'] == '0') { ?>
                                                                        <a href="pedido_detalles.php ?vcod_ped=<?php echo $pedido['id_pedido']; ?>"
                                                                           class="btn btn-xs btn-primary"
                                                                           role="button" data-title="Detalles" data-placement="top"
                                                                           rel="tooltip" disabled>
                                                                            <i class="fa fa-list"></i></a>
        <?php } else { ?>
                                                                        <a href="pedido_detalles.php ?vcod_ped=<?php echo $pedido['id_pedido']; ?>"
                                                                           class="btn btn-xs btn-primary"
                                                                           role="button" data-title="Detalles" data-placement="top"
                                                                           rel="tooltip">
                                                                            <i class="fa fa-list"></i></a>
                                                                    <?php } ?>


        <?php if ($pedido['id_estado'] == '0') { ?>
                                                                        <a href="pedidoanular.php?vcod_ped=<?php echo $pedido['id_pedido']; ?>"
                                                                           class="btn btn-xs btn-danger"
                                                                           role="button" data-title="Anular" data-placement="top"
                                                                           rel="tooltip" disabled>
                                                                            <i class="fa fa-close"></i></a>
        <?php } else { ?>
                                                                        <a href="pedido_anular.php?vcod_ped=<?php echo $pedido['id_pedido']; ?>"
                                                                           class="btn btn-xs btn-danger"
                                                                           role="button" data-title="Anular" data-placement="top"
                                                                           rel="tooltip" >
                                                                            <i class="fa fa-close"></i></a>
        <?php } ?>




        <?php if ($pedido['id_estado'] == '0') { ?>
                                                                        <a href="pedidocompra_imprimir.php?vven_cod=<?php echo $pedido['id_pedido']; ?>"
                                                                           class="btn btn-xs btn-primary"
                                                                           role="button" data-title="Imprimir" data-placement="top"
                                                                           rel="tooltip" >
                                                                            <i class="fa fa-print"></i></a>
        <?php } else { ?>
                                                                        <a href="pedidocompra_imprimir.php?vcod_ped=<?php echo $pedido['id_pedido']; ?>"
                                                                           class="btn btn-xs btn-primary"
                                                                           role="button" data-title="Imprimir" data-placement="top"
                                                                           rel="tooltip">
                                                                            <i class="fa fa-print"></i></a>
        <?php } ?>
        <?php if ($pedido['id_estado'] == '0') { ?>
                                                                        <a href="pedido_vende_borrarr.php?vcod_ped=<?php echo $pedido['id_pedido']; ?>"
                                                                           class="btn btn-xs btn-danger"
                                                                           role="button" data-title="Borrar" data-placement="top"
                                                                           rel="tooltip" >
                                                                            <i class="fa fa-trash"></i></a>
        <?php } else { ?>
                                                                        <a href="pedido_vende_borrarr.php?vcod_ped=<?php echo $pedido['id_pedido']; ?>"
                                                                           class="btn btn-xs btn-danger"
                                                                           role="button" data-title="Borrar" data-placement="top"
                                                                           rel="tooltip">
                                                                            <i class="fa fa-trash"></i></a>
        <?php } ?>


                                                                </td>

                                                            </tr>
    <?php } ?>   
                                                    </tbody>
                                                </table>
                                            </div>
<?php } else { ?>
                                            <div class="alert alert-info flat">
                                                <span class="glyphicon glyphicon-info-sign"></span>
                                                No se encontraron registros...
                                            </div>
<?php } ?>						
                                        </tbody></table>
                                    </div>	
                                </div><!-- /.box-body -->

                            </div><!-- /.box -->
                        </div><!-- /.col -->
                    </div><!-- /.row -->	


            </div><!-- Datos ajax Final -->         
        </section><!-- /.content -->
    </div><!-- /.content-wrapper -->






<?php require 'menu/footer_lte.php'; ?><!--ARCHIVOS JS-->  
</div>                  
<?php require 'menu/js_lte.php'; ?><!--ARCHIVOS JS-->
<script>
    $("#mensaje").delay(20000).slideUp(200, function () {
        $(this).alert('close');
    });
</script>

</body>
</html>


