@extends('layouts.app')

@section('content')
<h1>{{$task->title}}</h1>
<h2>{{$task->completed?"Yes":"No"}}</h2>
<h3 style="border: 2px red solid;">{{$task->descritption}}</h3>
<h3 style="border: 2px green dotted;">{{$task->long_descritption}}</h3>
@endsection