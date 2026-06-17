<button type="button"
        class="btn btn-default archive-toggle"
        data-url="{{ route('archive.toggle', $conversation->id) }}"
        data-csrf="{{ csrf_token() }}"
        title="{{ $archived ? __('Unarchive') : __('Archive') }}">
    <span class="glyphicon glyphicon-folder-close"></span>@if ($archived) <span class="archive-on">●</span>@endif
</button>
