<div class="posts form mt-8 px-8 font-sans max-w-6xl">
    
    <div class="flex items-center justify-between mb-10 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <div>
            <h2 style="font-family: 'Michroma', sans-serif;" class="text-xl font-bold text-slate-900 tracking-tight uppercase">
                <?= __('Nova Transmissão') ?>
            </h2>
            <div class="flex items-center gap-2 mt-2">
                <span class="w-2 h-2 bg-blue-600 rounded-none rotate-45"></span>
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-[0.3em]">Publique um novo registro de conteúdo no sistema</p>
            </div>
        </div>
        <div class="hidden md:block text-right">
            <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest italic block">// CONTENT_INBOUND_MODULE</span>
            <span class="text-[9px] font-bold text-blue-600 uppercase tracking-tighter">Status: Redação Ativa</span>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-xl shadow-slate-100">
        <div class="h-1.5 w-full bg-slate-900"></div>
        
        <div class="p-10">
            <?php 
                echo $this->Form->create('Post', [
                    'class' => 'ajax-form',
                    'inputDefaults' => [
                        'div' => ['class' => 'flex flex-col gap-2 group'],
                        'label' => ['class' => 'text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1 group-focus-within:text-blue-600 transition-colors'],
                        'class' => 'w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-none text-sm font-mono text-slate-700 placeholder-slate-300 focus:outline-none focus:ring-0 focus:bg-white focus:border-blue-600 transition-all duration-300'
                    ]
                ]); 
            ?>

            <fieldset class="border-0 p-0 m-0">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-10">
                    <div class="md:col-span-2">
                        <p class="text-[9px] font-black text-blue-600 uppercase mb-2 tracking-widest border-b border-blue-50 pb-2">01. Parâmetros de Origem</p>
                    </div>

                    <?php
                        echo $this->Form->input('title', [
                            'label' => 'Título_da_Publicação',
                            'placeholder' => 'Defina o cabeçalho do conteúdo...',
                            'div' => ['class' => 'flex flex-col gap-2 md:col-span-1 group']
                        ]);

                        echo $this->Form->input('user_id', [
                            'label' => 'Operador_Responsável',
                            'empty' => '--- SELECIONE O AUTOR ---',
                            'div' => ['class' => 'flex flex-col gap-2 md:col-span-1 group'],
                            'class' => 'w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-none text-[11px] font-bold text-slate-700 uppercase focus:border-blue-600 outline-none transition-all'
                        ]);
                    ?>
                </div>

                <div class="flex flex-col gap-2 group">
                    <p class="text-[9px] font-black text-blue-600 uppercase mb-2 tracking-widest border-b border-blue-50 pb-2">02. Corpo da Mensagem</p>
                    <?php
                        echo $this->Form->input('body', [
                            'label' => 'Insita o conteudo do post',
                            'type' => 'textarea',
                            'rows' => 12,
                            'placeholder' => 'Insira o corpo da transmissão aqui...',
                            'class' => 'w-full px-6 py-5 bg-slate-50 border border-slate-100 rounded-none text-slate-700 leading-relaxed focus:outline-none focus:ring-0 focus:bg-white focus:border-blue-600 transition-all duration-300 font-mono text-base shadow-inner'
                        ]);
                    ?>
                </div>
            </fieldset>

            <div class="pt-10 border-t border-slate-50 mt-12 flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="flex items-center gap-4">
                    <?php
                        echo $this->Form->button(__('EFETUAR PUBLICAÇÃO'), [
                            'type' => 'submit',
                            'class' => 'group relative px-12 py-5 bg-[#050a15] text-white text-[10px] font-black uppercase tracking-[0.3em] hover:bg-blue-600 transition-all duration-300 shadow-2xl shadow-blue-900/20 active:scale-95'
                        ]);
                    ?>
                </div>

                <div class="flex flex-col items-end">
                    <span class="text-[9px] text-slate-400 font-bold uppercase tracking-widest italic block">Encapsulando dados...</span>
                    <span class="text-[9px] text-slate-300 font-medium uppercase mt-1">Destino: Database_Posts</span>
                </div>
            </div>
            <?php echo $this->Form->end(); ?>
        </div>
    </div>
</div>

<?= $this->element('actions') ?>