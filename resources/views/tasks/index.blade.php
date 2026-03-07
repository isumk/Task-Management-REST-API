<x-app-layout>

<div class="max-w-4xl mx-auto p-6 bg-blue-50 min-h-screen">

<x-slot name="header">
<h2 class="font-semibold text-2xl text-blue-700 leading-tight">
{{ __('Task Manager') }}
</h2>
</x-slot>

<!-- CREATE TASK -->
<form method="POST" action="/tasks" class="mb-6 bg-white p-4 rounded-lg shadow border border-blue-100">
@csrf
<input name="title" placeholder="Task title" class="border border-blue-200 p-2 w-full mb-2 rounded" required>

<textarea name="description" placeholder="Task description" class="border border-blue-200 p-2 w-full mb-2 rounded"></textarea>

<button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
Add Task
</button>
</form>

<!-- FILTER -->
<form method="GET" action="/tasks" class="mb-6 flex gap-2">

<select name="status" class="border border-blue-200 p-2 rounded">
<option value="">All</option>
<option value="pending" {{ request('status')=='pending'?'selected':'' }}>Pending</option>
<option value="completed" {{ request('status')=='completed'?'selected':'' }}>Completed</option>
</select>

<button class="bg-blue-600 text-white px-3 py-2 rounded hover:bg-blue-700 transition">
Filter
</button>

</form>

<!-- TASK LIST -->
@foreach($tasks as $task)

<div class="border border-blue-100 rounded-lg shadow p-4 mb-3 bg-white flex justify-between items-start">

<div>
<h2 class="font-bold text-lg text-blue-700">{{ $task->title }}</h2>

<p class="text-gray-600">{{ $task->description }}</p>

<p class="text-sm text-blue-500">
Status: {{ $task->status }}
</p>
</div>

<div class="flex flex-col gap-2">

<!-- Edit Button -->
<button class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600"
onclick="openEditModal({{ $task->id }}, '{{ $task->title }}', '{{ $task->description }}', '{{ $task->status }}')">
Edit
</button>

<!-- Status Toggle -->
<form method="POST" action="/tasks/{{ $task->id }}">
@csrf
@method('PUT')

<input type="hidden" name="title" value="{{ $task->title }}">
<input type="hidden" name="description" value="{{ $task->description }}">
<input type="hidden" name="status" value="{{ $task->status=='pending'?'completed':'pending' }}">

<button class="bg-blue-400 text-white px-3 py-1 rounded hover:bg-blue-500">
{{ $task->status=='pending'?'Mark Completed':'Mark Pending' }}
</button>

</form>

<!-- Delete -->
<form method="POST" action="/tasks/{{ $task->id }}">
@csrf
@method('DELETE')

<button class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
Delete
</button>

</form>

</div>
</div>

@endforeach

<!-- Pagination -->
<div class="mt-4">
{{ $tasks->links() }}
</div>

</div>


<!-- EDIT MODAL -->
<div id="edit-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">

<div class="bg-white p-6 rounded-lg w-96 shadow-lg">

<h2 class="text-xl font-bold mb-4 text-blue-700">Edit Task</h2>

<form id="edit-task-form" method="POST">

@csrf
@method('PUT')

<input type="text" name="title" id="edit-title" class="border border-blue-200 p-2 w-full mb-2 rounded" required>

<textarea name="description" id="edit-description" class="border border-blue-200 p-2 w-full mb-2 rounded"></textarea>

<select name="status" id="edit-status" class="border border-blue-200 p-2 w-full mb-4 rounded">
<option value="pending">Pending</option>
<option value="completed">Completed</option>
</select>

<div class="flex justify-end gap-2">

<button type="button" onclick="closeModal()" class="px-3 py-1 bg-gray-300 rounded">
Cancel
</button>

<button type="submit" class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700">
Save
</button>

</div>

</form>
</div>
</div>

<script>
function openEditModal(taskId, title, description, status){
document.getElementById('edit-modal').classList.remove('hidden');
document.getElementById('edit-title').value = title;
document.getElementById('edit-description').value = description;
document.getElementById('edit-status').value = status;
document.getElementById('edit-task-form').action = '/tasks/' + taskId;
}

function closeModal(){
document.getElementById('edit-modal').classList.add('hidden');
}
</script>

</x-app-layout>
