// assets/js/app.js
document.addEventListener('DOMContentLoaded', function () {
    const tables = document.querySelectorAll('.datatable-sia');
    tables.forEach(function (tbl) {
        new DataTable(tbl, {
            language: {
                search: "Cari Data:",
                lengthMenu: "Tampilkan _MENU_ entitas",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ entitas",
                infoEmpty: "Menampilkan 0 entitas",
                zeroRecords: "Data tidak ditemukan",
                paginate: {
                    previous: "Sebelumnya",
                    next: "Berikutnya"
                }
            }
        });
    });
});
