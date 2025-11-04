@extends('layouts.app ')
@section('content')
<h3>The list of task</h3>
<!-- @if(count($tasks)) -->
<ul>
    @foreach($tasks as $task)
    <li>
        <a href="{{route("task.show",['id'=> $task->id])}}">{{$task->title}} </a> - Compleated : {{$task->completed ?"Yes":"No"}}
    </li>
    @endforeach
</ul>
<!-- @else -->
<h1>There is No tasks</h1>
<!-- @endif -->
@endsection