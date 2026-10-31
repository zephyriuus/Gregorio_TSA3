@include('partials.header', [
    'title' => 'All Tasks',
    'active' => 'tasks'
])

<section class="hero">
    <h1>All Tasks</h1>
    <p>Here is the complete list of tasks.</p>

    <div class="task-list">
        @if ($tasks->isEmpty())
            <p>No tasks found.</p>
        @else
            @foreach ($tasks as $task)
                <div class="task-card">
                    <h3>{{ $task->title }}</h3>

                    <p>
                        Date:
                        {{ $task->task_date->format('F d, Y') }}
                    </p>

                    <span class="status">
                        {{ ucfirst($task->status) }}
                    </span>
                </div>
            @endforeach
        @endif
    </div>
</section>

@include('partials.footer')