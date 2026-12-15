document.addEventListener('DOMContentLoaded', () => {
    const searchInput  = document.getElementById('busca');
    const filterStatus = document.getElementById('filterStatus');
    const rows         = document.querySelectorAll('#equipeTableBody tr[data-nome]');

    function filtrar() {
        const search = (searchInput?.value || '').toLowerCase().trim();
        const status = filterStatus?.value || '';

        rows.forEach(row => {
            const matchNome   = row.dataset.nome.includes(search);
            const matchCargo  = row.dataset.cargo.includes(search);
            const matchSearch = !search || matchNome || matchCargo;

            const matchStatus = !status || row.dataset.status === status;
            const show        = matchSearch && matchStatus;

            row.style.display = show ? '' : 'none';
        });
    }

    searchInput?.addEventListener('input', filtrar);
    filterStatus?.addEventListener('change', filtrar);
});
