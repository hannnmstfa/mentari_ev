@props([
    'perPage' => 10,
    'searchable' => true,
    'sortable' => true,
    'paging' => true,
    'numeric' => true,
    'skipColumn' => [],
])
<script>
    const dataTables = {};
    const LOADING_DELAY = 1200;

    function initDataTable(tableId, loaderSelector) {
        const tableEl = document.getElementById(tableId);
        const loaderEl = document.querySelector(loaderSelector);

        if (!tableEl || typeof simpleDatatables.DataTable === 'undefined') {
            return;
        }

        // Destroy DataTable lama
        if (dataTables[tableId]) {
            dataTables[tableId].destroy(true);
            dataTables[tableId] = null;
        }

        // Hapus wrapper lama jika ada
        const oldWrapper = tableEl.closest(".datatable-wrapper");
        if (oldWrapper) {
            oldWrapper.replaceWith(tableEl);
        }

        // Sembunyikan tabel
                tableEl.style.display = "none";
    
                    // Init DataTable
        dataTables[tableId] = new simpleDatatables.DataTable(tableEl, {
            paging: @js($paging),
            perPage: {{ $perPage }},
            searchable: @js($searchable),
            sortable: @js($sortable),
            numeric: @js($numeric),
            searchAnd: true,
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

    //     document.getElementById('btnCsv')?.addEventListener('click', () => {
    //                 const monthInput = document.querySelector('input[type="month"]');
    //                 const filename = monthInput
    // ? `laporan-${monthInput.value}`
    // : `laporan-${new Date().toISOString().slice(0,10)}`;
    //                 simpleDatatables.exportCSV(dataTables[tableId], {
    //                     download: true,
    //                     lineDelimiter: "\n",
    //                     columnDelimiter: ";",
    //                     filename: filename,
    //                     skipColumn: @js($skipColumn),
    //                 });
    //             });

        // Wrapper baru yang dibuat SimpleDataTables
        const wrapper = tableEl.closest(".datatable-wrapper");

        if (wrapper) {
            wrapper.style.display = "none";
        }

        const rebindFlowbite = () => {
            document.querySelectorAll("[data-modal-toggle]").forEach(el => {
                const clone = el.cloneNode(true);
                el.parentNode.replaceChild(clone, el);
            });

            if (typeof window.initFlowbite === "function") {
                window.initFlowbite();
            }
        };

        dataTables[tableId].on("datatable.page", rebindFlowbite);
        dataTables[tableId].on("datatable.sort", rebindFlowbite);
        dataTables[tableId].on("datatable.update", rebindFlowbite);

        setTimeout(() => {
            if (loaderEl) {
                loaderEl.style.display = "none";
            }

            if (wrapper) {
                wrapper.style.display = "";
            }

            tableEl.style.display = "table";

            rebindFlowbite();
        }, LOADING_DELAY);
    }

    function reloadAllTables() {
        initDataTable("myTable", "#loader");
        initDataTable("myTable2", "#loader2");
    }

    document.addEventListener("DOMContentLoaded", () => {
        reloadAllTables();
    });

    document.addEventListener("livewire:initialized", () => {
        Livewire.on("datatable:reload", () => {
            requestAnimationFrame(() => {
                reloadAllTables();
            });
        });
    });
</script>