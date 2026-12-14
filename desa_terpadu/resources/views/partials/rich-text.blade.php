{{--
    Smart Rich Text Renderer
    Otomatis mendeteksi format konten dari textarea admin:
    - Daftar bernomor  : "1. ...", "2) ...", atau "1. A 2. B 3. C" dalam satu baris
    - Daftar poin      : "- ...", "• ...", "* ...", "– ..."
    - Paragraf biasa   : setiap baris/blok teks tanpa penanda daftar
    Baris lanjutan tanpa penanda tepat setelah item daftar akan digabung ke item tersebut.

    Parameter:
    - $text       (string)  Konten mentah
    - $tone       ('light'|'dark') Skema warna, default 'light'
    - $textClass  (string)  Kelas tipografi isi (opsional)
    - $class      (string)  Kelas tambahan wrapper (opsional)
    - $empty      (string)  Teks fallback jika kosong, default '-'
--}}
@php
    $tone = $tone ?? 'light';
    $isDark = $tone === 'dark' || str_contains((string) ($textClass ?? ''), 'text-white');
    $textClass = $textClass ?? ($isDark ? 'text-white/95 text-sm sm:text-base leading-[1.75]' : 'text-slate-600 text-sm leading-[1.75]');
    $numClass = $isDark ? 'text-[#FEC700] font-extrabold' : 'text-[#008035] font-extrabold';
    $dotClass = $isDark ? 'bg-[#FEC700]' : 'bg-[#008035]/75';
    $emptyText = $empty ?? '-';

    $raw = trim(str_replace("\r\n", "\n", (string) ($text ?? '')));
    $blocks = [];

    if ($raw !== '') {
        $lines = [];
        foreach (explode("\n", $raw) as $line) {
            $t = trim($line);
            // Pecah daftar bernomor yang ditulis sebaris: "1. A 2. B 3. C"
            if (preg_match('/^\d+[\.\)]\s+/u', $t) && preg_match('/\s\d+[\.\)]\s+\S/u', $t)) {
                foreach (preg_split('/\s+(?=\d+[\.\)]\s+\S)/u', $t) as $part) {
                    $lines[] = trim($part);
                }
            } else {
                $lines[] = $t;
            }
        }

        $current = null;
        $flush = function () use (&$blocks, &$current) {
            if ($current !== null) {
                $blocks[] = $current;
                $current = null;
            }
        };

        foreach ($lines as $t) {
            if ($t === '') {
                $flush();
                continue;
            }

            if (preg_match('/^(\d+)[\.\)]\s+(.+)$/u', $t, $m)) {
                if (!$current || $current['type'] !== 'ol') {
                    $flush();
                    $current = ['type' => 'ol', 'items' => []];
                }
                $current['items'][] = ['num' => (int) $m[1], 'text' => trim($m[2])];
                continue;
            }

            if (preg_match('/^[-•*–·]\s+(.+)$/u', $t, $m)) {
                if (!$current || $current['type'] !== 'ul') {
                    $flush();
                    $current = ['type' => 'ul', 'items' => []];
                }
                $current['items'][] = ['text' => trim($m[1])];
                continue;
            }

            // Baris lanjutan dari item daftar sebelumnya
            if ($current && in_array($current['type'], ['ol', 'ul'], true) && !empty($current['items'])) {
                $lastIdx = count($current['items']) - 1;
                $current['items'][$lastIdx]['text'] .= ' ' . $t;
                continue;
            }

            $flush();
            $blocks[] = ['type' => 'p', 'text' => $t];
        }

        $flush();
    }
@endphp

<div class="{{ $textClass }} space-y-3 {{ $class ?? '' }}">
    @forelse($blocks as $block)
        @if($block['type'] === 'ol')
            <ol class="space-y-2.5">
                @foreach($block['items'] as $item)
                    <li class="flex items-start gap-3">
                        <span class="shrink-0 w-6 pt-px font-mono text-[11px] font-bold tabular-nums {{ $numClass }}">{{ str_pad((string) $item['num'], 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="min-w-0">{{ $item['text'] }}</span>
                    </li>
                @endforeach
            </ol>
        @elseif($block['type'] === 'ul')
            <ul class="space-y-2">
                @foreach($block['items'] as $item)
                    <li class="flex items-start gap-3">
                        <span class="shrink-0 mt-[0.6em] w-1.5 h-1.5 rounded-full {{ $dotClass }}" aria-hidden="true"></span>
                        <span class="min-w-0">{{ $item['text'] }}</span>
                    </li>
                @endforeach
            </ul>
        @else
            <p>{{ $block['text'] }}</p>
        @endif
    @empty
        <p>{{ $emptyText }}</p>
    @endforelse
</div>
