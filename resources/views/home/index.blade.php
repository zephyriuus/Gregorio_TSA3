@include('partials.header', [
    'title' => 'Home - Tasks for Today',
    'active' => 'home'
])

<section class="hero">
    <h1>Tasks for Today</h1>
    <p>Here are the tasks scheduled for today.</p>

    <div class="task-list">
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
    </div>
</section>

@include('partials.footer')