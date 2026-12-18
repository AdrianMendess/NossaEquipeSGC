<?php

use Src\App\Utils\Url;
/**
* @var array  $itens
* @var string $urlCriar
* @var string $editarUrl
* @var string $deletarUrl
* @var string $urlIndex
* @var string $tipo
 */
$tipoAtual = $tipo ?? '';
$tiposMap = [
    'pessoa_fisica'   => 'Pessoa Física',
    'pessoa_juridica' => 'Pessoa Jurídica',
];
$statusAtual = $status ?? '';

$totalClientes  = count($itens);
$ativos         = count(array_filter($itens, fn($c) => (bool) $c->getStatus()));
$inativos       = $totalClientes - $ativos;
$pessoaJuridica = count(array_filter($itens, fn($c) => $c->getTipo() === 'pessoa_juridica'));
?>


<div class="space-y-6">
    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-semibold tracking-tight text-slate-900">Cliente</h1>
            <p class="mt-1 text-sm text-slate-600">Gerencie os registros de cliente</p>
        </div>
        <a href="<?= $urlCriar ?>"
        class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
        <i class="fa-solid fa-plus"></i>
            Novo Registro
        </a>
    </div>
    <?php require __DIR__ . '/resumo.php'; ?>
    <form method="GET" action="<?= $urlIndex ?>" class="flex flex-wrap items-center gap-3">
        <div>
    <label for="busca" class="block text-sm font-medium text-slate-700 mb-1">Buscar</label>
    <input
        type="text"
        id="busca"
        name="busca"
        value="<?= htmlspecialchars($busca ?? '', ENT_QUOTES, 'UTF-8') ?>"
        placeholder="Nome ou CPF/CNPJ..."
        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-500"
    >
</div>
        <div class="flex items-center gap-2">
            <label for="filterRole" class="text-sm font-medium text-slate-700">Tipo</label>
            <select id="filterRole" name="tipo" onchange="this.form.submit()"
                class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 focus:border-slate-900 focus:outline-none">
                <option value="" <?= $tipoAtual === '' ? 'selected' : '' ?>>Todos os tipos</option>
                <option value="pessoa_fisica" <?= $tipoAtual === 'pessoa_fisica' ? 'selected' : '' ?>>Pessoa Física</option>
                <option value="pessoa_juridica" <?= $tipoAtual === 'pessoa_juridica' ? 'selected' : '' ?>>Pessoa Jurídica</option>
            </select>
        </div>

        <div class="flex items-center gap-2">
            <label for="filterStatus" class="text-sm font-medium text-slate-700">Status</label>
            <select id="filterStatus" name="status" onchange="this.form.submit()"
                class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 focus:border-slate-900 focus:outline-none">
                <option value="" <?= $statusAtual === '' ? 'selected' : '' ?>>Todos os status</option>
                <option value="1" <?= $statusAtual === '1' ? 'selected' : '' ?>>Ativo</option>
                <option value="0" <?= $statusAtual === '0' ? 'selected' : '' ?>>Inativo</option>
            </select>
        </div>
        <?php if (!empty($busca) || $tipoAtual !== '' || $statusAtual !== '') : ?>
            <a href="<?= $urlIndex ?>"
                class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition-colors">
                <i class="fa-solid fa-xmark"></i>
                Limpar filtros
            </a>
        <?php endif; ?>
    </form>
    <?php if (empty($itens)) : ?>
        <div class="rounded-2xl border border-dashed border-slate-200 bg-white p-10 text-center">
            <div class="mx-auto inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-700">
                <i class="fa-solid fa-folder-open"></i>
            </div>
            <p class="mt-3 text-sm font-semibold text-slate-900">Nenhum registro cadastrado.</p>
            <p class="mt-1 text-sm text-slate-600">Clique em "Novo Registro" para começar.</p>
        </div>
    <?php else : ?>
        <div class="rounded-2xl border border-slate-200 bg-white overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-200">
                        <th class="px-5 py-3 text-left font-semibold text-slate-700">Nome</th>
                        <th class="px-5 py-3 text-left font-semibold text-slate-700">Tipo</th>
                        <th class="px-5 py-3 text-left font-semibold text-slate-700">CPF / CNPJ</th>
                        <th class="px-5 py-3 text-left font-semibold text-slate-700">Telefone</th>
                        <th class="px-5 py-3 text-left font-semibold text-slate-700">Status</th>
                        <th class="px-5 py-3 text-right font-semibold text-slate-700">Ações</th>
                    </tr>
                </thead>
                <tbody id="clienteTableBody" class="divide-y divide-slate-200">
                    <?php foreach ($itens as $item) : ?>
                        <?php $tipoChave = $item->getTipo() ?? ''; ?>
                        <tr
                            data-nome="<?= htmlspecialchars(mb_strtolower($item->getNome()), ENT_QUOTES, 'UTF-8') ?>"
                            data-documento="<?= htmlspecialchars((string) $item->getCpfCnpj(), ENT_QUOTES, 'UTF-8') ?>"
                            data-tipo="<?= htmlspecialchars($tipoChave, ENT_QUOTES, 'UTF-8') ?>"
                            data-status="<?= $item->getStatus() ? '1' : '0' ?>"
                            >

                            <td class="px-5 py-3 font-medium text-slate-900"><?= htmlspecialchars($item->getNome()) ?></td>
                            <td class="px-5 py-3 text-slate-600"><?= htmlspecialchars($tiposMap[$tipoChave] ?? ($tipoChave !== '' ? $tipoChave : '—')) ?></td>
                            <td class="px-5 py-3 text-slate-600">
                                <?php $doc = (string) $item->getCpfCnpj(); ?>
                                <?php if ($doc !== '') : ?>
                                    <div class="inline-flex items-center gap-2">
                                        <span><?= htmlspecialchars(formatarDocumento($doc)) ?></span>
                                        <button type="button"
                                            class="js-copy-doc text-slate-400 hover:text-slate-700 transition-colors"
                                            data-doc="<?= htmlspecialchars($doc, ENT_QUOTES, 'UTF-8') ?>"
                                            title="Copiar CPF/CNPJ">
                                            <i class="fa-regular fa-copy text-xs"></i>
                                        </button>
                                    </div>
                                <?php else : ?>
                                    —
                                <?php endif; ?>
                            </td>
                            <td class="px-5 py-3 text-slate-600">
                                <?php $tel = (string) $item->getTelefone(); ?>
                                <?php if ($tel !== '') : ?>
                                    <a href="https://wa.me/55<?= htmlspecialchars($tel, ENT_QUOTES, 'UTF-8') ?>"
                                        target="_blank" rel="noopener noreferrer"
                                        class="text-slate-600 hover:text-emerald-600 hover:underline transition-colors"
                                        title="Abrir no WhatsApp">
                                        <?= htmlspecialchars(formatarTelefone($tel)) ?>
                                    </a>
                                <?php else : ?>
                                    —
                                <?php endif; ?>
                            </td>
                            <td class="px-5 py-3">
                                <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium
                                <?= $item->getStatus() ? 'bg-green-100 text-green-700' : 'bg-rose-100 text-rose-700' ?>">
                                    <?= $item->getStatus() ? 'Ativo' : 'Inativo' ?>
                                </span>
                            </td>
                            <td class="px-5 py-3 text-right">
                                <div class="inline-flex items-center gap-2">
    <a href="<?= Url::path('/cliente/detalhes?id=' . $item->getId()) ?>" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-700 hover:bg-slate-50" title="Ver detalhes">
        <i class="fa-solid fa-eye"></i>
    </a>
    <a href="<?= $editarUrl . '?id=' . $item->getId() ?>" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-700 hover:bg-slate-50" title="Editar cliente">
        <i class="fa-solid fa-pen-to-square"></i>
    </a>
    <button type="button" class="js-btn-excluir inline-flex h-9 w-9 items-center justify-center rounded-lg bg-rose-600 text-white hover:bg-rose-700" title="Deletar cliente" data-id="<?= htmlspecialchars($item->getId()) ?>" data-nome="<?= htmlspecialchars($item->getNome()) ?>" data-url="<?= $deletarUrl ?>" data-campo="id">
        <i class="fa-solid fa-trash"></i>
    </button>
</div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<script type="module" src="<?= Url::path('/js/cliente/index.js') ?>"></script>