@extends('../layout/' . $layout)
@section('subhead')<title>Disponibilidad - </title>@endsection
@section('subcontent')
<h2 class="intro-y text-lg font-medium mt-10 uppercase">Disponibilidad</h2>
<div class="intro-y col-span-12 overflow-auto lg:overflow-visible mt-5">
  <table class="table table-report -mt-2">
    <thead><tr><th>CODE</th><th>TIPO</th><th>ESTACIÓN</th></tr></thead>
    <tbody>
      @foreach($transports as $t)
      <tr><td>{{ $t->code }}</td><td>{{ $t->type }}</td><td>{{ $t->station?->name }}</td></tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection
