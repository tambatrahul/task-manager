@extends('layouts.app')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-semibold tracking-tight">Task Manager</h1>
        <p class="mt-2 text-sm text-gray-600">
            Create projects, manage tasks, and reorder them with drag and drop.
        </p>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-1">
            <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
                <h2 class="mb-4 text-lg font-semibold">Create Project</h2>

                <form action="{{ route('projects.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label for="project_name" class="mb-2 block text-sm font-medium text-gray-700">
                            Project Name
                        </label>
                        <input
                            id="project_name"
                            type="text"
                            name="name"
                            placeholder="Enter project name"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm outline-none focus:border-gray-500 focus:ring-0"
                            required
                        >
                    </div>

                    <button
                        type="submit"
                        class="inline-flex items-center rounded-lg bg-gray-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-gray-800"
                    >
                        Add Project
                    </button>
                </form>
            </div>

            <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
                <h2 class="mb-4 text-lg font-semibold">Select Project</h2>

                <form action="{{ route('tasks.index') }}" method="GET">
                    <label for="project_id" class="mb-2 block text-sm font-medium text-gray-700">
                        Project
                    </label>
                    <select
                        id="project_id"
                        name="project_id"
                        onchange="this.form.submit()"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm outline-none focus:border-gray-500 focus:ring-0"
                    >
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}" {{ (int) $selectedProjectId === $project->id ? 'selected' : '' }}>
                                {{ $project->name }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>

            @if($selectedProjectId)
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
                    <h2 class="mb-4 text-lg font-semibold">Create Task</h2>

                    <form action="{{ route('tasks.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <input type="hidden" name="project_id" value="{{ $selectedProjectId }}">

                        <div>
                            <label for="task_name" class="mb-2 block text-sm font-medium text-gray-700">
                                Task Name
                            </label>
                            <input
                                id="task_name"
                                type="text"
                                name="name"
                                placeholder="Enter task name"
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm outline-none focus:border-gray-500 focus:ring-0"
                                required
                            >
                        </div>

                        <button
                            type="submit"
                            class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-500"
                        >
                            Add Task
                        </button>
                    </form>
                </div>
            @endif
        </div>

        <div class="lg:col-span-2">
            <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="text-lg font-semibold">Tasks</h2>

                    @if($tasks->isNotEmpty())
                        <span class="text-sm text-gray-500">Drag and drop to reorder</span>
                    @endif
                </div>

                @if(!$selectedProjectId)
                    <p class="text-sm text-gray-500">Please create or select a project first.</p>
                @elseif($tasks->isEmpty())
                    <p class="text-sm text-gray-500">No tasks found for this project.</p>
                @else
                    <ul
                        id="task-list"
                        data-project-id="{{ $selectedProjectId }}"
                        data-reorder-url="{{ route('tasks.reorder') }}"
                        class="space-y-3"
                    >
                        @foreach($tasks as $task)
                            <li
                                data-task-id="{{ $task->id }}"
                                draggable="true"
                                class="flex items-center justify-between rounded-xl border border-gray-200 bg-gray-50 px-4 py-4 transition hover:bg-gray-100"
                            >
                                <div class="flex items-center gap-3">
                                    <span class="cursor-grab text-lg text-gray-400">⋮⋮</span>

                                    <div>
                                        <p class="text-sm font-medium text-gray-900">
                                            #{{ $task->priority }} - {{ $task->name }}
                                        </p>
                                        <p class="text-xs text-gray-500">
                                            Created {{ $task->created_at->format('d M Y, h:i A') }}
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-2">
                                    <a
                                        href="{{ route('tasks.edit', $task) }}"
                                        class="rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-700 transition hover:bg-gray-100"
                                    >
                                        Edit
                                    </a>

                                    <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="js-delete-form">
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="js-delete-button rounded-lg border border-red-200 px-3 py-2 text-sm text-red-600 transition hover:bg-red-50 disabled:cursor-not-allowed disabled:opacity-60"
                                            data-confirm-title="Delete task?"
                                            data-confirm-text="This action cannot be undone."
                                            data-confirm-button-text="Yes, delete it"
                                            data-loading-text="Deleting..."
                                        >
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
@endsection