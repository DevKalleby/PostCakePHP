<header class="w-full bg-slate-950 border-b-2 border-blue-900/50 px-6 py-0 font-sans shadow-2xl">
    <div class="max-w-7xl mx-auto flex items-center justify-between h-20">
        
        <div class="flex items-center h-full">
            <div class="flex items-center gap-0 group">
                <div class="bg-blue-600 px-6 h-20 flex items-center justify-center border-r-4 border-blue-400 shadow-[inset_-10px_0_15px_rgba(0,0,0,0.1)]">
                    <span class="text-white font-black text-2xl tracking-tighter uppercase italic">
                        igut
                    </span>
                </div>
                <div class="px-6">
                    <h1 class="text-white font-black text-xl uppercase tracking-[0.3em] leading-none">
                        Sistema <span class="text-blue-500 text-[10px] block tracking-[0.4em] mt-1.5 italic font-bold">Módulo de Posts</span>
                    </h1>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-10">
            <?php 
                $loggedInUser = $this->Session->read('Auth.User');
                if ($loggedInUser): 
            ?>
                <div class="flex flex-col items-start font-mono border-l-2 border-slate-800 pl-8">
                    <div class="flex items-center gap-2 mb-1">
                        <span class="text-blue-500 text-[10px] font-bold">&gt;_</span>
                        <span class="text-slate-200 text-sm font-bold tracking-tight">
                            <?php echo strtoupper(h($loggedInUser['username'])); ?>
                        </span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="h-[1px] w-6 bg-blue-600"></div>
                        <span class="text-[9px] text-blue-400 uppercase tracking-widest font-black">Status: Online</span>
                    </div>
                </div>
                
                <?= $this->Html->link('Terminar Sessão', ['controller' => 'users', 'action' => 'logout'], [
                    'class' => 'px-6 py-2 border border-blue-600/50 text-blue-500 text-[10px] font-black uppercase tracking-widest hover:bg-blue-600 hover:text-white transition-all duration-300 shadow-[0_0_15px_rgba(37,99,235,0.1)] active:scale-95'
                ]); ?>

            <?php else: ?>
                <?= $this->Html->link('Identificar-se', ['controller' => 'users', 'action' => 'login'], [
                    'class' => 'px-8 py-3 bg-blue-700 text-white text-[11px] font-black uppercase tracking-[0.3em] clip-path-polygon hover:bg-blue-500 transition-all shadow-lg shadow-blue-900/20'
                ]); ?>
            <?php endif; ?>
        </div>
    </div>
</header>

<style>
    .clip-path-polygon {
        clip-path: polygon(10% 0, 100% 0, 90% 100%, 0% 100%);
    }
</style>