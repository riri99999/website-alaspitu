{{--
    Paginasi kotak kecil hijau (sesuai Figma).
    Pakai: {{ $data->links('admin.partials.paginasi') }}
--}}
@if ($paginator->hasPages() || $paginator->total() > 0)
    <nav aria-label="Halaman">
        <ul class="paginasi">
            <li>
                @if ($paginator->onFirstPage())
                    <span class="paginasi__item is-mati" aria-hidden="true"><x-admin.icon name="panah-kiri" :size="16" /></span>
                @else
                    <a class="paginasi__item" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Sebelumnya">
                        <x-admin.icon name="panah-kiri" :size="16" />
                    </a>
                @endif
            </li>

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span class="paginasi__item is-mati">{{ $element }}</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $halaman => $url)
                        <li>
                            @if ($halaman == $paginator->currentPage())
                                <span class="paginasi__item is-aktif" aria-current="page">{{ $halaman }}</span>
                            @else
                                <a class="paginasi__item" href="{{ $url }}">{{ $halaman }}</a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach

            <li>
                @if ($paginator->hasMorePages())
                    <a class="paginasi__item" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Berikutnya">
                        <x-admin.icon name="panah-kanan" :size="16" />
                    </a>
                @else
                    <span class="paginasi__item is-mati" aria-hidden="true"><x-admin.icon name="panah-kanan" :size="16" /></span>
                @endif
            </li>
        </ul>
    </nav>
@endif
