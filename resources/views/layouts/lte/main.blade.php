<!DOCTYPE html>
<html lang="en">
  @include('layouts.lte.head')

  <body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

      <div class="preloader flex-column justify-content-center align-items-center">
        <img class="animation__shake" src="{{ asset('dist/img/AdminLTELogo.png') }}" alt="AdminLTELogo" height="60" width="60">
      </div>

      @include('layouts.lte.navbar')
      @include('layouts.lte.sidebar')

      <div class="content-wrapper">
        <section class="content">
          <div class="container-fluid">
            @yield('content')
          </div>
        </section>
      </div>

      @include('layouts.lte.footer')

    </div>

    <script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('dist/js/adminlte.min.js') }}"></script>
  </body>
</html>
