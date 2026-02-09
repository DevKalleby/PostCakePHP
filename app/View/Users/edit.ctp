<div class="users form mt-8 px-8 font-sans max-w-5xl">
    
    <div class="flex items-center justify-between mb-10 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <div>
            <h2 style="font-family: 'Michroma', sans-serif;" class="text-xl font-bold text-slate-900 tracking-tight uppercase">
                <?= __('Modificar Operador') ?>
            </h2>
            <div class="flex items-center gap-2 mt-2">
                <span class="w-2 h-2 bg-amber-500 rounded-none rotate-45 animate-pulse"></span>
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-[0.3em]">Atualize as credenciais e permissões de acesso</p>
            </div>
        </div>
        <div class="text-right hidden md:block">
            <span class="text-[10px] font-black text-amber-600/50 uppercase tracking-widest block italic">// UPDATE_MODE_ACTIVE</span>
            <span class="text-[9px] font-bold text-slate-300 uppercase italic">UID: <?= h($this->request->data['User']['id']) ?></span>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-xl shadow-slate-100 transition-all">
        <div class="h-1.5 w-full bg-amber-500"></div>
        
        <div class="p-10">
            <?php 
                echo $this->Form->create('User', [
                    'class' => 'ajax-form',
                    'inputDefaults' => [
                        'div' => ['class' => 'flex flex-col gap-2 group'],
                        'label' => ['class' => 'text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1 group-focus-within:text-amber-600 transition-colors'],
                        'class' => 'w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-none text-sm font-mono text-slate-700 placeholder-slate-300 focus:outline-none focus:ring-0 focus:bg-white focus:border-amber-500 transition-all duration-300'
                    ]
                ]); 
            ?>

            <fieldset class="border-0 p-0 m-0 grid grid-cols-1 md:grid-cols-2 gap-8">
                <?php echo $this->Form->input('id'); ?>

                <div class="md:col-span-2">
                    <p class="text-[9px] font-black text-amber-600 uppercase mb-4 tracking-widest border-b border-amber-50 pb-2">01. Dados de Identificação</p>
                </div>

                <?php
                    echo $this->Form->input('username', [
                        'label' => 'Nome_Identificador',
                        'placeholder' => 'Login do operador...',
                        'required' => false
                    ]);

                    echo $this->Form->input('password', [
                        'label' => 'Redefinir_Senha',
                        'placeholder' => '••••••••',
                        'type' => 'password',
                        'required' => false,
                        'value' => '' // Mantém vazio por segurança na edição
                    ]);
                ?>

                <div class="md:col-span-2 mt-4">
                    <p class="text-[9px] font-black text-amber-600 uppercase mb-4 tracking-widest border-b border-amber-50 pb-2">02. Controle de Hierarquia</p>
                </div>

                <?php
                    echo $this->Form->input('group_id', [
                        'label' => 'Grupo_Privilégios',
                        'required' => false,
                        'class' => 'w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-none text-[11px] font-bold text-slate-700 uppercase focus:border-amber-500 outline-none transition-all'
                    ]);
                ?>
            </fieldset>

            <div class="pt-10 border-t border-slate-50 mt-12 flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="flex items-center gap-4">
                    <?php
                        echo $this->Form->button(__('SALVAR ALTERAÇÕES'), [
                            'type' => 'submit',
                            'class' => 'group relative px-12 py-5 bg-[#050a15] text-white text-[10px] font-black uppercase tracking-[0.3em] hover:bg-amber-500 transition-all duration-300 shadow-2xl shadow-amber-900/20 active:scale-95'
                        ]);
                    ?>
                </div>

                <div class="text-right">
                    <span class="text-[9px] text-slate-400 font-bold uppercase tracking-widest block">Confirme as alterações antes de salvar</span>
                    <span class="text-[9px] text-amber-500 font-black uppercase italic mt-1">Acesso Nível: Admin_Override</span>
                </div>
            </div>
            <?php echo $this->Form->end(); ?>
        </div>
    </div>
</div>

<?= $this->element('actions') ?>