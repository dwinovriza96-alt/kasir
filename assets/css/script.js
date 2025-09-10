// Global JavaScript untuk Aplikasi Kasir

// Fungsi untuk inisialisasi datatable
function initializeDataTable() {
    $('#dataTable').DataTable({
        "language": {
            "lengthMenu": "Tampilkan _MENU_ data per halaman",
            "zeroRecords": "Tidak ada data yang ditemukan",
            "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
            "infoEmpty": "Tidak ada data tersedia",
            "infoFiltered": "(disaring dari _MAX_ total data)",
            "search": "Cari:",
            "paginate": {
                "first": "Pertama",
                "last": "Terakhir",
                "next": "Selanjutnya",
                "previous": "Sebelumnya"
            }
        },
        "responsive": true,
        "autoWidth": false,
        "order": [[0, 'asc']]
    });
}

// Fungsi untuk format angka ke Rupiah
function formatRupiah(angka) {
    if (!angka) return 'Rp 0';
    var number_string = angka.toString().replace(/[^,\d]/g, ''),
        split = number_string.split(','),
        sisa = split[0].length % 3,
        rupiah = split[0].substr(0, sisa),
        ribuan = split[0].substr(sisa).match(/\d{3}/gi);

    if (ribuan) {
        separator = sisa ? '.' : '';
        rupiah += separator + ribuan.join('.');
    }

    rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
    return 'Rp ' + rupiah;
}

// Fungsi untuk menghitung total transaksi
function hitungTotalTransaksi() {
    let total = 0;
    $('.subtotal').each(function() {
        total += parseFloat($(this).data('value')) || 0;
    });
    
    const diskon = parseFloat($('#diskon').val()) || 0;
    const totalBayar = total - diskon;
    const tunai = parseFloat($('#tunai').val()) || 0;
    const kembalian = tunai - totalBayar;
    
    $('#total-bayar').text(formatRupiah(total));
    $('#total_bayar').val(totalBayar);
    $('#kembalian').val(kembalian);
    
    // Validasi tunai
    if (tunai < totalBayar) {
        $('#kembalian').addClass('is-invalid');
    } else {
        $('#kembalian').removeClass('is-invalid');
    }
}

// Fungsi untuk menampilkan notifikasi
function showNotification(message, type = 'success') {
    const toast = $(`
        <div class="toast align-items-center text-white bg-${type} border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    `);
    
    $('.toast-notification').append(toast);
    const bsToast = new bootstrap.Toast(toast[0]);
    bsToast.show();
    
    // Hapus toast setelah ditutup
    toast.on('hidden.bs.toast', function() {
        $(this).remove();
    });
}

// Fungsi untuk validasi form
function validateForm(formId) {
    const form = document.getElementById(formId);
    if (!form.checkValidity()) {
        form.classList.add('was-validated');
        return false;
    }
    return true;
}

// Fungsi untuk reset form validation
function resetFormValidation(formId) {
    const form = document.getElementById(formId);
    form.classList.remove('was-validated');
}

// Fungsi untuk konfirmasi penghapusan
function confirmDelete(message = 'Yakin ingin menghapus data ini?') {
    return confirm(message);
}

// Fungsi untuk loading state button
function setButtonLoading(button, isLoading) {
    if (isLoading) {
        button.prop('disabled', true);
        button.html('<span class="loading-spinner"></span> Loading...');
    } else {
        button.prop('disabled', false);
        button.html(button.data('original-text'));
    }
}

// Document ready
$(document).ready(function() {
    // Inisialisasi DataTable
    if ($('#dataTable').length) {
        initializeDataTable();
    }
    
    // Inisialisasi tooltip
    $('[data-toggle="tooltip"]').tooltip();
    
    // Inisialisasi popover
    $('[data-toggle="popover"]').popover();
    
    // Handle form submission
    $('form').on('submit', function() {
        const button = $(this).find('button[type="submit"]');
        button.data('original-text', button.html());
        setButtonLoading(button, true);
    });
    
    // Auto calculate for transaction form
    if ($('#diskon').length && $('#tunai').length) {
        $('#diskon, #tunai').on('input', hitungTotalTransaksi);
    }
    
    // Auto format rupiah for price inputs
    $('.format-rupiah').on('keyup', function() {
        const value = $(this).val().replace(/\D/g, '');
        $(this).val(formatRupiah(value));
    });
    
    // Handle file input change
    $('.custom-file-input').on('change', function() {
        let fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').html(fileName);
    });
    
    // Sidebar toggle functionality
    $('#sidebarToggle, #sidebarToggleTop').on('click', function(e) {
        $('body').toggleClass('sidebar-toggled');
        $('.sidebar').toggleClass('toggled');
        if ($('.sidebar').hasClass('toggled')) {
            $('.sidebar .collapse').collapse('hide');
        }
    });
    
    // Close modal when clicking outside
    $('.modal').on('click', function(e) {
        if ($(e.target).hasClass('modal')) {
            $(this).modal('hide');
        }
    });
    
    // Auto dismiss alerts
    $('.alert').delay(3000).fadeOut('slow', function() {
        $(this).alert('close');
    });
    
    // Keyboard shortcuts
    $(document).keydown(function(e) {
        // Ctrl + P untuk print
        if (e.ctrlKey && e.key === 'p') {
            e.preventDefault();
            window.print();
        }
        
        // Ctrl + N untuk new transaction
        if (e.ctrlKey && e.key === 'n') {
            e.preventDefault();
            window.location.href = 'order.php';
        }
        
        // Esc untuk close modal
        if (e.key === 'Escape') {
            $('.modal').modal('hide');
        }
    });
    
    // Responsive table handling
    function handleResponsiveTables() {
        $('.table-responsive').each(function() {
            if ($(this).innerWidth() < $(this).find('table').outerWidth()) {
                $(this).addClass('scrolled');
            } else {
                $(this).removeClass('scrolled');
            }
        });
    }
    
    $(window).resize(handleResponsiveTables);
    handleResponsiveTables();
    
    // Smooth scrolling untuk anchor links
    $('a[href^="#"]').on('click', function(e) {
        e.preventDefault();
        $('html, body').animate({
            scrollTop: $($(this).attr('href')).offset().top - 70
        }, 500);
    });
    
    // Real-time clock
    function updateClock() {
        const now = new Date();
        const timeString = now.toLocaleTimeString('id-ID', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        });
        const dateString = now.toLocaleDateString('id-ID', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
        
        $('#current-time').text(timeString);
        $('#current-date').text(dateString);
    }
    
    setInterval(updateClock, 1000);
    updateClock();
    
    // Auto logout timer (jika diperlukan)
    let inactivityTime = function() {
        let time;
        window.onload = resetTimer;
        document.onmousemove = resetTimer;
        document.onkeypress = resetTimer;
        
        function logout() {
            // alert('Sesi akan berakhir karena tidak ada aktivitas. Silakan login kembali.');
            // window.location.href = 'actions/logout.php';
        }
        
        function resetTimer() {
            clearTimeout(time);
            time = setTimeout(logout, 1800000); // 30 menit
        }
    };
    
    // Panggil fungsi inactivity timer jika diperlukan
    // inactivityTime();
});

// Export fungsi untuk digunakan di file lain
window.App = {
    formatRupiah,
    showNotification,
    validateForm,
    resetFormValidation,
    confirmDelete,
    setButtonLoading
};