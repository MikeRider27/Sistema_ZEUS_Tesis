<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <link rel="shortcut icon" type="image/x-icon" href="/Lp3/favicon.ico">
        <title>Timbrado</title>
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
                                    <h3 class="box-title"> Timbrado </h3>
                                    <a href="timbrado_agregar.php" class="fa fa-plus-circle pull-right"></a>
                                </div>
                                <div class="box-body no-padding">
                                    <div class="row">
                                         <div class="col-md-12 col-xs-12 col-lg-12">
                                             <form action="timbrado_index.php" method="post" accept-charset="utf-8" class="form-horizontal">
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
//                                    INSERT INTO public.timbrado(
           // id_timbrado, tim_numero, tim_fechainicio, tim_fechavecimiento, 
            //tim_inicio, tim_ultimo, tim_actual)
    //VALUES (?, ?, ?, ?, 
      //      ?, ?, ?);

                                    $pedidos = consultas::get_datos("select * from timbrado "
                                            . " where (id_timbrado||''||tim_numero) "
                                            ."ilike '%".$valor."%' order by id_timbrado");
                                    
                                    if(!empty($pedidos)) { ?>
                                    <div id="no-more-tables">
                                        <table class="col-lg-12 col-md-12 col-xs-12 table-bordered table-striped table-condensed">
                                            <thead>
                                                <tr>
                                                    <th> # </th>
                                                    <th>Numero </th>
                                                    <th>Fecha Inicio</th>
                                                    <th>Fecha Vencimiento</th>
                                                    <th>Inicio</th>
                                                    <th>Ultimo</th>
                                                    <th>Actual</th>
                                                    <th>Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($pedidos as $pedido) { ?>
                                                <tr>
                                                    <td data-title="#">
                                                        <?php echo $pedido['id_timbrado'];?>
                                                    </td>
                                                     <td data-title="Numero">
                                                        <?php echo $pedido['tim_numero'];?>
                                                    </td>
                                                     <td data-title="Fecha Inicio">
                                                        <?php echo $pedido['tim_fechainicio'];?>
                                                    </td>
                                                     <td data-title="Fecha Vencimiento" >
                                                        <?php echo $pedido['tim_fechavecimiento'];?>
                                                    </td> <td data-title="Inicio" >
                                                        <?php echo $pedido['tim_inicio'];?>
                                                    </td>
                                                     <td data-title="Ultimo">
                                                        <?php echo $pedido['tim_ultimo'];?>
                                                    </td>
                                                    <td data-title="Actual">
                                                        <?php echo $pedido['tim_actual'];?>
                                                    </td>
                                                    
                                                      
                                               <td data title="Acciones" >
                                                               <a href="timbrado_modificar.php?vprv_cod=<?php echo $pedido['id_timbrado']; ?>" class="btn btn-xs btn-primary" role="button" 
                                                                   data title="Editar" data-placement="top" rel="tooltip">
                                                                   <span class="glyphicon glyphicon-pencil"></span>
                                                               </a>
                                                   <a href="timbrado_borrar.php?vprv_cod=<?php echo $proveedor['id_timbrado']; ?>" class="btn btn-xs btn-danger " role="button" 
                                                                  data title="Borrar" data-placement="top" rel="tooltip">
                                                                   <span class="glyphicon glyphicon-trash "></span>
                                                               </a>
                                                               
                                                               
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


