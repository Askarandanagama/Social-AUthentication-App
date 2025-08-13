<h1>Gmail Messages</h1>
<ul>
    @foreach ($messages as $msg)
        <li>{{ $msg->getId() }}</li>
    @endforeach
</ul>
