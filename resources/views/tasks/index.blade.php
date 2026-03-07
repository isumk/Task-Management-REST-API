<x-app-layout>

<div class="max-w-4xl mx-auto p-6">

     <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Task Manager') }}
        </h2>
    </x-slot>

    <!-- CREATE TASK -->
    <form method="POST" action="/tasks" class="mb-6">
        @csrf
        <input name="title" placeholder="Task title" class="border p-2 w-full mb-2" required>
        <textarea name="description" placeholder="Task description" class="border p-2 w-full mb-2"></textarea>
        <button class="bg-gray-500 text-white px-4 py-2 rounded">Add Task</button>
    </form>

    <!-- FILTER -->
    <form method="GET" action="/tasks" class="mb-6">
        <select name="status" class="border p-2">
            <option value="">All</option>
            <option value="pending" {{ request('status')=='pending'?'selected':'' }}>Pending</option>
            <option value="completed" {{ request('status')=='completed'?'selected':'' }}>Completed</option>
        </select>
        <button class="bg-gray-500 text-black px-3 py-2 rounded">Filter</button>
    </form>

    <!-- TASK LIST -->
    @foreach($tasks as $task)
    <div class="border rounded-lg shadow p-4 mb-3 bg-white flex justify-between items-start">

        <div>
            <h2 class="font-bold text-lg">{{ $task->title }}</h2>
            <p>{{ $task->description }}</p>
            <p class="text-sm text-gray-500">Status: {{ $task->status }}</p>
        </div>

        <div class="flex flex-col gap-2">

            <!-- Edit Button -->
            <button class="bg-gray-500 text-black px-3 py-1 rounded"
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
                <button class="bg-gray-500 text-black px-3 py-1 rounded">
                    {{ $task->status=='pending'?'Mark Completed':'Mark Pending' }}
                </button>
            </form>

            <!-- Delete -->
            <form method="POST" action="/tasks/{{ $task->id }}">
                @csrf
                @method('DELETE')
                <button class="bg-gray-500 text-black px-3 py-1 rounded">Delete</button>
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
    <div class="bg-white p-6 rounded w-96">
        <h2 class="text-xl font-bold mb-4">Edit Task</h2>
        <form id="edit-task-form" method="POST">
            @csrf
            @method('PUT')
            <input type="text" name="title" id="edit-title" class="border p-2 w-full mb-2" required>
            <textarea name="description" id="edit-description" class="border p-2 w-full mb-2"></textarea>
            <select name="status" id="edit-status" class="border p-2 w-full mb-4">
                <option value="pending">Pending</option>
                <option value="completed">Completed</option>
            </select>
            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeModal()" class="px-3 py-1 bg-gray-500 text-black rounded">Cancel</button>
                <button type="submit" class="px-3 py-1 bg-blue-500 text-black rounded">Save</button>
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
