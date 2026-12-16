(function () {
    var modal     = document.getElementById('modalFoto');
    if (!modal) return;

    var nomeEl    = document.getElementById('modalFotoNome');
    var imgEl     = document.getElementById('modalFotoImg');
    var btnFechar = document.getElementById('btnFecharFoto');

    function abrir(btn) {
        nomeEl.textContent = btn.dataset.nome || '';
        imgEl.src          = btn.dataset.foto || '';
        imgEl.alt          = btn.dataset.nome || 'Foto do integrante';

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        modal.classList.add('active');
        modal.setAttribute('aria-hidden', 'false');
    }

    function fechar() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        modal.classList.remove('active');
        modal.setAttribute('aria-hidden', 'true');
        imgEl.src = '';
    }

    document.querySelectorAll('.js-btn-foto').forEach(function (btn) {
        btn.addEventListener('click', function () { abrir(btn); });
    });

    if (btnFechar) btnFechar.addEventListener('click', fechar);

    modal.addEventListener('click', function (e) {
        if (e.target === modal) fechar();
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') fechar();
    });
}());
