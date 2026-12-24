@if (!empty($pagination) && ($pagination['last_page'] ?? 1) > 1)
    @php
        $page = (int) ($pagination['current_page'] ?? 1);
        $last = (int) ($pagination['last_page'] ?? 1);
        $query = request()->except('page');
    @endphp
    <nav class="pagination" aria-label="Pagination">
        @if ($page > 1)
            <a href="{{ request()->fullUrlWithQuery(array_merge($query, ['page' => $page - 1])) }}">Previous</a>
        @endif
        <span>Page {{ $page }} of {{ $last }}</span>
        @if ($page < $last)
            <a href="{{ request()->fullUrlWithQuery(array_merge($query, ['page' => $page + 1])) }}">Next</a>
        @endif
    </nav>
@endif
