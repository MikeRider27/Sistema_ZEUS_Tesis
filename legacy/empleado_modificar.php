<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <link rel="shortcut icon" type="image/x-icon" href="/siecorp/favicon.ico">
        <title>MODIFICAR</title>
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
                <!--CONTENEDOR PRINCIPAL-->
                <div class="content">
                    <!--FILA-->
                    <div class="row">
                        <div class="col-log-12 col-md-12 col-xs-12">
                            <div class="box box-primary">
                                <div class="box-header">
                                    <i class="ion ion-plus"></i>
                                    <h3 class="box-title">Modificar FUNCIONARIO</h3>
                                    <div class="box-tools">
                                        <a href="empleado_index.php" class="btn btn-primary pull-right btn-sm">
                                           <i class="fa fa-arrow-left"></i></a>
                                        
                                    </div><!--/.box-header-->
                                    <form action="empleado_control.php" method="post" accept-charset="utf-8" class="form-horizontal">
                                        <div class="box-body">
                                             <?php $resultado= consultas::get_datos("select * from funcionario "
                                                     . "where id_funcionario=".$_GET['vemp_cod'])?>
                                            
                                                <div class="form-group input-group input-group-sm">
                                                    <label class="col-md-2 col-lg-2 control-label">Cargo:</label>
                                                    <div class="col-md-6 col-lg-10">
                                                        <div class="input-group">
                                                            <?php
                                                            $cargos=  consultas::get_datos("select * from cargo order"
                                                                    . " by id_cargo=".$resultado[0]['id_cargo']." desc");
                                                            ?>
                                                        <?php $cargos=consultas::get_datos("select * from cargo order by id_cargo")?>
                                                        <select class="form-control select2" name="vcar_cod">
                                                            <?php if(!empty($cargos)){
                                                            foreach ($cargos as $cargo) { ?>
                                                            <option value="<?php echo $cargo['id_cargo']?>">
                                                                <?php echo $cargo['car_des']?>
                                                            </option>
                                                            <?php }
                                                            }else { ?>
                                                            <option value="0">
                                                                Debes ingresaral menos un cargo
                                                            </option>
                                                            <?php }
                                                                ?>
                                                        </select>
                                                        <span class="input-group-btn">
                                                            <button class="btn btn-primary btn-flat" type="button"
                                                                    data-toggle="modal" data-target="#registrar">
                                                                <i class="fa fa-plus"></i>
                                                            </button>
                                                        </span>
                                                    </div>
                                                  </div>
                                                </div>
                                                <div class="form-group">
                                                <input type="hidden" name="accion" value="2">
                                                <label class="col-lg-1 control-label">CI Nº:</label>
                                                <div class="col-lg-8">
                                                    <input type="hidden" class="form-control" name="vemp_cod"
                                                           value="<?php echo $resultado[0]['id_funcionario']?>" required autofocus>
                                                    <input type="text" class="form-control" name="vemp_ci"
                                                           value="<?php echo $resultado[0]['fun_ci']?>" required autofocus>
                                                </div>
                                                </div>
                                                <div class="form-group">
                                                <label class="col-lg-1 control-label">Nombre:</label>
                                                <div class="col-lg-8">
                                                    <input type="text" class="form-control" name="vemp_nombre" value="<?php echo $resultado[0]['fun_nombre']; ?>" autofocus>
                                                </div>
                                                </div>
                                                <div class="form-group">   
                                                <label class="col-lg-1 control-label">Apellido:</label>
                                                <div class="col-lg-8">
                                                    <input type="text" class="form-control" name="vemp_apellido" value="<?php echo $resultado[0]['fun_apellido']; ?>" required autofocus>
                                                </div>
                                               </div>
                                               <div class="form-group">   
                                                <label class="col-lg-1 control-label">Direccion:</label>
                                                <div class="col-lg-8">
                                                    <input type="text" class="form-control" name="vemp_direccion" value="<?php echo $resultado[0]['fun_direccion']; ?>" required autofocus>
                                                </div>
                                               </div>
                                               <div class="form-group">   
                                                <label class="col-lg-1 control-label">Telefono:</label>
                                                <div class="col-lg-8">
                                                    <input type="text" class="form-control" name="vemp_telefono" value="<?php echo $resultado[0]['fun_telefono']; ?>" required autofocus>
                                                </div>
                                               </div>
                                            <div class="form-group">   
                                                <label class="col-lg-1 control-label">Fecha-Nacimiento:</label>
                                                
                                                <div class="col-md-4 col-lg-4 col-xs-4">
                                            <div class="input-group date datepicker">
                                                <input type="text" class="form-control" name="vfechanacimiento" value="<?php echo $resultado[0]['fun_fecha_nacimieto']; ?>" required autofocus>
                                                <span class="input-group-addon btn btn-primary">
                                                    <i class="fa fa-calendar"></i>
                                                </span>
                                            </div>
                                        </div>
                                               </div>
                                                <div class="form-group input-group input-group-sm">
                                                    <label class="col-md-2 col-lg-2 control-label">Ciudad:</label>
                                                    <div class="col-md-6 col-lg-10">
                                                        <div class="input-group">
                                                            <?php
                                                            $ciudad=  consultas::get_datos("select * from ciudad order"
                                                                    . " by id_ciudad=".$resultado[0]['id_ciudad']." desc");
                                                            ?>
                                                        <?php $ciudad=consultas::get_datos("select * from ciudad order by id_ciudad")?>
                                                        <select class="form-control select2" name="vciu_cod">
                                                            <?php if(!empty($ciudad)){
                                                            foreach ($ciudad as $ciuda) { ?>
                                                            <option value="<?php echo $ciuda['id_ciudad']?>">
                                                                <?php echo $ciuda['ciu_des']?>
                                                            </option>
                                                            <?php }
                                                            }else { ?>
                                                            <option value="0">
                                                                Debes ingresaral menos un cargo
                                                            </option>
                                                            <?php }
                                                                ?>
                                                        </select>
                                                        
                                                    </div>
                                                  </div>
                                                </div>
                                            </div>
                                             
                                        
                                        <div class="box-footer">
                                            <button type="submit" class="btn btn-primary pull-right"><i class="fa fa-amazon">Modificar</i></button>
                                            
                                        </div>
                                    </form>
                                </div>
                                
                            </div>
                            
                        </div>
                        
                    </div>
                    
                </div>

             
            </div>
                  <?php require 'menu/footer_lte.php'; ?><!--ARCHIVOS JS-->  
                  
                   <div class="modal fade" id="registrar" role="dialog">
                  <div class="modal-dialog" >
                      <div class="modal-content">
                          <div class="modal-header">
                              <button type="button" class="close" data-dismiss="modal" arial-label="Close">x</button>
                              <h4 class="modal-title"><strong> Registrar Cargos </strong></h4>
                          </div>
                          <form action="empleado_control.php" method ="post" accept-charset="utf-8" class="form-horizontal">
                             
                              <div class="box-body">
                                  <div class="form-group">  
                                      <input type="hidden" name="accion" value="4">
                                      <label class="col-md-2 control-label">Descripcion</label>
                                      <div class="col-sm-12">
                                          <input type="text" class="form-control" name="vcar_descri" required>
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
        <?php require 'menu/js_lte.php'; ?><!--ARCHIVOS JS-->
    </body>
</html