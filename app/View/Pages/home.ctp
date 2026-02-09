<div class="min-h-screen bg-slate-50 font-sans antialiased p-8">
    <main class="max-w-6xl mx-auto py-12">
        
        <div class="text-center mb-16">
            <h2 class="text-5xl font-extrabold text-slate-900 mb-6 tracking-tight">
                Gerencie seus conteúdos com <span class="text-blue-700 italic">eficiência.</span>
            </h2>
            <p class="text-slate-500 text-lg max-w-2xl mx-auto leading-relaxed">
                Plataforma interna para controle de publicações, gerenciamento de grupos e inventário de componentes.
            </p>
        </div>

        <div class="max-w-md mx-auto mb-20 bg-white border border-blue-100 rounded-[2rem] p-10 shadow-xl shadow-blue-900/5 text-center">
            <h3 class="text-[11px] font-black text-slate-400 uppercase tracking-[0.3em] mb-6">Controle de Operações</h3>
            
            <?php 
                // Define o destino e o texto com base no status do login
                if ($this->Session->read('Auth.User')) {
                    $buttonText = 'Ir para Usuários';
                    $url = ['controller' => 'users', 'action' => 'index'];
                } else {
                    $buttonText = 'Entrar no Sistema';
                    $url = ['controller' => 'users', 'action' => 'login'];
                }
            ?>

            <?= $this->Html->link($buttonText, $url, [
                'class' => 'inline-block w-full px-8 py-5 bg-[#050a15] text-white text-[12px] font-black uppercase tracking-[0.2em] rounded-2xl hover:bg-blue-700 transition-all duration-300 shadow-lg active:scale-95'
            ]); ?>
            
            <p class="mt-6 text-[10px] text-slate-400 italic">
                <?php echo $this->Session->read('Auth.User') ? 'Você já está autenticado como operador.' : 'Necessário autenticação para operar os módulos.'; ?>
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="group bg-white p-6 rounded-3xl border border-blue-50 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 cursor-default">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-blue-50 rounded-2xl flex items-center justify-center group-hover:bg-blue-700 transition-colors">
                        <span class="text-blue-700 group-hover:text-white font-bold text-xl">P</span>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-800 uppercase text-xs tracking-widest">Módulo</h4>
                        <p class="text-lg font-bold text-slate-900">Posts</p>
                    </div>
                </div>
            </div>

            <div class="group bg-white p-6 rounded-3xl border border-blue-50 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 cursor-default">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-blue-50 rounded-2xl flex items-center justify-center group-hover:bg-blue-700 transition-colors">
                        <span class="text-blue-700 group-hover:text-white font-bold text-xl">W</span>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-800 uppercase text-xs tracking-widest">Inventário</h4>
                        <p class="text-lg font-bold text-slate-900">Widgets</p>
                    </div>
                </div>
            </div>

            <div class="group bg-white p-6 rounded-3xl border border-blue-50 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 cursor-default">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-blue-50 rounded-2xl flex items-center justify-center group-hover:bg-blue-700 transition-colors">
                        <span class="text-blue-700 group-hover:text-white font-bold text-xl">G</span>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-800 uppercase text-xs tracking-widest">Acesso</h4>
                        <p class="text-lg font-bold text-slate-900">Grupos</p>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>