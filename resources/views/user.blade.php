@extends('layouts.app')

@section('css')
    <style>
        .form-control.is-invalid {
            border-color: #ff9800;
            box-shadow: 0 0 0 0.2rem rgba(255, 152, 0, 0.25);
        }

        .form-control.is-invalid:focus {
            border-color: #ff9800;
            box-shadow: 0 0 0 0.2rem rgba(255, 152, 0, 0.25);
        }

        .text-danger-warning {
            color: #ff9800;
            font-size: 12px;
            margin-top: 5px;
            display: block;
        }

        .form-group > label span {
            color: #ff0000;
            font-weight: bold;
        }
    </style>
@endsection

@section('content')
    @php
    function tgl_indo($tanggal)
    {
        $bulan = [
            1 => 'Januari',
            'Februari',
            'Maret',
            'April',
            'Mei',
            'Juni',
            'Juli',
            'Agustus',
            'September',
            'Oktober',
            'November',
            'Desember',
        ];
        $pecahkan = explode('-', $tanggal);

        // variabel pecahkan 0 = tanggal
        // variabel pecahkan 1 = bulan
        // variabel pecahkan 2 = tahun

        return $bulan[(int) $pecahkan[1]] . ' ' . $pecahkan[0];
    }
    @endphp
    <div class="row">
        <div class="col">
            <div class="row">
                <div class="col mb-3">
                    <h3>User</h3>
                </div>
                <div class="col mb-3">
                    <button type="button" class="btn btn-primary d-inline float-right" data-toggle="modal"
                        data-target="#tambahModal">
                        Tambah User
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col">
            <div class="card">
                <div class="card-body table-responsive">
                    <table class="table table-stripped table-bordered w-100">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Username</th>
                                <th>No HP</th>
                                <th>Role</th>
                                <th></th>Status</th>
                                <th style="width: 50%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $item)
                                <tr>
                                    <td>{{ $item->nama }}</td>
                                    <td>{{ $item->email }}</td>
                                    <td>{{ $item->username }}</td>
                                    <td>{{ $item->no_hp }}</td>
                                    <td>
                                        @if ($item->role === 'admin')
                                            <span class="badge badge-primary">Admin</span>
                                        @elseif ($item->role === 'manager')
                                            <span class="badge badge-warning">Manajer</span>
                                        @elseif ($item->role === 'pemilik_toko')
                                            <span class="badge badge-success">Pemilik Toko</span>
                                        @else
                                            <span class="badge badge-info">Bagian Penjualan</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($item->status == 1)
                                            <span class="badge badge-success">Aktif</span>
                                        @else
                                            <span class="badge badge-danger">Belum Aktif</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($item->status == 1)
                                            <a type="button" class="btn mb-3 btn-block btn-secondary btn-sm"
                                                href="{{ url('status_user/' . $item->id) }}">
                                                Nonaktifkan
                                            </a>
                                        @else
                                            <a type="button" class="btn mb-3 btn-block btn-info btn-sm"
                                                href="{{ url('status_user/' . $item->id) }}">
                                                Aktifkan
                                            </a>
                                        @endif
                                        <button class="btn btn-warning mb-3 btn-block btn-sm"
                                            onclick="fungsiEdit(`{{ $item }}`)">Edit</button>
                                        <form action="{{ route('user.destroy', $item->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="btn btn-danger btn-delete btn-block mb-3 btn-sm">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="tambahModal" tabindex="-1" aria-labelledby="tambahModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="tambahModalLabel">Tambah User</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('user.store') }}" method="POST" id="formTambahUser">
                    <div class="modal-body">
                        @csrf
                        <div class="form-group">
                            <label>Nama User <span style="color: red;">*</span></label>
                            <input type="text" class="form-control" name="nama" required title="Harap isi bidang ini!">
                        </div>
                        <div class="form-group">
                            <label>Email <span style="color: red;">*</span></label>
                            <input type="email" class="form-control" name="email" required title="Harap isi bidang ini!">
                        </div>
                        <div class="form-group">
                            <label>Username <span style="color: red;">*</span></label>
                            <input type="text" class="form-control" name="username" required title="Harap isi bidang ini!">
                        </div>
                        <div class="form-group">
                            <label>Password <span style="color: red;">*</span></label>
                            <input type="password" class="form-control" name="password" required title="Harap isi bidang ini!">
                        </div>
                        <div class="form-group">
                            <label>No HP <span style="color: red;">*</span></label>
                            <input type="text" class="form-control" name="no_hp" required title="Harap isi bidang ini!">
                        </div>
                        <div class="form-group">
                            <label>Role <span style="color: red;">*</span></label>
                            <select class="form-control" name="role" required title="Harap isi bidang ini!">
                                <option value="">-- Pilih Role --</option>
                                <option value="admin">Admin</option>
                                <option value="manager">Manajer</option>
                                <option value="penjualan">Bagian Penjualan</option>
                                <option value="pemilik_toko">Pemilik Toko</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" id="btnSimpanTambah">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="ubahModal" tabindex="-1" aria-labelledby="ubahModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="ubahModalLabel">Ubah User</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('user.store') }}" method="POST" id="formUbahUser">
                    <div class="modal-body">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="user_id" id="user_id">
                        <div class="form-group">
                            <label>Nama User <span style="color: red;">*</span></label>
                            <input type="text" class="form-control" name="nama" required title="Harap isi bidang ini!">
                        </div>
                        <div class="form-group">
                            <label>Email <span style="color: red;">*</span></label>
                            <input type="email" class="form-control" name="email" required title="Harap isi bidang ini!">
                        </div>
                        <div class="form-group">
                            <label>Username <span style="color: red;">*</span></label>
                            <input type="text" class="form-control" name="username" required title="Harap isi bidang ini!">
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" class="form-control" name="password" id="password_edit"
                                placeholder="Kosongkan jika tidak ingin diubah">
                        </div>
                        <div class="form-group">
                            <label>No HP <span style="color: red;">*</span></label>
                            <input type="text" class="form-control" name="no_hp" required title="Harap isi bidang ini!">
                        </div>
                        <div class="form-group">
                            <label>Role <span style="color: red;">*</span></label>
                            <select class="form-control" name="role" required title="Harap isi bidang ini!">
                                <option value="">-- Pilih Role --</option>
                                <option value="admin">Admin</option>
                                <option value="manager">Manajer</option>
                                <option value="penjualan">Bagian Penjualan</option>
                                <option value="pemilik_toko">Pemilik Toko</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" id="btnSimpanUbah">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        $(document).ready(function() {
            $('table').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.10.21/i18n/Indonesian.json"
                },
                order: false
            });

            $('.datepicker').datepicker({
                format: "mm-yyyy",
                startView: "months",
                minViewMode: "months"
            });

            // SweetAlert Konfirmasi Delete User
            $('.btn-delete').on('click', function(e) {
                e.preventDefault();
                const form = $(this).closest('form');

                Swal.fire({
                    title: 'Konfirmasi Hapus',
                    text: 'Apakah Anda yakin ingin menghapus user ini? Data tidak dapat dikembalikan.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });

        function fungsiEdit(data) {
            var data = JSON.parse(data);

            $('#ubahModal').modal('show');
            $('#user_id').val(data.id);
            $('#ubahModal form').attr('action', '{{ url('user') }}/' + data.id);
            $('#ubahModal form input[name=nama]').val(data.nama);
            $('#ubahModal form input[name=email]').val(data.email);
            $('#ubahModal form input[name=username]').val(data.username);
            $('#ubahModal form input[name=no_hp]').val(data.no_hp);
            $('#ubahModal form select[name=role]').val(data.role);
            // Clear password field on edit
            $('#ubahModal form input[name=password]').val('');
        }
    </script>
@endsection
