<div class="flex items-center justify-center min-h-screen px-4 bg-slate-100" style="font-family: 'JetBrains Mono', monospace;">
    <div class="w-full max-w-[450px] bg-[#1e293b] rounded-xl p-10 shadow-2xl border-b-8 border-blue-600">
        
        <div class="mb-10 text-center border-b border-slate-700 pb-6">
            <h2 style="font-family: 'Michroma', sans-serif;" class="bg-slate-800 text-blue-400 text-xl tracking-[0.2em] uppercase font-bold">
                Acesso ao Sistema
            </h2>
            <p class="text-slate-400 text-[10px] mt-2 tracking-widest uppercase font-bold">Identificação de Operador</p>
        </div>

        <?php echo $this->Form->create('User', array('class' => 'space-y-6 ajax-login-form')); ?>

        <div>
            <label class="text-[11px] font-bold text-blue-300 uppercase tracking-widest mb-2 block">
                > Usuário
            </label>
            <?php
            echo $this->Form->input('username', array(
                'label' => false,
                'class' => 'w-full px-5 py-4 bg-[#0f172a] border border-slate-700 text-white text-base font-bold 
                            focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all outline-none rounded-lg',
                'placeholder' => 'LOGIN_ID',
                'div' => false
            ));
            ?>
        </div>

        <div>
            <label class="text-[11px] font-bold text-blue-300 uppercase tracking-widest mb-2 block">
                > Chave_Acesso
            </label>
            <?php
            echo $this->Form->input('password', array(
                'label' => false,
                'class' => 'w-full px-5 py-4 bg-[#0f172a] border border-slate-700 text-white text-base font-bold 
                            focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all outline-none rounded-lg',
                'placeholder' => '********',
                'div' => false
            ));
            ?>
        </div>

        <div class="pt-4">
            <button type="submit" class="w-full bg-blue-600 text-white text-xs font-black uppercase tracking-[0.4em] py-5 
                                       hover:bg-blue-500 transition-all duration-300 shadow-lg rounded-lg">
                AUTENTICAR
            </button>
        </div>

        <?php echo $this->Form->end(); ?>
    </div>
</div>

