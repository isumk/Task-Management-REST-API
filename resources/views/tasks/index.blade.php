<h1>Task Manager</h1>

<form method="POST" action="/tasks">
@csrf
<input name="title" placeholder="Task title" required>
<textarea name="description" placeholder="Task description"></textarea>
<button type="submit">Add Task</button>
</form>

<hr>

@foreach($tasks as $task)

<div>

<h3>{{ $task->title }}</h3>

<p>{{ $task->description }}</p>

<p>Status: {{ $task->status }}</p>

<form method="POST" action="/tasks/{{ $task->id }}">
@csrf
@method('DELETE')
<button>Delete</button>
</form>

</div>

<hr>

@endforeach

{{ $tasks->links() }}
