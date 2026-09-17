<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <link rel="shortcut icon" type="image/x-icon" href="/Lp3/favicon.ico">
        <title>Orden de Compra</title>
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
                                    <h3 class="box-title">Registrar Orden</h3>
                                    <a href="ordencompra_index.php" class="btn btn-primary btn-flat pull-right">
                                        <span class="fa fa-arrow-left"></span>
                                    </a>
                                </div>
                                <form action="orden_control.php" method="post" accept-charset="utf-8" class="form-horizontal">
                                    <div class="box-body">
                                        <div class="form-group">
                                            <input type="hidden" value="1" name="accion">
                                            <label class="col-md-2 col-lg-2 col-xs-2 control-label">Fecha:</label>
                                            <div class="col-md-4 col-lg-4 col-xs-4">
                                                <div class="input-group date datepicker">
                                                    <input type="text" class="form-control" required name="vped_fecha" disabled=""/>
                                                    <span class="input-group-addon btn btn-primary">
                                                        <i class="fa fa-calendar"></i>
                                                    </span>
                                                </div>
                                            </div>
                                            <label class="col-lg-2 control-label" >Funcionario:</label>
                                            <div class="col-md-4">
                                                <input type="hidden" name="vemp_cod"  value="<?php echo $_SESSION['id_usu']; ?>" />
                                                <input type="text" name="vempleado" readonly  value="<?php echo $_SESSION['nombres']; ?>"
                                                       class="form-control"/>                                            </div>
                                        </div>

                                        <div class="form-group">

                                            <label class="col-md-2 col-lg-2 col-xs-2 control-label">Sucursal:</label>
                                            <div class="col-md-4 col-lg-4 col-xs-4">

                                                <input type="hidden" name="v_suc"  value="<?php echo $_SESSION['id_usu']; ?>" />
                                                <input type="text" name="vsucu" readonly  value="<?php echo $_SESSION['sucursal']; ?>"
                                                       class="form-control"/>                                            </div>
                                            <label class="col-lg-2 control-label">Proveedor:</label>
                                            <div class="col-md-4">
                                                <div class="input-group">
                                                    <?php $proveedores = consultas::get_datos("select * from proveedor") ?>
                                                    <select class="form-control select2" name="vprv_cod">
                                                        <?php
                                                        if (!empty($proveedores)) {
                                                            foreach ($proveedores as $proveedor):
                                                                ?>
                                                                <option value="<?php echo $proveedor['id_proveedor']; ?>">
                                                                    <?php echo $proveedor['prov_razon_social']; ?>
                                                                </option>

                                                            <?php endforeach ?>
                                                        <?php }else { ?>
                                                            <option value="0">
                                                                Debe ingresar un proveedor...
                                                            </option>

                                                        <?php } ?>

                                                    </select>

                                                </div>
                                            </div>
                                        </div> 
                                        <div class="form-group">


                                            <label class="col-lg-2 control-label">Pedido:</label>
                                            <div class="col-md-4">
                                                <div class="input-group">
                                                     <input type="hidden" value="3" name="accion">
                                                    <?php $proveedores = consultas::get_datos("select * from pedido where id_estado=2") ?>
                                                    <select class="form-control select2" name="vped_cod">
                                                        <?php
                                                        if (!empty($proveedores)) {
                                                            foreach ($proveedores as $proveedor):
                                                                ?>
                                                                <option value="<?php echo $proveedor['id_pedido']; ?>">
                                                                    <?php echo $proveedor['observacion']; ?>
                                                                </option>

                                                            <?php endforeach ?>
                                                        <?php }else { ?>
                                                            <option value="0">
                                                                Debe ingresar un proveedor...
                                                            </option>

                                                        <?php } ?>

                                                    </select>

                                                </div>
                                            </div>

                                        </div>
                                    </div>



                                    <div class="box-footer">
                                        <button type="submit" class="btn btn-primary pull-right">
                                            <i class="fa fa-floppy-o"> Registrar</i>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <?php require 'menu/footer_lte.php'; ?><!--ARCHIVOS JS-->  
        </div>                  
        <?php require 'menu/js_lte.php'; ?><!--ARCHIVOS JS-->
    </body>
</html>


