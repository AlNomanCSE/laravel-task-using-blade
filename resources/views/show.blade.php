@extends('layouts.app')

@section('content')
<h1>{{$task->title}}</h1>
<h2>{{$task->completed?"Yes":"No"}}</h2>
<h3>{{$task->created_at}}</h3>
@endsection