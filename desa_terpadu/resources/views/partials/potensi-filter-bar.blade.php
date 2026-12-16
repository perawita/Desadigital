@php
    $kategoris = $kategoris ?? collect();
    $kategori = $kategori ?? '';
    $search = $search ?? '';
    $sort = $sort ?? 'terbaru';
    $routeName = $routeName ?? 'portal.umkm.index';
    $labelSemua = $labelSemua ?? 'Semua';
    $navAria = $navAria ?? 'Filter kategori';
    $sortOptions = $sortOptions ?? [
        'terbaru' => 'Terbaru',
        'nama'    => 'Nama A–Z',
        'terlama' => 'Terlama',
    ];

    $adaKategori = $kategoris->isNotEmpty();
    $railMax = 7;
    $perluPanel = $kategoris->count() > $railMax + 1;
    $rail = $perluPanel ? $kategoris->take($railMax) : $kategoris;
    if ($perluPanel && filled($kategori) && $kategoris->contains($kategori) && !$rail->contains($kategori)) {
        $rail = $rail->take($railMax - 1)->prepend($kategori);
    }

    $urlSemua = route($routeName, array_filter(['q' => $search, 'sort' => $sort !== 'terbaru' ? $sort : null]));
    $chipBase = 'inline-flex items-center gap-1.5 h-9 px-3.5 rounded-xl text-xs sm:text-sm font-bold whitespace-nowrap transition-all duration-150 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#006B2C]';
    $chipOn   = 'bg-[#008035] text-[#FEC700] shadow-xs';
    $chipOff  = 'bg-[#F6FBF7] text-[#006B2C] ring-1 ring-inset ring-[#008035]/15 hover:bg-[#E3EFE6] hover:text-[#008035]';
@endphp

@if($adaKategori)
<div class="bg-white/95 backdrop-blur-sm border-b border-[#008035]/12 shadow-[0_4px_20px_-12px_rgba(0,128,53,0.18)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5 flex flex-wrap items-center justify-between gap-3">
        <div class="flex-1 min-w-0 flex items-center gap-2.5">
                <span class="hidden md:inline-flex items-center text-[11px] font-extrabold uppercase tracking-wider text-slate-400 shrink-0">Kategori:</span>
                <nav id="kat-rail" aria-label="{{ $navAria }}" class="pd-scroll flex-1 min-w-0 flex items-center gap-2 overflow-x-auto no-scrollbar">
                    <a href="{{ $urlSemua }}" @if(!$kategori) aria-current="page" @endif class="{{ $chipBase }} {{ !$kategori ? $chipOn : $chipOff }}">
                        {{ $labelSemua }}
                    </a>
                    @foreach($rail as $kat)
                        <a href="{{ route($routeName, array_filter(['q' => $search, 'kategori' => $kat, 'sort' => $sort !== 'terbaru' ? $sort : null])) }}"
                           @if($kategori === $kat) aria-current="page" @endif
                           class="{{ $chipBase }} {{ $kategori === $kat ? $chipOn : $chipOff }}">
                            {{ $kat }}
                        </a>
                    @endforeach
                </nav>

                @if($perluPanel)
                    <div class="relative shrink-0">
                        <button type="button" id="kat-toggle" aria-expanded="false" aria-controls="kat-panel" aria-haspopup="dialog"
                                class="inline-flex items-center gap-2 h-9 pl-3.5 pr-2.5 rounded-xl bg-[#FEC700] text-[#052E16] text-xs sm:text-sm font-extrabold hover:bg-[#FFD426] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#006B2C] transition-colors cursor-pointer">
                            <span>Semua kategori</span>
                            <span class="grid h-5 min-w-5 place-items-center rounded-md bg-[#008035] px-1 text-[11px] font-bold text-[#FEC700]">{{ $kategoris->count() }}</span>
                        </button>

                        <div id="kat-backdrop" class="hidden fixed inset-0 z-40 bg-[#008035]/50 sm:hidden"></div>

                        <div id="kat-panel" role="dialog" aria-label="Pilih kategori"
                             class="hidden z-50 bg-white shadow-2xl ring-1 ring-[#008035]/15 fixed inset-x-0 bottom-0 rounded-t-2xl sm:absolute sm:inset-auto sm:right-0 sm:top-full sm:mt-2 sm:w-[26rem] sm:rounded-xl">
                            <div class="p-3.5 border-b border-[#008035]/10">
                                <label for="kat-cari" class="sr-only">Cari kategori</label>
                                <input id="kat-cari" type="search" autocomplete="off" placeholder="Cari di {{ $kategoris->count() }} kategori..."
                                       class="w-full h-10 px-3.5 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-[#006B2C] focus:ring-2 focus:ring-[#FEC700]/50">
                            </div>

                            <ul id="kat-list" class="pd-scroll max-h-[min(55vh,20rem)] overflow-y-auto p-2 grid grid-cols-1 sm:grid-cols-2 gap-1">
                                @foreach($kategoris as $kat)
                                    @php $aktif = $kategori === $kat; @endphp
                                    <li data-kat-name="{{ \Illuminate\Support\Str::lower($kat) }}">
                                        <a href="{{ route($routeName, array_filter(['q' => $search, 'kategori' => $kat, 'sort' => $sort !== 'terbaru' ? $sort : null])) }}"
                                           @if($aktif) aria-current="page" @endif
                                           class="flex items-center justify-between gap-2 px-3 py-2 rounded-lg text-sm transition-colors {{ $aktif ? 'bg-[#008035] text-white font-bold' : 'text-slate-700 hover:bg-[#E3EFE6] hover:text-[#008035]' }}">
                                            <span class="truncate">{{ $kat }}</span>
                                            @if($aktif)
                                                <svg class="size-4 shrink-0 text-[#FEC700]" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M16.7 5.3a1 1 0 0 1 0 1.4l-7.5 7.5a1 1 0 0 1-1.4 0L3.3 9.7a1 1 0 1 1 1.4-1.4l3.8 3.8 6.8-6.8a1 1 0 0 1 1.4 0Z" clip-rule="evenodd"/></svg>
                                            @endif
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                            <p id="kat-kosong" class="hidden px-5 pb-4 text-sm text-slate-500">Kategori tidak ditemukan.</p>
                        </div>
                    </div>
                @endif
        </div>
    </div>
</div>
@endif
