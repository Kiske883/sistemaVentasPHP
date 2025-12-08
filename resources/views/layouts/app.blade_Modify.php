<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Inicio')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>
        @yield('titulo', "inicio")
    </title>

    {{-- token --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="https://tresplazas.com/web/img/big_punto_de_venta.png" rel="shortcut icon">
    <link href="{{asset('app/publico/css/lib/font-awesome/font-awesome.min.css')}}" rel="stylesheet">
    <link href="{{asset('bootstrap5/css/bootstrap.min.css')}}" rel="stylesheet"
        integrity="sha384-BmbxuPwQa2lc/FVzBcNJ7UAyJxM6wuqIj61tLrc4wSX0szH/Ev+nYRRuWlolflfl" crossorigin="anonymous">

    <link href="{{asset('app/publico/css/main.css')}}" rel="stylesheet">

    {{-- pNotify --}}
    <link href="{{asset('pnotify/css/pnotify.css')}}" rel="stylesheet" />
    <link href="{{asset('pnotify/css/pnotify.buttons.css')}}" rel="stylesheet" />
    <link href="{{asset('pnotify/css/custom.min.css')}}" rel="stylesheet" />

    {{-- google fonts --}}
    <link href="https://fonts.gstatic.com" rel="preconnect">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">

    <style>
        html,
        body {
            height: 100%;
            margin: 0;
            background-color: #313335ff;
        }

        #app {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Header */
        header {
            height: 60px;
            background-color: #212529;
            color: #fff;
            display: flex;
            align-items: center;
            padding: 0 1rem;
            border-bottom: 1px solid red;
            flex-shrink: 0;
        }

        /* Layout flex: sidebar + content */
        .main-container {
            display: flex;
            flex: 1 1 auto;
            min-height: 0;
            background-color: #2d3033ff;
        }

        /* Sidebar */
        .sidebar {
            display: flex;
            flex-direction: column;
            width: 220px;
            background-color: #212529;
            color: #fff;
            padding: 1rem 0;
            min-height: 0;
        }

        .sidebar a {
            color: #fff;
            text-decoration: none;
            display: block;
            padding: 0.5rem 1rem;
        }

        .sidebar a:hover {
            background-color: #495057;
        }

        /* Contenedor principal (content) */
        .content {
            flex: 1 1 auto;
            padding: 1rem;
            min-height: 0;
            overflow: auto;
        }

        /* Cards de estadísticas */
        .statistic-box {
            padding: 1rem;
            border-radius: 0.5rem;
            color: #fff;
            margin-bottom: 1rem;
        }

        .statistic-box.red {
            background-color: #e74c3c;
        }

        .statistic-box.green {
            background-color: #2ecc71;
        }

        .statistic-box.purple {
            background-color: #9b59b6;
        }

        .statistic-box.yellow {
            background-color: #f1c40f;
        }

        .statistic-box .number {
            font-size: 2rem;
            font-weight: bold;
        }

        .statistic-box .caption {
            font-size: 1rem;
        }

        /* Footer */
        footer.main-footer {
            border-top: 1px solid red;
            text-align: center;
            padding: 1rem 0;
            background-color: #212529;
            color: #fff;
            margin-top: auto;
        }

        /* Iframe flotante */
        #floating-iframe {
            display: none;
            /* oculto por defecto */
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 300px;
            height: 200px;
            border: 1px solid #ccc;
            border-radius: 5px;
            z-index: 9999;
            background-color: #fff;
        }

        /* Botón cerrar iframe */
        #close-iframe-btn {
            position: absolute;
            top: 2px;
            right: 2px;
            background: red;
            color: #fff;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            padding: 2px 5px;
            font-size: 0.8rem;
            z-index: 10000;
        }
    </style>
</head>

<body>
    <!-- Iframe flotante fuera del layout de Blade -->
    <iframe id="floating-iframe" src="" title="Floating Iframe"></iframe>

    <div id="app">

        <header class="site-header bg-dark text-light">
            <div class="container-fluid" style="padding-left: 40px;">

                <a href="#" class="site-logo">

                </a>

                <button id="show-hide-sidebar-toggle" class="show-hide-sidebar menu">
                    <span>toggle menu</span>
                </button>

                <button class="hamburger hamburger--htla">
                    <span>toggle menu</span>
                </button>
                <div class="site-header-content">
                    <div class="site-header-content-in">
                        <div class="site-header-shown">

                            <div class="dropdown dropdown-notification">
                                <h6 class="mt-2 nomTipo">
                                    @if (Auth::user()->tipo_usuario === 1)
                                    Administrador
                                    @else
                                    Usuario
                                    @endif
                                </h6>
                            </div>

                            <div class="dropdown user-menu">
                                <button class="dropdown-toggle" id="dd-user-menu" type="button" data-toggle="dropdown"
                                    aria-haspopup="true" aria-expanded="false">
                                    @if (Auth::user()->foto==null)
                                    <img src="{{asset('app/publico/img/user.svg')}}" alt="">
                                    @else
                                    <img src="data:image/jpg;base64,<?= base64_encode(Auth::user()->foto) ?>" alt="">
                                    @endif
                                </button>
                                <div class="dropdown-menu dropdown-menu-right pt-0" aria-labelledby="dd-user-menu">

                                    <h5 class="p-2 text-center nomInfo">Nombre y apellido del usuario</h5>
                                    <a class="dropdown-item" href=""><span
                                            class="font-icon glyphicon glyphicon-user"></span>Perfil</a>
                                    <a class="dropdown-item" href=""><span
                                            class="font-icon glyphicon glyphicon-lock"></span>Cambiar contraseña</a>

                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault();
                                                         document.getElementById('logout-form').submit();">
                                        <span class="font-icon glyphicon glyphicon-log-out"></span>salir
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </div>
                        </div>
                        <!--.site-header-shown-->

                        <div class="mobile-menu-right-overlay"></div>
                        <div class="site-header-collapsed">

                        </div>
                        <!--.site-header-collapsed-->
                    </div>
                    <!--site-header-content-in-->
                </div>
                <!--.site-header-content-->
            </div>
            <!--.container-fluid-->
        </header>

        <!-- Header
        <header class="d-flex justify-content-between align-items-center px-3">
            <h5 class="m-0">Mi Aplicación</h5>
            <button class="btn btn-light d-md-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
                ☰
            </button>
        </header> -->

        <!-- Layout: sidebar + contenido -->
        <div class="main-container">
            <!-- Sidebar -->
            <aside class="sidebar d-none d-md-flex flex-column justify-content-between">
                <nav class="flex-grow-1">
                    <a href="{{ route('home') }}">Inicio</a>
                    <a href="{{ route('empresa.index') }}">Empresa</a>
                    <a href="#">Ventas</a>
                    <a href="#">Registros</a>
                    <a href="#">Entradas</a>
                    <a href="#">Reportes</a>
                    <a href="#" onclick="openFloatingIframe(); return false;">Abrir WebRTC</a>
                </nav>
            </aside>
            
            <!-- Sidebar Offcanvas para móvil -->
             <!--
            <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileSidebar">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title">Menú</h5>
                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"></button>
                </div>
                <div class="offcanvas-body p-0">
                    <nav class="nav flex-column">
                        <a class="nav-link" href="{{ route('home') }}">Inicio</a>
                        <a class="nav-link" href="{{ route('empresa.index') }}">Empresa</a>
                        <a href="#">Ventas</a>
                        <a href="#">Registros</a>
                        <a href="#">Entradas</a>
                        <a href="#">Reportes</a>
                        <a href="#" onclick="openFloatingIframe(); return false;">Abrir WebRTC</a>
                    </nav>
                </div>
            </div>
    -->
            <!-- Contenido central -->
            <div class="content">
                @yield('content')
            </div>
        </div>

        <!-- Footer -->
        <footer class="main-footer">
            kskCode &copy; {{ date('Y') }}
        </footer>
    </div>

    <!-- Scripts Propios -->    
    <script>
        let floatingWindow;

        function openFloatingIframe() {
            const width = 220;
            const height = 200;

            // Calculamos posición basada en el footer
            const footer = document.querySelector('footer.main-footer');
            const footerHeight = footer ? footer.offsetHeight : 0;

            // top = distancia desde arriba de la pantalla hasta el top de la ventana
            const top = window.screen.availHeight - footerHeight - height;
            const left = 0;

            // Si ya existe, solo traemos al frente
            if (floatingWindow && !floatingWindow.closed) {
                floatingWindow.focus();
                return;
            }

            // Abrimos nueva ventana
            floatingWindow = window.open(
                "https://example.org/",
                "floatingIframe",
                `width=${width},height=${height},top=${top},left=${left},resizable=no,scrollbars=no,toolbar=no,menubar=no,status=no`
            );

            // Opcional: asegurarnos que siempre se cierre al cerrar la app
            window.addEventListener('beforeunload', () => {
                if (floatingWindow && !floatingWindow.closed) {
                    floatingWindow.close();
                }
            });
        }
    </script>

    <!-- Scripts Externos -->    
    <script src="{{asset('bootstrap5/js/popper.min.js')}}"
        integrity="sha384-KsvD1yqQ1/1+IA7gi3P0tyJcT3vR+NdBTt13hSJ2lnve8agRGXTTyNaBYmCR/Nwi" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/js/bootstrap.min.js"
        integrity="sha384-nsg8ua9HAw1y0W1btsyWgBklPnCUAFLuTMS2G72MMONqmOymq585AcH49TLBQObG" crossorigin="anonymous">
    </script>

    <script src="{{asset('app/publico/js/lib/jquery/jquery.min.js')}}">
    </script>
    <script src="{{asset('app/publico/js/lib/tether/tether.min.js')}}">
    </script>
    <script src="{{asset('app/publico/js/lib/bootstrap/bootstrap.min.js')}}">
    </script>
    <script src="{{asset('app/publico/js/plugins.js')}}">
    </script>

    {{-- datatables --}}
    <script src="{{asset('app/publico/js/lib/datatables-net/datatables.min.js')}}"></script>

    {{-- sweet alert --}}
    <script src="{{asset('sweet/js/sweetalert2.js')}}"></script>
    <script src="{{asset('sweet/js/sweet.js')}}"></script>

    <script>

        $(function() {
            $('#example').DataTable({
                select: {
                    //style: 'multi'
                },
                responsive: true,
                "language": {
                    "sProcessing": "Procesando...",
                    "sLengthMenu": "Mostrar _MENU_ registros",
                    "sZeroRecords": "No se encontraron resultados",
                    "sEmptyTable": "Ningún dato disponible en esta tabla =(",
                    "sInfo": "Registros del _START_ al _END_ de _TOTAL_ registros",
                    "sInfoEmpty": "Registros del 0 al 0 de 0 registros",
                    "sInfoFiltered": "-",
                    "sInfoPostFix": "",
                    "sSearch": "Buscar:",
                    "sUrl": "",
                    "sInfoThousands": ",",
                    "sLoadingRecords": "Cargando...",
                    "oPaginate": {
                        "sFirst": "Primero",
                        "sLast": "Último",
                        "sNext": "Siguiente",
                        "sPrevious": "Anterior"
                    },
                    "oAria": {
                        "sSortAscending": ": Activar para ordenar la columna de manera ascendente",
                        "sSortDescending": ": Activar para ordenar la columna de manera descendente"
                    },
                    "buttons": {
                        "copy": "Copiar",
                        "colvis": "Visibilidad"
                    }
                }
            });
        });
    </script>

    <script type="text/javascript" src="{{asset('app/publico/js/lib/jqueryui/jquery-ui.min.js')}}"></script>
    <script type="text/javascript" src="{{asset('app/publico/js/lib/lobipanel/lobipanel.min.js')}}"></script>
    <script type="text/javascript" src="{{asset('app/publico/js/lib/match-height/jquery.matchHeight.min.js')}}"></script>
    <script type="text/javascript" src="{{asset('loader/loader.js')}}"></script>    

    <script>
        $(document).ready(function() {

            $('.panel').lobiPanel({
                sortable: true
            });
            $('.panel').on('dragged.lobiPanel', function(ev, lobiPanel) {
                $('.dahsboard-column').matchHeight();
            });

            google.charts.load('current', {
                'packages': ['corechart']
            });
            google.charts.setOnLoadCallback(drawChart);

            function drawChart() {
                var dataTable = new google.visualization.DataTable();
                dataTable.addColumn('string', 'Day');
                dataTable.addColumn('number', 'Values');
                // A column for custom tooltip content
                dataTable.addColumn({
                    type: 'string',
                    role: 'tooltip',
                    'p': {
                        'html': true
                    }
                });
                dataTable.addRows([
                    ['MON', 130, ' '],
                    ['TUE', 130, '130'],
                    ['WED', 180, '180'],
                    ['THU', 175, '175'],
                    ['FRI', 200, '200'],
                    ['SAT', 170, '170'],
                    ['SUN', 250, '250'],
                    ['MON', 220, '220'],
                    ['TUE', 220, ' ']
                ]);

                var options = {
                    height: 314,
                    legend: 'none',
                    areaOpacity: 0.18,
                    axisTitlesPosition: 'out',
                    hAxis: {
                        title: '',
                        textStyle: {
                            color: '#fff',
                            fontName: 'Proxima Nova',
                            fontSize: 11,
                            bold: true,
                            italic: false
                        },
                        textPosition: 'out'
                    },
                    vAxis: {
                        minValue: 0,
                        textPosition: 'out',
                        textStyle: {
                            color: '#fff',
                            fontName: 'Proxima Nova',
                            fontSize: 11,
                            bold: true,
                            italic: false
                        },
                        baselineColor: '#16b4fc',
                        ticks: [0, 25, 50, 75, 100, 125, 150, 175, 200, 225, 250, 275, 300, 325, 350],
                        gridlines: {
                            color: '#1ba0fc',
                            count: 15
                        }
                    },
                    lineWidth: 2,
                    colors: ['#fff'],
                    curveType: 'function',
                    pointSize: 5,
                    pointShapeType: 'circle',
                    pointFillColor: '#f00',
                    backgroundColor: {
                        fill: '#008ffb',
                        strokeWidth: 0,
                    },
                    chartArea: {
                        left: 0,
                        top: 0,
                        width: '100%',
                        height: '100%'
                    },
                    fontSize: 11,
                    fontName: 'Proxima Nova',
                    tooltip: {
                        trigger: 'selection',
                        isHtml: true
                    }
                };

                var chart = new google.visualization.AreaChart(document.getElementById('chart_div'));
                chart.draw(dataTable, options);
            }
            $(window).resize(function() {
                drawChart();
                setTimeout(function() {}, 1000);
            });
        });
    </script>

    <script src="{{asset('app/publico/js/app.js')}}">
    </script>

    {{-- form --}}
    <script src="{{asset('app/publico/js/lib/jquery-flex-label/jquery.flex.label.js')}}"></script>

    <script type="application/javascript">
        (function($) {
            $(document).ready(function() {
                $('.fl-flex-label').flexLabel();
            });
        })(jQuery);
    </script>

</body>

</html>