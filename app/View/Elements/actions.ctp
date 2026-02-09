<div class="actions-wrapper mt-12 mb-20 px-8 max-w-7xl mx-auto">
    <div class="flex items-center gap-4 mb-6">
        <span style="font-family: 'Michroma', sans-serif;" class="text-[9px] font-black text-slate-400 uppercase tracking-[0.4em] whitespace-nowrap">
            Terminal_Navigation
        </span>
        <div class="h-[1px] bg-slate-200 flex-grow"></div>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-6 bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
        
        <div class="flex items-center gap-3">
            <span class="w-16 text-[10px] font-black text-slate-400 uppercase tracking-widest border-r border-slate-200 pr-3 italic text-right">Users</span>
            <div class="flex gap-2">
                <?= $this->Html->link('+ Add', ['controller' => 'users', 'action' => 'add'], [
                    'class' => 'ajax-link px-4 py-2 bg-slate-50 border border-slate-200 text-[10px] font-black text-slate-600 uppercase hover:bg-blue-600 hover:text-white hover:border-blue-600 transition-all shadow-sm'
                ]) ?>
                <?= $this->Html->link('List', ['controller' => 'users', 'action' => 'index'], [
                    'class' => 'ajax-link px-4 py-2 bg-slate-50 border border-slate-200 text-[10px] font-black text-slate-600 uppercase hover:bg-blue-600 hover:text-white hover:border-blue-600 transition-all shadow-sm'
                ]) ?>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <span class="w-16 text-[10px] font-black text-slate-400 uppercase tracking-widest border-r border-slate-200 pr-3 italic text-right">Groups</span>
            <div class="flex gap-2">
                <?= $this->Html->link('+ Add', ['controller' => 'groups', 'action' => 'add'], [
                    'class' => 'ajax-link px-4 py-2 bg-slate-50 border border-slate-200 text-[10px] font-black text-slate-600 uppercase hover:bg-blue-600 hover:text-white hover:border-blue-600 transition-all shadow-sm'
                ]) ?>
                <?= $this->Html->link('List', ['controller' => 'groups', 'action' => 'index'], [
                    'class' => 'ajax-link px-4 py-2 bg-slate-50 border border-slate-200 text-[10px] font-black text-slate-600 uppercase hover:bg-blue-600 hover:text-white hover:border-blue-600 transition-all shadow-sm'
                ]) ?>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <span class="w-16 text-[10px] font-black text-slate-400 uppercase tracking-widest border-r border-slate-200 pr-3 italic text-right">Posts</span>
            <div class="flex gap-2">
                <?= $this->Html->link('+ Add', ['controller' => 'posts', 'action' => 'add'], [
                    'class' => 'ajax-link px-4 py-2 bg-slate-50 border border-slate-200 text-[10px] font-black text-slate-600 uppercase hover:bg-blue-600 hover:text-white hover:border-blue-600 transition-all shadow-sm'
                ]) ?>
                <?= $this->Html->link('List', ['controller' => 'posts', 'action' => 'index'], [
                    'class' => 'ajax-link px-4 py-2 bg-slate-50 border border-slate-200 text-[10px] font-black text-slate-600 uppercase hover:bg-blue-600 hover:text-white hover:border-blue-600 transition-all shadow-sm'
                ]) ?>
            </div>
        </div>

    </div>
</div>