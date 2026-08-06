<h2>My Tasks</h2>

@foreach($tasks as $task)

<div style="border:1px solid black;
padding:10px;
margin:10px;">

    <h3>{{ $task->title }}</h3>

    <p>{{ $task->description }}</p>

    <p>Status:
        {{ $task->status }}
    </p>

    @if($task->status == 'pending')

    <a href="/tasks/complete/{{ $task->id }}">
        Mark Completed
    </a>

    @endif

</div>

@endforeach