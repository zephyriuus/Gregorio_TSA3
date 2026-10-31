@include('partials.header', [
    'title' => 'About',
    'active' => 'about'
])

<section class="hero">
    <h1>About the System</h1>

    <div class="about-card">
        <h2>Tasks for Today Management System</h2>

        <p>
            This Laravel application was developed by
            <strong>Alezzandra Gregorio</strong>.
        </p>

        <p>
            The system displays today's tasks, provides a complete task list,
            and shows the user's profile information.
        </p>

        <p>
            This project uses Laravel, PHP, SQLite, Eloquent ORM,
            migrations, seeders, controllers, and Blade views.
        </p>
    </div>
</section>

@include('partials.footer')