// Form validation and utilities
document.addEventListener('DOMContentLoaded', function () {

    // Auto-hide flash messages after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 300);
        }, 5000);
    });

    // Confirm delete
    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function (e) {
            if (!confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                e.preventDefault();
            }
        });
    });

    // Format currency inputs
    const currencyInputs = document.querySelectorAll('.currency-input');
    currencyInputs.forEach(input => {
        input.addEventListener('input', function (e) {
            let value = e.target.value.replace(/[^0-9]/g, '');
            e.target.value = value;
        });
    });

    // Plat nomor uppercase
    const platInputs = document.querySelectorAll('.plat-input');
    platInputs.forEach(input => {
        input.addEventListener('input', function (e) {
            e.target.value = e.target.value.toUpperCase();
        });
    });
});

// Calculate parking fee
function calculateParkingFee(waktuMasuk, waktuKeluar, tarifPerJam) {
    const start = new Date(waktuMasuk);
    const end = new Date(waktuKeluar);
    const diff = (end - start) / 1000 / 60 / 60; // hours
    const hours = Math.ceil(diff);
    return hours * tarifPerJam;
}

// Format rupiah
function formatRupiah(number) {
    return 'Rp ' + number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

// Print receipt
function printReceipt() {
    window.print();
}
