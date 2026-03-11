<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>.:CANAZATEL:.</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.7 -->
  {!! Html::style('template/bower_components/bootstrap/dist/css/bootstrap.min.css') !!}
  <!-- Font Awesome -->
  {!! Html::style('template/bower_components/font-awesome/css/font-awesome.min.css') !!}
  <!-- Ionicons -->
  <!-- Theme style -->
  {!! Html::style('template/dist/css/AdminLTE.min.css') !!}
  <!-- AdminLTE Skins. Choose a skin from the css/skins
  folder instead of downloading all of them to reduce the load. -->
  {!! Html::style('template/dist/css/skins/_all-skins.min.css') !!}
  <!-- DataTables -->
  {!! Html::style('template/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css') !!}
  {!! Html::style('template/bower_components/animate-css/animate.css') !!}
  {!! Html::style('template/bower_components/select2/dist/css/select2.min.css') !!}


  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->

  <!-- Google Font -->
  <!-- jQuery 3 -->
  {!! Html::script('template/bower_components/jquery/dist/jquery.min.js') !!}
  
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
  <style type="text/css">
    /*Para el body del modal*/
    .modal-body{
      margin-right: 20px;
      margin-left: 20px;
    }
    /*Para las options de select2*/
    .select2-selection__choice{
      background-color: #222222 !important;
    }
    /* Menu de Sidebar */
    .a-li{
      padding-top: 6px !important;
      padding-bottom: 6px !important;
    }
    .alert{
      z-index: 9999 !important;
    }
  </style>
  @yield('css')
</head>
<body class="hold-transition skin-blue sidebar-mini ">
  <!-- Site wrapper -->
  <div class="wrapper">

    <header class="main-header">
      <!-- Logo -->
      <a href="#" class="logo">
        <!-- mini logo for sidebar mini 50x50 pixels -->
        <span class="logo-mini"><b>CZT</b></span>
        <!-- logo for regular state and mobile devices -->
        <span class="logo-lg"><b>Canazatel</b></span>
      </a>
      <!-- Header Navbar: style can be found in header.less -->
      <nav class="navbar navbar-static-top">
        <!-- Sidebar toggle button-->
        <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
          <span class="sr-only">Toggle navigation</span>
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
        </a>

        <div class="navbar-custom-menu">
          <ul class="nav navbar-nav">
            <!-- Messages: style can be found in dropdown.less-->

            <!-- Notifications: style can be found in dropdown.less -->
            @hasanyrole('ADMINISTRADOR|SUPER_ADMIN|GERENCIA GENERAL')
            @php
              $solicitudes_m=\App\Solicitud::join('sucursal','sucursal.ID_SUC','=','solicitud.ID_SUC')->where('EST_SOL','PENDIENTE')->get();
              $numero_s=count($solicitudes_m);
            @endphp
            <li class="dropdown notifications-menu">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
              <i class="fa fa-bell-o"></i>
              <span class="label label-danger">{{$numero_s!=0?$numero_s:''}}</span>
            </a>
            <ul class="dropdown-menu">
              <li class="header">Hay {{$numero_s}} solicitudes</li>
              <li>
                <ul class="menu">
                @foreach ($solicitudes_m as $sol)
                  <li>
                    <a href="#">
                       {{$sol->NOM_SUC}} | {{$sol->FEC_SOL.' '.$sol->HOR_SOL}}
                    </a>
                  </li>
                @endforeach
                </ul>
              </li>
             {{--  <li class="footer"><a href="#">View all</a></li> --}}
            </ul>
          </li>
          @endhasanyrole
            <!-- Tasks: style can be found in dropdown.less -->

            <!-- User Account: style can be found in dropdown.less -->
            <li class="dropdown user user-menu">
              <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                <img src="{{url('img/user.jpg')}}" class="user-image" alt="User Image">
                <span class="hidden-xs">{{Auth::user()->NOM_USU.' '.Auth::user()->PAT_USU}}</span>
              </a>
              <ul class="dropdown-menu">
                <!-- User image -->
                <li class="user-header">
                  <img src="{{url('img/user.jpg')}}" class="img-circle" alt="User Image">

                  <p>
                    {{Auth::user()->NOM_USU.' '.Auth::user()->PAT_USU}}
                    <small>{{Auth::user()->created_at}}</small>
                  </p>
                </li>
                <!-- Menu Body -->

                <!-- Menu Footer-->
                <li class="user-footer" style="background-color: #6F6F6F;">
                  <div class="pull-left">
                  <button type="button" class="btn btn-default btn-flat" data-toggle="modal" data-target="#modalPass">Cambiar Contraseña</button>
                  </div>
                  <div class="pull-right">
                    <a href="{{ route('logout') }}"onclick="event.preventDefault();document.getElementById('logout-form').submit();" class="btn btn-default btn-flat">Salir</a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                      {{ csrf_field() }}
                    </form>
                  </div>
                </li>
              </ul>
            </li>
            <!-- Control Sidebar Toggle Button -->
            
          </ul>
        </div>
      </nav>
    </header>

    <!-- =============================================== -->

    <!-- Left side column. contains the sidebar -->
    <aside class="main-sidebar">
      <!-- sidebar: style can be found in sidebar.less -->
      <section class="sidebar">
        <!-- Sidebar user panel -->
        <div class="user-panel">
          <div class="pull-left image">
            <img src="{{url('img/user.jpg')}}" class="img-circle" alt="User Image">
          </div>
          <div class="pull-left info">
            <p>{{Auth::user()->NOM_USU.' '.Auth::user()->PAT_USU}}</p>
            @php $rolAuth=Auth::user()->roles;@endphp
            <a href="#"><i class="fa fa-circle text-success"></i> 
               @foreach ($rolAuth as $role_auth)
               {{$role_auth->name}}
              @endforeach
            </a>
          </div>
        </div>
        <!-- search form -->

        <!-- /.search form -->
        <!-- sidebar menu: : style can be found in sidebar.less -->
        <ul class="sidebar-menu" data-widget="tree">
          <li class="@yield('inicio')"><a class="a-li" href="{{url('/inicio')}}"><i class="fa fa-home"></i> <span>INICIO</span></a></li>
          @can('CONFIGURACION')
          <li class="@yield('configuracion')"><a class="a-li" href="{{url('/configuracion')}}"><i class="fa fa-cog"></i> <span>CONFIGURACION</span></a></li>
          @endcan
          @can('USUARIOS')
          <li class="@yield('usuario')"><a class="a-li" href="{{url('/usuario')}}"><i class="fa fa-user"></i> <span>USUARIOS</span></a></li>
          @endcan
          @can('ROLES_PERMISOS')
          <li class="@yield('rol')"><a class="a-li" href="{{url('/rol')}}"><i class="fa fa-random"></i> <span>ROLES Y PERMISOS</span></a></li>
          @endcan
          @can('LOCALIDADES')
          <li class="@yield('localidad')"><a class="a-li" href="{{url('/localidad')}}"><i class="fa fa-map-o"></i> <span>LOCALIDADES</span></a></li>
          @endcan
          @can('SUCURSALES')
          <li class="@yield('sucursal')"><a class="a-li" href="{{url('/sucursal')}}"><i class="fa fa-university"></i> <span>SUCURSALES</span></a></li>
          @endcan
          @can('PLANES')
          <li class="@yield('plan')"><a class="a-li" href="{{url('/plan')}}"><i class="fa fa-cubes"></i> <span>PLANES</span></a></li>
          @endcan
          @can('CANALES')
          <li class="@yield('canal')"><a class="a-li" href="{{url('/canal')}}"><i class="fa fa-cube"></i> <span>CANALES</span></a></li>
          @endcan
          @can('CLIENTES')
          <li class="@yield('cliente')"><a class="a-li" href="{{url('/cliente')}}"><i class="fa fa-users"></i> <span>CLIENTES</span></a></li>
          @endcan
          @can('MATERIALES')
          <li class="@yield('material')"><a class="a-li" href="{{url('/material')}}"><i class="fa fa-tags"></i> <span>MATERIALES</span></a></li>
          @endcan
          @can('SOLICITUDES')
          <li class="@yield('solicitud')"><a class="a-li" href="{{url('/solicitud')}}"><i class="fa fa-share-alt"></i> <span>SOLICITUDES</span></a></li>
          @endcan
          @can('GASTOS')
          <li class="@yield('gasto')"><a class="a-li" href="{{url('/gasto')}}"><i class="fa fa-shopping-cart"></i> <span>GASTOS</span></a></li>
          @endcan
          @can('REPORTES')
          <li class="@yield('reporte')"><a class="a-li" href="{{url('/reporte')}}"><i class="fa fa-copy"></i> <span>REPORTES</span></a></li>
          @endcan
          @can('ALERTAS')
          <li class="@yield('alerta')"><a class="a-li" href="{{url('/alerta')}}"><i class="fa fa-exclamation-triangle"></i> <span>ALERTAS</span></a></li>
          @endcan
          @can('ASIGNACIONES')
          <li class="@yield('asignacion')"><a class="a-li" href="{{url('/asignacion')}}"><i class="fa fa-check-square-o"></i> <span>ASIGNAR TECNICOS</span></a></li>
          @endcan

          @can('WEB')
          <li class="treeview @yield('menu-open')">
            <a href="#" class="a-li">
              <i class="fa fa-internet-explorer"></i> <span>Web</span>
              <span class="pull-right-container">
                <i class="fa fa-angle-left pull-right"></i>
              </span>
            </a>
            <ul class="treeview-menu" @yield('tree-web')>
              <li class="@yield('solicitud-web')"><a href="{{url('/solicitudWeb')}}"><i class="fa fa-circle-o"></i> Solicitudes</a></li>
              <li class="@yield('reclamo')"><a href="{{url('/reclamo')}}"><i class="fa fa-circle-o"></i> Reclamos</a></li>
            </ul>
          </li>
          @endcan
        </ul>
      </section>
      <!-- /.sidebar -->
    </aside>

    <!-- =============================================== -->

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
      <!-- Content Header (Page header) -->
      <section class="content-header">
        <h1>
          @yield('title')
          <small>@yield('caption')</small>
        </h1>

      </section>

      <!-- Main content -->
      <section class="content">
        @if (Session::has('exito'))
        <script type="text/javascript">
          $(document).ready(function(){ 
            success_message("{{Session::get('exito')}}");
          });
        </script>
        @endif
        @if (Session::has('error'))
        <script type="text/javascript">
          $(document).ready(function(){ 
            error_message("{{Session::get('error')}}");
          });
        </script>
        @endif
        @if (Session::has('alerta'))
        <script type="text/javascript">
          $(document).ready(function(){ 
            alert_message("{{Session::get('alerta')}}");
          });
        </script>
        @endif


        @yield('content')



      </section>
      <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->

    <footer class="main-footer">
      <div class="pull-right hidden-xs">
        <b>Version</b> 1.0.0
      </div>
      <strong>Copyright &copy; {{date('Y')}} <a href="#">Canazatel</a>.</strong> Todos los derechos reservados.
    </footer>

    <!-- Control Sidebar -->

    <!-- /.control-sidebar -->
  <!-- Add the sidebar's background. This div must be placed
  immediately after the control sidebar -->
  <div class="control-sidebar-bg"></div>
  <!-- INICIO MODAL ALERTA -->
  <div class="modal fade" id="modalAlertaMaster">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title">Mensaje</h4>
        </div>
        <div class="modal-body">
          <div class="row ">
            <div class="alert bg-blue text-center"><div id="div_alerta_master"></div></div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary pull-left" data-dismiss="modal"><i class="fa fa-times"></i> Cerrar</button>
        </div>
      </div>
    </div>
  </div>
  <!-- FIN MODAL ALERTA -->
  <!--INICIO DE MODAL CONTRASEÑA-->
  <div class="modal fade" id="modalPass" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
          </button>
          <h4 class="modal-title">CAMBIO DE CONTRASEÑAS</h4>
        </div>
        <div class="box-body" style="margin-left: 20px; margin-right: 20px;">
          <div class="row">
            <form method="POST" action="{{route('usuario.password')}}" data-parsley-validate>
              {{ csrf_field() }}
              <input type="hidden" name="id_rol_u" id="id_rol_u" value="">
              <div class="col-md-4">
                <div class="form-group has error">
                  <label for="nom_usu">Ingrese su contraseña actual:</label>
                  <input type="password" class="form-control" id="password_act" name="password_act" required>
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label for="pat_usu">Ingrese su nueva contraseña:</label>
                  <input type="password" class="form-control" id="password_new" name="password_new" onkeyup="passVerifica()" required>
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label for="pat_usu">Repita su nueva contraseña:</label>
                  <input type="password" class="form-control" id="password_rep" name="password_rep" onkeyup="passVerifica()" required>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-primary pull-right" id="btnPassword"><i class="fa fa-check"></i> CAMBIAR CONTRASEÑA</button>
            <button type="button" class="btn btn-default pull-left"  data-dismiss="modal"><i class="fa fa-close"></i> Cancelar</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  <!--FIN DE MODAL CONTRASEÑA-->
</div>
<!-- ./wrapper -->


<!-- Bootstrap 3.3.7 -->
{!! Html::script('template/bower_components/bootstrap/dist/js/bootstrap.min.js') !!}
<!-- SlimScroll -->
<!-- FastClick -->
<!-- AdminLTE App -->
{!! Html::script('template/dist/js/adminlte.min.js') !!}
<!-- AdminLTE for demo purposes -->
{!! Html::script('template/dist/js/demo.js') !!}
<!-- DataTables -->
{!! Html::script('template/bower_components/datatables.net/js/jquery.dataTables.min.js') !!}
{!! Html::script('template/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js') !!}
{!! Html::script('template/bower_components/notifications/bootstrap-notify.js') !!}
{!! Html::script('template/bower_components/parsley/parsley.js') !!}
{!! Html::script('template/bower_components/validacion/mivalidacion.js') !!}
{!! Html::script('template/bower_components/select2/dist/js/select2.full.min.js') !!}


<script>
  $(document).ready(function () {
    $('.sidebar-menu').tree()
  })
</script>
<script type="text/javascript">
  $(function(){
    $('.datatable').DataTable({
      'paging'      : true,
      'lengthChange': true,
      'searching'   : true,
      'ordering'    : true,
      'info'        : true,
      'autoWidth'   : false,
      "language": {
        serarch: "_INPUT_",
        searchPlaceholder:
        "Buscar","lengthMenu":"Mostrar _MENU_ Registro por página",
        "zeroRecords": "No se encontro ningun  registro","info":"Mostrando pagina _PAGE_ de _PAGES_",
        "infoEmpty": "No hay registros","infoFiltered":"(Filtro de_MAX_registros)",
        "paginate":{
          "first": "Primero",
          "last": "Ultimo",
          "next": "Siguiente",
          "previous": "Anterior"
        },
        "sSearch":"Buscar",
        "decimal": "",
        "emptyTable": "No existe ningun registro...",
        "infoPostFix": "",
        "thousands": ",",
        "loadingRecords":
        "Cargando registros...",
        "processing":
        "Procesando registro...",
      }
    });
  });
</script>
<script type="text/javascript">
  function success_message(mensaje){
    $.notify({
      icon:'<i class="fa fa-check"> </i> ',
      title:'<strong>EXITO!</strong></br>',
      message:mensaje
    },{
      type:'success',
      animate:{
        enter:'animated flipInY',
        exit:'animated flipOutY'
      }
    });
  }

  function error_message(mensaje){
    $.notify({
      icon:'<i class="fa fa-exclamation-circle"> </i> ',
      title:'<strong>ERROR!</strong></br>',
      message:mensaje
    },{
      type:'danger',
      animate:{
        enter:'animated flipInY',
        exit:'animated flipOutY'
      }
    });
  }    

  function info_message(mensaje){
    $.notify({
      icon:'<i class="fa fa-info-circle"> </i> ',
      title:'<strong>INFORMACION</strong></br>',
      message:mensaje
    },{
      type:'info',
      animate:{
        enter:'animated flipInY',
        exit:'animated flipOutY'
      }
    });
  }
  function alert_message(mensaje){
    console.log(mensaje);
    
    $('#div_alerta_master').html(mensaje);
    $('#modalAlertaMaster').modal('show');
  }    
</script>
<script type="text/javascript">
    function passVerifica(){
      var pass1=$('#password_new').val();
      var pass2=$('#password_rep').val();
      if (pass1===pass2) {
        $('#btnPassword').html('<i class="fa fa-check"></i> CAMBIAR CONTRASEÑA');
        $('#btnPassword').attr('disabled',false);
      }else{
        $('#btnPassword').html('<i class="fa fa-ban"></i> LAS CONTRASEÑAS NO COINCIDEN');
        $('#btnPassword').attr('disabled',true);
      }
    }
  </script>
@yield('js')
</body>
</html>
