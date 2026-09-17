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
                             <?php if(!empty($_SESSION['mensaje'])){ ?>
                            <div class="alert alert-success" role="alert" id="mensaje">
                                <span class="glyphicon glyphicon-exclamation-sign"></span>
                                <?php echo $_SESSION['mensaje'];
                                $_SESSION['mensaje']='';?>
                            <?php }?>
                        <div class="col-lg-12 col-md-12 col-xs-12">
                            
                            <div class="box box-primary">
                                <div class="box-header">
                                    <i class="fa fa-money"></i>
                                    <h3 class="box-title"> Orden de Compra </h3>
                                    <a href="ordencompra_agregar.php" class="fa fa-plus-circle pull-right"></a>
                                </div>
                                <div class="box-body no-padding">
                                    <div class="row">
                                         <div class="col-md-12 col-xs-12 col-lg-12">
                                             <form action="ordencompra_index.php" method="post" accept-charset="utf-8" class="form-horizontal">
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
//                             SELECT id_ord_compra, id_estado, est_des, fecha, id_proveedor, prov_razon_social, 
 //      prov_ruc, prov_digito, ruc, id_pedido, id_usu, usu_nick, empleado, 
 //      total, id_sucursal, suc_des
//  FROM public.vordencab;SELECT id_pedido, id_usu, usu_nick, id_funcionario, empleado, fecha, 
//       id_estado, est_des, observacion, id_sucursal, suc_des, total
//  FROM public.vpedido;

                                    $pedidos = consultas::get_datos("select * from vordencab "
                                            . " where (id_ord_compra||''||empleado) "
                                            ."ilike '%".$valor."%' order by id_ord_compra");
                                    
                                    if(!empty($pedidos)) { ?>
                                    <div id="no-more-tables">
                                        <table class="col-lg-12 col-md-12 col-xs-12 table-bordered table-striped table-condensed">
                                            <thead>
                                                <tr>
                                                    <th>Nro. </th>
                                                    <th>Fecha </th>
                                                    <th>Funcionario</th>
                                                    <th>Sucursal</th>
                                                    <th>Proveedor</th>
                                                    <th>Pedido</th>
                                                    <th>Estado</th>
                                                    <th class="text-center">Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($pedidos as $pedido) { ?>
                                                <tr>
                                                    <td data-title="Nro.">
                                                        <?php echo $pedido['id_ord_compra'];?>
                                                    </td>
                                                     <td data-title="Fecha">
                                                        <?php echo $pedido['fecha'];?>
                                                    </td>
                                                     <td data-title="Funcionario">
                                                        <?php echo $pedido['empleado'];?>
                                                    </td>
                                                     <td data-title="Sucursal" >
                                                        <?php echo $pedido['suc_des'];?>
                                                    </td> 
                                                    <td data-title="Proveedor" >
                                                        <?php echo $pedido['ruc'];?>
                                                    </td>
                                                    <td data-title="Proveedor" >
                                                        <?php echo $pedido['id_pedido'];?>
                                                    </td>
                                                     <td data-title="Estado">
                                                        <?php echo $pedido['est_des'];?>
                                                    </td>
                                                    
                                                    <td data-title="Acciones" class="text-center">
                                                        <?php if($pedido['id_estado'] == '0'){?>
                                                        <a href="ordencompra_detalles.php?vcod_ped=<?php echo $pedido['id_ord_compra'];?>"
                                                           class="btn btn-xs btn-primary"
                                                           role="button" data-title="Detalles" data-placement="top"
                                                           rel="tooltip" disabled>
                                                            <i class="fa fa-list"></i></a>
                                                            <?php } else {?>
                                                        <a href="ordencompra_detalles.php?vcod_ped=<?php echo $pedido['id_ord_compra'];?>"
                                                           class="btn btn-xs btn-primary"
                                                           role="button" data-title="Detalles" data-placement="top"
                                                           rel="tooltip">
                                                            <i class="fa fa-list"></i></a>
                                                            <?php }?>
                                                       
                                                          
                                                            <?php if($pedido['id_estado'] == 0){?>
                                                            <a href="pedidoventasanular.php?vcod_ped=<?php echo $pedido['id_ord_compra'];?>"
                                                                   class="btn btn-xs btn-danger"
                                                                   role="button" data-title="Anular" data-placement="top"
                                                                   rel="tooltip" disabled>
                                                                    <i class="fa fa-close"></i></a>
                                                            <?php } else {?>
                                                        <a href="pedidoventas_anular.php?vcod_ped=<?php echo $pedido['id_ord_compra'];?>"
                                                                   class="btn btn-xs btn-danger"
                                                                   role="button" data-title="Anular" data-placement="top"
                                                                   rel="tooltip" >
                                                                    <i class="fa fa-close"></i></a>
                                                            <?php }?>
                                                       
                                                                                                             
                                                        
                                                                      <?php if ($pedido['id_estado'] == '0') { ?>
                                                                        <a href="pedido_imprimir.php?vven_cod=<?php echo $pedido['id_pedido']; ?>"
                                                                           class="btn btn-xs btn-primary"
                                                                           role="button" data-title="Imprimir" data-placement="top"
                                                                           rel="tooltip" >
                                                                            <i class="fa fa-print"></i></a>
        <?php } else { ?>
                                                                        <a href="pedido_imprimir.php?vcod_ped=<?php echo $pedido['id_pedido']; ?>"
                                                                           class="btn btn-xs btn-primary"
                                                                           role="button" data-title="Imprimir" data-placement="top"
                                                                           rel="tooltip">
                                                                            <i class="fa fa-print"></i></a>
        <?php } ?>
                                                         <?php if($pedido['id_estado'] == 0){?>
                                                        <a href="pedido_vende_borrarr.php?vcod_ped=<?php echo $pedido['cod_ped'];?>"
                                                                   class="btn btn-xs btn-danger"
                                                                   role="button" data-title="Borrar" data-placement="top"
                                                                   rel="tooltip" >
                                                                    <i class="fa fa-trash"></i></a>
                                                            <?php } else {?>
                                                        <a href="pedido_vende_borrarr.php?vcod_ped=<?php echo $pedido['cod_ped'];?>"
                                                                   class="btn btn-xs btn-danger"
                                                                   role="button" data-title="Borrar" data-placement="top"
                                                                   rel="tooltip">
                                                                    <i class="fa fa-trash"></i></a>
                                                            <?php }?>
                                                        
                                                               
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
            <script>
            $("#mensaje").delay(20000).slideUp(200, function(){
            $(this).alert('close');   
            });
        </script>
        
    </body>
</html>


