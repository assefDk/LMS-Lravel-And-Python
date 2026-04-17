

@if(session('success'))
    <div class="rounded-2xl border border-emerald-400/40 bg-emerald-500/10 text-emerald-100 px-4 py-3 text-sm">
        {{ session('success') }}
    </div>
@endif

@if(session('danger'))
    <div class="rounded-2xl border border-rose-400/40 bg-rose-500/10 text-rose-100 px-4 py-3 text-sm">
        {{ session('danger') }}
    </div>
@endif
