@props(['paginator'])

@if($paginator->hasPages())
    <div class="border-t border-slate-100 px-5 py-4">
        {{ $paginator->links() }}
    </div>
@endif
