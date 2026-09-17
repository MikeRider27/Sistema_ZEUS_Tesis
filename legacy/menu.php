<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <link rel="shortcut icon" type="image/x-icon" href="/siecorp/favicon.ico">
        <title>Sistema Zeus</title>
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
                
                
                             
                     <div class="row">   
            <div class="col-md-20">                      
                    <div class="col-md-5"><span class="text"></span></div>
                    <div class="col-md-2"><span class="text"></span></div>
                    
            </div>
        </div>
               
                  <div class="row">   
            <div class="col-md-20">                      
                    <div class="col-md-5"><span class="text"></span></div>
                    <div class="col-md-2"><span class="text"></span></div>
                   
            </div>
        </div>
                
             </div>   
                
                
            </div>
                  <?php require 'menu/footer_lte.php'; ?><!--ARCHIVOS JS-->  
            </div>                  
        <?php require 'menu/js_lte.php'; ?><!--ARCHIVOS JS-->
    </body>
</html>


