<div class="posts view mt-8 px-8 font-sans max-w-6xl">
    
    <div class="flex items-center justify-between mb-10 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <div class="flex items-center gap-4">
            <div class="bg-slate-900 text-white p-3 rounded-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <div>
                <h2 style="font-family: 'Michroma', sans-serif;" class="text-xl font-bold text-slate-900 tracking-tight uppercase">
                    <?= __('Post Detail') ?>
                </h2>
                <div class="flex items-center gap-2 mt-1">
                    <span class="px-2 py-0.5 bg-blue-50 text-blue-600 text-[10px] font-black uppercase tracking-widest border border-blue-100">
                        #<?= h($post['Post']['id']); ?>
                    </span>
                    <span class="text-slate-300">|</span>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-[0.2em]">Conteúdo da Publicação</p>
                </div>
            </div>
        </div>
        <div class="hidden md:block text-right">
            <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest italic block">// READ_ONLY_DATA</span>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-xl shadow-slate-100 mb-12">
        <div class="h-1.5 w-full bg-slate-900"></div>
        
        <div class="p-8 md:p-12">
            <dl class="grid grid-cols-1 md:grid-cols-4 gap-x-12 gap-y-12">
                
                <div class="md:col-span-3">
                    <dt class="text-[9px] font-black text-blue-600 uppercase tracking-[0.3em] mb-4 border-b border-blue-50 pb-2"><?= __('Title') ?></dt>
                    <dd class="text-3xl font-black text-slate-900 tracking-tight leading-none uppercase italic">
                        <?= h($post['Post']['title']); ?>
                    </dd>
                </div>

                <div class="md:col-span-1">
                    <dt class="text-[9px] font-black text-slate-400 uppercase tracking-[0.3em] mb-4 border-b border-slate-100 pb-2"><?= __('Author') ?></dt>
                    <dd>
                        <?= $this->Html->link(
                            "Usuário #" . $post['User']['id'],
                            ['controller' => 'users', 'action' => 'view', $post['User']['id']],
                            ['class' => 'ajax-link inline-flex items-center px-4 py-2 bg-slate-50 border border-slate-200 text-[10px] font-black text-slate-600 uppercase hover:bg-slate-900 hover:text-white transition-all duration-300 shadow-sm']
                        ); ?>
                    </dd>
                </div>

                <div class="md:col-span-4 mt-4">
                    <dt class="text-[9px] font-black text-blue-600 uppercase tracking-[0.3em] mb-6 border-b border-blue-50 pb-2"><?= __('Content') ?></dt>
                    <dd class="bg-slate-50/80 p-8 md:p-12 border-l-4 border-slate-900 shadow-inner">
                        <div class="prose max-w-none text-slate-700 leading-relaxed italic font-serif text-lg">
                            <?= nl2br(h($post['Post']['body'])); ?>
                        </div>
                    </dd>
                </div>

                <div class="md:col-span-4 grid grid-cols-1 md:grid-cols-2 gap-8 pt-8 border-t border-slate-100">
                    <div class="flex items-center gap-4">
                        <div class="p-2.5 bg-slate-50 text-slate-400 border border-slate-100">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div>
                            <dt class="text-[10px] font-black text-slate-400 uppercase tracking-widest"><?= __('Created') ?></dt>
                            <dd class="text-xs font-bold text-slate-600"><?= date('d/m/Y H:i', strtotime($post['Post']['created'])); ?></dd>
                        </div>
                    </div>

                    <div class="flex items-center gap-4 md:justify-end">
                        <div class="text-right">
                            <dt class="text-[10px] font-black text-slate-400 uppercase tracking-widest"><?= __('Modified') ?></dt>
                            <dd class="text-xs font-bold text-slate-600"><?= date('d/m/Y H:i', strtotime($post['Post']['modified'])); ?></dd>
                        </div>
                        <div class="p-2.5 bg-slate-50 text-slate-400 border border-slate-100">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                        </div>
                    </div>
                </div>
            </dl>
        </div>
    </div>
</div>

<?= $this->element('actions') ?>