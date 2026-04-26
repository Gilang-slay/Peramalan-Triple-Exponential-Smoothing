<!-- Lucide Icons CDN - Fixed Version -->
<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>

<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('vendor/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}"></script>
<script src="{{ asset('vendor/bootstrap-datepicker/locales/bootstrap-datepicker.id.min.js') }}"></script>
<script src="{{ asset('vendor/chartjs/dist/chart.min.js') }}"></script>
<script src="{{ asset('vendor/datatables/datatables.min.js') }}"></script>

<!-- Initialize Lucide Icons -->
<script>
    // Wait for Lucide script to load completely
    window.addEventListener('load', function() {
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
            console.log('✓ Lucide icons initialized successfully');
        } else {
            console.error('✗ Lucide library not loaded');
        }
    });

    // Also try on DOMContentLoaded as fallback
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(function() {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
                console.log('✓ Lucide icons re-initialized on DOMContentLoaded');
            }
        }, 300);
    });
</script>
