@extends('layouts.app')

@section('title', 'Manajemen Menu')
@section('header_title', 'Manajemen Menu')
@section('header_subtitle', 'Manage application menus')

@section('content')
<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-header">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                    <i class="fas fa-plus"></i> Add Menu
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
                                <th>Nama Menu</th>
                                <th>URL</th>
                                <th>Icon</th>
                                <th>Parent ID</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($menus as $menu)
                            <tr>
                                <td>{{ $menu->id_menu }}</td>
                                <td>{{ $menu->nama_menu }}</td>
                                <td>{{ $menu->url }}</td>
                                <td><i class="fas fa-{{ $menu->icon }}"></i> {{ $menu->icon }}</td>
                                <td>{{ $menu->parent_id }}</td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#editModal{{ $menu->id_menu }}">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <form action="{{ route('menu.destroy', $menu->id_menu) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>

                            <!-- Edit Modal -->
                            <div class="modal fade" id="editModal{{ $menu->id_menu }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('menu.update', $menu->id_menu) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Menu</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="form-group">
                                                    <label>Nama Menu</label>
                                                    <input type="text" name="nama_menu" class="form-control" value="{{ $menu->nama_menu }}" required>
                                                </div>
                                                <div class="form-group">
                                                    <label>URL</label>
                                                    <input type="text" name="url" class="form-control" value="{{ $menu->url }}" required>
                                                </div>
                                                <div class="form-group">
                                                    <label>Icon (FontAwesome Class)</label>
                                                    <input type="text" name="icon" class="form-control" value="{{ $menu->icon }}">
                                                </div>
                                                <div class="form-group">
                                                    <label>Parent Menu</label>
                                                    <select name="parent_id" class="form-control">
                                                        <option value="">None</option>
                                                        @foreach($menus as $parent)
                                                            @if($parent->id_menu != $menu->id_menu && empty($parent->parent_id))
                                                                <option value="{{ $parent->id_menu }}" {{ $menu->parent_id == $parent->id_menu ? 'selected' : '' }}>
                                                                    {{ $parent->nama_menu }}
                                                                </option>
                                                            @endif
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
            <form action="{{ route('menu.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Add Menu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Menu</label>
                        <input type="text" name="nama_menu" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>URL</label>
                        <input type="text" name="url" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Icon (FontAwesome Class)</label>
                        <input type="text" name="icon" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Parent Menu</label>
                        <select name="parent_id" class="form-control">
                            <option value="">None</option>
                            @foreach($menus as $parent)
                                @if(empty($parent->parent_id))
                                    <option value="{{ $parent->id_menu }}">{{ $parent->nama_menu }}</option>
                                @endif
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
