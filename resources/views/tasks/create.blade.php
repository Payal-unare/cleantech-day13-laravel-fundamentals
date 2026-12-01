@extends('layouts.app')

@section('content')

<h1>Create New Task</h1>

<a href="{{ route('tasks.index') }}">Back to Tasks</a>

<form action="{{ route('tasks.store') }}" method="POST">
    @csrf

    <label>Task Title</label>
    <input type="text" name="title" value="{{ old('title') }}" placeholder="Enter task title">
    @error('title')
        <p class="error">{{ $message }}</p>
    @enderror

    <label>Description</label>
    <textarea name="description" rows="4" placeholder="Enter description">{{ old('description') }}</textarea>
    @error('description')
        <p class="error">{{ $message }}</p>
    @enderror

    <label>Status</label>
    <select name="status">
        <option value="pending">Pending</option>
        <option value="in_progress">In Progress</option>
        <option value="completed">Completed</option>
    </select>
    @error('status')
        <p class="error">{{ $message }}</p>
    @enderror

    <label>Due Date</label>
    <input type="date" name="due_date" value="{{ old('due_date') }}">
    @error('due_date')
        <p class="error">{{ $message }}</p>
    @enderror

    <button type="submit">Save Task</button>
</form>

@endsection