@if(isset($items) && method_exists($items, 'links'))
    <div class="pagination-wrap">{{ $items->onEachSide(1)->links() }}</div>
@endif
