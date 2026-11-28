@extends('layouts.app')

@section('title', 'Manual de Usuario')

@php
    $secciones = [
        'introduccion' => 'Introducción',
        'acceso' => 'Acceso al sistema',
        'pantalla' => 'Pantalla principal',
        'operaciones' => 'Operaciones comunes',
        'mensajes' => 'Mensajes del sistema',
        'mantenimiento' => 'Mantenimiento y Seguridad',
        'compras' => 'Gestión de Compras',
        'servicios' => 'Gestión de Servicios',
        'facturacion' => 'Gestión de Facturación',
        'sifen' => 'Factura electrónica (SIFEN)',
        'informes' => 'Gestión de Informes',
        'configuraciones' => 'Configuraciones',
        'accesos' => 'Administrar Accesos',
        'seguridad' => 'Seguridad y buenas prácticas',
        'preguntas' => 'Preguntas frecuentes',
    ];
@endphp

@section('content')
<div class="zeus-manual">
    <aside class="zeus-manual__toc" id="contenido">
        <div class="box">
            <div class="box-header"><i class="fa fa-list-ul"></i><h3 class="box-title">Contenido</h3></div>
            <div class="box-body">
                <ol>
                    @foreach ($secciones as $id => $titulo)
                        <li><a href="#{{ $id }}">{{ $titulo }}</a></li>
                    @endforeach
                </ol>
                <a href="{{ route('manual.original') }}" class="btn btn-default btn-block" target="_blank" rel="noopener">
                    <i class="fa fa-file-pdf-o"></i> Manual original (2019, PDF)
                </a>
            </div>
        </div>
    </aside>

    <article class="zeus-manual__body">

        <section id="introduccion" class="box">
            <div class="box-header"><i class="fa fa-book"></i><h3 class="box-title">1. Introducción</h3><a class="zeus-manual__top" href="#contenido"><i class="fa fa-arrow-up"></i> Contenido</a></div>
            <div class="box-body">
                <p>El <strong>Sistema ZEUS</strong> gestiona las compras, los servicios de reparación y la facturación de un taller mecánico y de venta de repuestos. Este manual explica cómo usar la versión actual del sistema (versión 2.0, renovada en 2026 sobre el sistema original de 2019).</p>
                <p>El sistema funciona en el navegador (Chrome, Edge o Firefox) y se adapta a computadoras, tabletas y celulares. Cada usuario ve solamente los módulos que su grupo tiene habilitados, así que es posible que algunas opciones de este manual no aparezcan en tu menú.</p>
                <div class="alert alert-info"><i class="fa fa-lightbulb-o"></i> Novedades respecto al manual de 2019: nueva pantalla de inicio con indicadores, buscador y filtros en todos los listados, confirmación antes de borrar o anular, documentos con detalle editable en una sola pantalla, cálculo automático de totales e IVA, preparación para la <a href="#sifen">factura electrónica (SIFEN)</a> y mejoras de seguridad en el acceso.</div>
            </div>
        </section>

        <section id="acceso" class="box">
            <div class="box-header"><i class="fa fa-sign-in"></i><h3 class="box-title">2. Acceso al sistema</h3><a class="zeus-manual__top" href="#contenido"><i class="fa fa-arrow-up"></i> Contenido</a></div>
            <div class="box-body">
                <ol class="zeus-steps">
                    <li>Abrí la dirección del sistema en el navegador. Aparece la pantalla de <strong>Bienvenido</strong>.</li>
                    <li>Escribí tu <strong>Usuario</strong> y tu <strong>Contraseña</strong>.</li>
                    <li>Presioná <strong>Ingresar</strong>. Si los datos son correctos, entrás a la pantalla de Inicio.</li>
                </ol>
                <h4>Ayudas de la pantalla de acceso</h4>
                <ul>
                    <li><strong>Ojo</strong> <i class="fa fa-eye"></i> a la derecha de la contraseña: muestra u oculta lo que escribiste.</li>
                    <li>Si tenés <strong>Bloq Mayús</strong> activado, aparece un aviso debajo de la contraseña.</li>
                    <li><strong>Mantener la sesión iniciada</strong>: el sistema te recuerda en esa computadora. Usalo solo en equipos personales, nunca en una computadora compartida.</li>
                </ul>
                <h4>Mensajes de error</h4>
                <table class="table table-bordered">
                    <thead><tr><th>Mensaje</th><th>Qué significa</th></tr></thead>
                    <tbody>
                        <tr><td>Usuario o contraseña incorrecta.</td><td>Alguno de los dos datos está mal. Revisalos y probá de nuevo.</td></tr>
                        <tr><td>El usuario se encuentra inactivo.</td><td>Tu cuenta fue desactivada. Consultá con el administrador.</td></tr>
                        <tr><td>Demasiados intentos fallidos. Probá de nuevo en N minuto(s).</td><td>Por seguridad, después de varios intentos fallidos el acceso se bloquea unos minutos. Esperá el tiempo indicado.</td></tr>
                    </tbody>
                </table>
                <p>Para salir, abrí el menú de tu usuario (arriba a la derecha) y elegí <strong>Cerrar sesión</strong>.</p>
            </div>
        </section>

        <section id="pantalla" class="box">
            <div class="box-header"><i class="fa fa-desktop"></i><h3 class="box-title">3. Pantalla principal</h3><a class="zeus-manual__top" href="#contenido"><i class="fa fa-arrow-up"></i> Contenido</a></div>
            <div class="box-body">
                <dl class="zeus-defs">
                    <dt>Inicio</dt>
                    <dd>Muestra un saludo, tu grupo y sucursal, <strong>indicadores</strong> del día a día (recepciones, órdenes de trabajo en curso, presupuestos y pedidos pendientes, lo facturado en el mes, clientes) y <strong>accesos rápidos</strong> a cada página de tus módulos. Hacé clic en un indicador para ir directo a ese módulo. Solo ves los indicadores de los módulos a los que tenés acceso.</dd>
                    <dt>Menú lateral</dt>
                    <dd>Agrupa las páginas por módulo. Hacé clic en un módulo para desplegar sus opciones. La página en la que estás queda resaltada y su módulo abierto.</dd>
                    <dt>Botón <i class="fa fa-bars"></i></dt>
                    <dd>Contrae o expande el menú lateral para ganar espacio. El sistema recuerda tu elección.</dd>
                    <dt>Ruta de navegación</dt>
                    <dd>Arriba a la derecha (Inicio › Módulo › Página) indica dónde estás. Podés hacer clic en los niveles anteriores para volver.</dd>
                    <dt>Menú de usuario</dt>
                    <dd>Arriba a la derecha: tu nombre, grupo, sucursal y el botón <strong>Cerrar sesión</strong>.</dd>
                    <dt>En el celular</dt>
                    <dd>El menú se abre con <i class="fa fa-bars"></i> y los listados se muestran como tarjetas, una por registro.</dd>
                </dl>
            </div>
        </section>

        <section id="operaciones" class="box">
            <div class="box-header"><i class="fa fa-hand-pointer-o"></i><h3 class="box-title">4. Operaciones comunes</h3><a class="zeus-manual__top" href="#contenido"><i class="fa fa-arrow-up"></i> Contenido</a></div>
            <div class="box-body">
                <p>Todas las páginas funcionan de la misma manera; alcanza con aprender una para usar las demás.</p>
                <table class="table table-bordered">
                    <thead><tr><th style="width:190px">Botón</th><th>Para qué sirve</th></tr></thead>
                    <tbody>
                        <tr><td><span class="btn btn-primary btn-sm"><i class="fa fa-plus"></i> Nuevo</span></td><td>Crea un registro. En las tablas simples (ciudades, cargos, colores…) abre una ventana; en los documentos abre un formulario completo.</td></tr>
                        <tr><td><span class="btn btn-xs btn-primary"><i class="fa fa-pencil"></i></span> Editar</td><td>Modifica el registro de esa fila.</td></tr>
                        <tr><td><span class="btn btn-xs btn-danger"><i class="fa fa-trash"></i></span> Borrar</td><td>Elimina un dato de referencia. Antes pide confirmación.</td></tr>
                        <tr><td><span class="btn btn-xs btn-danger"><i class="fa fa-ban"></i></span> Anular</td><td>Los documentos (pedidos, facturas, órdenes…) no se borran: se <strong>anulan</strong> y quedan en el historial con estado ANULADO. Si el documento movió stock, la anulación lo revierte.</td></tr>
                        <tr><td><span class="btn btn-default btn-sm"><i class="fa fa-arrow-left"></i> Volver</span></td><td>Regresa al listado sin guardar.</td></tr>
                        <tr><td><span class="btn btn-primary btn-sm"><i class="fa fa-search"></i></span> Buscar</td><td>Filtra el listado por el texto escrito (número, nombre, observación…). En los documentos también podés filtrar por <strong>estado</strong>.</td></tr>
                    </tbody>
                </table>
                <h4>Documentos con detalle</h4>
                <p>Pedidos, órdenes de compra, facturas, ajustes, diagnósticos, presupuestos y demás documentos tienen una <strong>cabecera</strong> (fecha, cliente o proveedor, sucursal…) y un <strong>detalle</strong> de ítems:</p>
                <ol class="zeus-steps">
                    <li>Completá la cabecera.</li>
                    <li>Presioná <strong>Agregar ítem</strong> para sumar una línea; elegí el material o la pieza y la cantidad.</li>
                    <li>Con <i class="fa fa-trash"></i> quitás una línea.</li>
                    <li>Los importes, el IVA y el total se calculan solos; al guardar, el sistema los vuelve a calcular con los precios registrados, así que no hace falta revisarlos a mano.</li>
                    <li>Presioná <strong>Registrar</strong> (o <strong>Actualizar</strong> si estás editando).</li>
                </ol>
                <p>Los listados muestran 20 registros por página; usá la paginación de abajo para ver los demás.</p>
            </div>
        </section>

        <section id="mensajes" class="box">
            <div class="box-header"><i class="fa fa-comment-o"></i><h3 class="box-title">5. Mensajes del sistema</h3><a class="zeus-manual__top" href="#contenido"><i class="fa fa-arrow-up"></i> Contenido</a></div>
            <div class="box-body">
                <div class="alert alert-success"><i class="fa fa-check-circle"></i> <strong>Verde:</strong> la operación se realizó correctamente (por ejemplo, "Ciudad eliminada correctamente."). Desaparece sola a los pocos segundos.</div>
                <div class="alert alert-danger"><i class="fa fa-exclamation-circle"></i> <strong>Rojo:</strong> faltan datos o hay un problema. El mensaje dice qué corregir; los datos que ya escribiste se conservan.</div>
                <div class="alert alert-warning"><i class="fa fa-question-circle"></i> <strong>Confirmación:</strong> antes de borrar o anular, el navegador pregunta si estás seguro. Elegí <strong>Aceptar</strong> para continuar o <strong>Cancelar</strong> para no hacer nada.</div>
                <p>Si aparece "No tiene permiso para acceder a este recurso", tu grupo no tiene habilitada esa acción. Ver <a href="#accesos">Administrar Accesos</a>.</p>
            </div>
        </section>

        <section id="mantenimiento" class="box">
            <div class="box-header"><i class="fa fa-cogs"></i><h3 class="box-title">6. Mantenimiento y Seguridad</h3><a class="zeus-manual__top" href="#contenido"><i class="fa fa-arrow-up"></i> Contenido</a></div>
            <div class="box-body">
                <p>Datos de referencia que usan los demás módulos. Conviene cargarlos antes de empezar a operar.</p>
                <dl class="zeus-defs">
                    <dt>Cargos, Ciudad, Marca, Nacionalidad, Color</dt><dd>Listas simples: se crean y editan desde una ventana en la misma página.</dd>
                    <dt>Sucursal</dt><dd>Locales de la empresa, con teléfono, dirección y correo.</dd>
                    <dt>Funcionario</dt><dd>Personal del taller (cédula, nombre, cargo, ciudad…). Cada usuario del sistema está asociado a un funcionario.</dd>
                    <dt>Proveedor</dt><dd>Al cargar el RUC, el sistema calcula el dígito verificador.</dd>
                    <dt>Timbrado</dt><dd>Número de timbrado de la SET con su vigencia y rango de numeración. La factura toma de aquí su número correlativo; cuando se agota el rango, el sistema no permite facturar con ese timbrado.</dd>
                    <dt>Cliente</dt><dd>Datos del cliente, incluida su cédula, que se usa en la factura (y en la factura electrónica).</dd>
                    <dt>Vehículo</dt><dd>Vehículos de los clientes. Al elegir la marca, el sistema muestra solo los modelos de esa marca.</dd>
                </dl>
            </div>
        </section>

        <section id="compras" class="box">
            <div class="box-header"><i class="fa fa-shopping-cart"></i><h3 class="box-title">7. Gestión de Compras</h3><a class="zeus-manual__top" href="#contenido"><i class="fa fa-arrow-up"></i> Contenido</a></div>
            <div class="box-body">
                <p class="zeus-flow"><span>Pedido</span><i class="fa fa-long-arrow-right"></i><span>Orden de compra</span><i class="fa fa-long-arrow-right"></i><span>Factura de compra</span></p>
                <dl class="zeus-defs">
                    <dt>Pedidos</dt><dd>Solicitud interna de materiales. El precio que se muestra es solo de referencia.</dd>
                    <dt>Orden de Compra</dt><dd>Pedido formal a un proveedor a partir de un pedido.</dd>
                    <dt>Factura de Compra</dt><dd>Registra la factura del proveedor contra una orden de compra, con su IVA (libro de compras).</dd>
                    <dt>Nota de Remisión</dt><dd>Traslado de materiales entre depósitos.</dd>
                    <dt>Ajustes</dt><dd>Corrige el stock de un depósito: una cantidad positiva suma unidades (inventario inicial, sobrante) y una negativa las resta (rotura, pérdida). Anular un ajuste revierte su efecto en el stock.</dd>
                    <dt>Nota de Crédito / Nota de Débito</dt><dd>Disminuyen o aumentan lo adeudado sobre una factura de compra.</dd>
                </dl>
            </div>
        </section>

        <section id="servicios" class="box">
            <div class="box-header"><i class="fa fa-wrench"></i><h3 class="box-title">8. Gestión de Servicios</h3><a class="zeus-manual__top" href="#contenido"><i class="fa fa-arrow-up"></i> Contenido</a></div>
            <div class="box-body">
                <p class="zeus-flow"><span>Recepción</span><i class="fa fa-long-arrow-right"></i><span>Diagnóstico</span><i class="fa fa-long-arrow-right"></i><span>Presupuesto</span><i class="fa fa-long-arrow-right"></i><span>Orden de trabajo</span><i class="fa fa-long-arrow-right"></i><span>Trabajos realizados</span><i class="fa fa-long-arrow-right"></i><span>Control de calidad</span></p>
                <dl class="zeus-defs">
                    <dt>Recepción</dt><dd>Ingreso del vehículo al taller con su checklist (llave, gato, radio, etc.).</dd>
                    <dt>Diagnóstico</dt><dd>Piezas afectadas de un vehículo recibido y la gravedad del daño de cada una.</dd>
                    <dt>Presupuesto</dt><dd>Costo de la reparación para el cliente, calculado con los precios de las piezas.</dd>
                    <dt>Orden de Trabajo</dt><dd>Autoriza la reparación de un presupuesto.</dd>
                    <dt>Gestionar Materiales</dt><dd>Entrega de materiales del depósito para una orden de trabajo. Descuenta el stock; solo se puede entregar lo que hay disponible. Anularla devuelve el stock.</dd>
                    <dt>Trabajos Realizados</dt><dd>Mano de obra ejecutada: qué funcionario trabajó en cada pieza y en qué fechas.</dd>
                    <dt>Control de Calidad</dt><dd>Verificación final por etapas antes de entregar el vehículo.</dd>
                    <dt>Garantía</dt><dd>Reclamo de garantía sobre un vehículo recibido: motivo, si el trabajo original lo hizo este taller u otro, y el costo.</dd>
                </dl>
            </div>
        </section>

        <section id="facturacion" class="box">
            <div class="box-header"><i class="fa fa-money"></i><h3 class="box-title">9. Gestión de Facturación</h3><a class="zeus-manual__top" href="#contenido"><i class="fa fa-arrow-up"></i> Contenido</a></div>
            <div class="box-body">
                <p class="zeus-flow"><span>Apertura de caja</span><i class="fa fa-long-arrow-right"></i><span>Factura</span><i class="fa fa-long-arrow-right"></i><span>Cobros</span><i class="fa fa-long-arrow-right"></i><span>Arqueo</span><i class="fa fa-long-arrow-right"></i><span>Cierre de caja</span></p>
                <dl class="zeus-defs">
                    <dt>Apertura/Cierre</dt><dd>Abre el turno de caja con el monto inicial y lo cierra con el monto final.</dd>
                    <dt>Factura</dt><dd>
                        <ol class="zeus-steps">
                            <li>Presioná <strong>Nuevo</strong> y elegí cliente, presupuesto y timbrado.</li>
                            <li>Elegí la condición: <strong>Contado</strong> (una cuota) o <strong>Crédito</strong> (cantidad de cuotas e intervalo en días).</li>
                            <li>Agregá las piezas y cantidades. Los precios incluyen IVA; el sistema discrimina exentas, IVA 5 % e IVA 10 %.</li>
                            <li>Presioná <strong>Registrar</strong>. El número sale del timbrado y se generan las cuotas a cobrar y el libro de IVA ventas.</li>
                        </ol>
                        Una factura con cobros registrados no se puede editar ni anular; primero hay que anular los cobros.
                    </dd>
                    <dt>Cobros</dt><dd>Cobra una cuota pendiente completa. Anular un cobro vuelve a dejar la cuota pendiente.</dd>
                    <dt>Arqueo</dt><dd>Recuento del efectivo de la caja por denominación (billetes y monedas); el total se calcula solo.</dd>
                </dl>
            </div>
        </section>

        <section id="sifen" class="box">
            <div class="box-header"><i class="fa fa-bolt"></i><h3 class="box-title">10. Factura electrónica (SIFEN)</h3><a class="zeus-manual__top" href="#contenido"><i class="fa fa-arrow-up"></i> Contenido</a></div>
            <div class="box-body">
                <p>El sistema está preparado para la facturación electrónica de la SET (SIFEN). La factura <strong>siempre se genera</strong> y es válida en el sistema; su versión electrónica se envía a la SIFEN de forma automática en segundo plano, sin demorar la venta.</p>
                <div class="alert alert-warning"><i class="fa fa-clock-o"></i> Mientras la conexión con la SIFEN no esté configurada, cada factura muestra <strong>"Pendiente de integración con la SIFEN"</strong>. No tenés que hacer nada: cuando se configure la integración, las facturas pendientes se envían todas juntas.</div>
                <p>El estado SIFEN se ve en la columna <strong>SIFEN</strong> del listado de facturas y en el recuadro <strong>Factura electrónica (SIFEN)</strong> del detalle de cada factura:</p>
                <table class="table table-bordered">
                    <thead><tr><th>Estado</th><th>Significado</th></tr></thead>
                    <tbody>
                        @foreach (\App\Services\Sifen\EstadoSifen::cases() as $estado)
                            <tr><td><span class="label {{ $estado->clase() }}">{{ $estado->etiqueta() }}</span></td><td>{{ [
                                'pendiente_integracion' => 'Todavía no hay conexión con la SIFEN; se enviará cuando se configure.',
                                'pendiente_envio' => 'En cola para enviarse en los próximos minutos.',
                                'en_proceso' => 'La SIFEN recibió el documento y está procesándolo.',
                                'aprobado' => 'La SIFEN aprobó la factura; tiene su CDC (código de control).',
                                'aprobado_observacion' => 'Aprobada, con observaciones informadas por la SIFEN.',
                                'rechazado' => 'La SIFEN la rechazó; el detalle indica el motivo. Consultá al administrador.',
                                'cancelado' => 'La factura fue anulada (antes de enviarse, o con el evento de cancelación en la SIFEN).',
                                'error' => 'No se pudo enviar (por ejemplo, sin conexión). El sistema lo reintenta solo.',
                            ][$estado->value] }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section id="informes" class="box">
            <div class="box-header"><i class="fa fa-bar-chart"></i><h3 class="box-title">11. Gestión de Informes</h3><a class="zeus-manual__top" href="#contenido"><i class="fa fa-arrow-up"></i> Contenido</a></div>
            <div class="box-body">
                <p>Informes de <strong>Compras</strong>, <strong>Servicios</strong>, <strong>Facturación</strong> y datos <strong>Referenciales</strong>. En los de movimientos podés elegir un rango de fechas (<strong>Desde</strong> / <strong>Hasta</strong>) y presionar <strong>Filtrar</strong>; <strong>Limpiar</strong> vuelve a mostrar todo. Los totales aparecen arriba y el desglose en las tablas.</p>
            </div>
        </section>

        <section id="configuraciones" class="box">
            <div class="box-header"><i class="fa fa-sliders"></i><h3 class="box-title">12. Configuraciones</h3><a class="zeus-manual__top" href="#contenido"><i class="fa fa-arrow-up"></i> Contenido</a></div>
            <div class="box-body">
                <dl class="zeus-defs">
                    <dt>Módulos y Páginas</dt><dd>Definen cómo se organiza el menú. Normalmente solo los modifica el administrador del sistema.</dd>
                    <dt>Manual de Usuario</dt><dd>Este manual. El manual original de 2019 sigue disponible en PDF desde el índice.</dd>
                </dl>
            </div>
        </section>

        <section id="accesos" class="box">
            <div class="box-header"><i class="fa fa-shield"></i><h3 class="box-title">13. Administrar Accesos</h3><a class="zeus-manual__top" href="#contenido"><i class="fa fa-arrow-up"></i> Contenido</a></div>
            <div class="box-body">
                <dl class="zeus-defs">
                    <dt>Usuarios</dt><dd>Cuentas de acceso: nombre de usuario, funcionario, grupo, sucursal y estado (un usuario inactivo no puede ingresar). La contraseña debe tener <strong>al menos 8 caracteres, con letras y números</strong>. Al editar, dejá la contraseña en blanco para mantener la actual.</dd>
                    <dt>Permisos</dt><dd>Elegí un grupo y marcá, para cada página, qué puede hacer: <strong>Leer</strong> (ver), <strong>Insertar</strong> (crear), <strong>Editar</strong> y <strong>Borrar</strong> (borrar o anular). El menú, los botones y los indicadores de Inicio de cada usuario se ajustan solos a estos permisos.</dd>
                </dl>
            </div>
        </section>

        <section id="seguridad" class="box">
            <div class="box-header"><i class="fa fa-lock"></i><h3 class="box-title">14. Seguridad y buenas prácticas</h3><a class="zeus-manual__top" href="#contenido"><i class="fa fa-arrow-up"></i> Contenido</a></div>
            <div class="box-body">
                <ul>
                    <li>No compartas tu usuario: todo lo que se registra queda a tu nombre.</li>
                    <li>Usá una contraseña que no uses en otros sitios. Si sospechás que alguien la conoce, pedí que la cambien.</li>
                    <li>Cerrá la sesión al terminar, sobre todo en computadoras compartidas, y no marques "Mantener la sesión iniciada" en ellas.</li>
                    <li>Después de varios intentos fallidos el acceso se bloquea unos minutos: es una protección contra quienes intentan adivinar contraseñas.</li>
                    <li>Antes de anular un documento, verificá que sea el correcto: la anulación revierte el stock y las cuotas asociadas.</li>
                </ul>
            </div>
        </section>

        <section id="preguntas" class="box">
            <div class="box-header"><i class="fa fa-question-circle"></i><h3 class="box-title">15. Preguntas frecuentes</h3><a class="zeus-manual__top" href="#contenido"><i class="fa fa-arrow-up"></i> Contenido</a></div>
            <div class="box-body">
                <dl class="zeus-defs">
                    <dt>No veo un módulo en el menú.</dt><dd>Tu grupo no tiene permiso de lectura sobre esa página. Pedíselo al administrador.</dd>
                    <dt>No me deja anular una factura.</dt><dd>Tiene cobros registrados. Anulá primero los cobros en <strong>Cobros</strong>.</dd>
                    <dt>No puedo entregar un material en "Gestionar Materiales".</dt><dd>No hay stock suficiente en ese depósito. Revisá las compras o registrá un ajuste.</dd>
                    <dt>La factura dice "Pendiente de integración con la SIFEN".</dt><dd>Es normal mientras no esté configurada la conexión con la SIFEN; la factura es válida en el sistema.</dd>
                    <dt>El sistema dice que el timbrado agotó su numeración.</dt><dd>Cargá un timbrado nuevo en <strong>Mantenimiento y Seguridad › Timbrado</strong>.</dd>
                </dl>
            </div>
        </section>

    </article>
</div>
@endsection
