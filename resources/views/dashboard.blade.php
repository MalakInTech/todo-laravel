<x-app-layout>

    <div class="container py-4">

        <h1 class="mb-4 text-center text-success" >📝 To-Do List</h1>

        
        <form action="{{ route('tasks.store') }}" method="POST" class="mb-3">
            @csrf
            <div class="input-group">
                <input type="text" name="title" class="form-control" placeholder="New Task">
                <button class="btn btn-success">Add</button>
            </div>
            @error('title')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </form>

        
        <ul class="list-group">
            @foreach($tasks as $task)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <a href="{{ route('tasks.toggle', $task->id) }}" class="me-2">
                        <input type="checkbox" {{ $task->completed ? 'checked' : '' }}>
                    </a>
                    <span class="{{ $task->completed ? 'text-decoration-line-through' : '' }}">
                        {{ $task->title }}
                    </span>
                </div>
                <a href="{{ route('tasks.destroy', $task->id) }}" class="btn btn-danger btn-sm">Delete</a>
            </li>
            @endforeach
        </ul>

        @if($tasks->isEmpty())
        <p class = "mt-3 text-muted text-center">No Task For The Moment!</p>
        @endif

    </div>


</x-app-layout>

