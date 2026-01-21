@extends('layouts.app')

@section('title', 'Manajemen Rombel')
@section('header_title', 'Manajemen Rombel')
@section('header_subtitle', 'Manage class groups (Rombongan Belajar)')

@section('content')
<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-header">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                    <i class="fas fa-plus"></i> Add Rombel
                </button>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                <div class="table-responsive">
                    <table class="table table-striped custom-table datatable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama Rombel</th>
                                <th>Kelas</th>
                                <th>Jurusan</th>
                                <th>Wali Kelas</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rombels as $rombel)
                            <tr>
                                <td>{{ $rombel->id_rombel }}</td>
                                <td>{{ $rombel->nama_rombel }}</td>
                                <td>{{ $rombel->kelas->nama_kelas ?? 'N/A' }}</td>
                                <td>{{ $rombel->jurusan->nama_jurusan ?? 'N/A' }}</td>
                                <td>{{ $rombel->guru->user->nama ?? '-' }}</td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#editModal{{ $rombel->id_rombel }}">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <form action="{{ route('rombel.destroy', $rombel->id_rombel) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>

                            <!-- Edit Modal -->
                            <div class="modal fade" id="editModal{{ $rombel->id_rombel }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('rombel.update', $rombel->id_rombel) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Rombel</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="form-group">
                                                    <label>Nama Rombel</label>
                                                    <input type="text" name="nama_rombel" class="form-control" value="{{ $rombel->nama_rombel }}" required>
                                                </div>
                                                <div class="form-group">
                                                    <label>Kelas</label>
                                                    <select name="id_kelas" class="form-control" required>
                                                        @foreach($kelas as $k)
                                                            <option value="{{ $k->id_kelas }}" {{ $rombel->id_kelas == $k->id_kelas ? 'selected' : '' }}>
                                                                {{ $k->nama_kelas }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label>Jurusan</label>
                                                    <select name="id_jurusan" class="form-control" required>
                                                        @foreach($jurusan as $j)
                                                            <option value="{{ $j->id_jurusan }}" {{ $rombel->id_jurusan == $j->id_jurusan ? 'selected' : '' }}>
                                                                {{ $j->nama_jurusan }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label>Wali Kelas</label>
                                                    <select name="id_guru" class="form-control">
                                                        <option value="">-- Pilih Wali Kelas --</option>
                                                        @foreach($gurus as $g)
                                                            <option value="{{ $g->id_guru }}" {{ $rombel->id_guru == $g->id_guru ? 'selected' : '' }}>
                                                                {{ $g->user->nama ?? $g->nip }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                <button type="submit" class="btn btn-primary">Save changes</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('rombel.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Add Rombel</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Rombel</label>
                        <input type="text" name="nama_rombel" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Kelas</label>
                        <select name="id_kelas" class="form-control" required>
                            @foreach($kelas as $k)
                                <option value="{{ $k->id_kelas }}">{{ $k->nama_kelas }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Jurusan</label>
                        <select name="id_jurusan" class="form-control" required>
                            @foreach($jurusan as $j)
                                <option value="{{ $j->id_jurusan }}">{{ $j->nama_jurusan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Wali Kelas</label>
                        <select name="id_guru" class="form-control">
                            <option value="">-- Pilih Wali Kelas --</option>
                            @foreach($gurus as $g)
                                <option value="{{ $g->id_guru }}">{{ $g->user->nama ?? $g->nip }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
