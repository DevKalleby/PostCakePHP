<div class="users index mt-8 px-8 font-sans bg-[#f8fafc] min-h-screen">
    <div class="flex items-center justify-between mb-10 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <div>
            <h2 style="font-family: 'Michroma', sans-serif;" class="text-xl font-bold text-slate-900 tracking-tight uppercase">
                <?= __('Gerenciamento de Usuários') ?>
            </h2>
            <div class="flex items-center gap-2 mt-2">
                <span class="w-2 h-2 bg-blue-600 rounded-full animate-pulse"></span>
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-[0.3em]">Base de Dados / Operadores</p>
            </div>
        </div>
        
        <div class="flex gap-3 text-[10px] font-black uppercase tracking-widest">
             <span class="text-slate-300 italic">// REGISTROS_ATIVOS: <?= $this->Paginator->counter('{:count}') ?></span>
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
                            <?= $this->Paginator->sort('username', 'Operador') ?>
                        </th>
                        <th class="px-6 py-5 text-[10px] font-black uppercase tracking-[0.2em] text-left border-r border-slate-800">
                            <?= __('Nível_Acesso') ?>
                        </th>
                        <th class="px-6 py-5 text-[10px] font-black uppercase tracking-[0.2em] text-left border-r border-slate-800">
                            <?= $this->Paginator->sort('created', 'Data_Registro') ?>
                        </th>
                        <th class="px-6 py-5 text-[10px] font-black uppercase tracking-[0.2em] text-right">
                            <?= __('Ações_Sistema') ?>
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 font-mono">
                    <?php foreach ($users as $user): ?>
                        <tr class="group hover:bg-blue-50/50 transition-all duration-200">
                            <td class="px-6 py-5 text-xs text-blue-600 font-bold italic">
                                #<?= h($user['User']['id']) ?>
                            </td>
                            <td class="px-6 py-5">
                                <span class="text-sm font-black text-slate-800 uppercase tracking-tight">
                                    <?= h($user['User']['username']) ?>
                                </span>
                            </td>
                            <td class="px-6 py-5">
                                <?= $this->Html->link(
                                    h($user['Group']['name']),
                                    ['controller' => 'groups', 'action' => 'view', $user['Group']['id']],
                                    ['class' => 'ajax-link inline-flex items-center px-3 py-1 bg-slate-100 text-slate-600 text-[10px] font-black uppercase tracking-widest border border-slate-200 hover:bg-blue-600 hover:text-white transition-all']
                                ) ?>
                            </td>
                            <td class="px-6 py-5 text-[11px] text-slate-400 font-bold uppercase tracking-tighter">
                                <?= date('d . m . Y', strtotime($user['User']['created'])) ?>
                            </td>
                            <td class="px-6 py-5 text-right">
                                <div class="flex justify-end gap-2">
                                    <?= $this->Html->link(
                                        'VIEW',
                                        ['action' => 'view', $user['User']['id']],
                                        ['class' => 'ajax-link text-[10px] font-black bg-slate-900 text-white px-3 py-2 hover:bg-blue-600 transition-all shadow-sm']
                                    ) ?>

                                    <?= $this->Html->link(
                                        'EDIT',
                                        ['action' => 'edit', $user['User']['id']],
                                        ['class' => 'ajax-link text-[10px] font-black bg-white text-blue-600 border border-blue-600 px-3 py-2 hover:bg-blue-600 hover:text-white transition-all']
                                    ) ?>

                                    <a href="#"
                                       class="ajax-delete-user text-[10px] font-black bg-white text-red-500 border border-red-200 px-3 py-2 hover:bg-red-500 hover:text-white transition-all"
                                       data-id="<?= $user['User']['id'] ?>"
                                       data-url="<?= $this->Html->url(['controller' => 'users', 'action' => 'delete'], true) ?>">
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

    <div class="mt-8 flex items-center justify-between p-6 bg-white rounded-2xl border border-slate-200 shadow-sm">
        <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest">
            <?= $this->Paginator->counter('Página {:page} de {:pages}') ?>
        </div>
        <div class="flex gap-1 pagination-numbers">
            <?= $this->Paginator->prev('«', array('tag' => 'span', 'class' => 'px-3 py-2 bg-slate-100 text-slate-400 text-sm font-bold rounded-lg'), null, array('class' => 'hidden')) ?>
            <?= $this->Paginator->numbers(array('separator' => '', 'tag' => 'span', 'currentClass' => 'current', 'currentTag' => 'span')) ?>
            <?= $this->Paginator->next('»', array('tag' => 'span', 'class' => 'px-3 py-2 bg-slate-100 text-slate-400 text-sm font-bold rounded-lg'), null, array('class' => 'hidden')) ?>
        </div>
    </div>
</div>

<style>
    /* Estilização da Paginação do CakePHP */
    .pagination-numbers span {
        @apply inline-block px-3 py-2 text-xs font-black bg-white border border-slate-200 text-slate-400 mx-0.5 transition-all hover:bg-blue-50;
    }
    .pagination-numbers span.current {
        @apply bg-[#050a15] text-white border-[#050a15] shadow-lg shadow-blue-900/10;
        color: white !important;
    }
    .pagination-numbers a {
        @apply text-slate-600;
        text-decoration: none;
    }
</style>

<?= $this->element('actions') ?>