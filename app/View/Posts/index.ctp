<div class="posts index mt-8 px-4 md:px-8 font-sans bg-transparent min-h-screen">
    
    <div class="flex items-center justify-between mb-10 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <div>
            <h2 style="font-family: 'Michroma', sans-serif;" class="text-xl font-bold text-slate-900 tracking-tight uppercase">
                <?= __('Central de Conteúdo') ?>
            </h2>
            <div class="flex items-center gap-2 mt-2">
                <span class="w-3 h-[2px] bg-blue-600"></span>
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-[0.3em]">Repositório de Publicações e Logs</p>
            </div>
        </div>
        <div class="text-right">
            <span class="text-[10px] font-black text-blue-600/40 uppercase tracking-widest block">POST_MANAGER_v2.1</span>
            <span class="text-[9px] font-bold text-slate-300 uppercase italic">Status: Online</span>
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
                            <?= $this->Paginator->sort('title', 'Publicação / Sumário') ?>
                        </th>
                        <th class="px-6 py-5 text-[10px] font-black uppercase tracking-[0.2em] text-left border-r border-slate-800">
                            <?= $this->Paginator->sort('user_id', 'Autor_ID') ?>
                        </th>
                        <th class="px-6 py-5 text-[10px] font-black uppercase tracking-[0.2em] text-left border-r border-slate-800">
                            <?= $this->Paginator->sort('created', 'Data_Envio') ?>
                        </th>
                        <th class="px-6 py-5 text-[10px] font-black uppercase tracking-[0.2em] text-right">
                            <?= __('Operações') ?>
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 font-mono">
                    <?php foreach ($posts as $post): ?>
                        <tr class="group hover:bg-blue-50/40 transition-all duration-200">
                            <td class="px-6 py-5 text-xs text-blue-600 font-bold italic">
                                #<?= h($post['Post']['id']); ?>
                            </td>

                            <td class="px-6 py-5">
                                <div class="flex flex-col">
                                    <span class="text-sm font-black text-slate-800 uppercase tracking-tight group-hover:text-blue-700 transition-colors">
                                        <?= h($post['Post']['title']); ?>
                                    </span>
                                    <span class="text-[10px] text-slate-400 truncate max-w-xs font-medium mt-1 uppercase opacity-60">
                                        <?= h($post['Post']['body']); ?>
                                    </span>
                                </div>
                            </td>

                            <td class="px-6 py-5">
                                <?= $this->Html->link(
                                    "OP_" . $post['User']['id'],
                                    ['controller' => 'users', 'action' => 'view', $post['User']['id']],
                                    ['class' => 'ajax-link inline-flex items-center px-3 py-1 bg-slate-100 text-slate-500 text-[10px] font-black border border-slate-200 hover:bg-blue-600 hover:text-white transition-all']
                                ); ?>
                            </td>

                            <td class="px-6 py-5 text-[11px] text-slate-400 font-bold">
                                <?= date('d . m . Y', strtotime($post['Post']['created'])); ?>
                            </td>

                            <td class="px-6 py-5 text-right">
                                <div class="flex justify-end gap-2">
                                    <?= $this->Html->link('VIEW', ['action' => 'view', $post['Post']['id']], [
                                        'class' => 'ajax-link text-[10px] font-black bg-slate-900 text-white px-3 py-2 hover:bg-blue-600 transition-all'
                                    ]); ?>

                                    <?= $this->Html->link('EDIT', ['action' => 'edit', $post['Post']['id']], [
                                        'class' => 'ajax-link text-[10px] font-black bg-white text-blue-600 border border-blue-600 px-3 py-2 hover:bg-blue-600 hover:text-white transition-all'
                                    ]); ?>

                                    <a href="#"
                                       class="ajax-delete-post text-[10px] font-black bg-white text-red-500 border border-red-200 px-3 py-2 hover:bg-red-500 hover:text-white transition-all"
                                       data-id="<?= $post['Post']['id'] ?>"
                                       data-url="<?= $this->Html->url(['controller' => 'posts', 'action' => 'delete'], true) ?>">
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
            <?= $this->Paginator->counter(['format' => __('Log: {:current} de {:count} entradas registradas')]) ?>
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
    /* Garante que a tabela não quebre o layout lateral */
.overflow-x-auto {
    max-width: 100%;
    display: block;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

/* Força a permanência do menu se ele for uma sidebar fixa */
.main-content {
    display: flex;
    width: 100%;
}
</style>
<?= $this->element('actions') ?>