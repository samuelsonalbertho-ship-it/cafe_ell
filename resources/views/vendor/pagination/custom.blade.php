@if ($paginator->hasPages())
<div style="display:flex;gap:6px;align-items:center;flex-wrap:wrap">
    {{-- Previous --}}
    @if ($paginator->onFirstPage())
        <span style="padding:6px 12px;background:rgba(255,255,255,.03);border:1px solid rgba(255,255,255,.06);border-radius:8px;font-size:12.5px;color:#3a3448;cursor:not-allowed">← Prev</span>
    @else
        <a href="{{ $paginator->previousPageUrl() }}" style="padding:6px 12px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.08);border-radius:8px;font-size:12.5px;color:#9e9282;text-decoration:none;transition:.2s" onmouseover="this.style.borderColor='#c8830a';this.style.color='#ffc845'" onmouseout="this.style.borderColor='rgba(255,255,255,.08)';this.style.color='#9e9282'">← Prev</a>
    @endif

    {{-- Pages --}}
    @foreach ($elements as $element)
        @if (is_string($element))
            <span style="color:#3a3448;font-size:13px;padding:0 4px">…</span>
        @endif
        @if (is_array($element))
            @foreach ($element as $page => $url)
                @if ($page == $paginator->currentPage())
                    <span style="padding:6px 12px;background:linear-gradient(135deg,#c8830a,#e8a020);border-radius:8px;font-size:12.5px;color:#000;font-weight:700">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" style="padding:6px 12px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.08);border-radius:8px;font-size:12.5px;color:#9e9282;text-decoration:none;transition:.2s" onmouseover="this.style.borderColor='#c8830a';this.style.color='#ffc845'" onmouseout="this.style.borderColor='rgba(255,255,255,.08)';this.style.color='#9e9282'">{{ $page }}</a>
                @endif
            @endforeach
        @endif
    @endforeach

    {{-- Next --}}
    @if ($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}" style="padding:6px 12px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.08);border-radius:8px;font-size:12.5px;color:#9e9282;text-decoration:none;transition:.2s" onmouseover="this.style.borderColor='#c8830a';this.style.color='#ffc845'" onmouseout="this.style.borderColor='rgba(255,255,255,.08)';this.style.color='#9e9282'">Next →</a>
    @else
        <span style="padding:6px 12px;background:rgba(255,255,255,.03);border:1px solid rgba(255,255,255,.06);border-radius:8px;font-size:12.5px;color:#3a3448;cursor:not-allowed">Next →</span>
    @endif
</div>
@endif