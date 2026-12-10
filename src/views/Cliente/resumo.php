<?php
/**
 * @var int $totalClientes
 * @var int $ativos
 * @var int $inativos
 * @var int $pessoaJuridica
 */
?>
<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <div class="rounded-2xl border border-slate-200 bg-white p-5">
        <div class="flex items-start justify-between gap-3">
            <div>
                <p class="text-sm font-medium text-slate-600">Total</p>
                <p class="mt-2 text-2xl font-semibold text-slate-900"><?= $totalClientes ?></p>
                <p class="mt-1 text-xs text-slate-500">Clientes cadastrados</p>
            </div>
            <div class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-slate-700">
                <i class="fa-solid fa-users"></i>
            </div>
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5">
        <div class="flex items-start justify-between gap-3">
            <div>
                <p class="text-sm font-medium text-slate-600">Ativos</p>
                <p class="mt-2 text-2xl font-semibold text-slate-900"><?= $ativos ?></p>
                <p class="mt-1 text-xs text-slate-500">Status ativo</p>
            </div>
            <div class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                <i class="fa-solid fa-circle-check"></i>
            </div>
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5">
        <div class="flex items-start justify-between gap-3">
            <div>
                <p class="text-sm font-medium text-slate-600">Inativos</p>
                <p class="mt-2 text-2xl font-semibold text-slate-900"><?= $inativos ?></p>
                <p class="mt-1 text-xs text-slate-500">Status inativo</p>
            </div>
            <div class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-rose-100 text-rose-700">
                <i class="fa-solid fa-circle-xmark"></i>
            </div>
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5">
        <div class="flex items-start justify-between gap-3">
            <div>
                <p class="text-sm font-medium text-slate-600">Pessoa Jurídica</p>
                <p class="mt-2 text-2xl font-semibold text-slate-900"><?= $pessoaJuridica ?></p>
                <p class="mt-1 text-xs text-slate-500">Empresas cadastradas</p>
            </div>
            <div class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                <i class="fa-solid fa-building"></i>
            </div>
        </div>
    </div>
</div>