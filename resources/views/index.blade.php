<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Index Page</title>
</head>

<body>
    <div>
        <h3>The list of task</h3>
        <!-- @if(count($tasks)) -->
        <ul>
            @foreach($tasks as $task)
            <li>
                <a href="{{route("task.show",['id'=> $task->id])}}">{{$task->title}} - Compleated:{{$task->completed}}</a>
            </li>
            @endforeach
        </ul>
        <!-- @else -->
        <h1>There is No tasks</h1>
        <!-- @endif -->

    </div>
</body>

</html>