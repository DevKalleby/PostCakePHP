<div class="users view mt-8 px-8 font-sans max-w-6xl clear-both">
    
    <div class="flex items-center justify-between mb-10 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <div class="flex items-center gap-4">
            <div class="bg-slate-900 text-white p-3 rounded-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
            </div>
            <div>
                <h2 style="font-family: 'Michroma', sans-serif;" class="text-xl font-bold text-slate-900 tracking-tight uppercase">
                    <?= __('User Detail') ?>
                </h2>
                <div class="flex items-center gap-2 mt-1">
                    <span class="px-2 py-0.5 bg-blue-50 text-blue-600 text-[10px] font-black uppercase tracking-widest border border-blue-100">
                        #<?= h($user['User']['id']); ?>
                    </span>
                    <span class="text-slate-300">|</span>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-[0.2em]">Informações do Perfil de Operador</p>
                </div>
            </div>
        </div>
        <div class="hidden md:block text-right">
            <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest italic block">// USER_PROFILE_READ</span>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-xl shadow-slate-100 mb-12">
        <div class="h-1.5 w-full bg-slate-900"></div>
        <div class="p-10">
            <dl class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-16 gap-y-10">
                
                <div class="group flex flex-col">
                    <dt class="text-[9px] font-black text-blue-600 uppercase tracking-[0.2em] mb-2"><?= __('Username') ?></dt>
                    <dd class="text-xl font-black text-slate-900 uppercase italic border-l-2 border-slate-900 pl-4">
                        <?= h($user['User']['username']); ?>
                    </dd>
                </div>

                <div class="group flex flex-col">
                    <dt class="text-[9px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2"><?= __('Group') ?></dt>
                    <dd>
                        <?= $this->Html->link(
                            h($user['Group']['name']),
                            ['controller' => 'groups', 'action' => 'view', $user['Group']['id']],
                            ['class' => 'ajax-link inline-flex items-center px-4 py-2 bg-slate-50 border border-slate-200 text-[10px] font-black text-slate-600 uppercase hover:bg-slate-900 hover:text-white transition-all duration-300']
                        ); ?>
                    </dd>
                </div>

                <div class="group flex flex-col">
                    <dt class="text-[9px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">Cronologia_Registro</dt>
                    <dd class="flex flex-col gap-1">
                        <span class="text-[11px] font-mono font-bold text-slate-600 uppercase">
                            <span class="text-slate-300 mr-2">IN:</span> <?= date('d/m/Y H:i', strtotime($user['User']['created'])); ?>
                        </span>
                        <span class="text-[11px] font-mono font-bold text-slate-600 uppercase">
                            <span class="text-slate-300 mr-2">UP:</span> <?= date('d/m/Y H:i', strtotime($user['User']['modified'])); ?>
                        </span>
                    </dd>
                </div>
            </dl>
        </div>
    </div>

    <div class="related mt-16 px-2">
        <div class="flex items-center justify-between mb-8">
            <div class="flex items-center gap-4">
                <h3 style="font-family: 'Michroma', sans-serif;" class="text-sm font-bold text-slate-900 tracking-widest uppercase">
                    <?= __('Related Posts') ?>
                </h3>
                <span class="w-12 h-[1px] bg-slate-200"></span>
            </div>
            <span class="text-[9px] font-black text-slate-300 uppercase tracking-[0.3em]">Registros Autorados</span>
        </div>

        <?php if (!empty($user['Post'])): ?>
            <div class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm">
                <table class="min-w-full divide-y divide-slate-100">
                    <thead class="bg-slate-50/50">
                        <tr>
                            <th class="px-6 py-4 text-left text-[9px] font-black text-slate-400 uppercase tracking-[0.2em]">PID_HASH</th>
                            <th class="px-6 py-4 text-left text-[9px] font-black text-slate-400 uppercase tracking-[0.2em]">Content_Header</th>
                            <th class="px-6 py-4 text-left text-[9px] font-black text-slate-400 uppercase tracking-[0.2em]">Timestamp</th>
                            <th class="px-6 py-4 text-right text-[9px] font-black text-slate-400 uppercase tracking-[0.2em]">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-mono text-[13px]">
                        <?php foreach ($user['Post'] as $post): ?>
                            <tr class="group hover:bg-blue-50/30 transition-all duration-200">
                                <td class="px-6 py-4 text-slate-400 italic">#<?= h($post['id']); ?></td>
                                <td class="px-6 py-4">
                                    <span class="font-bold text-slate-700 block"><?= h($post['title']); ?></span>
                                    <span class="text-[10px] text-slate-400 truncate max-w-xs block lowercase italic font-sans"><?= h($post['body']); ?></span>
                                </td>
                                <td class="px-6 py-4 text-slate-500">
                                    <?= date('d/m/Y', strtotime($post['created'])); ?>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex justify-end gap-2 opacity-60 group-hover:opacity-100 transition-opacity">
                                        <?= $this->Html->link(__('View'), ['controller' => 'posts', 'action' => 'view', $post['id']], [
                                            'class' => 'ajax-link text-[10px] font-black uppercase text-slate-400 hover:text-slate-900'
                                        ]); ?>
                                        <span class="text-slate-200">/</span>
                                        <?= $this->Html->link(__('Edit'), ['controller' => 'posts', 'action' => 'edit', $post['id']], [
                                            'class' => 'ajax-link text-[10px] font-black uppercase text-slate-400 hover:text-blue-600'
                                        ]); ?>
                                        <span class="text-slate-200">/</span>
                                        <?= $this->Form->postLink(__('Delete'), ['controller' => 'posts', 'action' => 'delete', $post['id']], [
                                            'confirm' => __('Are you sure you want to delete # %s?', $post['id']),
                                            'class' => 'text-[10px] font-black uppercase text-slate-300 hover:text-red-500'
                                        ]); ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="bg-slate-50 border-2 border-dashed border-slate-100 rounded-2xl p-12 text-center">
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Nenhum post relacionado encontrado.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->element('actions') ?>