<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <link rel="shortcut icon" type="image/x-icon" href="/Lp3/favicon.ico">
        <title>Recepcion</title>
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
                                    <h3 class="box-title">Registrar Recepcion</h3>
                                    <a href="recepcion_index.php" class="btn btn-primary btn-flat pull-right">
                                        <span class="fa fa-arrow-left"></span>
                                    </a>
                                </div>
                                <form action="recepcion_control.php" method="post" accept-charset="utf-8" class="form-horizontal">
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
                                                                            </div>
                                         <div class="form-group">
                                            <label class="col-md-2 col-lg-2 col-xs-2 control-label">Clientes:</label>
                                            <div class="col-md-10 col-lg-10 col-xs-10">
                                                <div class="input-group">
                                                    <?php $clientes = consultas::get_datos("select * from cliente")?>
                                                    <select class="form-control select2" name="vcli_cod">
                                                        <?php if(!empty($clientes)){
                                                        foreach ($clientes as $cliente): ?>
                                                        <option value="<?php echo $cliente['id_cliente']; ?>">
                                                            <?php echo $cliente['cli_nombre'].' '.$cliente['cli_apellido']; ?>
                                                        </option>
                                                        
                                                       <?php endforeach ?>
                                                       <?php }else{ ?>
                                                        <option value="0">
                                                            Debe ingresar una cliente...
                                                        </option>
                                                            
                                                        <?php } ?>
                                                                
                                                    </select>
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-primary btn" type="button"
                                                                 data-toggle='modal' data-target='#registrar'>
                                                            <i class="fa fa-plus"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                          <div class="form-group">
                                            <label class="col-md-2 col-lg-2 col-xs-2 control-label">Vehiculo:</label>
                                            <div class="col-md-10 col-lg-10 col-xs-10">
                                                <div class="input-group">
                                                    <?php $vehiculos = consultas::get_datos("select * from v_vehiculo")?>
                                                    <select class="form-control select2" name="vveh_cod">
                                                        <?php if(!empty($vehiculos)){
                                                        foreach ($vehiculos as $vehiculo): ?>
                                                        <option value="<?php echo $vehiculo['id_vehiculo']; ?>">
                                                            <?php echo $vehiculo['mar_des'].' '.$vehiculo['mod_des'].' '.$vehiculo['veh_amo']; ?>
                                                        </option>
                                                        
                                                       <?php endforeach ?>
                                                       <?php }else{ ?>
                                                        <option value="0">
                                                            Debe ingresar una cliente...
                                                        </option>
                                                            
                                                        <?php } ?>
                                                                
                                                    </select>
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-primary btn" type="button"
                                                                 data-toggle='modal' data-target='#registrar'>
                                                            <i class="fa fa-plus"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                            <div class="form-group">
                                            <label class="col-md-2 control-label">Combustible:</label>
                                            <div class="col-md-10">
                                               
                                                    <?php $combustibles = consultas::get_datos("select * from combustible")?>
                                                    <select class="form-control select2" name="vcom_cod">
                                                        <?php if(!empty($combustibles)){
                                                        foreach ($combustibles as $combustible): ?>
                                                        <option value="<?php echo $combustible['id_combustible']; ?>">
                                                            <?php echo $combustible['comb_des']; ?>
                                                        </option>
                                                        
                                                       <?php endforeach ?>
                                                       <?php }else{ ?>
                                                        <option value="0">
                                                            Debe ingresar una cliente...
                                                        </option>
                                                            
                                                        <?php } ?>
                                                                
                                                    </select>
                                                   
                                                
                                            </div>
                                            <label class="col-lg-2 control-label">Nivel:</label>
                                            <div class="col-md-10">
                                               
                                                    <?php $niveles = consultas::get_datos("select * from nivel")?>
                                                    <select class="form-control" name="vni_cod">
                                                        <?php if(!empty($niveles)){
                                                        foreach ($niveles as $nivel): ?>
                                                        <option value="<?php echo $nivel['id_nivel']; ?>">
                                                            <?php echo $nivel['niv_des']; ?>
                                                        </option>
                                                        
                                                       <?php endforeach ?>
                                                       <?php }else{ ?>
                                                        <option value="0">
                                                            Debe ingresar una cliente...
                                                        </option>
                                                            
                                                        <?php } ?>
                                                                
                                                    </select>
                                                   
                                                
                                            </div>
                                             <label class="col-lg-2 control-label" >Kilometraje:</label>
                                            <div class="col-md-4">
                                               
                                                <input type="text" class="form-control" name="vobs" autocomplete="off" required> 
                                            </div>
                                        </div>
                                        <div class="form-group">
                                                                                     
                                            <label class="col-lg-2 col-md-2 col-xs-2 control-label" >LLave:</label>
                                            <div class="col-md-4 col-lg-4 col-xs-4">
                                                <select class="form-control" name="vllave">
                                                    <option value="TRUE">TRUE</option>
                                                    <option value="FALSE">FALSE</option>
                                                </select>
                                            </div>
                                            <label class="col-lg-2 col-md-2 col-xs-2 control-label" >Gato:</label>
                                            <div class="col-md-4 col-lg-4 col-xs-4">
                                                <select class="form-control" name="vgato">
                                                     <option value="TRUE">TRUE</option>
                                                    <option value="FALSE">FALSE</option>
                                                </select>
                                            </div>
                                            
                                            </div>
                                        <div class="form-group">
                                                                                     
                                            <label class="col-lg-2 col-md-2 col-xs-2 control-label" >Radio:</label>
                                            <div class="col-md-4 col-lg-4 col-xs-4">
                                                <select class="form-control" name="vrap">
                                                    <option value="TRUE">TRUE</option>
                                                    <option value="FALSE">FALSE</option>
                                                </select>
                                            </div>
                                            <label class="col-lg-2 col-md-2 col-xs-2 control-label" >Herramienta:</label>
                                            <div class="col-md-4 col-lg-4 col-xs-4">
                                                <select class="form-control" name="vherr">
                                                     <option value="TRUE">TRUE</option>
                                                    <option value="FALSE">FALSE</option>
                                                </select>
                                            </div>
                                             
                                            </div>
                                          <div class="form-group">
                                                                                     
                                            <label class="col-lg-2 col-md-2 col-xs-2 control-label" >Auxilio:</label>
                                            <div class="col-md-4 col-lg-4 col-xs-4">
                                                <select class="form-control" name="vaux">
                                                    <option value="TRUE">TRUE</option>
                                                    <option value="FALSE">FALSE</option>
                                                </select>
                                            </div>
                                            <label class="col-lg-2 col-md-2 col-xs-2 control-label" >Extintor:</label>
                                            <div class="col-md-4 col-lg-4 col-xs-4">
                                                <select class="form-control" name="vex">
                                                     <option value="TRUE">TRUE</option>
                                                    <option value="FALSE">FALSE</option>
                                                </select>
                                            </div>
                                             
                                            </div>
                                          <div class="form-group">
                                                                                     
                                            <label class="col-lg-2 col-md-2 col-xs-2 control-label" >Tazas:</label>
                                            <div class="col-md-4 col-lg-4 col-xs-4">
                                                <select class="form-control" name="vtaz">
                                                    <option value="TRUE">TRUE</option>
                                                    <option value="FALSE">FALSE</option>
                                                </select>
                                            </div>
                                            <label class="col-lg-2 col-md-2 col-xs-2 control-label" >Balizas:</label>
                                            <div class="col-md-4 col-lg-4 col-xs-4">
                                                <select class="form-control" name="vbal">
                                                     <option value="TRUE">TRUE</option>
                                                    <option value="FALSE">FALSE</option>
                                                </select>
                                            </div>
                                             
                                            </div>
                                          <div class="form-group">
                                                                                     
                                            <label class="col-lg-2 col-md-2 col-xs-2 control-label" >Equipo de sonido:</label>
                                            <div class="col-md-4 col-lg-4 col-xs-4">
                                                <select class="form-control" name="veq">
                                                    <option value="TRUE">TRUE</option>
                                                    <option value="FALSE">FALSE</option>
                                                </select>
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


