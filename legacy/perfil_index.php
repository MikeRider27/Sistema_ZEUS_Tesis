<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <link rel="shortcut icon" type="image/x-icon" href="/Lp3/favicon.ico">
        <title>Perfil</title>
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
               <div id=" no-more-tables">
                   <div class="box-primary"> 
                       <input type="hidden" name="vusu_cod" value="" />
                       <div class="box-header"><h1 style="text-align: center;"><strong>Perfil</strong></h1> </div>
                                               <table class="col-md-12 table-bordered table-striped table-condensed cf">
                                                   <thead class="cf">
                                                       <tr>
                                                           <th> <h3>Nombres</h3></th>
                                                            <th> <h3>Apellido</h3></th>
                                                           <th>
                                                               <h3>C.I. Nº</h3> 
                                                           </th>
                                                           <th><h3> Telefono</h3>  </th>
                                                           <th>
                                                           <h3>Direccion</h3>
                                                           </th>
                                                           <th> <h3>Cargo</h3></th>
                                                           <th> <h3>Sucursal</h3></th>
                                                           
                                                       </tr>
                                                   </thead>
                                                   <tbody>
                                                       
                                                      <?php $usuarios=consultas::get_datos("select * from v_usuarios where id_usu=".$_SESSION['id_usu']); ?>
                                                       
                                                       <?php foreach ($usuarios as $usuario): ?>
                                                       <tr>
                                                           <td data title="usuarios"><?php echo $usuario['fun_nombre'];?> </td>
                                                           <td data title="usuarios"><?php echo $usuario['fun_apellido'];?> </td>
                                                           <td data title="usuarios"><?php echo $usuario['fun_ci'] ;?> </td>
                                                            <td data title="usuarios"><?php echo $usuario['fun_telefono'] ;?> </td>
                                                             <td data title="usuarios"><?php echo $usuario['fun_direccion'] ;?> </td>
                                                             <td data title="usuarios"><?php echo $usuario['car_des'];?> </td>
                                                              <td data title="usuarios"><?php echo $usuario['suc_des'];?> </td>
                                                           <td data title="Acciones" >
                                                            
                                                            
                                                           </td>
                                                       </tr>
                                                       <?php endforeach ?>
                                                   </tbody>
                                                     
                                               </table>
            </div>
               </div>
            </div>
            </div>   
                  <?php require 'menu/footer_lte.php'; ?><!--ARCHIVOS JS-->  
                           
        <?php require 'menu/js_lte.php'; ?><!--ARCHIVOS JS-->
    </body>
</html>