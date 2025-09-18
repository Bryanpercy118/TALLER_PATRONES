@extends('../layout/' . $layout)

@section('subhead')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Usuarios - </title>
@endsection

@section('subcontent')
    <h2 class="intro-y text-lg font-medium mt-10 uppercase">Usuarios</h2>

    {{-- Flash mensajes --}}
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
            <button class="btn btn-primary shadow-md mr-2" data-tw-toggle="modal"
                data-tw-target="#add-user-modal">Añadir Nuevo Usuario</button>
        </div>

        <!-- BEGIN: Data List -->
        <div class="intro-y col-span-12 overflow-auto lg:overflow-visible">
            <table class="table table-report -mt-2">
                <thead>
                    <tr class="uppercase">
                        <th class="whitespace-nowrap">Nombre</th>
                        <th class="whitespace-nowrap">Email</th>
                        <th class="whitespace-nowrap">Documento</th>
                        <th class="text-center whitespace-nowrap">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr class="intro-x">
                            <td class="font-medium whitespace-nowrap">{{ $user->name }}</td>
                            <td class="whitespace-nowrap">{{ $user->email }}</td>
                            <td class="whitespace-nowrap">{{ $user->document }}</td>
                            <td class="table-report__action w-56">
                                <div class="flex justify-center items-center">
                                    <a class="flex items-center mr-3"
                                       onclick="openEditModal({{ $user->id }}, @json($user))"
                                       data-tw-toggle="modal" data-tw-target="#edit-user-modal"
                                       style="cursor: pointer;" title="Editar usuario">
                                        <i data-lucide="check-square" class="w-4 h-4 mr-1"></i>
                                    </a>
                                    <a class="flex items-center text-danger" href="javascript:;" data-tw-toggle="modal"
                                        data-tw-target="#delete-user-modal"
                                        onclick="setDeleteUser({{ $user->id }}, '{{ $user->name }}')" title="Eliminar Usuario">
                                        <i data-lucide="trash-2" class="w-4 h-4 mr-1"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    @if ($users->isEmpty())
                        <tr><td colspan="4" class="text-center text-slate-500 py-6">Sin usuarios</td></tr>
                    @endif
                </tbody>
            </table>
        </div>
        <!-- END: Data List -->

        <!-- BEGIN: Pagination (placeholder UI) -->
        <div class="intro-y col-span-12 flex flex-wrap sm:flex-row sm:flex-nowrap items-center">
            <nav class="w-full sm:w-auto sm:mr-auto">
                <ul class="pagination">
                    <li class="page-item"><a class="page-link" href="#"><i class="w-4 h-4" data-lucide="chevrons-left"></i></a></li>
                    <li class="page-item"><a class="page-link" href="#"><i class="w-4 h-4" data-lucide="chevron-left"></i></a></li>
                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#"><i class="w-4 h-4" data-lucide="chevron-right"></i></a></li>
                    <li class="page-item"><a class="page-link" href="#"><i class="w-4 h-4" data-lucide="chevrons-right"></i></a></li>
                </ul>
            </nav>
            <select class="w-20 form-select box mt-3 sm:mt-0">
                <option>10</option><option>25</option><option>35</option><option>50</option>
            </select>
        </div>
        <!-- END: Pagination -->
    </div>

    <!-- BEGIN: ADD USER MODAL -->
    <div id="add-user-modal" class="modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-body p-0">
                    <div class="modal-header">
                        <h5 class="modal-title">Añadir Usuario</h5>
                        <button type="button" class="btn-close" data-tw-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('users.store') }}" method="POST">
                            @csrf

                            <div class="grid grid-cols-12 gap-4">
                                <div class="col-span-12 md:col-span-6">
                                    <label class="form-label">Nombre</label>
                                    <input type="text" class="form-control" name="name" required>
                                </div>
                                <div class="col-span-12 md:col-span-6">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" name="email" required>
                                </div>

                                <div class="col-span-12 md:col-span-6">
                                    <label class="form-label">Contraseña</label>
                                    <input type="password" class="form-control" name="password" required>
                                </div>
                                <div class="col-span-12 md:col-span-6">
                                    <label class="form-label">Confirmar contraseña</label>
                                    <input type="password" class="form-control" name="password_confirmation" required>
                                </div>

                                <div class="col-span-12 md:col-span-6">
                                    <label class="form-label">Documento (opcional)</label>
                                    <input type="text" class="form-control" name="document">
                                </div>
                            </div>

                            <div class="mt-5 flex gap-2">
                                <button type="submit" class="btn btn-primary">Guardar Usuario</button>
                                <button type="button" data-tw-dismiss="modal" class="btn btn-outline-secondary w-24 mr-1">Cancelar</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END: ADD USER MODAL -->

    <!-- BEGIN: EDIT USER MODAL -->
    <div id="edit-user-modal" class="modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-body p-0">
                    <div class="modal-header">
                        <h5 class="modal-title">Editar Usuario</h5>
                        <button type="button" class="btn-close" data-tw-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form id="edit-user-form" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="grid grid-cols-12 gap-4">
                                <div class="col-span-12 md:col-span-6">
                                    <label class="form-label">Nombre</label>
                                    <input type="text" class="form-control" name="name" id="edit-name" required>
                                </div>
                                <div class="col-span-12 md:col-span-6">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" name="email" id="edit-email" required>
                                </div>

                                <div class="col-span-12 md:col-span-6">
                                    <label class="form-label">Nueva contraseña (opcional)</label>
                                    <input type="password" class="form-control" name="password">
                                </div>
                                <div class="col-span-12 md:col-span-6">
                                    <label class="form-label">Confirmar contraseña</label>
                                    <input type="password" class="form-control" name="password_confirmation">
                                </div>

                                <div class="col-span-12 md:col-span-6">
                                    <label class="form-label">Documento (opcional)</label>
                                    <input type="text" class="form-control" name="document" id="edit-document">
                                </div>
                            </div>

                            <div class="mt-5 flex gap-2">
                                <button type="submit" class="btn btn-primary">Guardar cambios</button>
                                <button type="button" data-tw-dismiss="modal" class="btn btn-outline-secondary w-24 mr-1">Cancelar</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END: EDIT USER MODAL -->

    <!-- BEGIN: DELETE USER MODAL -->
    <div id="delete-user-modal" class="modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body p-0">
                    <div class="p-5 text-center">
                        <i data-lucide="x-circle" class="w-16 h-16 text-danger mx-auto mt-3"></i>
                        <div class="text-3xl mt-5">¿Está seguro de eliminar al usuario <span id="user-name">?</span></div>
                    </div>
                    <div class="px-5 pb-8 text-center">
                        <button type="button" data-tw-dismiss="modal" class="btn btn-outline-secondary w-24 mr-1">Cancelar</button>
                        <button type="button" class="btn btn-danger w-24" id="delete-user-btn" onclick="deleteUser()">Eliminar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END: DELETE USER MODAL -->

    <script>
        // Abrir modal de Edición y cargar datos
        function openEditModal(id, user) {
            const form = document.getElementById('edit-user-form');
            form.setAttribute('action', '{{ route('users.update', ['id' => ':id']) }}'.replace(':id', id));

            document.getElementById('edit-name').value = user.name || '';
            document.getElementById('edit-email').value = user.email || '';
            document.getElementById('edit-document').value = user.document || '';
        }

        // Configurar eliminación
        function setDeleteUser(id, name) {
            document.getElementById('delete-user-btn').dataset.userId = id;
            document.getElementById('user-name').innerText = name;
        }

        // Eliminar usuario (coincide con ruta DELETE /users/delete/{id})
        function deleteUser() {
            const id = document.getElementById('delete-user-btn').dataset.userId;
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            fetch('/users/delete/' + id, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
            })
            .then(response => {
                if (!response.ok) throw new Error('Error en la eliminación. Estado: ' + response.status);
                return response.json();
            })
            .then(() => {
                window.location.reload();
            })
            .catch(error => console.error('Error en la eliminación:', error));
        }
    </script>
@endsection
