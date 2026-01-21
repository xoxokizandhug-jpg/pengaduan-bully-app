<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
  <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicon.ico') }}">
  <title>@yield('title', 'PENGADUAN BULLY')</title>

  {{-- CSS --}}
  <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome/css/fontawesome.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome/css/all.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/plugins/datatables/datatables.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/select2.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-datetimepicker.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>

<body>
@php
  $user = Auth::user();
  $nama = $user->nama ?? 'User';
  $role = $user->level_user->nama_level ?? 'User';
@endphp

<div class="main-wrapper">

  {{-- HEADER --}}
  <div class="header">
    <div class="header-left">
      <a href="{{ route('dashboard') }}" class="logo">
        <img src="{{ asset('assets/img/logo-icon.png') }}" width="40" height="40" alt="">
        <span>BULLY REPORT</span>
      </a>
    </div>

    <a id="toggle_btn" href="javascript:void(0);">
      <i class="fas fa-chevron-left"></i>
    </a>

    <a id="mobile_btn" class="mobile_btn" href="#sidebar">
      <i class="fas fa-bars"></i>
    </a>

    <div class="header-nav-blk">
      <h4>@yield('header_title', 'Dashboard')</h4>
      <span>@yield('header_subtitle', 'Sistem Pengaduan Bullying') — {{ $nama }} ({{ $role }})</span>
    </div>
  </div>
  {{-- /HEADER --}}

  {{-- SIDEBAR --}}
  <div class="sidebar" id="sidebar">
    <div class="sidebar-inner slimscroll">
      <div id="sidebar-menu" class="sidebar-menu">
        <ul>
          @if(isset($sidebarMenus))
              @foreach($sidebarMenus as $menu)
                @if(empty($menu->parent_id))
                   {{-- Check if has children --}}
                   @php
                     $children = $sidebarMenus->where('parent_id', $menu->id_menu);
                   @endphp

                   @if($children->count() > 0)
                     <li class="submenu">
                        <a href="javascript:void(0);">
                          <i class="fas fa-{{ $menu->icon ?? 'circle' }}"></i>
                          <span>{{ $menu->nama_menu }}</span>
                          <span class="menu-arrow"><i class="fas fa-chevron-right"></i></span>
                        </a>
                        <ul>
                           @foreach($children as $child)
                             <li><a href="{{ url($child->url) }}">{{ $child->nama_menu }}</a></li>
                           @endforeach
                        </ul>
                     </li>
                   @else
                     <li class="{{ request()->is($menu->url . '*') ? 'active' : '' }}">
                        <a href="{{ url($menu->url) }}">
                           <i class="fas fa-{{ $menu->icon ?? 'circle' }}"></i>
                           <span>{{ $menu->nama_menu }}</span>
                        </a>
                     </li>
                   @endif
                @endif
              @endforeach
          @endif

          {{-- LOGOUT --}}
          <li>
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="btn btn-link w-100 text-start" style="text-decoration:none;">
                <i class="fas fa-sign-out-alt"></i> <span style="color: #6c757d;">Logout</span>
              </button>
            </form>
          </li>
        </ul>
      </div>
    </div>
  </div>
  {{-- /SIDEBAR --}}

  {{-- CONTENT --}}
  <div class="page-wrapper bg-wrapper">
    <div class="content">
        @yield('content')
    </div>
    
    <footer>
        <p>Copyright © 2025 PENGADUAN BULLY SEKOLAH.</p>
    </footer>
  </div>
  {{-- /CONTENT --}}

</div>

<div class="sidebar-overlay" data-reff=""></div>

{{-- JS --}}
<script src="{{ asset('assets/js/jquery-3.6.0.min.js') }}"></script>
<script src="{{ asset('assets/js/popper.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/plugins/datatables/datatables.min.js') }}"></script>
<script src="{{ asset('assets/js/jquery.slimscroll.js') }}"></script>
<script src="{{ asset('assets/js/select2.min.js') }}"></script>
<script src="{{ asset('assets/js/moment.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap-datetimepicker.min.js') }}"></script>
<script src="{{ asset('assets/js/app.js') }}"></script>

@stack('scripts')
</body>
</html>
