<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <link rel="shortcut icon" type="image/x-icon" href="/Lp3/favicon.ico">
        <title>Pedido</title>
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
                                    <h3 class="box-title">Mantener  Timbrado</h3>
                                    <a href="timbrado_index.php" class="btn btn-primary btn-flat pull-right">
                                        <span class="fa fa-arrow-left"></span>
                                    </a>
                                </div>
                                <form action="timbrado_control.php" method="post" accept-charset="utf-8" class="form-horizontal">
                                    <div class="box-body">
                                        <div class="form-group">
                                            <input type="hidden" value="1" name="accion">
                                            <label class="col-md-2 col-lg-2 col-xs-2 control-label">Fecha Inicio:</label>
                                            <div class="col-md-4 col-lg-4 col-xs-4">
                                            <div class="input-group date datepicker">
                                                <input type="text" class="form-control" required name="vped_fecha1"/>
                                                <span class="input-group-addon btn btn-primary">
                                                    <i class="fa fa-calendar"></i>
                                                </span>
                                            </div>
                                        </div>
                                         <label class="col-md-2 col-lg-2 col-xs-2 control-label">Fecha Vencimiento:</label>
                                            <div class="col-md-4 col-lg-4 col-xs-4">
                                            <div class="input-group date datepicker">
                                                <input type="text" class="form-control" required name="vped_fecha2"/>
                                                <span class="input-group-addon btn btn-primary">
                                                    <i class="fa fa-calendar"></i>
                                                </span>
                                            </div>
                                        </div>   
                                        </div>
                                            
                                        
                                         <div class="form-group">
                                           
                                            <label class="col-md-2 col-lg-2 col-xs-2 control-label">Numero:</label>
                                            <div class="col-md-4 col-lg-4 col-xs-4">
                                           
                                               <input type="text" class="form-control" name="vnum" 
                                                      onkeypress='return event.charCode >= 48 && event.charCode <= 57'  
                                                      onchange="return ValidarTimbrado(this)" required>                                   </div>
                                               <label class="col-md-2 col-lg-2 col-xs-2 control-label">Inicio:</label>
                                            <div class="col-md-4 col-lg-4 col-xs-4">
                                           
                                               <input type="text" class="form-control" name="vobs" required>                                   </div>
                                               <label class="col-md-2 col-lg-2 col-xs-2 control-label">Fin:</label>
                                            <div class="col-md-4 col-lg-4 col-xs-4">
                                           
                                               <input type="text" class="form-control" name="vobs2" required>                                   </div>
                                           
                                            </div>
                                        </div>
                                         
                                        
                                    
                                  
                                        
                                   
                                    <div class="box-footer">
                                        <button type="submit" class="btn btn-primary pull-right">
                                            <i class="fa fa-floppy-o"> Registrar</i>
                                        </button>
                                    </div>
                                </form>
                            </div> </div>
                        </div> </div>
                    </div>
                </div>
             
            </div>
                  <?php require 'menu/footer_lte.php'; ?><!--ARCHIVOS JS-->  
            </div>                  
        <?php require 'menu/js_lte.php'; ?><!--ARCHIVOS JS-->
      <script>
function ValidarTimbrado(fono) {
  //if (fono.value.lenght < 8) {
  if (fono.value.length < 13) {
    alert("Debe ingresar 13 digitos");
    fono.focus();
    fono.select();
  }
}
</script>
    </body>
</html>


