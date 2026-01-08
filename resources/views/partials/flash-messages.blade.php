{{-- ================================================
FILE: resources/views/partials/flash-messages.blade.php
TEMA: Islamic • Elegant • Smooth UX
================================================ --}}

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    const toastIslamic = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3500,
        timerProgressBar: true,
        background: '#ffffff',
        color: '#2e7d32',
        showClass: {
            popup: 'animate__animated animate__fadeInDown animate__faster'
        },
        hideClass: {
            popup: 'animate__animated animate__fadeOutUp animate__faster'
        },
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });
</script>

{{-- SUCCESS --}}
@if(session('success'))
<script>
    toastIslamic.fire({
        icon: 'success',
        iconColor: '#2e7d32',
        title: 'Alhamdulillah',
        text: @json(session('success'))
    });
</script>
@endif

{{-- ERROR --}}
@if(session('error'))
<script>
    Swal.fire({
        icon: 'error',
        iconColor: '#c62828',
        title: 'Mohon Maaf',
        text: @json(session('error')),
        confirmButtonText: 'Baik',
        confirmButtonColor: '#c62828',
        background: '#fff',
        showClass: {
            popup: 'animate__animated animate__zoomIn animate__faster'
        },
        hideClass: {
            popup: 'animate__animated animate__zoomOut animate__faster'
        }
    });
</script>
@endif

{{-- INFO --}}
@if(session('info'))
<script>
    Swal.fire({
        icon: 'info',
        iconColor: '#1565c0',
        title: 'Informasi',
        text: @json(session('info')),
        confirmButtonText: 'Mengerti',
        confirmButtonColor: '#1565c0',
        background: '#fff',
        showClass: {
            popup: 'animate__animated animate__fadeIn animate__faster'
        }
    });
</script>
@endif

{{-- VALIDATION ERRORS --}}
@if($errors->any())
<script>
    Swal.fire({
        icon: 'warning',
        iconColor: '#ef6c00',
        title: 'Perlu Diperbaiki',
        html: `
            <div style="text-align:left; font-size:14px;">
                <p style="margin-bottom:8px;">
                    Mohon periksa kembali isian berikut:
                </p>
                <ul style="padding-left:18px;">
                    @foreach ($errors->all() as $error)
                        <li style="margin-bottom:4px;">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        `,
        confirmButtonText: 'InsyaAllah Diperbaiki',
        confirmButtonColor: '#ef6c00',
        background: '#fff',
        showClass: {
            popup: 'animate__animated animate__fadeInUp animate__faster'
        }
    });
</script>
@endif
