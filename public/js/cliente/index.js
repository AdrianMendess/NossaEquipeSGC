document.addEventListener('DOMContentLoaded', () => {
    const searchInput  = document.getElementById('busca');
    const filterTipo   = document.getElementById('tipo');
    const filterStatus = document.getElementById('status');
    const rows         = document.querySelectorAll('#clienteTableBody tr[data-nome]');
    const totalVisible = document.getElementById('totalVisible');

    function filtrar() {
        const search  = (searchInput?.value || '').toLowerCase().trim();
        const digitos = search.replace(/\D/g, '');
        const tipo    = filterTipo?.value || '';
        const status  = filterStatus?.value || '';
        let visible   = 0;

        rows.forEach(row => {
            const matchNome   = row.dataset.nome.includes(search);
            const matchDoc    = digitos !== '' && row.dataset.documento.includes(digitos);
            const matchSearch = !search || matchNome || matchDoc;

            const matchTipo   = !tipo   || row.dataset.tipo === tipo;
            const matchStatus = !status || row.dataset.status === status;
            const show        = matchSearch && matchTipo && matchStatus;

            row.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        if (totalVisible) {
            totalVisible.textContent = `${visible} cliente(s)`;
        }
    }

    searchInput?.addEventListener('input', filtrar);
    filterTipo?.addEventListener('change', filtrar);
    filterStatus?.addEventListener('change', filtrar);
});

document.addEventListener('click', (e) => {
    const btn = e.target.closest('.js-copy-doc');
    if (!btn) return;

    navigator.clipboard.writeText(btn.dataset.doc).then(() => {
        const icon = btn.querySelector('i');
        icon.className = 'fa-solid fa-check text-xs text-emerald-600';
        setTimeout(() => {
            icon.className = 'fa-regular fa-copy text-xs';
        }, 1500);
    });
});