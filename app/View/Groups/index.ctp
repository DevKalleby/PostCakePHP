<div class="groups index mt-8 px-8 font-sans bg-[#f8fafc] min-h-screen">
    
    <div class="flex items-center justify-between mb-10 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <div>
            <h2 style="font-family: 'Michroma', sans-serif;" class="text-xl font-bold text-slate-900 tracking-tight uppercase">
                <?= __('Hierarquia de Grupos') ?>
            </h2>
            <div class="flex items-center gap-2 mt-2">
                <span class="w-2 h-2 bg-blue-600 rounded-none rotate-45 animate-pulse"></span>
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-[0.3em]">Configuração de Níveis de Acesso</p>
            </div>
        </div>
        <div class="hidden md:block">
            <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest italic">// DATABASE_GROUPS_SYC</span>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full border-collapse">
                <thead>
                    <tr class="bg-[#050a15] text-white">
                        <th class="px-6 py-5 text-[10px] font-black uppercase tracking-[0.2em] text-left border-r border-slate-800">
                            <?= $this->Paginator->sort('id', '# ID') ?>
                        </th>
                        <th class="px-6 py-5 text-[10px] font-black uppercase tracking-[0.2em] text-left border-r border-slate-800">
                            <?= $this->Paginator->sort('name', 'Grupo_Identificador') ?>
                        </th>
                        <th class="px-6 py-5 text-[10px] font-black uppercase tracking-[0.2em] text-left border-r border-slate-800">
                            <?= $this->Paginator->sort('created', 'Data_Criação') ?>
                        </th>
                        <th class="px-6 py-5 text-[10px] font-black uppercase tracking-[0.2em] text-left border-r border-slate-800">
                            <?= $this->Paginator->sort('modified', 'Ultima_Mod') ?>
                        </th>
                        <th class="px-6 py-5 text-[10px] font-black uppercase tracking-[0.2em] text-right">
                            <?= __('Comandos') ?>
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 font-mono">
                    <?php foreach ($groups as $group): ?>
                        <tr class="group hover:bg-blue-50/50 transition-all duration-200">
                            <td class="px-6 py-5 text-xs text-blue-600 font-bold italic">
                                #<?= h($group['Group']['id']) ?>
                            </td>
                            <td class="px-6 py-5">
                                <span class="text-sm font-black text-slate-800 uppercase tracking-tight group-hover:text-blue-700">
                                    <?= h($group['Group']['name']) ?>
                                </span>
                            </td>
                            <td class="px-6 py-5 text-[11px] text-slate-400 font-bold">
                                <?= date('d . m . Y', strtotime($group['Group']['created'])) ?>
                            </td>
                            <td class="px-6 py-5 text-[11px] text-slate-400 font-bold">
                                <?= date('d . m . Y', strtotime($group['Group']['modified'])) ?>
                            </td>
                            <td class="px-6 py-5 text-right">
                                <div class="flex justify-end gap-2">
                                    <?= $this->Html->link(
                                        'VIEW',
                                        ['action' => 'view', $group['Group']['id']],
                                        ['class' => 'ajax-link text-[10px] font-black bg-slate-900 text-white px-3 py-2 hover:bg-blue-600 transition-all shadow-sm']
                                    ) ?>

                                    <?= $this->Html->link(
                                        'EDIT',
                                        ['action' => 'edit', $group['Group']['id']],
                                        ['class' => 'ajax-link text-[10px] font-black bg-white text-blue-600 border border-blue-600 px-3 py-2 hover:bg-blue-600 hover:text-white transition-all']
                                    ) ?>

                                    <a href="#"
                                       class="ajax-delete-group text-[10px] font-black bg-white text-red-500 border border-red-200 px-3 py-2 hover:bg-red-500 hover:text-white transition-all"
                                       data-id="<?= $group['Group']['id'] ?>"
                                       data-url="<?= $this->Html->url(['controller' => 'groups', 'action' => 'delete'], true) ?>">
                                        DELETE
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-8 flex flex-col md:flex-row items-center justify-between p-6 bg-white rounded-2xl border border-slate-200 shadow-sm gap-4">
        <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic">
            <?= $this->Paginator->counter(['format' => __('Status: Exibindo {:current} de {:count} registros')]) ?>
        </div>
        
        <div class="flex items-center gap-1 pagination-numbers">
            <?= $this->Paginator->prev('←', ['class' => 'ajax-link'], null, ['class' => 'hidden']) ?>
            <?= $this->Paginator->numbers([
                'separator' => '',
                'tag' => 'span',
                'currentClass' => 'current',
                'currentTag' => 'span'
            ]) ?>
            <?= $this->Paginator->next('→', ['class' => 'ajax-link'], null, ['class' => 'hidden']) ?>
        </div>
    </div>
</div>

<style>
    /* Reset e Customização da Paginação */
    .pagination-numbers span, .pagination-numbers a {
        @apply inline-block px-4 py-2 text-[11px] font-black bg-white border border-slate-200 text-slate-500 mx-0.5 transition-all;
        text-decoration: none;
    }
    .pagination-numbers span.current {
        @apply bg-[#050a15] text-white border-[#050a15] shadow-lg shadow-blue-900/20;
    }
    .pagination-numbers a:hover {
        @apply bg-blue-50 text-blue-600 border-blue-200;
    }
</style>

<?= $this->element('actions') ?>