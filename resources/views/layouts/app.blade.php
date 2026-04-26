<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="icon" href="{{ asset('img/logo hypo.jpeg') }}" type="image/jpeg">

    @include('layouts.styles')

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>
        @if(request()->is('dashboard'))
            Dashboard - Hypo Studio
        @elseif(request()->is('produk*'))
            Data Produk - Hypo Studio
        @elseif(request()->is('penjualan*'))
            Penjualan - Hypo Studio
        @elseif(request()->is('laporan-penjualan*'))
            Laporan Penjualan - Hypo Studio
        @elseif(request()->is('laporan*'))
            Laporan Penjualan - Hypo Studio
        @elseif(request()->is('forecast*') || request()->is('laporan-peramalan*'))
            Laporan Peramalan - Hypo Studio
        @else
            Sistem Peramalan Penjualan Kaos Polos
        @endif
    </title>
</head>

<body class="bg-light sidebar-active">
    @include('layouts.sidebar')
    @include('layouts.topbar')

    <div class="main-content">
        <div class="container-fluid">
            @yield('content')
        </div>
    </div>

    @include('layouts.scripts')


    @sectionMissing('peramalan')
    @endif

    @yield('js')

    @include('sweetalert::alert')
    @if (is_object($errors) && $errors->any())
        <div id="ERROR_COPY" style="display: none;" class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <h6>{{ $error }}</h6>
            @endforeach
        </div>
    @endif

    @if (config('sweetalert.animation.enable'))
        <link rel="stylesheet" href="{{ config('sweetalert.animatecss') }}">
    @endif
    <script src="{{ $cdn ?? asset('vendor/sweetalert/sweetalert.all.js') }}"></script>

    <script type="text/javascript">
        // Sidebar Toggle
        const sidebarToggler = document.getElementById('sidebarToggler');
        if (sidebarToggler) {
            sidebarToggler.addEventListener('click', function() {
                document.body.classList.toggle('sidebar-active');
            });
        }

        // Close sidebar when clicking on a nav link (mobile)
        const sidebarLinks = document.querySelectorAll('.sidebar-nav .nav-link');
        sidebarLinks.forEach(link => {
            link.addEventListener('click', function() {
                if (window.innerWidth <= 992) {
                    document.body.classList.remove('sidebar-active');
                }
            });
        });

        var cekError = {{ (is_object($errors) && $errors->any()) ? 'true' : 'false' }};
        var ht = $("#ERROR_COPY").html();
        if (cekError) {
            Swal.fire({
                title: 'Errors',
                icon: 'error',
                html: ht,
                showCloseButton: true,
            });
        }

        $('.btn-delete').on('click', function(e) {
            e.preventDefault();
            var form = $(this).closest("form");
            Swal.fire({
                title: 'Apakah kamu yakin ?',
                text: "Data akan dihapus dari database",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: "Ya, Hapus !",
                cancelButtonText: "Batal",
                closeOnConfirm: false,
                closeOnCancel: false
            }).then((result) => {
                if (result.value) {
                    console.log(form.attr('action'));
                    form.submit();
                } else if (
                    /* Read more about handling dismissals below */
                    result.dismiss === Swal.DismissReason.cancel
                ) {
                    Swal.fire(
                        'Dibatalkan !',
                        'Data tidak berhasil terhapus',
                        'error'
                    )
                }
            });
        });

        // Konfirmasi Logout dengan Sweet Alert
        function confirmLogout() {
            Swal.fire({
                title: 'Apakah Anda yakin ingin keluar?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Keluar',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('logout-form').submit();
                }
            });
        }

        // ===== SCROLL POSITION MANAGEMENT - Maintain scroll position after edit/delete =====
        document.addEventListener('DOMContentLoaded', function() {
            // Restore scroll position saat halaman load kembali
            const savedScroll = sessionStorage.getItem('pageScrollPosition');
            if (savedScroll !== null) {
                // Delay sedikit untuk pastikan halaman udah fully rendered
                setTimeout(() => {
                    window.scrollTo(0, parseInt(savedScroll));
                }, 100);
                sessionStorage.removeItem('pageScrollPosition');
            }
        });

        // Intercept semua link dan button untuk save scroll position
        document.addEventListener('click', function(e) {
            const link = e.target.closest('a');
            const button = e.target.closest('button[type="submit"], input[type="submit"]');
            
            // Save scroll position ketika user click navigasi
            if (link || button) {
                const href = link ? link.getAttribute('href') : '';
                const formAction = button ? button.closest('form')?.getAttribute('action') : '';
                
                // Save untuk edit/delete/detail/create/import navigasi
                if (href || formAction) {
                    sessionStorage.setItem('pageScrollPosition', window.scrollY);
                }
            }
        });

        // Backup: save scroll position saat form submit juga
        document.addEventListener('submit', function(e) {
            const form = e.target;
            if (form) {
                sessionStorage.setItem('pageScrollPosition', window.scrollY);
            }
        });
    </script>
</body>

</html>
