@extends('../layout/' . $layout)
@section('subhead')
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Estaciones - </title>
@endsection

@section('subcontent')
<h2 class="intro-y text-lg font-medium mt-10 uppercase">Estaciones</h2>
<div class="grid grid-cols-12 gap-6 mt-5">
  <div class="intro-y col-span-12 flex flex-wrap sm:flex-nowrap items-center mt-2">
    <button class="btn btn-primary shadow-md mr-2" data-tw-toggle="modal" data-tw-target="#add-station-modal">Añadir Estación</button>
  </div>

  <div class="intro-y col-span-12 overflow-auto lg:overflow-visible">
    <table class="table table-report -mt-2">
      <thead>
        <tr class="uppercase">
          <th class="whitespace-nowrap">Nombre</th>
          <th class="whitespace-nowrap">Lat</th>
          <th class="whitespace-nowrap">Lng</th>
          <th class="whitespace-nowrap">Disponibles</th>
          <th class="text-center whitespace-nowrap">Acciones</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($stations as $s)
        <tr class="intro-x">
          <td class="font-medium whitespace-nowrap">{{ $s->name }}</td>
          <td class="whitespace-nowrap">{{ $s->lat }}</td>
          <td class="whitespace-nowrap">{{ $s->lng }}</td>
          <td class="whitespace-nowrap">{{ $s->available_count ?? 0 }}</td>
          <td class="table-report__action w-56">
            <div class="flex justify-center items-center">
              <a class="flex items-center mr-3"
                 onclick="openEditStation({{ $s->id }}, @json($s))"
                 data-tw-toggle="modal" data-tw-target="#edit-station-modal"
                 style="cursor:pointer" title="Editar">
                <i data-lucide="check-square" class="w-4 h-4 mr-1"></i>
              </a>
              <a class="flex items-center text-danger"
                 data-tw-toggle="modal" data-tw-target="#delete-station-modal"
                 onclick="setDeleteStation({{ $s->id }}, '{{ $s->name }}')"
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
<div id="add-station-modal" class="modal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg"><div class="modal-content"><div class="modal-body p-0">
    <div class="modal-header">
      <h5 class="modal-title">Añadir Estación</h5>
      <button type="button" class="btn-close" data-tw-dismiss="modal"></button>
    </div>
    <div class="modal-body">
      <form action="{{ route('stations.store') }}" method="POST">@csrf
        <div class="grid grid-cols-12 gap-4">
          <div class="col-span-12 md:col-span-6">
            <label class="form-label">Nombre</label>
            <input type="text" class="form-control" name="name" required>
          </div>
          <div class="col-span-12 md:col-span-3">
            <label class="form-label">Lat</label>
            <input type="number" step="0.0000001" class="form-control" name="lat">
          </div>
          <div class="col-span-12 md:col-span-3">
            <label class="form-label">Lng</label>
            <input type="number" step="0.0000001" class="form-control" name="lng">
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
<div id="edit-station-modal" class="modal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg"><div class="modal-content"><div class="modal-body p-0">
    <div class="modal-header">
      <h5 class="modal-title">Editar Estación</h5>
      <button type="button" class="btn-close" data-tw-dismiss="modal"></button>
    </div>
    <div class="modal-body">
      <form id="edit-station-form" method="POST">@csrf @method('PUT')
        <div class="grid grid-cols-12 gap-4">
          <div class="col-span-12 md:col-span-6">
            <label class="form-label">Nombre</label>
            <input type="text" class="form-control" name="name" id="edit-station-name" required>
          </div>
          <div class="col-span-12 md:col-span-3">
            <label class="form-label">Lat</label>
            <input type="number" step="0.0000001" class="form-control" name="lat" id="edit-station-lat">
          </div>
          <div class="col-span-12 md:col-span-3">
            <label class="form-label">Lng</label>
            <input type="number" step="0.0000001" class="form-control" name="lng" id="edit-station-lng">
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
<div id="delete-station-modal" class="modal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog"><div class="modal-content"><div class="modal-body p-0">
    <div class="p-5 text-center">
      <i data-lucide="x-circle" class="w-16 h-16 text-danger mx-auto mt-3"></i>
      <div class="text-3xl mt-5">¿Eliminar la estación <span id="station-name">?</span></div>
    </div>
    <div class="px-5 pb-8 text-center">
      <button type="button" class="btn btn-outline-secondary w-24 mr-1" data-tw-dismiss="modal">Cancelar</button>
      <button type="button" class="btn btn-danger w-24" id="delete-station-btn" onclick="deleteStation()">Eliminar</button>
    </div>
  </div></div></div>
</div>

<script>
function openEditStation(id, station){
  const form = document.getElementById('edit-station-form');
  form.setAttribute('action', '{{ route('stations.update', ['id' => ':id']) }}'.replace(':id', id));
  document.getElementById('edit-station-name').value = station.name || '';
  document.getElementById('edit-station-lat').value  = station.lat ?? '';
  document.getElementById('edit-station-lng').value  = station.lng ?? '';
}
function setDeleteStation(id, name){
  document.getElementById('delete-station-btn').dataset.id = id;
  document.getElementById('station-name').innerText = name;
}
function deleteStation(){
  const id = document.getElementById('delete-station-btn').dataset.id;
  const csrf = document.querySelector('meta[name="csrf-token"]').content;
  fetch(`/stations/delete/${id}`, {
    method: 'DELETE',
    headers: {'Content-Type':'application/json','X-CSRF-TOKEN':csrf},
  }).then(r=>{ if(!r.ok) throw new Error(); return r.json(); })
    .then(()=>location.reload())
    .catch(()=>alert('Error al eliminar'));
}
</script>
@endsection
