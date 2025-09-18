@extends('../layout/' . $layout)
@section('subhead')
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Transportes - </title>
@endsection

@section('subcontent')
<h2 class="intro-y text-lg font-medium mt-10 uppercase">Transportes</h2>
<div class="grid grid-cols-12 gap-6 mt-5">
  <div class="intro-y col-span-12 flex flex-wrap sm:flex-nowrap items-center mt-2">
    <button class="btn btn-primary shadow-md mr-2" data-tw-toggle="modal" data-tw-target="#add-transport-modal">Añadir Transporte</button>
  </div>

  <div class="intro-y col-span-12 overflow-auto lg:overflow-visible">
    <table class="table table-report -mt-2">
      <thead>
        <tr class="uppercase">
          <th>CODE</th><th>TIPO</th><th>ESTADO</th><th>ESTACIÓN</th><th class="text-center">ACCIONES</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($transports as $t)
        <tr class="intro-x">
          <td class="font-medium whitespace-nowrap">{{ $t->code }}</td>
          <td class="whitespace-nowrap">{{ strtoupper($t->type) }}</td>
          <td class="whitespace-nowrap">
            <span class="px-2 py-1 rounded {{ $t->status === 'available' ? 'bg-success/20 text-success' : 'bg-warning/20 text-warning' }}">
              {{ $t->status }}
            </span>
          </td>
          <td class="whitespace-nowrap">{{ $t->station?->name }}</td>
          <td class="table-report__action w-56">
            <div class="flex justify-center items-center">
              <a class="flex items-center mr-3"
                 onclick="openEditTransport({{ $t->id }}, @json($t))"
                 data-tw-toggle="modal" data-tw-target="#edit-transport-modal"
                 style="cursor:pointer" title="Editar">
                <i data-lucide="check-square" class="w-4 h-4 mr-1"></i>
              </a>
              <a class="flex items-center text-danger"
                 data-tw-toggle="modal" data-tw-target="#delete-transport-modal"
                 onclick="setDeleteTransport({{ $t->id }}, '{{ $t->code }}')"
                 style="cursor:pointer" title="Eliminar">
                <i data-lucide="trash-2" class="w-4 h-4 mr-1"></i>
              </a>
            </div>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

{{-- Add --}}
<div id="add-transport-modal" class="modal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg"><div class="modal-content"><div class="modal-body p-0">
    <div class="modal-header">
      <h5 class="modal-title">Añadir Transporte</h5>
      <button type="button" class="btn-close" data-tw-dismiss="modal"></button>
    </div>
    <div class="modal-body">
      <form action="{{ route('transports.store') }}" method="POST">@csrf
        <div class="grid grid-cols-12 gap-4">
          <div class="col-span-12 md:col-span-4">
            <label class="form-label">Código</label>
            <input type="text" class="form-control" name="code" required>
          </div>
          <div class="col-span-12 md:col-span-4">
            <label class="form-label">Tipo</label>
            <select class="form-select" name="type" required>
              <option value="bike">Bicicleta</option>
              <option value="escooter">Patineta</option>
            </select>
          </div>
          <div class="col-span-12 md:col-span-4">
            <label class="form-label">Estación</label>
            <select class="form-select" name="station_id" required>
              @foreach($stations as $s)
                <option value="{{ $s->id }}">{{ $s->name }}</option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="mt-5 flex gap-2">
          <button class="btn btn-primary" type="submit">Guardar</button>
          <button type="button" class="btn btn-outline-secondary" data-tw-dismiss="modal">Cancelar</button>
        </div>
      </form>
    </div>
  </div></div></div>
</div>

{{-- Edit --}}
<div id="edit-transport-modal" class="modal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg"><div class="modal-content"><div class="modal-body p-0">
    <div class="modal-header">
      <h5 class="modal-title">Editar Transporte</h5>
      <button type="button" class="btn-close" data-tw-dismiss="modal"></button>
    </div>
    <div class="modal-body">
      <form id="edit-transport-form" method="POST">@csrf @method('PUT')
        <div class="grid grid-cols-12 gap-4">
          <div class="col-span-12 md:col-span-4">
            <label class="form-label">Código</label>
            <input type="text" class="form-control" name="code" id="edit-code" required>
          </div>
          <div class="col-span-12 md:col-span-4">
            <label class="form-label">Tipo</label>
            <select class="form-select" name="type" id="edit-type" required>
              <option value="bike">Bicicleta</option>
              <option value="escooter">Patineta</option>
            </select>
          </div>
          <div class="col-span-12 md:col-span-4">
            <label class="form-label">Estado</label>
            <select class="form-select" name="status" id="edit-status" required>
              <option value="available">Disponible</option>
              <option value="loaned">En préstamo</option>
            </select>
          </div>
          <div class="col-span-12 md:col-span-4">
            <label class="form-label">Estación</label>
            <select class="form-select" name="station_id" id="edit-station_id" required>
              @foreach($stations as $s)
                <option value="{{ $s->id }}">{{ $s->name }}</option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="mt-5 flex gap-2">
          <button class="btn btn-primary" type="submit">Guardar cambios</button>
          <button type="button" class="btn btn-outline-secondary" data-tw-dismiss="modal">Cancelar</button>
        </div>
      </form>
    </div>
  </div></div></div>
</div>

{{-- Delete --}}
<div id="delete-transport-modal" class="modal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog"><div class="modal-content"><div class="modal-body p-0">
    <div class="p-5 text-center">
      <i class="w-16 h-16 text-danger mx-auto mt-3" data-lucide="x-circle"></i>
      <div class="text-3xl mt-5">¿Eliminar el transporte <span id="transport-code">?</span></div>
    </div>
    <div class="px-5 pb-8 text-center">
      <button type="button" class="btn btn-outline-secondary w-24 mr-1" data-tw-dismiss="modal">Cancelar</button>
      <button type="button" class="btn btn-danger w-24" id="delete-transport-btn" onclick="deleteTransport()">Eliminar</button>
    </div>
  </div></div></div>
</div>

<script>
function openEditTransport(id, t){
  const form = document.getElementById('edit-transport-form');
  form.setAttribute('action', '{{ route('transports.update', ['id' => ':id']) }}'.replace(':id', id));
  document.getElementById('edit-code').value = t.code || '';
  document.getElementById('edit-type').value = t.type || 'bike';
  document.getElementById('edit-status').value = t.status || 'available';
  document.getElementById('edit-station_id').value = t.station_id || '';
}
function setDeleteTransport(id, code){
  document.getElementById('delete-transport-btn').dataset.id = id;
  document.getElementById('transport-code').innerText = code;
}
function deleteTransport(){
  const id = document.getElementById('delete-transport-btn').dataset.id;
  const csrf = document.querySelector('meta[name="csrf-token"]').content;
  fetch(`/transports/delete/${id}`, {
    method: 'DELETE',
    headers: {'Content-Type':'application/json','X-CSRF-TOKEN':csrf},
  }).then(r=>{ if(!r.ok) throw new Error(); return r.json(); })
    .then(()=>location.reload())
    .catch(()=>alert('Error al eliminar'));
}
</script>
@endsection
