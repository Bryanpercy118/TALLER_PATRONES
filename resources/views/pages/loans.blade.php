@extends('../layout/' . $layout)

@section('subhead')
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Préstamos - </title>
@endsection

@section('subcontent')
<h2 class="intro-y text-lg font-medium mt-10 uppercase">Préstamos</h2>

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
    <button class="btn btn-primary shadow-md mr-2" data-tw-toggle="modal" data-tw-target="#add-loan-modal" id="btn-open-add">Nuevo Préstamo</button>

    {{-- Botón que abre el modal y carga disponibilidad vía AJAX --}}
    <button class="btn btn-outline-secondary" data-tw-toggle="modal" data-tw-target="#availability-modal" onclick="openAvailabilityModal()">
      Disponibilidad
    </button>
  </div>

  <div class="intro-y col-span-12 overflow-auto lg:overflow-visible">
    <table class="table table-report -mt-2">
      <thead>
        <tr class="uppercase">
          <th>USUARIO</th>
          <th>TRANSPORTE</th>
          <th>ORIGEN</th>
          <th>DESTINO</th>
          <th>INICIO</th>
          <th>FIN</th>
          <th>MIN</th>
          <th>COSTO</th>
          <th>ESTADO</th>
          <th class="text-center">ACCIONES</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($loans as $l)
        <tr class="intro-x">
          <td class="whitespace-nowrap">{{ $l->user?->name }}</td>
          <td class="whitespace-nowrap">{{ $l->transport?->code }} ({{ $l->transport?->type }})</td>
          <td class="whitespace-nowrap">{{ $l->originStation?->name }}</td>
          <td class="whitespace-nowrap">{{ $l->destinationStation?->name }}</td>
          <td class="whitespace-nowrap">{{ optional($l->started_at)->format('Y-m-d H:i') }}</td>
          <td class="whitespace-nowrap">{{ optional($l->ended_at)->format('Y-m-d H:i') }}</td>
          <td class="whitespace-nowrap">{{ $l->duration_minutes }}</td>
          <td class="whitespace-nowrap">{{ $l->cost ? number_format($l->cost, 0) . ' COP' : '—' }}</td>
          <td class="whitespace-nowrap">
            <span class="px-2 py-1 rounded {{ $l->status === 'open' ? 'bg-warning/20 text-warning' : 'bg-success/20 text-success' }}">
              {{ strtoupper($l->status) }}
            </span>
          </td>
          <td class="table-report__action w-56">
            <div class="flex justify-center items-center">
              @if($l->status === 'open')
              <a class="flex items-center mr-3"
                 onclick="openCloseLoan({{ $l->id }})"
                 data-tw-toggle="modal" data-tw-target="#close-loan-modal"
                 style="cursor:pointer" title="Cerrar préstamo">
                <i data-lucide="check-square" class="w-4 h-4 mr-1"></i>
              </a>
              @endif
              <a class="flex items-center text-danger"
                 data-tw-toggle="modal" data-tw-target="#delete-loan-modal"
                 onclick="setDeleteLoan({{ $l->id }})"
                 style="cursor:pointer" title="Eliminar">
                <i data-lucide="trash-2" class="w-4 h-4 mr-1"></i>
              </a>
            </div>
          </td>
        </tr>
        @empty
        <tr><td colspan="10" class="text-center text-slate-500 py-6">No hay préstamos</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

{{-- ADD LOAN --}}
<div id="add-loan-modal" class="modal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg"><div class="modal-content"><div class="modal-body p-0">
    <div class="modal-header">
      <h5 class="modal-title">Nuevo Préstamo</h5>
      <button type="button" class="btn-close" data-tw-dismiss="modal"></button>
    </div>
    <div class="modal-body">
      <form action="{{ route('loans.store') }}" method="POST">@csrf
        <div class="grid grid-cols-12 gap-4">
          <div class="col-span-12 md:col-span-4">
            <label class="form-label">Usuario</label>
            <select class="form-select" name="user_id" required>
              @foreach($users as $u)
                <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
              @endforeach
            </select>
          </div>
          <div class="col-span-12 md:col-span-4">
            <label class="form-label">Transporte</label>
            <select class="form-select" name="transport_id" id="new-transport" required>
              @foreach($availableTransports as $t)
                <option value="{{ $t->id }}">{{ $t->code }} ({{ $t->type }}) - {{ $t->station?->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-span-12 md:col-span-4">
            <label class="form-label">Estación Origen</label>
            <select class="form-select" name="origin_station_id" required>
              @foreach($stations as $s)
                <option value="{{ $s->id }}">{{ $s->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-span-12 md:col-span-4">
            <label class="form-label">Estación Destino (opcional)</label>
            <select class="form-select" name="destination_station_id">
              <option value="">—</option>
              @foreach($stations as $s)
                <option value="{{ $s->id }}">{{ $s->name }}</option>
              @endforeach
            </select>
          </div>

          {{-- ===== TIEMPO ESTIMADO + COSTO ===== --}}
          <div class="col-span-12 md:col-span-4">
            <label class="form-label">Tiempo estimado</label>
            <div class="flex gap-2">
              <input type="number" min="1" value="30" class="form-control" id="estimate-quantity">
              <select class="form-select w-32" id="estimate-unit">
                <option value="minutes" selected>Min</option>
                <option value="hours">Horas</option>
                <option value="days">Días</option>
              </select>
            </div>
            <small class="text-slate-500">Solo para mostrar el costo antes de abrir.</small>
          </div>

          <div class="col-span-12 md:col-span-8">
            <label class="form-label">Costo estimado</label>
            <div id="estimate-box" class="p-3 rounded bg-slate-100 dark:bg-darkmode-200">
              <div><b>Total:</b> <span id="estimate-cost">—</span></div>
              <div class="text-xs text-slate-600 mt-1" id="estimate-details"></div>
            </div>
          </div>
          {{-- ==================================== --}}
        </div>
        <div class="mt-5 flex gap-2">
          <button class="btn btn-primary" type="submit">Abrir préstamo</button>
          <button type="button" class="btn btn-outline-secondary" data-tw-dismiss="modal">Cancelar</button>
        </div>
      </form>
    </div>
  </div></div></div>
</div>

{{-- CLOSE LOAN --}}
<div id="close-loan-modal" class="modal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg"><div class="modal-content"><div class="modal-body p-0">
    <div class="modal-header">
      <h5 class="modal-title">Cerrar Préstamo</h5>
      <button type="button" class="btn-close" data-tw-dismiss="modal"></button>
    </div>
    <div class="modal-body">
      <form id="close-loan-form" method="POST">@csrf
        <div class="grid grid-cols-12 gap-4">
          <div class="col-span-12 md:col-span-6">
            <label class="form-label">Estación Destino</label>
            <select class="form-select" name="destination_station_id" id="close-destination" required>
              @foreach($stations as $s)
                <option value="{{ $s->id }}">{{ $s->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-span-12 md:col-span-6">
            <label class="form-label">Fecha fin (opcional)</label>
            <input type="datetime-local" class="form-control" name="ended_at">
          </div>
        </div>
        <div class="mt-5 flex gap-2">
          <button class="btn btn-primary" type="submit">Cerrar y cobrar</button>
          <button type="button" class="btn btn-outline-secondary" data-tw-dismiss="modal">Cancelar</button>
        </div>
      </form>
    </div>
  </div></div></div>
</div>

{{-- DELETE LOAN --}}
<div id="delete-loan-modal" class="modal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog"><div class="modal-content"><div class="modal-body p-0">
    <div class="p-5 text-center">
      <i class="w-16 h-16 text-danger mx-auto mt-3" data-lucide="x-circle"></i>
      <div class="text-3xl mt-5">¿Eliminar préstamo?</div>
    </div>
    <div class="px-5 pb-8 text-center">
      <button type="button" class="btn btn-outline-secondary w-24 mr-1" data-tw-dismiss="modal">Cancelar</button>
      <button type="button" class="btn btn-danger w-24" id="delete-loan-btn" onclick="deleteLoan()">Eliminar</button>
    </div>
  </div></div></div>
</div>

{{-- AVAILABILITY (MODAL + AJAX) --}}
<div id="availability-modal" class="modal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg"><div class="modal-content"><div class="modal-body p-0">
    <div class="modal-header">
      <h5 class="modal-title">Disponibilidad por estación</h5>
      <button type="button" class="btn-close" data-tw-dismiss="modal"></button>
    </div>
    <div class="modal-body">

      {{-- Filtros dentro del modal --}}
      <div class="grid grid-cols-12 gap-4 mb-4">
        <div class="col-span-12 md:col-span-6">
          <label class="form-label">Estación</label>
          <select class="form-select" id="availability-station">
            @foreach($stations as $s)
              <option value="{{ $s->id }}">{{ $s->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-span-12 md:col-span-6">
          <label class="form-label">Tipo</label>
          <select class="form-select" id="availability-type">
            <option value="">Todos</option>
            <option value="bike">Bicicleta</option>
            <option value="escooter">Patineta</option>
          </select>
        </div>
      </div>

      <div class="mb-3">
        <button class="btn btn-primary" onclick="fetchAvailability()">Consultar</button>
      </div>

      <div class="intro-y col-span-12 overflow-auto lg:overflow-visible">
        <table class="table table-report -mt-2">
          <thead>
            <tr class="uppercase">
              <th>CODE</th>
              <th>TIPO</th>
              <th>ESTACIÓN</th>
            </tr>
          </thead>
          <tbody id="availability-tbody">
            <tr><td colspan="3" class="text-slate-500 text-center py-4">Sin datos. Usa “Consultar”.</td></tr>
          </tbody>
        </table>
      </div>

    </div>
  </div></div></div>
</div>

{{-- SCRIPTS --}}
<script>
function openCloseLoan(id){
  const form = document.getElementById('close-loan-form');
  form.setAttribute('action', '{{ route('loans.close', ['id' => ':id']) }}'.replace(':id', id));
}

function setDeleteLoan(id){
  document.getElementById('delete-loan-btn').dataset.id = id;
}

function deleteLoan(){
  const id = document.getElementById('delete-loan-btn').dataset.id;
  const csrf = document.querySelector('meta[name="csrf-token"]').content;
  fetch(`/loans/delete/${id}`, {
    method: 'DELETE',
    headers: {'Content-Type':'application/json','X-CSRF-TOKEN':csrf},
  }).then(r=>{ if(!r.ok) throw new Error(); return r.json(); })
    .then(()=>location.reload())
    .catch(()=>alert('Error al eliminar'));
}

/* ====== COTIZACIÓN EN NUEVO PRÉSTAMO (ROBUSTA) ====== */
function getSelectedTransportId(){
  const sel = document.querySelector('#add-loan-modal select[name="transport_id"]');
  return sel ? sel.value : null;
}

function updateEstimateUI(payload){
  const costEl = document.getElementById('estimate-cost');
  const detEl  = document.getElementById('estimate-details');

  if (!payload || !payload.ok) {
    costEl.textContent = '—';
    detEl.textContent  = 'Selecciona transporte y define el tiempo para calcular.';
    return;
  }

  costEl.textContent = payload.formatted;

  const e = payload.estimate;
  const nf = new Intl.NumberFormat('es-CO');
  detEl.innerHTML = `
    <div>Tiempo: ${e.minutes} min ${e.applied_cap ? '(Se aplicó tope diario)' : ''}</div>
    <div>Tope diario: ${e.daily_cap ? nf.format(e.daily_cap) + ' COP/día' : '—'}</div>
  `;
}

// Helper para leer JSON incluso cuando viene error con HTML/validaciones
async function fetchJSON(url, opts){
  const r = await fetch(url, opts);
  const ct = r.headers.get('content-type') || '';
  if (!r.ok) {
    let body = await r.text();
    console.error('QUOTE error status:', r.status, body);
    throw new Error('HTTP '+r.status);
  }
  if (ct.includes('application/json')) {
    return r.json();
  } else {
    const text = await r.text();
    console.error('QUOTE expected JSON, got:', text.substring(0, 300));
    throw new Error('Respuesta no JSON');
  }
}

function quoteEstimate(){
  const transportId = getSelectedTransportId();
  const qEl = document.getElementById('estimate-quantity');
  const uEl = document.getElementById('estimate-unit');

  const q = parseInt(qEl?.value || '0', 10);
  const unit = uEl?.value || 'minutes';

  if (!transportId || !q || q < 1) {
    updateEstimateUI(null);
    return;
  }

  const params = new URLSearchParams({ transport_id: transportId, quantity: q, unit });

  console.debug('QUOTE params:', params.toString());

  fetchJSON('{{ route('loans.quote') }}' + '?' + params.toString(), {
    method: 'GET',
    credentials: 'same-origin',
    headers: {
      'X-Requested-With': 'XMLHttpRequest',
      'Accept': 'application/json'
    }
  })
  .then((payload) => {
    console.debug('QUOTE payload:', payload);
    updateEstimateUI(payload);
  })
  .catch((err) => {
    console.error('QUOTE fetch failed:', err);
    updateEstimateUI(null);
  });
}

// Enlazar eventos cuando el DOM está listo
document.addEventListener('DOMContentLoaded', () => {
  // IMPORTANTE: asegúrate de que el select de transporte tenga id="new-transport"
  const selTransport = document.getElementById('new-transport');
  const qty = document.getElementById('estimate-quantity');
  const unit = document.getElementById('estimate-unit');

  selTransport?.addEventListener('change', quoteEstimate);
  qty?.addEventListener('input', quoteEstimate);
  unit?.addEventListener('change', quoteEstimate);

  // Cuando abres el modal "Nuevo Préstamo"
  const addBtn = document.getElementById('btn-open-add');
  addBtn?.addEventListener('click', () => setTimeout(quoteEstimate, 150));

  // Por si el modal se abre por otro trigger, disparamos al enfocarlo
  document.getElementById('add-loan-modal')?.addEventListener('click', (ev)=>{
    if (ev.target.closest('select, input')) setTimeout(quoteEstimate, 50);
  });
});
/* =============================================== */

/* ====== DISPONIBILIDAD ====== */
function openAvailabilityModal() { fetchAvailability(); }
function fetchAvailability() {
  const stationId = document.getElementById('availability-station').value;
  const type      = document.getElementById('availability-type').value;
  const params    = new URLSearchParams({ station_id: stationId });
  if (type) params.append('type', type);

  fetch('{{ route('loans.availability') }}' + '?' + params.toString(), {
    method: 'GET',
    headers: { 'X-Requested-With': 'XMLHttpRequest' }
  })
  .then(r => { if (!r.ok) throw new Error('Error ' + r.status); return r.json(); })
  .then(({ transports }) => {
    const tbody = document.getElementById('availability-tbody');
    tbody.innerHTML = '';
    if (!transports || transports.length === 0) {
      tbody.innerHTML = `<tr><td colspan="3" class="text-slate-500 text-center py-4">No hay transportes disponibles para los filtros seleccionados.</td></tr>`;
      return;
    }
    transports.forEach(t => {
      const tr = document.createElement('tr');
      tr.className = 'intro-x';
      tr.innerHTML = `
        <td class="font-medium whitespace-nowrap">${t.code}</td>
        <td class="whitespace-nowrap">${t.type}</td>
        <td class="whitespace-nowrap">${t.station ?? ''}</td>
      `;
      tbody.appendChild(tr);
    });
  })
  .catch(() => {
    const tbody = document.getElementById('availability-tbody');
    tbody.innerHTML = `<tr><td colspan="3" class="text-danger text-center py-4">Error al consultar disponibilidad.</td></tr>`;
  });
}
/* =========================================== */
</script>
@endsection
