<h1>Task Manager</h1>

<form method="POST" action="/tasks">
@csrf
<input name="title" placeholder="Task title" required>
<textarea name="description" placeholder="Task description"></textarea>
<button type="submit">Add Task</button>
</form>
<!-- filtering tasks by status -->
<form method="GET" action="/tasks">
<select name="status">

<option value="">All</option>
<option value="pending">Pending</option>
<option value="completed">Completed</option>

</select>

<button>Filter</button>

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
