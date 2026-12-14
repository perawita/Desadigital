@php
    $navItems = [
        ['route' => 'admin.rbac.accounts.index', 'match' => 'admin.rbac.accounts.*', 'num' => '01', 'label' => 'Akun Perangkat', 'hint' => 'Akun, status & override'],
        ['route' => 'admin.rbac.jabatans.index', 'match' => 'admin.rbac.jabatans.*', 'num' => '02', 'label' => 'Master Jabatan', 'hint' => 'Jabatan & izin default'],
        ['route' => 'admin.rbac.penempatan.index', 'match' => 'admin.rbac.penempatan.*', 'num' => '03', 'label' => 'Penempatan', 'hint' => 'Definitif, PLT, PLH & histori'],
    ];
@endphp

<div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-5" role="navigation" aria-label="Navigasi RBAC">
    @foreach($navItems as $item)
        @php $active = request()->routeIs($item['match']); @endphp
        <a href="{{ route($item['route']) }}"
           style="display:flex;align-items:center;justify-content:space-between;gap:12px;padding:14px 16px;border-radius:12px;text-decoration:none;transition:all .15s ease;border:1.5px solid {{ $active ? '#07352D' : '#e2e8f0' }};background:{{ $active ? '#07352D' : '#fff' }};color:{{ $active ? '#fff' : '#07352D' }};box-shadow:{{ $active ? '0 8px 20px -10px rgba(7,53,45,.45)' : '0 1px 2px rgba(15,23,42,.04)' }}">
            <div style="min-width:0">
                <div style="display:flex;align-items:center;gap:8px">
                    <span style="font-family:monospace;font-size:.7rem;font-weight:800;color:{{ $active ? '#A5CE58' : '#0C4D41' }}">{{ $item['num'] }}</span>
                    <span style="font-size:.9rem;font-weight:800;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $item['label'] }}</span>
                </div>
                <div style="font-size:.72rem;margin-top:2px;color:{{ $active ? 'rgba(255,255,255,.72)' : '#64748b' }}">{{ $item['hint'] }}</div>
            </div>
            @if($active)
                <span style="width:8px;height:8px;border-radius:999px;background:#A5CE58;flex-shrink:0"></span>
            @else
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="color:#94a3b8;flex-shrink:0"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            @endif
        </a>
    @endforeach
</div>
