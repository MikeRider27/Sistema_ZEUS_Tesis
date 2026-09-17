<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <link rel="shortcut icon" type="image/x-icon" href="/siecorp/favicon.ico">
        <title>Agregar Usuarios</title>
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
                                    <h3 class="box-title">Agregar Usuarios</h3>
                                    <div class="box-tools">
                                        <a href="usuario_index.php" class="btn btn-primary pull-right btn-sm">
                                           <i class="fa fa-arrow-left"></i></a>
                                        
                                    </div><!--/.box-header-->
                                    <form action="usuario_control.php" method="post" accept-charset="utf-8" class="form-horizontal">
                                        <div class="box-body">
                                            <input type="hidden" value="1" name="accion">
                                            <div class="form-group">
                                                    <label class="col-lg-1 control-label">Funcionario:</label>
                                                    <div class="col-md-6 col-lg-10">
                                                        <div class="input-group">
                                                        <?php $empleados=consultas::get_datos("select * from funcionario order by id_funcionario")?>
                                                        <select class="form-control select2" name="vemp_cod">
                                                            <?php if(!empty($empleados)){
                                                            foreach ($empleados as $empleado) { ?>
                                                            <option value="<?php echo $empleado['id_funcionario']?>">
                                                                <?php echo $empleado['fun_nombre'] ?>
                                                                <?php echo $empleado['fun_apellido'] ?>
                                                            </option>
                                                            
                                                            <?php }
                                                            }else { ?>
                                                            <option value="0">
                                                                Debes ingresaral menos un empleado
                                                            </option>
                                                            <?php }
                                                                ?>
                                                        </select>
                                                        
                                                    </div>
                                                  </div>
                                                </div>
                                              <div class="form-group">
                                                    <label class="col-lg-1 control-label">Grupos:</label>
                                                    <div class="col-md-6 col-lg-10">
                                                        <div class="input-group">
                                                        <?php $grupos=consultas::get_datos("select * from grupo order by id_grupo")?>
                                                        <select class="form-control select2" name="vgru_cod">
                                                            <?php if(!empty($grupos)){
                                                            foreach ($grupos as $grupo) { ?>
                                                            <option value="<?php echo $grupo['id_grupo']?>">
                                                                <?php echo $grupo['gru_nombre'] ?>
                                                            </option>
                                                            
                                                            <?php }
                                                            }else { ?>
                                                            <option value="0">
                                                                Debes ingresaral menos un grupo...
                                                            </option>
                                                            <?php }
                                                                ?>
                                                        </select>
                                                        
                                                    </div>
                                                  </div>
                                                </div>
                                            
                                             <div class="form-group">
                                                <label class="col-lg-1 control-label">Ncik:</label>
                                                <div class="col-lg-8">
                                                    <input type="text" class="form-control" name="vusu_nick" required autofocus>
                                                </div>
                                                </div>
                                             <div class="form-group">
                                                <label class="col-lg-1 control-label">Clave:</label>
                                                <div class="col-lg-8">
                                                    <input type="password" class="form-control" name="vusu_clave" required autofocus>
                                                </div>
                                                </div>
                                               <div class="form-group">
                                                    <label class="col-lg-1 control-label">Sucursal:</label>
                                                    <div class="col-md-6 col-lg-10">
                                                        <div class="input-group">
                                                        <?php $sucursal=consultas::get_datos("select * from sucursal order by id_sucursal")?>
                                                        <select class="form-control select2" name="vsuc_cod">
                                                            <?php if(!empty($sucursal)){
                                                            foreach ($sucursal as $sucu) { ?>
                                                            <option value="<?php echo $sucu['id_sucursal']?>">
                                                                <?php echo $sucu['suc_des'] ?>
                                                            </option>
                                                            
                                                            <?php }
                                                            }else { ?>
                                                            <option value="0">
                                                                Debes ingresaral menos un grupo...
                                                            </option>
                                                            <?php }
                                                                ?>
                                                        </select>
                                                        
                                                    </div>
                                                  </div>
                                                </div>
                                                
                                         <div class="box-footer">
                                            <button type="submit" class="btn btn-primary pull-right"><i class="fa fa-save">Registrar</i></button>
                                            
                                        </div>
                                    </form>
                                </div>
                                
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
                              <h4 class="modal-title"><strong> Registrar Empleado </strong></h4>
                          </div>
                          <form action="cargo_control.php" method ="post" accept-charset="utf-8" class="form-horizontal">
                             
                              <div class="box-body">
                                  <div class="form-group">  
                                      <input type="hidden" name="accion" value="4">
                                      <input type="hidden" id="descri" name="vemp_nombre" value="1">
                                      
                                      <label class="col-md-2 control-label">Nombre:</label>
                                      <div class="col-sm-12">
                                          <input type="text" class="form-control" name="vemp_nombre" required>
                                      </div>
                                     </div>
                                  </div>
                                  <div class="box-body">
                                  <div class="form-group">  
                                      <input type="hidden" name="accion" value="4">
                                      <input type="hidden" id="descri" name="vemp_apellido" value="1">
                                      
                                      <label class="col-md-2 control-label">Apellido:</label>
                                      <div class="col-sm-12">
                                          <input type="text" class="form-control" name="vemp_apellido" required>
                                      </div>
                                     </div>
                                  </div>
                                <div class="box-body">
                                  <div class="form-group">  
                                      <input type="hidden" name="accion" value="4">
                                      <input type="hidden" id="descri" name="vemp_ci" value="1">
                                      
                                      <label class="col-md-2 control-label">C.I.:</label>
                                      <div class="col-sm-12">
                                          <input type="text" class="form-control" name="vemp_ci" required>
                                      </div>
                                     </div>
                                  </div>
                                <div class="box-body">
                                  <div class="form-group">  
                                      <input type="hidden" name="accion" value="4">
                                      <input type="hidden" id="descri" name="vemp_direccion" value="1">
                                      
                                      <label class="col-md-2 control-label">Direccion:</label>
                                      <div class="col-sm-12">
                                          <input type="text" class="form-control" name="vemp_direccion" required>
                                      </div>
                                     </div>
                                  </div>
                                <div class="box-body">
                                  <div class="form-group">  
                                      <input type="hidden" name="accion" value="4">
                                      <input type="hidden" id="descri" name="vemp_telefono" value="1">
                                      
                                      <label class="col-md-2 control-label">Telefono:</label>
                                      <div class="col-sm-12">
                                          <input type="text" class="form-control" name="vemp_telefono" required>
                                      </div>
                                     </div>
                                
                                     <div class="form-group input-group input-group-sm">
                                                    <label class="col-md-2 col-lg-2 control-label">Cargo:</label>
                                                    <div class="col-md-6 col-lg-10">
                                                        <div class="input-group">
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
        <script>
            $('.modal').on('shown.bs.modal', function() {
                $(this).find('input:text:visible:first').focus();
                $('#descri').val(document.getElementsByName("vcar_descri")[0].value);
            })
            </script>
    </body>
</html