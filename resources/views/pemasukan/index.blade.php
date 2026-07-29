<x-app-layout>
    <livewire:pemasukan-sepeda/>
</x-app-layout>
<!-- <script>
    // Menambahkan nomor urut ke tabel transaksi
    document.addEventListener("DOMContentLoaded", function () {
        const rows = document.querySelectorAll("#tbody tr");
        rows.forEach((row, index) => {
            const idCell = row.querySelector(".auto-no");
            if (idCell) {
                idCell.textContent = index + 1; // Menambahkan nomor urut dimulai dari 1
            }
        });
    });
    document.addEventListener("DOMContentLoaded", function () {
        const searchInput = document.getElementById("table-search");
        const searchForm = document.getElementById("searchForm");

        // Listen for changes in the search input
        searchInput.addEventListener("input", function () {
            if (searchInput.value.trim() === "") {
                // If the search input is empty, reload the page or submit the form
                searchForm.submit();
            }
        });

        // Set the cursor position to the end of the input value
        if (searchInput) {
            searchInput.addEventListener("focus", function () {
                const length = searchInput.value.length;
                searchInput.setSelectionRange(length, length);
            });
        }
    });
</script> -->