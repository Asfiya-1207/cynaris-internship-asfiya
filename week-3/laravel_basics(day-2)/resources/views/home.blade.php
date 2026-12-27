@extends('layouts.app')

@section('title', $title)

@section('content')
    <h1>{{ $title }}</h1>
    <p>{{ $message }}</p>
    <p>This application demonstrates Laravel fundamentals.</p>

    <a href="{{ route('tasks') }}">View my learning tasks</a>
@endsection