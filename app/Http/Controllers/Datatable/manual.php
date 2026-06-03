<?php 

public function data(Request $request)
    {
        // Parámetros que envía DataTables
        $draw   = (int) $request->input('draw', 1);
        $start  = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 10);
        $search = trim($request->input('search.value', ''));

        // Columnas visibles en TU tabla (ojo: índice 0 es el checkbox, no ordenable)
        // 0: checkbox (dummy)
        // 1: nombre_estudiante
        // 2: nombre_curso
        // 3: carnet
        // 4: email
        // 5: codigo
        // 6: certificado (thumb HTML)
        // 7: created_at
        // 8: acciones (HTML)
        $orderColIndex = (int) $request->input('order.0.column', 1);
        $orderDir      = $request->input('order.0.dir', 'asc');

        // Mapeo de índice -> columna real en la BD
        $orderableMap = [
            1 => 'nombre_estudiante',
            2 => 'nombre_curso',
            3 => 'carnet',
            4 => 'email',
            5 => 'codigo',
            7 => 'created_at',
        ];
        $orderCol = $orderableMap[$orderColIndex] ?? 'id';

        // Query base (con relación para la miniatura)
        $baseQuery = Certificado::query()->with(['plantilla:id,imagen']);

        $recordsTotal = (clone $baseQuery)->count();

        // filtros específicos
        if ($request->filled('filtro_nombre')) {
          $baseQuery->where('nombre_estudiante', 'like', '%'.$request->filtro_nombre.'%');
        }

        if ($request->filled('filtro_carnet')) {
          $baseQuery->where('carnet', 'like', '%'.$request->filtro_carnet.'%');
        }

        if ($request->filled('filtro_email')) {
          $baseQuery->where('email', 'like', '%'.$request->filtro_email.'%');
        }

        if ($request->filled('filtro_codigo')) {
          $baseQuery->where('codigo', 'like', '%'.$request->filtro_codigo.'%');
        }

        $recordsFiltered = (clone $baseQuery)->count();

        // Orden y paginación
        $rows = $baseQuery
            ->orderBy($orderCol, $orderDir)
            ->skip($start)
            ->take($length)
            ->get();

        // Construcción de datos para el front
        $data = $rows->map(function ($c) {
            $img = $c->plantilla?->imagen ? asset('storage/'.$c->plantilla->imagen) : '';
            $plantillaUrl = $c->plantilla ? route('certificados.test', ['plantilla' => $c->plantilla->id]) : '#';

            $thumbHtml = '
                <div class="d-flex">
                  <div class="usr-img-frame me-2 rounded-circle">
                    <a href="'.$plantillaUrl.'" target="_blank">
                      <img alt="avatar" class="img-fluid rounded-circle"
                           style="width:38px;height:38px;object-fit:contain" src="'.$img.'">
                    </a>
                  </div>
                </div>';

            $sendUrl = route('certificados.smtp.sendEmail', ['certificado' => $c->id]);
            $editUrl = route('certificados.edit',        ['certificado' => $c->id]);
            $delUrl  = route('certificados.destroy',     ['certificado' => $c->id]);

            $acciones = '
              <div class="row"><div class="col-sm-12 d-flex">

                <form method="POST" action="'.$sendUrl.'">
                  '.csrf_field().'
                  <button onclick="return confirm(\'¿Seguro que quieres enviar el certificado al correo?: '.$c->email.'\')"
                          class="badge badge-light-secondary text-start me-2 action-edit" type="submit">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" class="feather feather-send">
                      <line x1="22" y1="2" x2="11" y2="13"></line>
                      <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                    </svg>
                  </button>
                </form>

                <a class="badge badge-light-primary text-start me-2 action-edit" href="'.$editUrl.'">
                  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                       viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                       stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit-3">
                    <path d="M12 20h9"></path>
                    <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path>
                  </svg>
                </a>

                <form method="POST" action="'.$delUrl.'">
                  '.csrf_field().method_field('DELETE').'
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

              </div></div>';

            return [
                // índice 0 es el checkbox (lo genera el front), por eso no lo mandamos
                'nombre_estudiante' => $c->nombre_estudiante,
                'nombre_curso'      => $c->nombre_curso,
                'carnet'            => $c->carnet,
                'email'             => $c->email,
                'codigo'            => $c->codigo,
                'certificado'       => $thumbHtml,
                'created_at'        => $c->created_at?->format('Y-m-d H:i'),
                'acciones'          => $acciones,
            ];
        });

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data'            => $data,
        ]);
    }