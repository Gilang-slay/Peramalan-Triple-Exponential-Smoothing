@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="pagination-wrapper">
        <ul class="pagination-container">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li class="pagination-item disabled">
                    <span class="pagination-link" aria-disabled="true">&lsaquo;</span>
                </li>
            @else
                <li class="pagination-item">
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="pagination-link">&lsaquo;</a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <li class="pagination-item disabled">
                        <span class="pagination-link" aria-disabled="true">{{ $element }}</span>
                    </li>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="pagination-item active">
                                <span class="pagination-link active-link" aria-current="page">{{ $page }}</span>
                            </li>
                        @else
                            <li class="pagination-item">
                                <a href="{{ $url }}" class="pagination-link">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li class="pagination-item">
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="pagination-link">&rsaquo;</a>
                </li>
            @else
                <li class="pagination-item disabled">
                    <span class="pagination-link" aria-disabled="true">&rsaquo;</span>
                </li>
            @endif
        </ul>
    </nav>

    <style scoped>
        .pagination-wrapper {
            display: flex;
            justify-content: center;
            margin: 30px 0;
        }

        .pagination-container {
            list-style: none;
            display: flex;
            gap: 8px;
            padding: 0;
            margin: 0;
            align-items: center;
        }

        .pagination-item {
            display: inline;
        }

        .pagination-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 40px;
            height: 40px;
            padding: 0 8px;
            border: 2px solid #ecf0f1;
            border-radius: 6px;
            color: #2c3e50;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .pagination-link:hover {
            border-color: #FAC900;
            background: #fffbeb;
            color: #FAC900;
            transform: translateY(-2px);
        }

        .pagination-link.active-link {
            background: linear-gradient(135deg, #FAC900 0%, #f5b800 100%);
            border-color: #FAC900;
            color: #2c3e50;
            box-shadow: 0 4px 12px rgba(250, 201, 0, 0.3);
        }

        .pagination-item.disabled .pagination-link {
            color: #bdc3c7;
            border-color: #ecf0f1;
            cursor: not-allowed;
            opacity: 0.5;
        }

        .pagination-item.disabled .pagination-link:hover {
            background: transparent;
            transform: none;
        }

        @media (max-width: 768px) {
            .pagination-link {
                min-width: 36px;
                height: 36px;
                font-size: 12px;
            }

            .pagination-container {
                gap: 4px;
            }
        }
    </style>
@endif
