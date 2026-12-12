@if(!isset($portal) || $portal->footer_aktif)
    <footer class="bg-green-900 text-white py-8 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p class="font-semibold">{{ $portal->footer_nama ?? ($portal->nama_desa ?? 'Desa Digital') }}</p>
            @if(!empty($portal?->footer_alamat))
                <p class="text-green-300 text-sm mt-1">{{ $portal->footer_alamat }}</p>
            @endif
            @php
                $footerCopyright = $portal?->footer_copyright ?? 'Sistem Terpadu Portal Desa';
            @endphp
            @if(!empty($footerCopyright))
                <p class="text-green-400 text-xs mt-3">&copy; {{ date('Y') }} {{ $footerCopyright }}</p>
            @endif
        </div>
    </footer>
@endif
