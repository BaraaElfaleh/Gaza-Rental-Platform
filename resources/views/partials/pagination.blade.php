@if(isset($items) && method_exists($items, 'links'))
    <div class="pagination-wrap">{{ $items->onEachSide(1)->links() }}</div>
@else
    <nav class="pagination-wrap" aria-label="Pagination"><span class="pagination-note">Showing 1–6 of 24 results</span><div class="pagination"><a href="#">‹</a><a class="current" href="#">1</a><a href="#">2</a><a href="#">3</a><a href="#">4</a><span>…</span><a href="#">8</a><a href="#">›</a></div></nav>
@endif
