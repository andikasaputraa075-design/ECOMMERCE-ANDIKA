{{-- ================================================
FILE: resources/views/partials/flash-messages.blade.php
TEMA: Islamic • Elegant • Smooth UX • Variasi Animasi
================================================ --}}

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // 🔹 Toast Islami Hijau Lembut (Success)
    const toastIslamicSuccess = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3500,
        timerProgressBar: true,
        background: '#e8f5e9', // hijau lembut
        color: '#1b5e20',
        iconColor: '#388e3c',
        showClass: {
            popup: 'animate__animated animate__fadeInRight animate__faster'
        },
        hideClass: {
            popup: 'animate__animated animate__fadeOutRight animate__faster'
        },
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });

    // 🔹 Toast Error Merah (Error)
    const toastIslamicError = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: true,
        confirmButtonText: 'InsyaAllah Diperbaiki',
        confirmButtonColor: '#c62828',
        background: '#fce4ec', // pink lembut
        color: '#880e4f',
        iconColor: '#c62828',
        showClass: {
            popup: 'animate__animated animate__fadeInLeft animate__faster'
        },
        hideClass: {
            popup: 'animate__animated animate__fadeOutLeft animate__faster'
        }
    });

    // 🔹 Toast Info Biru (Info)
    const toastIslamicInfo = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: true,
        confirmButtonText: 'Mengerti',
        confirmButtonColor: '#1565c0',
        background: '#e3f2fd', // biru lembut
        color: '#0d47a1',
        iconColor: '#1565c0',
        showClass: {
            popup: 'animate__animated animate__zoomIn animate__faster'
        },
        hideClass: {
            popup: 'animate__animated animate__zoomOut animate__faster'
        }
    });

    // 🔹 Toast Warning Kuning (Validation)
    const toastIslamicWarning = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: true,
        confirmButtonText: 'InsyaAllah Diperbaiki',
        confirmButtonColor: '#ef6c00',
        background: '#fffde7', // kuning lembut
        color: '#f57f17',
        iconColor: '#ef6c00',
        showClass: {
            popup: 'animate__animated animate__fadeInUp animate__faster'
        },
        hideClass: {
            popup: 'animate__animated animate__fadeOutDown animate__faster'
        }
    });

    // Fungsi umum untuk success toast
    function fireIslamicSuccess(message) {
        toastIslamicSuccess.fire({
            icon: 'success',
            title: 'Alhamdulillah!',
            text: message
        });
    }

    // Fungsi umum untuk error toast
    function fireIslamicError(message) {
        toastIslamicError.fire({
            icon: 'error',
            title: 'Astaghfirullah!',
            text: message
        });
    }

    // Fungsi umum untuk info toast
    function fireIslamicInfo(message) {
        toastIslamicInfo.fire({
            icon: 'info',
            title: 'Perhatian',
            text: message
        });
    }

    // Fungsi umum untuk warning/validation toast
    function fireIslamicWarning(errorsHtml) {
        toastIslamicWarning.fire({
            icon: 'warning',
            title: 'Mohon Diperhatikan',
            html: errorsHtml
        });
    }
</script>

{{-- SUCCESS --}}
@if(session('success'))
<script>
    fireIslamicSuccess(@json(session('success')));
</script>
@endif

{{-- ERROR --}}
@if(session('error'))
<script>
    fireIslamicError(@json(session('error')));
</script>
@endif

{{-- INFO --}}
@if(session('info'))
<script>
    fireIslamicInfo(@json(session('info')));
</script>
@endif

{{-- VALIDATION ERRORS --}}
@if($errors->any())
<script>
    let errorsList = `<div style="text-align:left; font-size:14px;">
        <p style="margin-bottom:8px;">Mohon periksa kembali isian berikut:</p>
        <ul style="padding-left:18px;">`;
        @foreach ($errors->all() as $error)
            errorsList += `<li style="margin-bottom:4px;">{{ $error }}</li>`;
        @endforeach
    errorsList += `</ul></div>`;

    fireIslamicWarning(errorsList);
</script>
@endif
