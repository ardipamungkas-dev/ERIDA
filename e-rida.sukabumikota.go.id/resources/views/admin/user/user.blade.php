@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
   <div class="container-fluid">

    {{-- JUDUL + TOMBOL TAMBAH --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="text-gray-800"> Manajemen User</h3>
        <button class="btn btn-primary btn-icon-text" data-toggle="modal" data-target="#createUserModal"> 
            <i class="mdi mdi-plus btn-icon-prepend"></i> TAMBAH USER
        </button>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    {{-- Tabel Data --}}
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead class="bg-light">
                        <tr>
                            <th width="5%">No</th>
                            <th>Nama</th>
                            <th width="15%">No. HP</th>
                            <th width="20%">Email</th>
                            <th width="10%">Role</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $key => $user)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="font-weight-bold">{{ $user->name }}</td>
                            <td>{{ $user->no_hp ?? '-' }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <span class="badge badge-info">{{ Str::upper($user->role) }}</span>
                            </td>
                            <td>
                                {{-- Tombol Edit --}}
                                <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#editUserModal{{ $user->id }}">
                                    <i class="mdi mdi-pencil"></i>
                                </button>
                                
                                {{-- Tombol Hapus --}}
                                <form action="{{ route('admin.user.user.delete', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus user ini? Ini tidak bisa dibatalkan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="mdi mdi-delete"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        {{-- MODAL EDIT (Di dalam loop) --}}
                        <div class="modal fade" id="editUserModal{{ $user->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content bg-white text-dark">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit User: {{ $user->name }}</h5>
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    </div>
                                    <form action="{{ route('admin.user.user.update', $user->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body">
                                            {{-- FORM FIELDS EDIT --}}
                                            <div class="form-group mb-3">
                                                <label>Nama Lengkap</label>
                                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>

                                            <div class="form-group mb-3">
                                                <label>Email</label>
                                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>

                                            <div class="form-group mb-3">
                                                <label>No. HP</label>
                                                <input type="text" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror" value="{{ old('no_hp', $user->no_hp) }}">
                                                @error('no_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>

                                            <div class="form-group mb-3">
                                                <label>Password Baru</label>
                                                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Kosongkan jika tidak ingin diubah">
                                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>

                                            <div class="form-group mb-3">
                                                <label>Konfirmasi Password Baru</label>
                                                <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi Password">
                                            </div>

                                            <div class="form-group mb-3">
                                                <label>Role</label>
                                                <select name="role" class="form-control @error('role') is-invalid @enderror" required>
                                                    <option value="dinas" {{ (old('role', $user->role) == 'Dinas') ? 'selected' : '' }}>Dinas</option>
                                                    
                                                </select>
                                                @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                            {{-- AKHIR FORM FIELDS EDIT --}}
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary">Update User</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">Data user belum tersedia.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- MODAL CREATE (Di luar loop) --}}
<div class="modal fade" id="createUserModal" tabindex="-1" role="dialog" aria-hidden="true"> 
    <div class="modal-dialog modal-dialog-scrollable" role="document">
        <div class="modal-content bg-white text-dark">
            <div class="modal-header">
                <h5 class="modal-title">Tambah User Baru</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form action="{{ route('admin.user.user.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label>Nama Lengkap</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group mb-3">
                        <label>No. HP (Opsional)</label>
                        <input type="text" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror" value="{{ old('no_hp') }}">
                        @error('no_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group mb-3">
                        <label>Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>

                    <div class="form-group mb-3">
                        <label>Role</label>
                        <select name="role" class="form-control @error('role') is-invalid @enderror" required>
                            <option value="dinas" {{ old('role') == 'dinas' ? 'selected' : '' }}>Dinas</option>
                        </select> @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan User</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- SCRIPT UNTUK MEMBUKA MODAL CREATE JIKA VALIDASI GAGAL --}}
@if (count($errors->all()) > 0 && Request::isMethod('POST'))
    <script>
        $(document).ready(function() {
            $('#createUserModal').modal('show');
        });
    </script>
@endif
@endsection