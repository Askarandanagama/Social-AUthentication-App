<h1>Google Tasks</h1>
<ul>
    @foreach ($tasklists as $list)
        <li>{{ $list->getTitle() }}</li>
    @endforeach
</ul>
