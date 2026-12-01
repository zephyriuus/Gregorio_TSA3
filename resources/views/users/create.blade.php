@include('partials.header', [
    'title' => 'Add User',
    'active' => 'users'
])

<section class="hero">
    <h1>Add User</h1>
    <p>Create a new user account.</p>
</section>

@if ($errors->any())
    <div class="alert error">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form class="form-card"
      method="POST"
      action="{{ route('users.store') }}">

    @csrf

    <label for="username">Username</label>
    <input
        id="username"
        name="username"
        value="{{ old('username') }}"
        required
    >

    <label for="full_name">Full name</label>
    <input
        id="full_name"
        name="full_name"
        value="{{ old('full_name') }}"
        required
    >

    <label for="email">Email</label>
    <input
        id="email"
        name="email"
        type="email"
        value="{{ old('email') }}"
        required
    >

    <div class="form-actions">
        <a class="button secondary"
           href="{{ route('users.index') }}">
            Cancel
        </a>

        <button class="button" type="submit">
            Save User
        </button>
    </div>
</form>

@include('partials.footer')