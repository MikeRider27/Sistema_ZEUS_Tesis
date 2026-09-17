     <!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <link rel="shortcut icon" type="image/x-icon" href="/siecorp/favicon.ico">
        <title>Modificar pedido</title>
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
                                    <i class="fa fa-clipboard"></i>
                                    <h3 class="box-title">Modificar Detalle de Pedido</h3>
                                    <a href="pedido_index.php" class="btn btn-primary pull-right"> 
                                        <i class="fa fa-arrow-left"></i></a>
                                </div>
                                <div class="box-body">
                                    <div class="row">
                                        <div class="col-lg-12 col-md-12 col-xs-12">          
                                            <?php
                                             $pedidos = consultas::get_datos("select * from vpedido "
                                                         . "where id_pedido=".$_REQUEST['vcod_ped']);
                                            if(!empty($pedidos)) { ?>
                                           <div id="no-more-tables">
                                               <div class="panel panel-primary">
                                                    <div class="panel-heading">Pedido</div>
                                                        <div class="panel-body">
                                                           <table class="col-lg-12 col-md-12 col-xs-12 table-bordered table-striped table-condensed">
                                                   <thead>
                                                       <tr>
                                                           <th>Pedido Nro.</th>
                                                           <th>Fecha</th>
                                                           <th>Funcionario</th>
                                                           <th>Sucursal</th>
                                                           <th>Observacion</th>
                                                       </tr>
                                                       
                                                   </thead>
                                                            
                                                        </div>
                                                        </div>
                                                   <tbody>
                                                       <?php foreach ($pedidos as $pedido){ ?>
                                                       <tr>
                                                           <td data-title="Pedido Nro.">
                                                               <?php echo $pedido['id_pedido']; ?></td>
                                                           <td data-title="Fecha">
                                                               <?php echo $pedido['fecha']; ?></td>
                                                           <td data-title="Funcionario">
                                                               <?php echo $pedido['empleado']; ?></td>
                                                           <td data-title="Sucursal">
                                                               <?php echo $pedido['suc_des']; ?></td>
                                                           <td data-title="Observacion">
                                                               <?php echo $pedido['observacion']; ?></td>
                                                       </tr>
                                                       <?php } ?>
                                                   </tbody>
                                               </table>
                                           </div>
                                                       <?php } ?>
                                        </div>
                                    </div>
                                </div>
                                
                                        
                                
                                   <div class="box-body">
                                    <div class="row">
                                        <div class="col-lg-12 col-md-12 col-xs-12">          
                                            <?php
//                                            SELECT id_pedido, id_material, descripcion, mat_descri, cantidad
//  FROM public.v_detpedido;

                                             $detalles = consultas::get_datos("select * from v_detpedido "
                                                         . "where id_pedido=".$_REQUEST['vcod_ped']);
                                            if(!empty($detalles)) { ?>
                                           <div id="no-more-tables">
                                              
                                               <div class="panel panel-primary">
                                                   <div class="panel-heading ">Detalles del Pedido</div>
                                                      <div class="panel-body">
                                                            
                                                              <table class="col-lg-12 col-md-12 col-xs-12 table-bordered table-striped table-condensed">
                                                   <thead>
                                                       <tr>
                                                           <th></th>
                                                           <th>Nro.</th>
                                                           <th>Material</th>
                                                           <th>Cantidad</th>
                                                           <th>Acciones</th>
                                                       </tr>
                                                       
                                                   </thead>
                                                          
                                                            </div>
                                                                </div>
                                               
                                                   <tbody>
                                                       <?php foreach ($detalles as $detalle){ ?>
                                                       <tr>
                                                           <td style="visibility: hidden" data-title="Nº Ped.">
                                                               <?php echo $detalle['id_pedido']; ?></td>
                                                           <td data-title="Nro.">
                                                               <?php echo $detalle['id_material']; ?></td>
                                                           <td data-title="Material">
                                                               <?php echo $detalle['descripcion']; ?></td>
                                                           <td data-title="Cantidad">
                                                               <?php echo $detalle['cantidad']; ?></td>
                                                           
                                                         <td  data title="Acciones" >
                                                               <a href="pedidoventa_modificar.php?vart_cod=<?php echo $detalle['art_cod']; ?>&vcod_ped=<?php echo $pedido['cod_ped'];?>"
                                                                  class="btn btn-xs btn-primary" role="button" 
                                                                   data title="Editar" data-placement="top" rel="tooltip">
                                                                   <span class="glyphicon glyphicon-pencil"></span>
                                                               </a>
                                                               <a href="pedidoventas_borrar.php?vart_cod=<?php echo $detalle['art_cod']; ?>&vcod_ped=<?php echo $pedido['cod_ped'];?>"
                                                                  class="btn btn-xs btn-danger " role="button" 
                                                                  data title="Borrar" data-placement="top" rel="tooltip">
                                                                   <span class="glyphicon glyphicon-trash "></span>
                                                               </a>
                                                               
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
                                

                                
                                
                                
                                <form action="pedido_control.php" method="Post" accept-charset="utf-8" class="form-horizontal">
                                    <input type="hidden" name="accion" value="2">
                                    <div class="box-body">
                                        <div class="form-group">
                                            <label class="col-md-2 col-lg-2 col-xs-2 control-label"> Deposito:</label>
                                            <div class="col-md-5 col-lg-5 col-xs-10">
                                                 <div class="input-group">
                                                <input type="hidden" name="vcod_ped" value="<?php echo $_REQUEST['vcod_ped']?>">
                                                   <?php $depositos= consultas::get_datos("select * from material order by id_material");?>
                                                   <select class="form-control" name="vdep_cod" id="depo">
                                                       <?php if(!empty($depositos)) {
                                                       foreach ($depositos as $deposito) { ?>
                                                       <option value="<?php echo $deposito['id_material']?>">
                                                           <?php echo $deposito['descripcion'];?>
                                                           </option>
                                                <?php }
                                                }else { ?>
                                                           <option> Debe insertar al menos un material</option>
                                                <?php   }
                                                    ?>
                                                   </select>
                                            </div> </div>
                                        </div>
                                        <div class="form-group">
                                           <label class="col-md-2 col-lg-2 col-xs-2 control-label">Cantidad:</label>
                                           <div class="col-md-5 col-lg-5 col-xs-10"> 
                                               <input type="number" class="form-control" min="1" name="vped_cant" required />
                                           </div>
                                       </div>
                                         <div class="form-group">
                                           <label class="col-md-2 col-lg-2 col-xs-2 control-label">Precio:</label>
                                           <div class="col-md-5 col-lg-5 col-xs-10"> 
                                               <input type="number" class="form-control" min="1" name="vped_precio" id="vprecio" readonly required  />
                                           </div>
                                       </div>
                                    </div>
                                    <div class="box-footer">
                                        <button type="submit" class="btn btn-primary pull-right">
                                            <i class="fa fa-floppy-o"> GUARDAR</i>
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
        <script>
            jQuery("document").ready(
                    function() {
                        jQuery('#depo').bind('click', function() {
                            jQuery.ajax ({
                                type: "GET",
                                url: "/Sistema_Zeus/listado_material.php?vdep="+jQuery('#depo').val(),
                                beforeSend: function() {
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
            function datoartis(){
                var dato =jQuery('#arti').val().split('_');
                $('#vprecio').val(dato[1]);
            }
            </script>
    </body>
</html>



