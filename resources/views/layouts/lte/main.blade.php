<!DOCTYPE html>
<html lang="en">
<head>
    @include('layouts.lte.head')
</head>

<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    {{-- Navbar --}}
    @include('layouts.lte.navbar')

    {{-- Sidebar --}}
    @include('layouts.lte.sidebar')

    {{-- Content --}}
    <div class="content-wrapper">
        @yield('content')
    </div>

    {{-- Footer --}}
    @include('layouts.lte.footer')

    {{-- Control Sidebar --}}
    <aside class="control-sidebar control-sidebar-dark"></aside>

</div> <!-- /.wrapper -->

{{-- Scripts --}}
@include('layouts.lte.scripts')

</body>
</html>
