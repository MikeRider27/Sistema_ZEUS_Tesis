<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <link rel="shortcut icon" type="image/x-icon" href="/siecorp/favicon.ico">
        <title>Paginas</title>
        <!-- Tell the browser to be responsive to screen width -->
        <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

        <?php
        session_start(); /* Reanudar sesion */
        require 'menu/css_lte.php';
        ?><!--ARCHIVOS CSS-->

    </head>
    <body class="hold-transition skin-blue sidebar-mini">
        <div class="wrapper">
            <?php require 'menu/header_lte.php'; ?><!--CABECERA PRINCIPAL-->
            <?php require 'menu/toolbar_lte.php'; ?><!--MENU PRINCIPAL-->
            <div class="content-wrapper">

                <div class="content">
                    <!FILA-!>
                    <div class="row">

                        <div class="col-lg-12 col-md-12 col-xs-12">
                            <?php if (!empty($_SESSION['mensaje'])) { ?>
                                <div class="alert alert-info" role="alert" id="mensaje">
                                    <span class="glyphicon glyphicon-exclamation-sign"></span>
                                    <?php
                                    echo $_SESSION['mensaje'];
                                    $_SESSION['mensaje'] = '';
                                    ?>
                                </div>
                            <?php } ?>
                            <div class=" box box-primary">
                                <div class="box-header">
                                    <i class="ion ion-clipboard"></i>
                                    <h3 class="box-title">Permisos:</h3>
                                    <div class="box-tools">
                                        <a href="permisos_agregar.php" class="btn btn-primary pull-right btn-sm">
                                            <i class="fa fa-plus"></i></a>
                                        <a href="permisos_imprimir.php" target="_blank" class="btn btn-primary pull-right btn-sm">
                                            <i class="fa fa-print"></i></a>
                                    </div>
                                </div>
                                <div class="box-body no-padding">
                                    <div class="row">
                                        <div class="col-md-12 col-xs-12 col-lg-12">
                                            <form action="permisos_index.php" method="post" accept-charset="utf-8" class="form-horizontal">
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
                                            <?php
                                            $valor = '';
                                            if (isset($_REQUEST['buscar'])) {
                                                $valor = $_REQUEST['buscar'];
                                            }
                                            $paginas = consultas::get_datos("select * from v_paginas where (id_pag||trim(upper(pag_nombre))) "
                                                            . "like trim(upper ('%" . $valor . "%')) order by id_pag");



                                            if (!empty($paginas)) {
                                                ?>
                                                <div id="page-wrapper" style="min-height: 524px;">

                                                    <!-- alertas -->
                                                    <div class="row">
                                                        <!-- Carga botonera -->

                                                       




                                                        <!-- Inicio de la tabla -->    

                                                        <div class="col-lg-8">
                                                            <div class="panel panel-primary">
                                                                <div class="panel-heading">
                                                                    Resultados
                                                                </div>
                                                                <div class="panel-body">
                                                                    <div class="table-responsive">
                                                                        <table class="table table-striped table-hover" id="tblpermisos" cellspacing="0" width="100%">
                                                                            <thead class="thead-dark">
                                                                                <tr>
                                                                                    <th><i class="fa fa-bookmark fa-fw"></i> Grupo</th>
                                                                                    <th><i class="fa fa-bookmark fa-fw"></i> Página</th>
                                                                                    <th><i class="fa fa-bookmark fa-fw"></i> L</th>
                                                                                    <th><i class="fa fa-check fa-fw"></i> I</th>
                                                                                    <th><i class="fa  fa-edit fa-fw"></i> E</th>
                                                                                    <th><i class="fa fa-times fa-fw"></i> B</th>
                                                                                    <th><i class="fa  fa-cogs fa-fw"></i> Acciones</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>

                                                                                <?php $usuarios = consultas::get_datos("select * from v_permisos order by id_pag"); ?>

                                                                                <?php foreach ($usuarios as $usuario): ?>
                                                                                    <tr>
                                                                                        <td data title="usuarios"><?php echo $usuario['gru_nombre']; ?> </td>
                                                                                        <td data title="usuarios"><?php echo $usuario['pag_nombre']; ?> </td>
                                                                                        <td data title="usuarios"><?php echo $usuario['leer']; ?> </td>
                                                                                        <td data title="usuarios"><?php echo $usuario['insertar']; ?> </td>
                                                                                        <td data title="usuarios"><?php echo $usuario['editar']; ?> </td>
                                                                                        <td data title="usuarios"><?php echo $usuario['borrar']; ?> </td>
                                                                                      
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

                                                        <!-- Fin de la tabla  -->
                                                    </div>
                                                    <div class="row">
                                                        <!-- Modal -->
                                                        <div id="modal_formulario" class="modal fade" role="dialog">
                                                            <div class="modal-dialog modal-sm">

                                                                <!-- Modal content-->
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <button type="button" class="close" data-dismiss="modal">×</button>
                                                                        <h4 class="modal-title">Formulario</h4>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <div class="row">
                                                                            <div class="col-lg-12"> 
                                                                                <form action="" role="form">
                                                                                    <div class="form-group">
                                                                                        <label><i class="fa fa-bookmark fa-fw"></i> Página</label>
                                                                                        <input class="form-control" disabled="" id="txtIdPagina" style="display:none">
                                                                                        <input class="form-control" disabled="" id="txtPagina">
                                                                                        <p class="help-block">Grupo y permisos</p>
                                                                                    </div>
                                                                                    <div class="form-group">
                                                                                        <label><i class="fa fa-bookmark fa-fw"></i> Leer</label>
                                                                                        <select class="form-control" id="optLeer">
                                                                                            <option value="true">TRUE</option>
                                                                                            <option value="false">FALSE</option>                                    
                                                                                        </select>
                                                                                    </div>
                                                                                    <div class="form-group">
                                                                                        <label><i class="fa fa-check fa-fw"></i> Insertar</label>
                                                                                        <select class="form-control" id="optInsertar">
                                                                                            <option value="true">TRUE</option>
                                                                                            <option value="false">FALSE</option>                                    
                                                                                        </select>
                                                                                    </div>
                                                                                    <div class="form-group">
                                                                                        <label><i class="fa  fa-edit fa-fw"></i> Editar</label>
                                                                                        <select class="form-control" id="optEditar">
                                                                                            <option value="true">TRUE</option>
                                                                                            <option value="false">FALSE</option>                                    
                                                                                        </select>
                                                                                    </div>
                                                                                    <div class="form-group">
                                                                                        <label><i class="fa fa-times fa-fw"></i> Borrar</label>
                                                                                        <select class="form-control" id="optBorrar">
                                                                                            <option value="true">TRUE</option>
                                                                                            <option value="false">FALSE</option>                                    
                                                                                        </select>
                                                                                    </div>

                                                                                </form>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <div class="row">
                                                                            <div class="col-lg-6"> 
                                                                                <button type="button" class="btn btn-outline btn-success" data-dismiss="modal" onclick="persistir()"><i class="fa  fa-save fa-fw"></i> Guardar Cambios</button>
                                                                            </div>
                                                                            <div class="col-lg-6"> 
                                                                                <button type="button" class="btn btn-outline btn-default" data-dismiss="modal"><i class="fa  fa-reply fa-fw"></i> Cerrar</button>
                                                                            </div>                    
                                                                        </div>                
                                                                    </div>

                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>
                                                    <!-- /#page-wrapper -->

                                                </div>
                                            <?php }else { ?>
                                                <div class="alert alert-info flat">
                                                    <span class="glyphicon glyphicon-info-sign"></span>
                                                    No se ha registrado articulos...

                                                <?php } ?>
                                            </div>
                                        </div>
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
                $("#mensaje").delay(4000).slideUp(200, function () {
                    $(this).alert('close');
                });
            </script>
    </body>
</html>