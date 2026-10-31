@include('partials.header', [
    'title' => 'Profile',
    'active' => 'profile'
])

<section class="hero">
    <h1>User Profile</h1>

    <div class="profile-card">
        <h2>{{ $user->full_name }}</h2>

        <p>
            <strong>Username:</strong>
            {{ $user->username }}
        </p>

        <p>
            <strong>Email:</strong>
            {{ $user->email }}
        </p>
    </div>
</section>

@include('partials.footer')