<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <link rel="shortcut icon" type="image/x-icon" href="/Lp3/favicon.ico">
        <title>Generar Orden de Compra</title>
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
            <div class="content-wrapper" style="min-height: 434px;">
                <!-- Content Header (Page header) -->
                <section class="content-header">
                    <h1><i class="fa fa-edit"></i> Registrar Factura de compra</h1>

                </section>
                <!-- Main content -->
                <section class="content">
                    <!-- Default box -->
                    <div class="box">
                        
                        <div class="box-body">
                            <div class="row">


                                <!-- *********************** Purchase ************************** -->
                                <div class="col-md-12 col-sm-12">
                                    <form method="post">
                                        <div class="box box-info">
                                            <div class="box-header box-header-background-light with-border">
                                                <h3 class="box-title  ">Nueva Factura de Compra</h3>
                                            </div>

                                            <div class="box-background">
                                                <div class="box-body">
                                                    <div class="row">

                                                
                                                        <div class="col-md-4">
                                                            <label>Funcionario</label>
                                                            <input type="text" class="form-control" name="observacion" disabled="">
                                                        </div>
                                                        <div class="col-md-2">
                                                            <label>Fecha</label>
                                                            <div class="input-group">
                                                                <input type="text" class="form-control datepicker" name="purchase_date" value="01/11/2019" disabled="">

                                                                <div class="input-group-addon">
                                                                    <a href="#"><i class="fa fa-calendar"></i></a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-2">

                                                                <label>Sucursal</label>
                                                            <input type="text" class="form-control datepicker" name="SUCU" value="sucusal" disabled="">
                                                        </div>

                                                        <div class="col-md-2">
                                                            <label>Estado</label>
<input type="text" class="form-control datepicker" name="SUCU" value="estado" disabled="">


                                                        </div>

                                                       

                                                    </div>


                                                    <div class="row">

                                                        <div class="col-md-4">

                                                            <label>Proveedor</label>
                                                           <div class="input-group">
                                                                <input type="text" class="form-control datepicker" name="proveedor" value="proveedor" disabled="">

                                                                <div class="input-group-addon">
                                                                    <a href="#"><i class="fa fa-search"></i></a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">

                                                            <label>Pedido</label>
                                                           <div class="input-group">
                                                                <input type="text" class="form-control datepicker" name="proveedor" value="proveedor" disabled="">

                                                                <div class="input-group-addon">
                                                                    <a href="#"><i class="fa fa-search"></i></a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        

                                                    </div>


                                                </div><!-- /.box-body -->
                                            </div>


                                            <div class="box-footer pull-right">
                                                <button type="button" class="btn btn-info" data-toggle="modal" data-target="#myModal"><i class="fa fa-plus"></i> Agregar productos</button>
                                                <button type="button" onclick="imprimir('6258')" class="btn btn-default" style="margin-right: 5px;"><i class="fa fa-print"></i> Imprimir</button>
                                            </div>




                                        </div>
                                        <!-- /.box -->
                                    </form>
                                </div>
                                <!--/.col end -->



                            </div>
                            <div id="resultados" class="col-md-12" style="margin-top:4px">

                                <table class="table">
                                    <tbody><tr>
                                            <th>CODIGO</th>
                                            <th class="text-center">CANT.</th>
                                            <th>DESCRIPCION</th>
                                            <th>SUCURSAL</th>
                                            <th>NOTA</th>
                                            <th><span class="pull-right">PRECIO UNIT.</span></th>
                                            <th><span class="pull-right">PRECIO TOTAL</span></th>
                                            <th></th>
                                        </tr>
                                        <tr>

                                            <td class="text-center">1</td>
                                            <td class="text-center col-md-1">
                                                <input type="number" style="text-align:center" value="1" class="form-control input-sm" onblur="actualizar_item(this.value, 1, '5129')">
                                            </td>
                                            <td>Motosierra </td>
                                            <td>dfdf</td>
                                            <td class="col-md-2">
                                                <input type="text" value="" class="form-control input-sm" onblur="actualizar_item(this.value, 5, '5129')">
                                            </td>
                                            <td class="col-md-2">
                                                <input type="text" style="text-align:right" value="400" class="form-control input-sm" onblur="actualizar_item(this.value, 2, '5129')">
                                            </td>
                                            <td><span class="pull-right">400</span></td>
                                            <td>
                                                <span class="pull-right"><a href="#" onclick="eliminar('5129')"><i class="glyphicon glyphicon-trash"></i></a></span>
                                            </td>
                                        </tr>		


                                        <tr>
                                            <td colspan="6"><span class="pull-right">Neto $</span></td>
                                            <td><span class="pull-right">400</span></td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td colspan="6"><span class="pull-right">IVA $</span></td>
                                            <td><span class="pull-right">76</span></td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td colspan="6"><span class="pull-right">Total $</span></td>
                                            <td><span class="pull-right">476</span></td>
                                            <td></td>
                                        </tr>
                                    </tbody></table>


                            </div><!-- Carga los datos ajax -->
                        </div><!-- /.box-body -->

                    </div><!-- /.box -->	

                </section><!-- /.content -->
            </div>
<?php require 'menu/footer_lte.php'; ?>

            <!--ARCHIVOS JS-->  
        </div>
        <div class="modal fade bs-example-modal-lg" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
            <div class="modal-dialog modal-lg" role="document">

                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        <h4 class="modal-title" id="myModalLabel">Buscar Material</h4>
                    </div>
                    <div class="modal-body">
                        <form class="form-horizontal">
                            <div class="form-group">
                                <div class="col-sm-6">
                                    <input type="text" class="form-control" id="q" placeholder="Buscar productos" onkeyup="load(1)">
                                </div>
                                <button type="button" class="btn btn-default" onclick="load(1)"><span class='glyphicon glyphicon-search'></span> Buscar</button>
                            </div>
                        </form>
                        <div id="loader" style="position: absolute;	text-align: center;	top: 55px;	width: 100%;display:none;"></div><!-- Carga gif animado -->
                        <div class="outer_div" ></div><!-- Datos ajax Final -->
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>

                    </div>
                </div>
            </div>
        </div>
<?php require 'menu/js_lte.php'; ?><!--ARCHIVOS JS-->
        <script>
            $(document).ready(function () {
                load(1);
            });

            function load(page) {
                var q = $("#q").val();
                var parametros = {"action": "ajax", "page": page, "q": q};
                $("#loader").fadeIn('slow');
                $.ajax({
                    url: './ajax/productos_pedido.php',
                    data: parametros,
                    beforeSend: function (objeto) {
                        $('#loader').html('<img src="./img/ajax-loader.gif"> Cargando...');
                    },
                    success: function (data) {
                        $(".outer_div").html(data).fadeIn('slow');
                        $('#loader').html('');

                    }
                })
            }
        </script>
    </body>
</html>



