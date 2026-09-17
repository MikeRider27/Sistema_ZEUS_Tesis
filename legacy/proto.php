

	<!DOCTYPE html>
<html>
  <head>
  
	    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Agregar orden de compra | Sistema de Pedidos</title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <!-- Bootstrap 3.3.5 -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="assets/font-awesome-4.4.0/css/font-awesome.min.css">
    <!-- Select2 -->
    <link rel="stylesheet" href="assets/plugins/select2/select2.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="assets/css/AdminLTE.min.css">
	<!-- AdminLTE Skins. Choose a skin from the css/skins
     folder instead of downloading all of them to reduce the load. -->
        <link rel="stylesheet" href="assets/css/skins/_all-skins.min.css">
        <link rel="stylesheet" href="assets/css/dropdown-menu-custom.css">
  	<link rel="icon" href="img/icon.png">
	  </head>
  <body class="hold-transition skin-blue sidebar-mini">
  				<!-- Modal -->
			<div class="modal fade bs-example-modal-lg" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
			  <div class="modal-dialog modal-lg" role="document">
				<div class="modal-content">
				  <div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
					<h4 class="modal-title" id="myModalLabel">Buscar productos</h4>
				  </div>
				  <div class="modal-body">
					<form class="form-horizontal">
					  <div class="form-group">
						<div class="col-sm-6">
						  <input type="text" class="form-control" id="q" placeholder="Buscar productos" onkeyup="load(1)">
						</div>
						<button type="button" class="btn btn-default" onclick="load(1)">
                                                    <span class='glyphicon glyphicon-search'></span> Buscar</button>
					  </div>
					</form>
					<div id="loader" style="position: absolute;	text-align: center;	top: 55px;	width: 100%;display:none;"></div><!-- Carga gif animado -->
					<div class="outer_div" ></div><!-- Datos ajax Final -->
				  </div>
				  <div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
					
				  </div>
				</div>
			  </div>
			</div>    <div class="wrapper">
      <header class="main-header">
		        <!-- Logo -->
        <a href="index.php" class="logo">
          <!-- mini logo for sidebar mini 50x50 pixels -->
          <span class="logo-mini"><b>P</b>O</span>
          <!-- logo for regular state and mobile devices -->
          <span class="logo-lg"><b>Sistema </b>Pedidos</span>
        </a>
        <!-- Header Navbar: style can be found in header.less -->
        <nav class="navbar navbar-static-top" role="navigation">
          <!-- Sidebar toggle button-->
          <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
            <span class="sr-only">Toggle navigation</span>
          </a>
          <div class="navbar-custom-menu">
            <ul class="nav navbar-nav">
             
              
              <!-- User Account: style can be found in dropdown.less -->
              <li class="dropdown user user-menu">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                  <img src="dist/img/admin.png" class="user-image" alt="User Image">
                  <span class="hidden-xs">Admin</span>
                </a>
                <ul class="dropdown-menu">
				
                  <!-- User image -->
                  <li class="user-header">
                    <img src="dist/img/admin.png" class="img-circle" alt="User Image">
                    <p>
						Admin		
                      <small>Usuario</small>
                    </p>
                  </li>
                 
                  <!-- Menu Footer-->
                  <li class="user-footer">
                    <div class="pull-left">
                      
                    </div>
                    <div class="pull-right">
                      <a href="login.php?logout" class="btn btn-danger btn-flat"><i class='fa fa-power-off'></i> Salir</a>
                    </div>
                  </li>
                </ul>
              </li>
              
            </ul>
          </div>
        </nav>      </header>
      <!-- Left side column. contains the logo and sidebar -->
      <aside class="main-sidebar">
		        <!-- sidebar: style can be found in sidebar.less -->
        <section class="sidebar">
          <!-- Sidebar user panel -->
          <div class="user-panel">
            <div class="pull-left image">
              <img src="dist/img/admin.png" class="img-circle" alt="User Image">
            </div>
            <div class="pull-left info">
              <p>Admin</p>
              <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
            </div>
          </div>
          <!-- sidebar menu: : style can be found in sidebar.less -->
          <ul class="sidebar-menu">
            <li class="header">MENÃš</li>
            <li class="">
              <a href="index.php">
                <i class="fa fa-home"></i> <span>Inicio</span> 
              </a>
              
            </li>
			
						<li class="active">
              <a href="purchase_order.php">
                <i class="fa fa-shopping-cart"></i> <span>Pedidos</span>
              </a>
            </li>
						
			            <li class=" treeview">
              <a href="#">
                <i class="fa fa-th-large"></i>
                <span>CatÃ¡logo</span>
                <i class="fa fa-angle-left pull-right"></i>
              </a>
              <ul class="treeview-menu">
				
               	<li class=""><a href="products.php"><i class="glyphicon glyphicon-barcode"></i> Productos</a></li>
							
							 <li class=""><a href="manufacturers.php"><i class="fa fa-tag"></i> Fabricantes</a></li>
            			
							 <li class=""><a href="categories.php"><i class="fa fa-tags"></i> CategorÃ­as</a></li>
              
			  </ul>
            </li>
						
			
			
						
			<li class="">
              <a href="supplier.php">
                <i class="fa fa-users"></i> <span>Proveedores</span>
              </a>
            </li>
			
          
						
			
			
			
			
			
			
			
			            <li class=" treeview">
              <a href="#">
                <i class="glyphicon glyphicon-signal"></i> <span>Reportes</span>
                <i class="fa fa-angle-left pull-right"></i>
              </a>
              <ul class="treeview-menu">
				<li class=""><a href="purchases_order_report.php"><i class="fa fa-pie-chart "></i> Pedidos</a></li>
              	
			 </ul>
            </li>
									
			<li class=" treeview">
              <a href="#">
                <i class="fa fa-cog"></i> <span>ConfiguraciÃ³n</span>
                <i class="fa fa-angle-left pull-right"></i>
              </a>
              <ul class="treeview-menu">
			                  <li class=""><a href="business_profile.php"><i class="glyphicon glyphicon-briefcase"></i> Perfil de la empresa</a></li>
			  					   
				<li class=""><a href="branch_offices.php"><i class="fa fa-shopping-bag "></i> Sucursales</a></li>
								
              </ul>
            </li>
			
									<li class=" treeview">
              <a href="#">
                <i class="fa fa-lock"></i> <span>Administrar accesos</span>
                <i class="fa fa-angle-left pull-right"></i>
              </a>
              <ul class="treeview-menu">
			  
                <li class=""><a href="group_list.php"><i class="glyphicon glyphicon-briefcase"></i> Grupos de usuarios</a></li>
				
							<li class=""><a href="user_list.php"><i class="fa fa-users"></i> Usuarios</a></li>
				
              </ul>
            </li>
                        
           
          </ul>
        </section>
        <!-- /.sidebar -->      </aside>
      <!-- Content Wrapper. Contains page content -->
      <div class="content-wrapper">
        <!-- Content Header (Page header) -->
		        <section class="content-header">
		  <h1><i class='fa fa-edit'></i> Agregar nueva orden de compra</h1>
		
		</section>
		<!-- Main content -->
        <section class="content">
          <!-- Default box -->
          <div class="box">
            <div class="box-header with-border">
              <h3 class="box-title">Nueva Orden de Compra</h3>
              <div class='pull-right col-md-2'>
				 <div class = "input-group">
					 <span class = "input-group-addon"><i class='fa fa-dollar'></i></span>
					 <select class='form-control' onchange="actualizar_campos(this.value,7)" name="currency_id" id="currency_id">
												<option value='1' >US Dollar</option>				
														<option value='2' >Libra Esterlina</option>				
														<option value='3' >Euro</option>				
														<option value='4' >South African Rand</option>				
														<option value='5' >Danish Krone</option>				
														<option value='6' >Israeli Shekel</option>				
														<option value='7' >Swedish Krona</option>				
														<option value='8' >Kenyan Shilling</option>				
														<option value='9' >Canadian Dollar</option>				
														<option value='10' >Philippine Peso</option>				
														<option value='11' >Indian Rupee</option>				
														<option value='12' >Australian Dollar</option>				
														<option value='13' >C&oacute;rdoba</option>				
														<option value='14' >Boliviano</option>				
														<option value='15' >Peso dominicano</option>				
														<option value='16' >Guaran&iacute; </option>				
														<option value='17' >Balboa</option>				
														<option value='18' >Quetzal Guatemalteco</option>				
														<option value='19' >Lempira</option>				
														<option value='20' >Real Brasile&ntilde;o</option>				
														<option value='21' >Col&oacute;n costarricense</option>				
														<option value='22' >Nuevo sol</option>				
														<option value='23' >Peso Argentino</option>				
														<option value='24' >Peso uruguayo</option>				
														<option value='25' selected>Peso chileno</option>				
														<option value='26' >Hong Kong Dollar</option>				
														<option value='27' >Indonesian Rupiah</option>				
														<option value='28' >Peso Mexicano</option>				
														<option value='29' >Egyptian Pound</option>				
														<option value='30' >Peso Colombiano</option>				
														<option value='31' >West African Franc</option>				
														<option value='32' >Chinese Renminbi</option>				
													 </select>	
				  </div>
			  </div>
            </div>
            <div class="box-body">
              <div class="row">
                        

                        <!-- *********************** Purchase ************************** -->
                        <div class="col-md-12 col-sm-12">
                            <form method="post">
                            <div class="box box-info">
                                <div class="box-header box-header-background-light with-border">
                                    <h3 class="box-title  ">Detalles de la orden de compra</h3>
                                </div>

                                <div class="box-background">
                                <div class="box-body">
                                    <div class="row">

                                    <div class="col-md-4">

                                        <label>Proveedor</label>
                                        <select class="form-control select2" name="supplier_id" >
											<option value="">Selecciona Proveedor</option>
											
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label>Fecha</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control datepicker" name="purchase_date"  value="13/11/2019" disabled="">

                                            <div class="input-group-addon">
                                                <a href="#"><i class="fa fa-calendar"></i></a>
                                            </div>
                                        </div>
                                    </div>
									<div class="col-md-2">

                                        <label>Orden de Compra NÂº</label>
                                       <input type="text" class="form-control datepicker" name="purchase_date"  value="6347" disabled="">
                                    </div>
									
									<div class="col-md-2">
										<label>Estado</label>
										<select class="form-control" disabled onchange="actualizar_campos(this.value,2)">
											<option value="0" selected="">Pendiente</option>
											<option value="1">Aceptada</option>
											<option value="2">Rechazada</option>
										</select>

                                        
                                    </div>
									
									<div class="col-md-2">
										<label>Incuye IVA</label>
										<select name="is_taxeable" id="is_taxeable" class='form-control' onchange="actualizar_campos(this.value,6);">
											<option value="1" >Si </option>
											<option value="0" selected>No</option>
										</select>
									</div>
									
                                    </div>
									
									
									<div class="row">

                                    <div class="col-md-4">
										<label>Condiciones de pago</label>
										<input type="text" class="form-control" name="condiciones" onblur="actualizar_campos(this.value,3)">
                                    </div>
                                    <div class="col-md-3">
                                       <label>Enviar por</label>
										<input type="text" class="form-control" name="envio" onblur="actualizar_campos(this.value,4)" >
                                    </div>
									<div class="col-md-5">
										<label>Comentarios o intrucciones especiales</label>
										<input type="text" class="form-control" name="comentarios" onblur="actualizar_campos(this.value,5)" >
                                    </div>
									
									
                                    </div>
									

                                </div><!-- /.box-body -->
                                    </div>


                                <div class="box-footer pull-right">
									<button type="button" class="btn btn-info" data-toggle="modal" data-target="#myModal"><i class='fa fa-plus'></i> Agregar productos</button>
									<button type="button" onclick="imprimir('6347')" class="btn btn-default" style="margin-right: 5px;"><i class="fa fa-print"></i> Imprimir</button>
                                </div>

                                


                            </div>
                            <!-- /.box -->
                            </form>
                        </div>
                        <!--/.col end -->
						


                    </div>
					<div id="resultados" class='col-md-12' style="margin-top:4px"></div><!-- Carga los datos ajax -->
            </div><!-- /.box-body -->
            
          </div><!-- /.box -->	
     
        </section><!-- /.content -->
		      </div><!-- /.content-wrapper -->
      <footer class="main-footer">
	<div class="pull-right hidden-xs">
		<b>VersiÃ³n</b> 1.0
	</div>
	<strong>Copyright &copy; 2016-2019 <a href="http://obedalvarado.pw" target="_blank"> Sistemas Web</a></strong> All rights reserved.
</footer>    </div><!-- ./wrapper -->
	    <!-- jQuery 2.1.4 -->
            <script src="assets/plugins/jQuery/jQuery-2.1.4.min.js"></script>
    <!-- jQuery UI 1.11.4 -->
    <script src="https://code.jquery.com/ui/1.11.4/jquery-ui.min.js"></script>
    <!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
    <script>
      $.widget.bridge('uibutton', $.ui.button);
    </script>
    <!-- Bootstrap 3.3.5 -->
    <script src="assets/js/bootstrap.min.js"></script>
    <!-- Morris.js charts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/raphael/2.1.0/raphael-min.js"></script>
    <script src="assets/plugins/morris/morris.min.js"></script>
    <!-- Sparkline -->
    <script src="assets/plugins/sparkline/jquery.sparkline.min.js"></script>
    <!-- jvectormap -->
    <script src="assets/plugins/jvectormap/jquery-jvectormap-1.2.2.min.js"></script>
    <script src="assets/plugins/jvectormap/jquery-jvectormap-world-mill-en.js"></script>
    <!-- jQuery Knob Chart -->
    <script src="assets/plugins/knob/jquery.knob.js"></script>
    <!-- daterangepicker -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.10.2/moment.min.js"></script>
    <script src="assets/plugins/daterangepicker/daterangepicker.js"></script>
    <!-- datepicker -->
    <script src="assets/plugins/datepicker/bootstrap-datepicker.js"></script>
    <!-- Bootstrap WYSIHTML5 -->
    <script src="assets/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.min.js"></script>
    <!-- Slimscroll -->
    <script src="assets/plugins/slimScroll/jquery.slimscroll.min.js"></script>
    <!-- FastClick -->
    <script src="assets/plugins/fastclick/fastclick.min.js"></script>
    <!-- AdminLTE App -->
    <script src="assets/js/adminlte/js/app.min.js"></script>
   
    <!-- AdminLTE for demo purposes -->
    <script src="assets/js/adminlte/js/demo.js"></script>
	<!-- Select2 -->
	
    <script src="plugins/select2/select2.full.min.js"></script>
    <script src="assets/js/VentanaCentrada.js"></script>
	<script>
	$(function () {
        //Initialize Select2 Elements
		$(".select2").select2();
	});
	
		$(document).ready(function(){
			load(1);
			
		});

		function load(page){
			var q= $("#q").val();
			$("#loader").fadeIn('slow');
			$.ajax({
				url:'./ajax/productos_compras.php?action=ajax&page='+page+'&q='+q,
				 beforeSend: function(objeto){
				 $('#loader').html('<img src="./img/ajax-loader.gif"> Cargando...');
			  },
				success:function(data){
					$(".outer_div").html(data).fadeIn('slow');
					$('#loader').html('');
					
				}
			})
		}

	function agregar (id)
		{
			var precio_venta=document.getElementById('precio_venta_'+id).value;
			var cantidad=document.getElementById('cantidad_'+id).value;
			var id_sucursal=document.getElementById('id_sucursal_'+id).value;
			//Inicia validacion
			if (isNaN(cantidad))
			{
			alert('Esto no es un numero');
			document.getElementById('cantidad_'+id).focus();
			return false;
			}
			if (isNaN(precio_venta))
			{
			alert('Esto no es un numero');
			document.getElementById('precio_venta_'+id).focus();
			return false;
			}
			if (id_sucursal==""){
				alert('Selecciona una sucursal');
				return false;
			}
			//Fin validacion
			
			$.ajax({
        type: "POST",
        url: "./ajax/agregar_orden_compra.php",
        data: "id="+id+"&precio_venta="+precio_venta+"&cantidad="+cantidad+"&id_sucursal="+id_sucursal,
		 beforeSend: function(objeto){
			$("#resultados").html("Mensaje: Cargando...");
		  },
        success: function(datos){
		$("#resultados").html(datos);
		}
			});
		}
		
		
		function actualizar_campos(valor, campo){
		parametros={"valor":valor,"campo":campo};
		$.ajax({
        url: "./ajax/agregar_orden_compra.php",
        data: parametros,
			 success: function(data){
			$("#resultados").html(data);
			}
		});
		}
		function actualizar_item(valor, item, product_item){
		parametros={"valor":valor,"item":item,"product_item":product_item};
		$.ajax({
        url: "./ajax/agregar_orden_compra.php",
        data: parametros,
			 success: function(data){
			$("#resultados").html(data);
			}
		});
		}
		
		
		function eliminar(id){
			parametros={"id":id};
			$.ajax({
			url: "./ajax/agregar_orden_compra.php",
			data: parametros,
				 success: function(data){
				$("#resultados").html(data);
				}
			});
			
		}
		
					
				

	</script>
	
	<script type="text/javascript">
	$(document).ready(function() {
		$( ".select2" ).select2({        
		ajax: {
			url: "ajax/supplier_select2.php",
			dataType: 'json',
			delay: 250,
			data: function (params) {
				return {
					q: params.term // search term
				};
			},
			processResults: function (data) {
				// parse the results into the format expected by Select2.
				// since we are using custom formatting functions we do not need to
				// alter the remote JSON data
				return {
					results: data
				};
			},
			cache: true
			
			
			
		},
		minimumInputLength: 2
		
		}).on('change', function (e) {
			var value=this.value;
			actualizar_campos(value,1);
			
		});
		});
</script>
	<script>
		function imprimir(purchase_order_id){
			VentanaCentrada('purchase-order-print-pdf.php?purchase_order_id='+purchase_order_id,'Orden de Compra','','1024','768','true');
		}
	</script>

	
  </body>
</html>
