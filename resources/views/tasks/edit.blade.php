@extends('layouts.app')

@section('content')

<h1>Update Task</h1>

<a href="{{ route('tasks.index') }}">Back to Tasks</a>

<form action="{{ route('tasks.update', $task) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Task Title</label>
    <input type="text" name="title"
           value="{{ old('title', $task->title) }}">

    @error('title')
        <p class="error">{{ $message }}</p>
    @enderror

    <label>Description</label>
    <textarea name="description" rows="4">{{ old('description', $task->description) }}</textarea>

    @error('description')
        <p class="error">{{ $message }}</p>
    @enderror

    <label>Status</label>
    <select name="status">
        @foreach(['pending', 'in_progress', 'completed'] as $status)
            <option value="{{ $status }}"
                {{ old('status', $task->status) === $status ? 'selected' : '' }}>
                {{ ucfirst(str_replace('_', ' ', $status)) }}
            </option>
        @endforeach
    </select>

    @error('status')
        <p class="error">{{ $message }}</p>
    @enderror

    <label>Due Date</label>
    <input type="date" name="due_date"
           value="{{ old('due_date', $task->due_date?->format('Y-m-d')) }}">

    @error('due_date')
        <p class="error">{{ $message }}</p>
    @enderror

    <button type="submit">Update Task</button>
</form>

@endsection