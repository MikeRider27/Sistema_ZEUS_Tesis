<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <link rel="shortcut icon" type="image/x-icon" href="/siecorp/favicon.ico">
        <title>Modulos</title>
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
                            <?php if(!empty($_SESSION['mensaje'])){ ?>
                            <div class="alert alert-success" role="alert" id="mensaje">
                                <span class="glyphicon glyphicon-exclamation-sign"></span>
                                <?php echo $_SESSION['mensaje'];
                                $_SESSION['mensaje']='';?>
                            <?php }?>
                            </div>
                            <div class=" box box-primary">
                               <div class="box-header">
                                   <i class="ion ion-clipboard"></i>
                                   <h3 class="box-title">Modulos</h3>
                                   <a href="modulos_imprimir.php" target="_blank"
                                      class="btn btn-primary pull-right">
                                       <i class="fa fa-print"></i>
                                   </a>
                                       <a href="modulos_agregar.php" data-toggle="modal"
                                          data-target="#registrar" 
                                           class="btn btn-primary pull-right">
                                           <i class="ion ion-plus"></i>
                                       </a>
                                    </div>
                                    </div><!--/.box-header-->
                                    <div class="box-body no-padding">
                                        <div class="row">
                                            <div class="col-md-12 col-xs-12 col-lg-12">
                                                <form action="modulos_index.php" method="post" accept-charset="utf-8" class="form-horizontal">
                                                    <div class="box-body">
                                                        <div class="form-group">
                                                            <div class="col-lg-12 col-md-12 col-xs-12">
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
                                                
                                                <?php
                                                //Consulta a la tabla marca
                                                 $valor='';
                                                if(isset($_REQUEST['buscar'])){
                                                    $valor=$_REQUEST['buscar']; 
                                                }
                                                $modulos = consultas::get_datos("select * from modulos where (id_modulo||trim(upper(modu_nombre))) "
                                                        . "like trim(upper ('%".$valor."%')) order by id_modulo");
                                                if(!empty($modulos)) { ?>
                                                <div id="no-more-tables">
                                                  <table class="col-md-12 table-bordered table-striped table-condensed cf">
                                                   <thead class="cf">
                                                            <tr>
                                                                <th>#</th>
                                                                <th>Modulos</th>
                                                                <th class="text-right   ">Acciones</th>
                                                            </tr>
                                                        </thead>
                                                         <tbody>
                                                        <?php foreach ($modulos as $modulo): ?>
                                                        <tr>
                                                            <td data-title="#">
                                                                <?php echo $modulo['id_modulo']; ?>
                                                            </td>
                                                            <td data-title="Modulos">
                                                                <?php echo $modulo['modu_nombre']; ?>
                                                            </td>
                                  <td data-title="Acciones" class="text-center">
                                    <a onclick="borrar(<?php echo "'" . $modulo['id_modulo'] ."_". $modulo['modu_nombre'] ."'"; ?>)"
                                        class="btn btn-xs btn-danger pull-right" role="button" data-title="Borrar"   
                                        data-placement="top" rel="tooltip" data-toggle="modal"                                
                                        data-target="#delete"><span class="glyphicon glyphicon-trash    "></span></a>
                                          <a onclick="editar(<?php echo "'" . $modulo['id_modulo'] . "_" .$modulo['modu_nombre'] . "'"; ?>)"
                                        class="btn btn-xs btn-primary pull-right" role="button" data-title="Editar"
                                        data-placement="top" rel="tooltip" data-toggle="modal"
                                        data-target="#editar"><span class="glyphicon glyphicon-pencil"></span></a>
                                        </td>
                                                        </tr>
                                                         <?php endforeach ?>
                                                            
                                                        </tbody>
                                                    </table>
                                                    
                                                </div>
                                                
                                                <?php }else { ?>
                                                <div class="alert alert-info flat">
                                                    <span class="glyphicon glyphicon-info-sign"></span>
                                                    No se han registrado modulos...
                                                </div>
                                                <?php } ?>
                                            </div>
                                        </div>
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
                              <button type="button" class="close" data-dismiss="modal" arial-label="Close">X</button>
                              <h4 class="modal-title"><strong> Registrar modulo </strong></h4>
                          </div>
                          <form action="modulos_control.php" method ="post" accept-charset="utf-8" class="form-horizontal">
                              <input  name="accion" value="1" type="hidden"/>
                              <input  name="mar_cod" value="0" type="hidden"/>
                              <div class="box-body">
                                  <div class="form-group">
                                      <label class="col-md-2 control-label">Descripcion</label>
                                      <div class="col-sm-9">
                                          <input type="text" class="form-control" name="vmod_nombre" required>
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
             
            <div class="modal face" id="editar" role="dialog">
                <div class="modal-dialog">
                    <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" arial-label="Close">X</button>
                        <h4 class="modal-title" ><strong> Editar Modulo </strong></h4>
                    </div>
                    <form action="modulos_control.php" method="post" accept-charset="utf-8" class="form-horizontal">
                        <input name="accion" value="2" type="hidden"/>
                        <input id="cod" type="hidden" name="vmod_cod"/>
                        <div class="box-body">
                            <div class="form-group">
                                <label class="col-sm-2 control-label"> Nombre </label>    
                            <div class="col-sm-10">
                                <input id="descri" type="text" class="form-control" name="vmod_nombre" required>
                            </div>
                        </div>
                    </div>
                <div class="box-footer">
                    <button type="reset" data-dismiss="modal" class="btn btn-default">Cerrar</button>
                    <button type="submit" class="btn btn-primary pull-right">Actualizar </button>   
                </div>
            </form>
                 </div>
            </div>
            </div>   
                  
                  
                  <div class="modal face" id="delete" role="dialog">
                <div class="modal-dialog">
                    <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">x</button>
                        <h4 class="modal-title custom_align" id="Heading">Borrar Modulo</h4>
                    </div>
                        <div class="modal-body">
                            <div class="alert alert-warning0 alert" id="confirmacion"></div>
                            </div>
                       <div class="modal-footer">
                            <a id="si" role="button" class="btn btn-danger">
                                <span class="glyphicon glyphicon-ok-sign"><snpan>Si</snpan></a>
                                <button type="button" class="btn btn-primary" data-dismiss="modal">
                                    <span class="glyphicon glyphicon-remove"></span>No </button>
                                    <div class="box-footer">
                   
                        </div>
                        </div>
                        </div>
                    </div>
                
            </form>
                 </div>
            </div>
            </div>   
                 
                  
                  
            
        <?php require 'menu/js_lte.php'; ?><!--ARCHIVOS JS-->
        <script>
            function editar(datos) { 
            var dat = datos.split("_");
            $ ('#cod').val(dat[0]);
            $('#descri').val(dat[1]);
        }
        function borrar (datos) { 
            var dat = datos.split("_");
            $('#si').attr('href', 'modulos_control.php?vmod_cod=' + dat[0] + '&mod_nombre=' + dat[1]+ '&accion=3');
            $('#confirmacion').html('<span class="glyphicon glyphicon-warning-sign">   </span>  \n\
                    Desea borrar el modulo <i><strong>' + dat[1] + '</strong></i>?');
        } 
        </script>
            <script>
            $("#mensaje").delay(2000).slideUp(200, function(){
            $(this).alert('close');   
            });
        </script>
        <script>
            $('.modal').on('shown.bs.modal', function() {
                $(this).find('input:text:visible:first').focus();
            })
    </script>
            </body>
</html>