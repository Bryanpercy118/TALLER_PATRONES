@extends('../layout/' . $layout)

@section('subhead')
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Gestión de Tarifas - </title>
@endsection

@section('subcontent')
<h2 class="intro-y text-lg font-medium mt-10 uppercase">Gestión de Tarifas</h2>

{{-- Flash --}}
@if(session('success'))
  <div class="alert alert-success-soft mt-5">{{ session('success') }}</div>
@endif
@if(session('error'))
  <div class="alert alert-danger-soft mt-5">{{ session('error') }}</div>
@endif
@if ($errors->any())
  <div class="alert alert-danger-soft mt-5">
    <div class="font-medium">Revisa los errores:</div>
    <ul class="mt-2 ml-5 list-disc">
      @foreach ($errors->all() as $error)
        <li class="mt-1">{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<div class="grid grid-cols-12 gap-6 mt-5">
  <div class="intro-y col-span-12 flex flex-wrap sm:flex-nowrap items-center mt-2">
    <button class="btn btn-primary shadow-md mr-2" data-tw-toggle="modal" data-tw-target="#add-tariff-modal">
      Nueva Tarifa
    </button>
  </div>

  {{-- Tabla --}}
  <div class="intro-y col-span-12 overflow-auto lg:overflow-visible">
    <table class="table table-report -mt-2">
      <thead>
        <tr class="uppercase">
          <th>TIPO</th>
          <th>COP/MIN</th>
          <th>TOPE DIARIO</th>
          <th>VIGENCIA</th>
          <th>ACTIVA</th>
          <th class="text-center">ACCIONES</th>
        </tr>
      </thead>
      <tbody>
        @forelse($tariffs as $t)
        <tr class="intro-x">
          <td class="whitespace-nowrap">{{ strtoupper($t->transport_type) }}</td>
          <td class="whitespace-nowrap">{{ number_format($t->per_min, 0) }} COP</td>
          <td class="whitespace-nowrap">{{ $t->daily_cap ? number_format($t->daily_cap, 0) . ' COP' : '—' }}</td>
          <td class="whitespace-nowrap">
            {{ $t->starts_at ? \Illuminate\Support\Carbon::parse($t->starts_at)->format('Y-m-d') : '—' }}
            —
            {{ $t->ends_at ? \Illuminate\Support\Carbon::parse($t->ends_at)->format('Y-m-d') : '—' }}
          </td>
          <td class="whitespace-nowrap">
            <span class="px-2 py-1 rounded {{ $t->active ? 'bg-success/20 text-success' : 'bg-danger/20 text-danger' }}">
              {{ $t->active ? 'Sí' : 'No' }}
            </span>
          </td>
          <td class="table-report__action w-56">
            <div class="flex justify-center items-center">
              <a class="flex items-center mr-3"
                 data-tw-toggle="modal" data-tw-target="#edit-tariff-modal"
                 onclick="openEditTariff({{ $t->id }}, @json($t))"
                 style="cursor:pointer" title="Editar">
                <i data-lucide="check-square" class="w-4 h-4 mr-1"></i>
              </a>
              <a class="flex items-center text-danger"
                 data-tw-toggle="modal" data-tw-target="#delete-tariff-modal"
                 onclick="setDeleteTariff({{ $t->id }})"
                 style="cursor:pointer" title="Eliminar">
                <i data-lucide="trash-2" class="w-4 h-4 mr-1"></i>
              </a>
            </div>
          </td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-center text-slate-500 py-6">No hay tarifas configuradas</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

{{-- ADD TARIFF --}}
<div id="add-tariff-modal" class="modal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg"><div class="modal-content"><div class="modal-body p-0">
    <div class="modal-header">
      <h5 class="modal-title">Nueva Tarifa</h5>
      <button type="button" class="btn-close" data-tw-dismiss="modal"></button>
    </div>
    <div class="modal-body">
      <form action="{{ route('tariffs.store') }}" method="POST">@csrf
        <div class="grid grid-cols-12 gap-4">
          <div class="col-span-12 md:col-span-4">
            <label class="form-label">Tipo de transporte</label>
            <select class="form-select" name="transport_type" required>
              <option value="bike">Bicicleta</option>
              <option value="escooter">Patineta</option>
            </select>
          </div>

          <div class="col-span-12 md:col-span-4">
            <label class="form-label">COP por minuto</label>
            <input type="number" min="1" class="form-control" name="per_min" required>
          </div>

          <div class="col-span-12 md:col-span-4">
            <label class="form-label">Tope diario (opcional)</label>
            <input type="number" min="0" class="form-control" name="daily_cap" placeholder="0 o vacío">
          </div>

          <div class="col-span-12 md:col-span-4">
            <label class="form-label">Vigencia desde</label>
            <input type="date" class="form-control" name="starts_at">
          </div>

          <div class="col-span-12 md:col-span-4">
            <label class="form-label">Vigencia hasta</label>
            <input type="date" class="form-control" name="ends_at">
          </div>

          <div class="col-span-12 md:col-span-4">
            <label class="form-label">Activa</label>
            <select class="form-select" name="active" required>
              <option value="1">Sí</option>
              <option value="0">No</option>
            </select>
          </div>
        </div>

        <div class="mt-5 flex gap-2">
          <button type="submit" class="btn btn-primary">Guardar</button>
          <button type="button" class="btn btn-outline-secondary" data-tw-dismiss="modal">Cancelar</button>
        </div>
      </form>
    </div>
  </div></div></div>
</div>

{{-- EDIT TARIFF --}}
<div id="edit-tariff-modal" class="modal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg"><div class="modal-content"><div class="modal-body p-0">
    <div class="modal-header">
      <h5 class="modal-title">Editar Tarifa</h5>
      <button type="button" class="btn-close" data-tw-dismiss="modal"></button>
    </div>
    <div class="modal-body">
      <form id="edit-tariff-form" method="POST">@csrf @method('PUT')
        <div class="grid grid-cols-12 gap-4">
          <div class="col-span-12 md:col-span-4">
            <label class="form-label">Tipo de transporte</label>
            <select class="form-select" name="transport_type" id="edit-transport_type" required>
              <option value="bike">Bicicleta</option>
              <option value="escooter">Patineta</option>
            </select>
          </div>

          <div class="col-span-12 md:col-span-4">
            <label class="form-label">COP por minuto</label>
            <input type="number" min="1" class="form-control" name="per_min" id="edit-per_min" required>
          </div>

          <div class="col-span-12 md:col-span-4">
            <label class="form-label">Tope diario (opcional)</label>
            <input type="number" min="0" class="form-control" name="daily_cap" id="edit-daily_cap" placeholder="0 o vacío">
          </div>

          <div class="col-span-12 md:col-span-4">
            <label class="form-label">Vigencia desde</label>
            <input type="date" class="form-control" name="starts_at" id="edit-starts_at">
          </div>

          <div class="col-span-12 md:col-span-4">
            <label class="form-label">Vigencia hasta</label>
            <input type="date" class="form-control" name="ends_at" id="edit-ends_at">
          </div>

          <div class="col-span-12 md:col-span-4">
            <label class="form-label">Activa</label>
            <select class="form-select" name="active" id="edit-active" required>
              <option value="1">Sí</option>
              <option value="0">No</option>
            </select>
          </div>
        </div>

        <div class="mt-5 flex gap-2">
          <button type="submit" class="btn btn-primary">Guardar cambios</button>
          <button type="button" class="btn btn-outline-secondary" data-tw-dismiss="modal">Cancelar</button>
        </div>
      </form>
    </div>
  </div></div></div>
</div>

{{-- DELETE TARIFF --}}
<div id="delete-tariff-modal" class="modal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog"><div class="modal-content"><div class="modal-body p-0">
    <div class="p-5 text-center">
      <i class="w-16 h-16 text-danger mx-auto mt-3" data-lucide="x-circle"></i>
      <div class="text-3xl mt-5">¿Eliminar tarifa?</div>
    </div>
    <div class="px-5 pb-8 text-center">
      <button type="button" class="btn btn-outline-secondary w-24 mr-1" data-tw-dismiss="modal">Cancelar</button>
      <button type="button" class="btn btn-danger w-24" id="delete-tariff-btn" onclick="deleteTariff()">Eliminar</button>
    </div>
  </div></div></div>
</div>

{{-- SCRIPTS --}}
<script>
function openEditTariff(id, t) {
  const form = document.getElementById('edit-tariff-form');
  form.setAttribute('action', '{{ route('tariffs.update', ['tariff' => ':id']) }}'.replace(':id', id));

  document.getElementById('edit-transport_type').value = t.transport_type || 'bike';
  document.getElementById('edit-per_min').value       = t.per_min ?? '';
  document.getElementById('edit-daily_cap').value     = t.daily_cap ?? '';
  document.getElementById('edit-starts_at').value     = t.starts_at ?? '';
  document.getElementById('edit-ends_at').value       = t.ends_at ?? '';
  document.getElementById('edit-active').value        = t.active ? '1' : '0';
}

function setDeleteTariff(id){
  document.getElementById('delete-tariff-btn').dataset.id = id;
}

function deleteTariff(){
  const id = document.getElementById('delete-tariff-btn').dataset.id;
  const csrf = document.querySelector('meta[name="csrf-token"]').content;

  fetch('{{ url('/tariffs') }}/' + id, {
    method: 'DELETE',
    headers: {'Content-Type':'application/json','X-CSRF-TOKEN': csrf},
  })
  .then(r => { if(!r.ok) throw new Error(); return r.json(); })
  .then(() => location.reload())
  .catch(() => alert('Error al eliminar tarifa'));
}
</script>
@endsection
