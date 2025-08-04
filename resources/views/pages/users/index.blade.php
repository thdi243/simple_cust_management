@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Master User</h5>
            <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addCustomerModal">
                + Tambah User
            </button>
        </div>

        <table id="userTable" class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
        </table>
    </div>

    <!-- Modal Form -->
    <div class="modal fade" id="userModal" tabindex="-1">
        <div class="modal-dialog">
            <form id="userForm">
                @csrf
                <input type="hidden" name="_method" id="formMethod">
                <input type="hidden" name="id" id="userId">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Form User</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="text" class="form-control mb-2" name="name" id="name" placeholder="Nama"
                            required>
                        <input type="email" class="form-control mb-2" name="email" id="email" placeholder="Email"
                            required>
                        <input type="password" class="form-control mb-2" name="password" id="password"
                            placeholder="Password">
                        <input type="password" class="form-control mb-2" name="password_confirmation"
                            id="password_confirmation" placeholder="Konfirmasi Password" required>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">Simpan</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            let userTable = $('#userTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('users.data') }}",
                columns: [{
                        data: 'id'
                    },
                    {
                        data: 'name'
                    },
                    {
                        data: 'email'
                    },
                    {
                        data: 'created_at',
                        render: function(data) {
                            return new Date(data).toLocaleDateString('id-ID', {
                                year: 'numeric',
                                month: 'long',
                                day: 'numeric'
                            });
                        }
                    },
                    {
                        data: 'action',
                        orderable: false,
                        searchable: false
                    },
                ]
            });

            // Buka modal tambah user
            $('[data-bs-target="#addCustomerModal"]').on('click', function() {
                $('#userForm')[0].reset();
                $('#userModal').modal('show');
                $('#formMethod').val('');
                $('#userId').val('');
                $('#password').attr('required', true);
            });

            // Submit form tambah/edit user
            $('#userForm').submit(function(e) {
                e.preventDefault();

                let userId = $('#userId').val();
                let method = $('#formMethod').val() || 'POST';
                let formData = $(this).serialize();

                // Tentukan URL tergantung mode tambah atau edit
                let url = (method === 'PUT') ?
                    `/users/${userId}` :
                    `{{ route('users.store') }}`;

                $.ajax({
                    url: url,
                    method: 'POST', // tetap pakai POST, gunakan _method untuk spoofing PUT
                    data: formData,
                    success: function(response) {
                        $('#userModal').modal('hide');
                        $('#userTable').DataTable().ajax.reload();
                    },
                    error: function(xhr) {
                        let errors = xhr.responseJSON?.errors;
                        if (errors) {
                            let msg = Object.values(errors).map(err => `- ${err[0]}`).join(
                                '\n');
                            alert("Error:\n" + msg);
                        } else {
                            alert('Terjadi kesalahan. Coba lagi.');
                        }
                    }
                });
            });

            // Edit user
            $('#userTable').on('click', '.edit-btn', function() {
                let userId = $(this).data('id');
                $.ajax({
                    url: `/users/${userId}`,
                    method: 'GET',
                    success: function(user) {
                        $('#userId').val(user.id);
                        $('#name').val(user.name);
                        $('#email').val(user.email);
                        $('#formMethod').val('PUT');
                        $('#password').val('');
                        $('#password_confirmation').val('');
                        $('#password').removeAttr('required');
                        $('#password_confirmation').removeAttr('required');
                        $('#userModal').modal('show');
                    },
                    error: function(xhr) {
                        alert('Terjadi kesalahan. Coba lagi.');
                    }
                });
            });

            // Hapus user
            $('#userTable').on('click', '.delete-btn', function() {
                if (confirm('Apakah Anda yakin ingin menghapus user ini?')) {
                    let userId = $(this).data('id');
                    $.ajax({
                        url: `/users/${userId}`,
                        method: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            $('#userTable').DataTable().ajax.reload();
                            alert('User berhasil dihapus');
                        },
                        error: function(xhr) {
                            alert('Terjadi kesalahan. Coba lagi.');
                        }
                    });
                }
            });
        });
    </script>
@endsection
