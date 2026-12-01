@extends('layouts.app')

@section('content')

<h1>CleanTech Task Manager</h1>
<p>Manage and track your daily tasks.</p>

<a href="{{ route('tasks.create') }}">+ Create New Task</a>

@if(session('success'))
    <div class="success">{{ session('success') }}</div>
@endif

@if($tasks->count())
<table>
    <thead>
        <tr>
            <th>Title</th>
            <th>Status</th>
            <th>Due Date</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($tasks as $task)
        <tr>
            <td>{{ $task->title }}</td>
            <td>{{ ucfirst(str_replace('_', ' ', $task->status)) }}</td>
            <td>{{ $task->due_date?->format('d M Y') ?? 'Not set' }}</td>
            <td>
                <a href="{{ route('tasks.edit', $task) }}">Edit</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@else
    <p>No tasks found. Create your first task!</p>
@endif

@endsection