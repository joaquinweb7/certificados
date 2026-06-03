<?php


use Yajra\DataTables\Facades\DataTables;

public function data(Request $request)
{
    // Query base (con relación para la miniatura)
    $baseQuery = Certificado::query()->with(['plantilla:id,imagen']);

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

    return DataTables::of($baseQuery)
        ->editColumn('certificado', function ($c) {
            $img = $c->plantilla?->imagen ? asset('storage/'.$c->plantilla->imagen) : '';
            $plantillaUrl = $c->plantilla ? route('certificados.test', ['plantilla' => $c->plantilla->id]) : '#';

            return '
                <div class="d-flex">
                  <div class="usr-img-frame me-2 rounded-circle">
                    <a href="'.$plantillaUrl.'" target="_blank">
                      <img alt="avatar" class="img-fluid rounded-circle"
                           style="width:38px;height:38px;object-fit:contain" src="'.$img.'">
                    </a>
                  </div>
                </div>';
        })
        ->editColumn('created_at', fn($c) => $c->created_at?->format('Y-m-d H:i'))
        ->addColumn('acciones', function ($c) {
            $sendUrl = route('certificados.smtp.sendEmail', ['certificado' => $c->id]);
            $editUrl = route('certificados.edit', ['certificado' => $c->id]);
            $delUrl  = route('certificados.destroy', ['certificado' => $c->id]);

            return '
              <div class="row"><div class="col-sm-12 d-flex">

                <form method="POST" action="'.$sendUrl.'">
                  '.csrf_field().'
                  <button onclick="return confirm(\'¿Seguro que quieres enviar el certificado al correo?: '.$c->email.'\')"
                          class="badge badge-light-secondary text-start me-2 action-edit" type="submit">
                    <i class="feather feather-send"></i>
                  </button>
                </form>

                <a class="badge badge-light-primary text-start me-2 action-edit" href="'.$editUrl.'">
                  <i class="feather feather-edit-3"></i>
                </a>

                <form method="POST" action="'.$delUrl.'">
                  '.csrf_field().method_field('DELETE').'
                  <button class="badge badge-light-danger text-start action-delete" type="submit"
                          onclick="return confirm(\'Estás seguro?\')">
                    <i class="feather feather-trash"></i>
                  </button>
                </form>

              </div></div>';
        })
        ->rawColumns(['certificado', 'acciones']) // para que no escape el HTML
        ->make(true);
}
