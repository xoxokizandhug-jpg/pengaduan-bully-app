@extends('layouts.app')

@section('header_title', 'Hak Akses Menu')

@section('content')
<section class="section"> 
   <div class="row"> 
     <div class="col-lg-12"> 
 
       <div class="card"> 
         <div class="card-body"> 
           <h5 class="card-title">Pengaturan Hak Akses Menu</h5> 
 
           <div class="table-responsive"> 
             <table class="table table-bordered text-center align-middle"> 
              <thead class="table-light"> 
                 <tr> 
                     <th style="width:200px">Level</th> 
                     @foreach ($menu as $m)
                         @if ($m->url != '#')
                             <th>{{ $m->nama_menu }}</th> 
                         @endif
                     @endforeach
                 </tr> 
              </thead> 
             
              <tbody> 
                 @foreach ($level as $l)
                 <tr> 
                     <td class="text-start fw-bold">{{ $l->nama_level }}</td> 
             
                     @foreach ($menu as $m)
                         @if ($m->url != '#')
                         <td> 
                             <input 
                                 type="checkbox" 
                                 class="form-check-input privilege-checkbox" 
                                 data-level="{{ $l->id_level }}" 
                                 data-menu="{{ $m->id_menu }}" 
                                 {{ isset($privileges[$l->id_level][$m->id_menu]) ? 'checked' : '' }}
                             > 
                         </td> 
                         @endif
                     @endforeach
             
                 </tr> 
                 @endforeach
              </tbody> 
             </table> 
 
             <div id="loadingPrivileges" class="text-center my-2" style="display:none;"> 
                 <div class="spinner-border text-primary" role="status"> 
                     <span class="visually-hidden">Loading...</span> 
                 </div> 
                 <div>Sedang menyimpan...</div> 
             </div> 
 
             <div class="mt-3 text-end"> 
                 <button id="savePrivileges" class="btn btn-primary">Simpan Hak Akses</button> 
             </div> 
 
           </div> 
 
           <div class="mt-3"> 
             <small class="text-muted"> 
               Centang menu untuk mengaktifkan akses pada level terkait. 
             </small> 
           </div> 
 
         </div> 
       </div> 
 
     </div> 
   </div> 
 </section> 

 @push('scripts')
 <script> 
 document.getElementById('savePrivileges').addEventListener('click', function() { 
     const checkboxes = document.querySelectorAll('.privilege-checkbox'); 
     let data = []; 
 
     checkboxes.forEach(cb => { 
         data.push({ 
             level: cb.dataset.level, 
             menu: cb.dataset.menu, 
             checked: cb.checked ? 1 : 0 
         }); 
     }); 
 
     const loading = document.getElementById('loadingPrivileges'); 
     const btnSave = this; 
 
     // tampilkan loading & disable tombol 
     loading.style.display = 'block'; 
     btnSave.disabled = true;

     fetch('{{ route('privileges.store') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ data: data })
     })
     .then(response => response.json())
     .then(result => {
         loading.style.display = 'none';
         btnSave.disabled = false;
         if(result.status === 'success') {
             alert('Hak akses berhasil disimpan!');
             window.location.reload();
         } else {
             alert('Gagal menyimpan: ' + (result.message || 'Unknown error'));
         }
     })
     .catch(error => {
         loading.style.display = 'none';
         btnSave.disabled = false;
         console.error('Error:', error);
         alert('Terjadi kesalahan sistem.');
     });
 });
 </script> 
 @endpush
@endsection
