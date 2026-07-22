import $ from "jquery";
window.$ = window.jQuery = $;

// import "./bootstrap";
import Alpine from "alpinejs";
window.Alpine = Alpine;
Alpine.start();

// DataTables default
import "datatables.net-dt/css/dataTables.dataTables.css";
import DataTable from "datatables.net-dt";

// SweetAlert2
import Swal from "sweetalert2";
import "sweetalert2/dist/sweetalert2.min.css";
window.Swal = Swal;

const dtConfig = {
    "language": {
        "searchPlaceholder": "Cari...",
        "search": "",
        "lengthMenu": "Tampilkan _MENU_ data",
        "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
        "infoEmpty": "Menampilkan 0 sampai 0 dari 0 data",
        "infoFiltered": "(disaring dari _MAX_ data keseluruhan)",
        "zeroRecords": "Tidak ditemukan data yang sesuai",
        "paginate": {
            "first": "Pertama",
            "last": "Terakhir",
            "next": "Selanjutnya",
            "previous": "Sebelumnya"
        }
    },
    "dom": '<"flex flex-col md:flex-row justify-between items-center mb-4 gap-4"lf>rt<"flex flex-col md:flex-row justify-between items-center mt-4 gap-4"ip>',
    "classes": {
        "sWrapper": "dataTables_wrapper dt-tailwindcss",
        "sFilterInput": "rounded-xl border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500/50 text-sm ml-2",
        "sLengthSelect": "rounded-xl border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500/50 text-sm mr-2",
    }
};

$(document).ready(function () {
    // Inisialisasi DataTables
    if ($('#petaniTable').length) $('#petaniTable').DataTable(dtConfig);
    if ($('#mitraTable').length) $('#mitraTable').DataTable(dtConfig);
    if ($('#panenTable').length) $('#panenTable').DataTable(dtConfig);
    if ($('#klasifikasiTable').length) $('#klasifikasiTable').DataTable(dtConfig);
    if ($('#distribusiTable').length) $('#distribusiTable').DataTable(dtConfig);
    if ($('#usersTable').length) $('#usersTable').DataTable(dtConfig);

    // Global Delete Confirmation
    $('.btn-delete').on('click', function(e) {
        e.preventDefault();
        let form = $(this).closest('form');
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#94a3b8',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
});
