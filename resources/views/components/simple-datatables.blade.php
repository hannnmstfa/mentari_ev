<script>
    const dataTables = {};

    function initDataTable(tableId, loaderSelector) {
        const tableEl = document.getElementById(tableId);
        const loaderEl = document.querySelector(loaderSelector);

        if (!tableEl || typeof simpleDatatables.DataTable === 'undefined') {
            return;
        }

        // Destroy instance lama
        if (dataTables[tableId]) {
            dataTables[tableId].destroy(true);
            dataTables[tableId] = null;
        }

        // Hapus wrapper lama jika masih ada
        const wrapper = tableEl.closest(".datatable-wrapper");
        if (wrapper) {
            wrapper.replaceWith(tableEl);
        }

        // Init DataTable
        dataTables[tableId] = new simpleDatatables.DataTable(tableEl, {
            paging: true,
            perPage: 10,
            searchable: true,
            sortable: true,
            numeric: true,
            labels: {
                placeholder: "Cari data...",
                searchTitle: "Cari data di tabel",
                pageTitle: "Halaman {page}",
                perPage: "",
                noRows: "Belum ada data",
                info: "Menampilkan {start} sampai {end} dari {rows} data",
                noResults: "Tidak ditemukan data yang sama",
            },
        });

        // Rebind Flowbite
        const rebindFlowbite = () => {
            document.querySelectorAll('[data-modal-toggle]').forEach(el => {
                const clone = el.cloneNode(true);
                el.parentNode.replaceChild(clone, el);
            });

            if (typeof window.initFlowbite === 'function') {
                window.initFlowbite();
            }
        };

        dataTables[tableId].on('datatable.page', rebindFlowbite);
        dataTables[tableId].on('datatable.sort', rebindFlowbite);
        dataTables[tableId].on('datatable.update', rebindFlowbite);

        if (loaderEl) {
            loaderEl.style.display = "none";
        }

        tableEl.style.display = "table";

        rebindFlowbite();
    }

    document.addEventListener('DOMContentLoaded', () => {
        initDataTable("myTable", "#loader");
        initDataTable("myTable2", "#loader2");
    });

    document.addEventListener('livewire:initialized', () => {
        Livewire.on('datatable:reload', () => {
            requestAnimationFrame(() => {
                initDataTable("myTable", "#loader");
                initDataTable("myTable2", "#loader2");
            });
        });
    });
</script>