{{-- resources/views/certificados/index.blade.php --}}
@extends('main-1.layouts.app')

@section('title', 'Certificados')

@push('styles')
    <link rel="stylesheet" type="text/css" href="{{ asset('plugins/src/table/datatable/datatables.css') }}">
    @Vite('resources/src/plugins/css/dark/table/datatable/dt-global_style.css')
    @Vite('resources/src/assets/css/dark/apps/invoice-list.css')
    @Vite('resources/src/plugins/css/light/table/datatable/dt-global_style.css')
    @Vite('resources/src/assets/css/light/apps/invoice-list.css')
    @Vite('resources/src/assets/css/dark/elements/alert.css')
    @Vite('resources/src/assets/css/light/elements/alert.css')

    @Vite('resources/src/plugins/css/light/table/datatable/custom_dt_miscellaneous.css')
    @Vite('resources/src/plugins/css/dark/table/datatable/custom_dt_miscellaneous.css')
@endpush

@section('content')
    <div class="col-xl-12 col-lg-12 col-sm-12 layout-top-spacing layout-spacing">
        @if (session('success'))
            <div class="alert alert-light-success alert-dismissible fade show border-0 mb-4" role="alert" id="alert-div">
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"> <svg
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="feather feather-x close" data-bs-dismiss="alert">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg> </button> <strong id="type-strong">ÉXITO</strong>
                <span id="remaining-span">{{ session('success') }}</span>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-light-danger alert-dismissible fade show border-0 mb-4" role="alert" id="alert-div">
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"> <svg
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="feather feather-x close" data-bs-dismiss="alert">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg> </button> <strong id="type-strong">ERROR</strong>
                <span id="remaining-span">{{ session('error') }}</span>
            </div>
        @endif

        <div class="widget-content widget-content-area br-8">
            <div class="table-wrapper">
                

        <div class="col-xl-12 ">
          <div class="statbox widget box box-shadow">
              <div class="widget-header">
                    <div class="col-xl-12 col-md-12 col-sm-12 col-12">
                        <h4>Buscar por...</h4>
                    </div>
              </div>
        </div>
        <div class="col-xl-12 col-lg-12 col-sm-12 ">  
          <div class="widget-content widget-content-area">
              <div class="row">
                  <form id="form">
                      @csrf
                      <div class="px-2 py-2 gx-2 gy-3">
                          <div class="row ">
                              <div class="col-12 col-md-2">
                                  <input id="filtro-nombre" name="nombre" type="text" placeholder="Nombre..."
                                      class="form-control form-control-sm" required>
                              </div>
                              <div class="col-12 col-md-2">
                                  <input id="filtro-carnet" name="carnet" type="text" placeholder="carnet..."
                                      class="form-control form-control-sm" required>
                              </div>
                              <div class="col-12 col-md-2">
                                  <input id="filtro-email" name="email" type="text" placeholder="email..." 
                                      class="form-control form-control-sm" required>
                              </div>
                              <div class="col-12 col-md-2">
                                  <input id="filtro-codigo" name="codigo" type="text" placeholder="codigo..." 
                                      class="form-control form-control-sm" required>
                              </div>
                              <div class="col-12 col-md-3">
                                  {{-- <x-forms.select id="sucursal" name="sucursal" :object="$sucursales" labelField="nombre" --}}
                                      {{-- -> es el nombre de la columna el labelField--}} 
                              </div>
                          </div>
                      </div>
                  </form>
              </div>
          </div>
        </div>
    </div>
</div>

                <table id="invoice-list" class="table dt-table-hover" style="width:100%">
                    <thead>
                        <tr>
                            <th class="checkbox-column"> ID </th>
                            <th>Nombre</th>
                            <th>Curso</th>
                            <th>Carnet</th>
                            <th>Correo</th>
                            <th>CÓDIGO</th>
                            <th>Certificado</th>
                            <th>Creado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody> {{-- <-- SIN @foreach --}}
                </table>
            </div>
        </div>
    </div>
    </div>
@endsection

@push('scripts')
    {{-- Orden correcto de scripts --}}
    <script src="{{ asset('plugins/jquery.3.7.1.js') }}"></script>
    <script src="{{ asset('plugins/src/table/datatable/datatables.js') }}"></script>
    <script src="{{ asset('plugins/src/table/datatable/button-ext/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('plugins/src/table/datatable/button-ext/jszip.min.js') }}"></script>
    <script src="{{ asset('plugins/src/table/datatable/button-ext/buttons.html5.min.js') }}"></script>
    <script src="{{ asset('plugins/src/table/datatable/button-ext/buttons.print.min.js') }}"></script>

    <script>
        (function() {
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            const table = $('#invoice-list').DataTable({
                processing: true,
                serverSide: true,
                deferRender: true,
                ajax: {
                    url: '{{ route('certificados.data') }}',
                    type: 'GET',
                    data: function(d) {
                        d.filtro_nombre = $('#filtro-nombre').val();
                        d.filtro_carnet = $('#filtro-carnet').val();
                        d.filtro_email = $('#filtro-email').val();
                        d.filtro_codigo = $('#filtro-codigo').val();
                    }
                },
                dom: "<'inv-list-top-section'<'row'<'col-sm-12 col-md-6 d-flex justify-content-md-start justify-content-center'l<'dt-action-buttons align-self-center'B>>" +
                    "<'col-sm-12 col-md-6 d-flex justify-content-md-end justify-content-center mt-md-0 mt-3'f<'toolbar align-self-center'>>>>" +
                    "<'table-responsive'tr>" +
                    "<'inv-list-bottom-section d-sm-flex justify-content-sm-between text-center'<'inv-list-pages-count mb-sm-0 mb-3'i><'inv-list-pagination'p>>",
                "dom": "<'row d-flex p-3 justify-content-between align-items-center'" +
                // Lado izquierdo
                "<'col-md-6 d-flex align-items-center justify-content-start gap-2'B>" +
                // Lado derecho
                "<'col-md-6 d-md-flex align-items-center justify-content-end gap-2'<'delete-btn'><'length-selector'l><'search-box'f>>>" +
                // Tabla
                "<'table-responsive'tr>" +
                // Controles de navegación y paginación
                "<'row align-items-center'" +
                "<'col-sm-12 col-md-5'i>" +
                "<'col-sm-12 col-md-7 d-flex justify-content-end'p>>",
            buttons: [
                    {
                    className: 'btn btn-primary ',
                    text: '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-plus"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg> Crear nuevo',
                    action: function(){
                        window.location.href = '{{ route('certificados.create') }}';
                    },   
                  },
                    {
                        extend: 'copy',
                        className: 'btn btn-dark btn-sm',
                        text: '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-copy"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg> Copiar',
                        exportOptions: {
                        columns: ':not(:first-child):not(:last-child)'
                        }
                    },
                    {
                        extend: 'csv',
                        className: 'btn btn-dark btn-sm',
                        text: '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-file"><path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"></path><polyline points="13 2 13 9 20 9"></polyline></svg> CSV',
                        exportOptions: {
                        columns: ':not(:first-child):not(:last-child)'
                        }
                    },
                    {
                        extend: 'excel',
                        className: 'btn btn-dark btn-sm',
                        text: '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-file"><path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"></path><polyline points="13 2 13 9 20 9"></polyline></svg> Excel',
                        exportOptions: {
                        columns: ':not(:first-child):not(:last-child)'
                        }
                    },
                    {
                        extend: 'print',
                        className: 'btn btn-dark btn-sm',
                        text: '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-printer"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg> Imprimir',
                        exportOptions: {
                        columns: ':not(:first-child):not(:last-child)'
                        },
                        customize: function (win) {
                            // Ajustar autoWidth para impresión
                            $(win.document.body).find('table').css({
                                'width': 'auto', // Forzar el ancho automático
                                'table-layout': 'auto' // Evitar layouts predefinidos
                            });
                        }
                    },
                    
                ],
            "oLanguage": {
                "oPaginate": {
                    "sPrevious": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>',
                    "sNext": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>'
                },
                "sInfo": "Mostrando página _PAGE_ de _PAGES_",
                "sSearch": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>',
                "sSearchPlaceholder": "Buscar...",
                "sLengthMenu": "Resultados :  _MENU_",
                "sEmptyTable": "No hay datos disponibles", // Mensaje cuando la tabla está vacía
                "sZeroRecords": "No se encontraron registros coincidentes", // Mensaje cuando no hay registros que coincidan
                "sInfoEmpty": "Mostrando 0 a 0 de 0 entradas", // Cuando no hay datos
                "sInfoFiltered": "(filtrado de _MAX_ entradas totales)", // Filtrado de los datos
            },
                lengthMenu: [10, 20, 50, 100],
                pageLength: 10,
                order: [
                    [6, 'desc']
                ], // por created_at
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'nombre_estudiante',
                        name: 'nombre_estudiante'
                    },
                    {
                        data: 'nombre_curso_id',
                        name: 'nombre_curso_id'
                    },
                    {
                        data: 'carnet',
                        name: 'carnet'
                    },
                    {
                        data: 'email',
                        name: 'email'
                    },
                    {
                        data: 'codigo',
                        name: 'codigo'
                    },
                    {
                        data: 'thumb_url',
                        orderable: false,
                        searchable: false,
                        render: (url, type, row) => {
                            if (!url) return '';
                            const href = row.plantilla_show_url || '#';
                            return `
            <a href="${href}" target="_blank" class="d-inline-flex align-items-center">
              <img src="${url}" alt="cert" class="rounded-circle" style="width:38px;height:38px;object-fit:contain">
            </a>`;
                        }
                    },
                    {
                        data: 'created_at',
                        name: 'created_at',
                        render: d => d ? new Date(d).toLocaleString() : ''
                    },
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: (_, __, row) => {
                            let csrfToken = '@csrf'
                            return `
          <div class="row"><div class="col-sm-12 d-flex">
            <form method="POST" action="${row.send_url}">
              <input type="hidden" name="_token" value="${csrf}" autocomplete="off">
              <button onclick="return confirm('¿Seguro que quieres enviar el certificado al correo?: ${row.email}')"
                      class="badge badge-light-secondary text-start me-2 action-edit" type="submit">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                      viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                      stroke-linecap="round" stroke-linejoin="round" class="feather feather-send">
                  <line x1="22" y1="2" x2="11" y2="13"></line>
                  <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                </svg>
              </button>
            </form>

            <a class="badge badge-light-primary text-start me-2 action-edit" href="${row.edit_url}">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit-3">
                <path d="M12 20h9"></path>
                <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path>
              </svg>
            </a>

            <form method="POST" action="${row.delete_url}">
              <input type="hidden" name="_token" value="${csrf}" autocomplete="off">
              <input type="hidden" name="_method" value="DELETE">
              <button class="badge badge-light-danger text-start action-delete" type="submit"
                      onclick="return confirm(\'Estás seguro?\')">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                      viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                      stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash">
                  <polyline points="3 6 5 6 21 6"></polyline>
                  <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4
                            a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                </svg>
              </button>
            </form>
          </div>
          `
                        }
                    }
                ]
            });

            // Filtros → redraw
            $('#filtro-nombre, #filtro-carnet, #filtro-email, #filtro-codigo')
                .on('keyup change', () => table.draw());

            // Acciones (delegado)
            document.addEventListener('click', async (e) => {
                const btn = e.target.closest('[data-action]');
                if (!btn) return;

                const action = btn.dataset.action;
                const url = btn.dataset.url;
                if (!url) return;

                if (action === 'send') {
                    if (!confirm('¿Enviar certificado a este correo?')) return;
                    await http(url, {
                        method: 'POST'
                    });
                    table.ajax.reload(null, false);
                }

                if (action === 'delete') {
                    if (!confirm('¿Eliminar este registro?')) return;
                    // En Laravel, si es ruta DELETE, puedes llamar DELETE directo; si exige spoofing, usa POST con _method=DELETE
                    await http(url, {
                        method: 'DELETE'
                    }).catch(async () => {
                        await http(url, {
                            method: 'POST',
                            body: {
                                _method: 'DELETE'
                            }
                        });
                    });
                    table.ajax.reload(null, false);
                }
            });

            async function http(url, {
                method = 'GET',
                body = null
            } = {}) {
                const headers = {
                    'X-Requested-With': 'XMLHttpRequest'
                };
                if (method !== 'GET') headers['X-CSRF-TOKEN'] = csrf;

                let payload = {
                    method,
                    headers
                };
                if (body) {
                    // Enviar como form si hay _method; si prefieres JSON cambia Content-Type
                    const form = new FormData();
                    Object.entries(body).forEach(([k, v]) => form.append(k, v));
                    payload.body = form;
                }

                const res = await fetch(url, payload);
                if (!res.ok) {
                    const text = await res.text();
                    throw new Error(text || res.statusText);
                }
                return res.headers.get('content-type')?.includes('application/json') ? res.json() : res.text();
            }
        })();
    </script>
@endpush
