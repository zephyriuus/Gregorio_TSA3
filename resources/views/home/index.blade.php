@include('partials.header', [
    'title' => 'Home - Tasks for Today',
    'active' => 'home'
])

<section class="hero">
    <h1>Tasks due today</h1>
</section>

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

@include('partials.footer')