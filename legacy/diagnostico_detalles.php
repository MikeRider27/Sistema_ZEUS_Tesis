     <!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <link rel="shortcut icon" type="image/x-icon" href="/siecorp/favicon.ico">
        <title>Orden de Trabajo</title>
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
                                    <h3 class="box-title">Orden de trabajo</h3>
                                    <a href="diagnostico_index.php" class="btn btn-primary pull-right"> 
                                        <i class="fa fa-arrow-left"></i></a>
                                </div>
                                <div class="box-body">
                                    <div class="row">
                         
                                        <div class="col-lg-12 col-md-12 col-xs-12">          
                                            <?php
//                                      
                                             $pedidos = consultas::get_datos("select * from vdiagnos "
                                                         . "where id_diagnostico=".$_REQUEST['vcod_ped']);
                                            if(!empty($pedidos)) { ?>
                                           <div id="no-more-tables">
                                               <div class="panel panel-primary">
                                                    <div class="panel-heading">Orden de trabajo</div>
                                                        <div class="panel-body">
                                                           <table class="col-lg-12 col-md-12 col-xs-12 table-bordered table-striped table-condensed">
                                                   <thead>
                                                       <tr>
                                                           <th>Nro.</th>
                                                           <th>Fecha</th>
                                                           <th>Funcionario</th>
                                                           <th>Sucursal</th>
                                                         
                                                       </tr>
                                                       
                                                   </thead>
                                                            
                                                      
                                                   <tbody>
                                                       <?php foreach ($pedidos as $pedido){ ?>
                                                       <tr>
                                                           <td data-title="Diagnostico Nro.">
                                                               <?php echo $pedido['id_diagnostico']; ?></td>
                                                           <td data-title="Fecha">
                                                               <?php echo $pedido['fecha']; ?></td>
                                                           <td data-title="Funcionario">
                                                               <?php echo $pedido['empleado']; ?></td>
                                                           <td data-title="Sucursal">
                                                               <?php echo $pedido['suc_des']; ?></td>
                                                           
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
//                       
                                             $pedidos = consultas::get_datos("select * from vrecep "
                                                         . "where id_recepcion=".$_REQUEST['vcod_ped']);
                                            if(!empty($pedidos)) { ?>
                                           <div id="no-more-tables">
                                               <div class="panel panel-primary">
                                                    <div class="panel-heading">Datos del Presupuesto</div>
                                                        <div class="panel-body">
                                                           <table class="col-lg-12 col-md-12 col-xs-12 table-bordered table-striped table-condensed">
                                                   <thead>
                                                       <tr>
                                                           <th>Fecha</th>
                                                           <th>Cliente</th>
                                                           <th>Direccion</th>
                                                           <th>Telefono</th>
                                                         
                                                       </tr>
                                                       
                                                   </thead>
                                                            
                                                      
                                                   <tbody>
                                                       <?php foreach ($pedidos as $pedido){ ?>
                                                       <tr>
                                                           <td data-title="fecha">
                                                               <?php echo $pedido['fecha']; ?></td>
                                                           <td data-title="Cliente">
                                                               <?php echo $pedido['cli']; ?></td>
                                                           <td data-title="Direccion">
                                                               <?php echo $pedido['cli_direccion']; ?></td>
                                                           <td data-title="Telefono">
                                                               <?php echo $pedido['cli_telefono']; ?></td>
                                                           
                                                       </tr>
                                                       <?php } ?>
                                                   </tbody>
                                                    <thead>
                                                       <tr>
                                                           <th>Chapa</th>
                                                           <th>Vehiculo</th>
                                                           <th>Tipo</th>
                                                           <th>Color</th>
                                                         
                                                       </tr>
                                                       
                                                   </thead>
                                                            
                                                      
                                                   <tbody>
                                                       <?php foreach ($pedidos as $pedido){ ?>
                                                       <tr>
                                                           <td data-title="Chapa">
                                                               <?php echo $pedido['veh_chapa']; ?></td>
                                                           <td data-title="Vehiculo">
                                                               <?php echo $pedido['vehi']; ?></td>
                                                           <td data-title="Tipo">
                                                               <?php echo $pedido['tipo_des']; ?></td>
                                                           <td data-title="Color">
                                                               <?php echo $pedido['col_des']; ?></td>
                                                           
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
//                              

                                             $detalles = consultas::get_datos("select * from vdetadiagnostico "
                                                         . "where id_diagnostico=".$_REQUEST['vcod_ped']);
                                            if(!empty($detalles)) { ?>
                                           <div id="no-more-tables">
                                              
                                               <div class="panel panel-primary">
                                                   <div class="panel-heading ">Detalles del Orden de trabajo</div>
                                                      <div class="panel-body">
                                                            
                                                              <table class="col-lg-12 col-md-12 col-xs-12 table-bordered table-striped table-condensed">
                                                   <thead>
                                                       <tr>
                                                           <th></th>
                                                           <th>Nro.</th>
                                                           <th>Pieza</th>
                                                           <th>Daño</th>
                                                           <th>Precio</th>
                                                           <th>Subtotal</th>
                                                           <th>Acciones</th>
                                                       </tr>
                                                 
                                                       
                                                   </thead>
                                                          
                                                            </div>
                                                                </div>
                                               
                                                   <tbody>
                                                       <?php foreach ($detalles as $detalle){ ?>
                                                       <tr>
                                                           <td style="visibility: hidden" data-title="Nº.">
                                                               <?php echo $detalle['id_diagnostico']; ?></td>
                                                           <td data-title="Nro.">
                                                               <?php echo $detalle['id_piezas']; ?></td>
                                                           <td data-title="Pieza">
                                                               <?php echo $detalle['pie_descripcion']; ?></td>
                                                           
                                                           <td data-title="Daño">
                                                               <?php echo $detalle['dama_des']; ?></td>
                                                           
                                                           <td data-title="Daño">
                                                               250.000</td>
                                                           <td data-title="Daño">
                                                               250.000</td>
                                                           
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
                                

                                
                                
                                
                                        <form action="diagnostico_control.php" method="Post" accept-charset="utf-8" class="form-horizontal">
                                    <input type="hidden" name="accion" value="2">
                                    <div class="box-body">
                                      <div class="box-footer pull-right">
                                                <button type="button" class="btn btn-info" data-toggle="modal" data-target="#myModal"><i class="fa fa-plus"></i> Agregar productos</button>
                                              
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
            </div></div></div></div></div>   
                   <div class="modal fade bs-example-modal-lg" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
            <div class="modal-dialog modal-lg" role="document">

                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        <h4 class="modal-title" id="myModalLabel">Buscar Piezas</h4>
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
                        <div class="outer_div">
            <?php
//                              

                                             $piezas = consultas::get_datos("select * from piezas");
                                            if(!empty($piezas)) { ?>
				<div class="table-responsive">
			  <table class="table">
				<tbody><tr class="warning">
					<th>Código</th>
					<th>Piezas</th>
					<th>Daño</th>
					<th style="width: 36px;"></th>
				</tr>
                                <?php foreach ($piezas as $detalle){ ?>
									<tr>
						                                                           <td data-title="Nro." name="vpie">
                                                               <?php echo $detalle['id_piezas']; ?></td>
                                                           <td data-title="Pieza">
                                                               <?php echo $detalle['pie_descripcion']; ?></td>
                                                          
						
						<td class="col-xs-2">
                                                    <?php $proveedores = consultas::get_datos("select * from damage")?>
                                                   <select class="form-control" required="" name="vdam">
                                                        <?php if(!empty($proveedores)){
                                                        foreach ($proveedores as $proveedor): ?>
                                                        <option value="<?php echo $proveedor['id_damage']; ?>">
                                                            <?php echo $proveedor['dama_des']; ?>
                                                        </option>
                                                        
                                                       <?php endforeach ?>
                                                       <?php }else{ ?>
                                                        <option value="0">
                                                            Debe ingresar un proveedor...
                                                        </option>
                                                            
                                                        <?php } ?>
                                                                
                                                    </select>
                                                    				
						</td>
						<td><span class="pull-right"><a href="#" onclick="agregar('1')">
                                                            <i class="glyphicon glyphicon-plus " style="font-size:24px;color: #5CB85C;"></i>
                                                        </a></span></td>
					</tr>
                                        <?php } ?>
										
									<tr>
					<td colspan="7"><span class="pull-right"><ul class="pagination pagination-sm no-margin pull-right">
                                                    <li class="disabled"><span><a>‹ Anterior</a>
                                                        </span></li><li class="active"><a>1</a></li><li>
                                                            <a href="javascript:void(0);" onclick="load(2)">2</a></li><li><span><a href="javascript:void(0);" onclick="load(2)">Siguiente ›</a></span></li></ul></span>
					</td>
				</tr>
			  </tbody></table>
			</div>
                             <?php } ?>
			</div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>

                    </div>
                </div>
            </div>
        </div>
        <?php require 'menu/js_lte.php'; ?><!--ARCHIVOS JS-->
        <script>
            jQuery("document").ready(
                    function() {
                        jQuery('#depo').bind('click', function() {
                            jQuery.ajax ({
                                type: "GET",
                                url: "/Sistema_Zeus/listar_piezas.php?vdep="+jQuery('#depo').val(),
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
           	function(datos){
		$("#resultados").html(datos);
		}
            </script>
    </body>
</html>



