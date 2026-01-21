@extends('layouts.app')

@section('title', ($mode === 'create' ? 'Tambah' : 'Edit') . ' - ' . strtoupper($table))
@section('header_title', 'Data Master')
@section('header_subtitle', ($mode === 'create' ? 'Tambah' : 'Edit') . ' Tabel: ' . strtoupper($table))

@section('content')
<div class="row">
  <div class="col-12">

    @if($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach($errors->all() as $e)
            <li>{{ $e }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">{{ $mode === 'create' ? 'Tambah Data' : 'Edit Data' }} ({{ strtoupper($table) }})</h5>
        <a href="{{ route('master.index', $table) }}" class="btn btn-secondary">Kembali</a>
      </div>

      <div class="card-body">
        <form method="POST"
              action="{{ $mode === 'create' ? route('master.store', $table) : route('master.update', [$table, $row->{$pk}]) }}">
          @csrf
          @if($mode !== 'create')
            @method('PUT')
          @endif

          <div class="row">
            @foreach($meta['fields'] as $f)
              @php
                $name = $f['name'];
                $sqlType = $f['type'];
                $label = ucwords(str_replace('_',' ', $name));
                $value = old($name, $row->{$name} ?? $f['default']);
                $isPassword = ($table === 'user' && $name === 'password');
                $inputType = app(\App\Http\Controllers\MasterController::class)->inputTypeFromSql($sqlType);
              @endphp

              <div class="col-md-6 mb-3">
                <label class="form-label">{{ $label }}</label>

                {{-- FK dropdown --}}
                @if($f['is_fk'])
                  @php
                    $opt = $meta['fkOptions'][$name];
                    $refPk = $opt['pk'];
                    $refLabel = $opt['label'];
                  @endphp
                  <select name="{{ $name }}" class="form-control">
                    <option value="">-- pilih --</option>
                    @foreach($opt['rows'] as $rr)
                      <option value="{{ $rr->{$refPk} }}" {{ (string)$value === (string)$rr->{$refPk} ? 'selected' : '' }}>
                        {{ $rr->{$refLabel} }}
                      </option>
                    @endforeach
                  </select>

                {{-- Password khusus user --}}
                @elseif($isPassword)
                  <input type="password" name="password" class="form-control"
                         placeholder="{{ $mode === 'create' ? 'isi password' : 'kosongkan jika tidak ganti' }}">

                {{-- Checkbox --}}
                @elseif($inputType === 'checkbox')
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="{{ $name }}" value="1"
                           {{ (int)$value === 1 ? 'checked' : '' }}>
                    <label class="form-check-label">Aktif</label>
                  </div>

                {{-- Textarea --}}
                @elseif($inputType === 'textarea')
                  <textarea name="{{ $name }}" class="form-control" rows="3">{{ $value }}</textarea>

                {{-- Date/Time/Number/Text --}}
                @else
                  <input type="{{ $inputType }}" name="{{ $name }}" class="form-control" value="{{ $value }}">
                @endif

                @error($name)
                  <div class="text-danger small">{{ $message }}</div>
                @enderror
              </div>
            @endforeach
          </div>

          <button class="btn btn-primary">{{ $mode === 'create' ? 'Simpan' : 'Update' }}</button>
        </form>
      </div>
    </div>

  </div>
</div>
@endsection
