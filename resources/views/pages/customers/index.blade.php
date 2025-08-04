@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Master Customer</h5>
            <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addCustomerModal">
                + Tambah Customer
            </button>
        </div>
        <div class="card-body">
            <table class="table table-bordered" id="customer-table">
                <thead>
                    <tr>
                        <th>User ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

    <!-- Modal Tambah Customer -->
    <div class="modal fade" id="addCustomerModal" tabindex="-1" aria-labelledby="addCustomerLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="form-add-customer" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addCustomerLabel">Tambah Customer</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Nama</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            $('#customer-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('customers.data') }}',
                columns: [{
                        data: 'user_id',
                        name: 'user_id'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'email',
                        name: 'email'
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: null,
                        render: function(data, type, row) {
                            let actionButtons = '';

                            // Tombol upgrade status
                            if (row.status === 'NEW CUSTOMER') {
                                actionButtons +=
                                    `<button class="btn btn-success btn-sm upgrade-btn me-1" data-id="${row.user_id}">Jadikan Loyal</button>`;
                            }

                            // Tombol hapus (ditampilkan selalu atau sesuai kondisi tertentu)
                            actionButtons +=
                                `<button class="btn btn-danger btn-sm delete-btn" data-id="${row.user_id}">Hapus</button>`;

                            return actionButtons;
                        },
                        orderable: false,
                        searchable: false
                    }

                ]
            });

            // Handle form submission for adding a new customer
            $('#form-add-customer').on('submit', function(e) {
                e.preventDefault();
                let formData = $(this).serialize();

                $.ajax({
                    type: "POST",
                    url: "{{ route('customers.store') }}",
                    data: formData,
                    success: function(response) {
                        $('#addCustomerModal').modal('hide');
                        $('#form-add-customer')[0].reset();
                        $('#customer-table').DataTable().ajax.reload();
                    },
                    error: function(err) {
                        alert("Gagal menyimpan data");
                    }
                });
            });

            $(document).on('click', '.upgrade-btn', function() {
                let id = $(this).data('id');

                console.log(id);

                if (confirm('Yakin ingin mengubah status customer ini ke LOYAL CUSTOMER?')) {
                    $.ajax({
                        url: `/customers/${id}/edit`,
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(res) {
                            alert(res.message);
                            $('#customer-table').DataTable().ajax.reload();
                        },
                        error: function(xhr) {
                            alert(xhr.responseJSON.message || 'Terjadi kesalahan');
                        }
                    });
                }
            });

            $(document).on('click', '.delete-btn', function() {
                let userId = $(this).data('id');

                if (confirm('Yakin ingin menghapus customer ini?')) {
                    $.ajax({
                        url: `/customers/${userId}`,
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            alert(response.message);
                            $('#customer-table').DataTable().ajax.reload();
                        },
                        error: function(xhr) {
                            alert(xhr.responseJSON.message || 'Terjadi kesalahan');
                        }
                    });
                }
            });
        });
    </script>
@endsection
