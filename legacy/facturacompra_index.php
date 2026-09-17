<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <link rel="shortcut icon" type="image/x-icon" href="/Lp3/favicon.ico">
        <title>Factura</title>
        <!-- Tell the browser to be responsive to screen width -->
        <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

        <?php 
        session_start();/*Reanudar sesion*/
        require 'menu/css_lte.php'; ?><!--ARCHIVOS CSS-->
        
    </head>
    <body class="hold-transition skin-blue sidebar-mini">
        <div class="wrapper">
            <?php require 'menu/header_lte.php'; ?><!--CABECERA PRINCIPAL-->
   <?php require 'menu/toolbar_lte.php';?><!--MENU PRINCIPAL-->
            <div class="content-wrapper">
                <div class="content">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-xs-12">
                            <div class="box box-primary">
                                <div class="box-header">
                                    <i class="fa fa-money"></i>
                                    <h3 class="box-title"> Factura de Compras </h3>
                                    <a href="facturacompra_agregar.php" class="fa fa-plus-circle pull-right"></a>
                                </div>
                                <div class="box-body no-padding">
                                    <div class="row">
                                         <div class="col-md-12 col-xs-12 col-lg-12">
                                             <form action="facturacompra_index.php" method="post" accept-charset="utf-8" class="form-horizontal">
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
                                        
                                     </div>
                                    
                                    </div>
                          </div>
                                 <?php 
                                    $valor='';
                                    if(isset($_REQUEST['buscar'])){
                                        $valor=$_REQUEST['buscar'];
                                    }
                                    $compras = consultas::get_datos("select * from vfacturacompra "
                                            . " where (id_compra||''||empleado||''||prov_razon_social) "
                                            ."ilike '%".$valor."%' order by id_compra desc");
                                    
                                    if(!empty($compras)) { ?>
                                    <div id="no-more-tables">
                                        <table class="col-lg-12 col-md-12 col-xs-12 table-bordered table-striped table-condensed">
                                            <thead>
                                                <tr>
                                                    <th>Compra Nro. </th>
                                                    <th>Fecha </th>
                                                    <th>Proveedores </th>
                                                    <th>Condicion </th>
                                                    <th>Estado </th>
                                                    <th class="text-center">Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($compras as $compra) { ?>
                                                <tr>
                                                    <td data-title="Compra nro.">
                                                        <?php echo $compra['id_compra'];?>
                                                    </td>
                                                     <td data-title="Compra">
                                                        <?php echo $compra['fecha'];?>
                                                    </td>
                                                     <td data-title="Proveedor">
                                                        <?php echo $compra['ruc'];?>
                                                    </td>
                                                     <td data-title="Condicion">
                                                        <?php echo $compra['tipo'];?>
                                                    </td>
                                                     <td data-title="Estado">
                                                        <?php echo $compra['est_des'];?>
                                                    </td>
                                                    <td data-title="Acciones" class="text-center">
                                                        <a href="compras_detalles.php?vcom_cod=<?php echo $compra['com_cod'];?>"
                                                           class="btn btn-xs btn-primary"
                                                           role="button" data-title="Detalles" data-placement="top"
                                                           rel="tooltip">
                                                            <i class="fa fa-list"></i></a>
                                                            <a href="compras_anular.php?vcom_cod=<?php echo $compra['com_cod'];?>"
                                                                   class="btn btn-xs btn-danger"
                                                                   role="button" data-title="Anular" data-placement="top"
                                                                   rel="tooltip">
                                                                    <i class="fa fa-close"></i></a>
                                  
                                                                <a href="compras_imprimir.php?vcom_cod=<?php echo $compra['com_cod'];?>"
                                                                   class="btn btn-xs btn-primary"
                                                                   role="button" data-title="Imprimir" data-placement="top"
                                                                   rel="tooltip">
                                                                    <i class="fa fa-print"></i></a>
                                                    </td>
                                                </tr>
                                                <?php    }?>   
                                            </tbody>
                                            
                                        </table>
                                    </div>
                                    <?php }else{ ?>
                                    <div class="alert alert-info flat">
                                        <span class="glyphicon glyphicon-info-sign"></span>
                                        No se encontraron registros...
                                    </div>
                                    <?php }?>
                            </div>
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


