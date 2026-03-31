@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-2xl rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
        <h1 class="mb-6 text-2xl font-semibold">Edit Task</h1>

        <form action="{{ route('tasks.update', $task) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="project_id" class="mb-2 block text-sm font-medium text-gray-700">Project</label>
                <select
                    name="project_id"
                    id="project_id"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm outline-none focus:border-gray-500 focus:ring-0"
                    required
                >
                    @foreach($projects as $project)
                        <option value="{{ $project->id }}" {{ $task->project_id === $project->id ? 'selected' : '' }}>
                            {{ $project->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="name" class="mb-2 block text-sm font-medium text-gray-700">Task Name</label>
                <input
                    type="text"
                    name="name"
                    id="name"
                    value="{{ old('name', $task->name) }}"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm outline-none focus:border-gray-500 focus:ring-0"
                    required
                >
            </div>

            <div class="flex items-center gap-3">
                <button
                    type="submit"
                    class="rounded-lg bg-gray-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-gray-800"
                >
                    Update Task
                </button>

                <a
                    href="{{ route('tasks.index', ['project_id' => $task->project_id]) }}"
                    class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 transition hover:bg-gray-100"
                >
                    Back
                </a>
            </div>
        </form>
    </div>
@endsection