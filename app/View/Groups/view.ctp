<div class="groups view mt-8 px-8 font-sans max-w-6xl clear-both">
    
    <div class="flex items-center justify-between mb-10 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <div class="flex items-center gap-4">
            <div class="bg-slate-900 text-white p-3 rounded-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
            </div>
            <div>
                <h2 style="font-family: 'Michroma', sans-serif;" class="text-xl font-bold text-slate-900 tracking-tight uppercase">
                    <?= __('Group Detail') ?>
                </h2>
                <div class="flex items-center gap-2 mt-1">
                    <span class="px-2 py-0.5 bg-blue-50 text-blue-600 text-[10px] font-black uppercase tracking-widest border border-blue-100">
                        #<?= h($group['Group']['id']); ?>
                    </span>
                    <span class="text-slate-300">|</span>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-[0.2em]">Configurações de Nível e Hierarquia</p>
                </div>
            </div>
        </div>
        <div class="hidden md:block text-right">
            <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest italic block">// ROLE_MAPPING_STATUS</span>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-xl shadow-slate-100 mb-12">
        <div class="h-1.5 w-full bg-slate-900"></div>
        <div class="p-10">
            <dl class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-16 gap-y-10">
                
                <div class="group flex flex-col">
                    <dt class="text-[9px] font-black text-blue-600 uppercase tracking-[0.2em] mb-2"><?= __('Name') ?></dt>
                    <dd class="text-xl font-black text-slate-900 uppercase italic tracking-tighter border-l-2 border-slate-900 pl-4 break-words">
                        <?= h($group['Group']['name']); ?>
                    </dd>
                </div>

                <div class="group flex flex-col">
                    <dt class="text-[9px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2"><?= __('Users Count') ?></dt>
                    <dd class="text-xl font-mono font-bold text-slate-700">
                        <?= sprintf('%02d', count($group['User'])); ?> <span class="text-[10px] uppercase text-slate-400 tracking-widest ml-1">Operadores</span>
                    </dd>
                </div>

                <div class="group flex flex-col">
                    <dt class="text-[9px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2"><?= __('Created') ?></dt>
                    <dd class="text-sm font-mono font-semibold text-slate-600"><?= date('d/m/Y H:i', strtotime($group['Group']['created'])); ?></dd>
                </div>

                <div class="group flex flex-col">
                    <dt class="text-[9px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2"><?= __('Modified') ?></dt>
                    <dd class="text-sm font-mono font-semibold text-slate-600"><?= date('d/m/Y H:i', strtotime($group['Group']['modified'])); ?></dd>
                </div>
            </dl>
        </div>
    </div>

    <div class="related mt-16 px-2">
        <div class="flex items-center justify-between mb-8">
            <div class="flex items-center gap-4">
                <h3 style="font-family: 'Michroma', sans-serif;" class="text-sm font-bold text-slate-900 tracking-widest uppercase">
                    <?= __('Related Users') ?>
                </h3>
                <span class="w-12 h-[1px] bg-slate-200"></span>
            </div>
            <span class="text-[9px] font-black text-slate-300 uppercase tracking-[0.3em]">Membros Ativos do Grupo</span>
        </div>

        <?php if (!empty($group['User'])): ?>
            <div class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm">
                <table class="min-w-full divide-y divide-slate-100">
                    <thead class="bg-slate-50/50">
                        <tr>
                            <th class="px-6 py-4 text-left text-[9px] font-black text-slate-400 uppercase tracking-[0.2em]">UID_ID</th>
                            <th class="px-6 py-4 text-left text-[9px] font-black text-slate-400 uppercase tracking-[0.2em]">Username</th>
                            <th class="px-6 py-4 text-left text-[9px] font-black text-slate-400 uppercase tracking-[0.2em]">Joined_At</th>
                            <th class="px-6 py-4 text-right text-[9px] font-black text-slate-400 uppercase tracking-[0.2em]">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-mono text-[13px]">
                        <?php foreach ($group['User'] as $user): ?>
                            <tr class="group hover:bg-blue-50/30 transition-all duration-200">
                                <td class="px-6 py-4 text-slate-400 italic">#<?= h($user['id']); ?></td>
                                <td class="px-6 py-4">
                                    <span class="font-bold text-slate-700 group-hover:text-blue-600 transition-colors">
                                        <?= h($user['username']); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-slate-500">
                                    <?= date('d/m/Y', strtotime($user['created'])); ?>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex justify-end gap-2 opacity-60 group-hover:opacity-100 transition-opacity">
                                        <?= $this->Html->link(__('View'), ['controller' => 'users', 'action' => 'view', $user['id']], [
                                            'class' => 'ajax-link text-[10px] font-black uppercase tracking-tighter text-slate-400 hover:text-slate-900'
                                        ]); ?>
                                        <span class="text-slate-200">/</span>
                                        <?= $this->Html->link(__('Edit'), ['controller' => 'users', 'action' => 'edit', $user['id']], [
                                            'class' => 'ajax-link text-[10px] font-black uppercase tracking-tighter text-slate-400 hover:text-blue-600'
                                        ]); ?>
                                        <span class="text-slate-200">/</span>
                                        <?= $this->Form->postLink(__('Delete'), ['controller' => 'users', 'action' => 'delete', $user['id']], [
                                            'confirm' => __('Are you sure you want to delete # %s?', $user['id']),
                                            'class' => 'text-[10px] font-black uppercase tracking-tighter text-slate-300 hover:text-red-500'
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
                <div class="text-slate-300 italic font-mono text-sm mb-2">// NULL_REFERENCE</div>
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest"><?= __('No users associated with this group.') ?></p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->element('actions') ?>