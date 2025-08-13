<h1>Google Calendar Events</h1>
<table border="1">
    <tr>
        <th>Summary</th>
        <th>Start</th>
        <th>End</th>
    </tr>
    @foreach ($events as $event)
        <tr>
            <td>{{ $event->getSummary() }}</td>
            <td>{{ $event->getStart()->getDateTime() }}</td>
            <td>{{ $event->getEnd()->getDateTime() }}</td>
        </tr>
    @endforeach
</table>
