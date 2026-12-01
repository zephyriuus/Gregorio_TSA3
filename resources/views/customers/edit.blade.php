<h1>Edit User</h1>

<form method="POST"
      action="{{ route('users.update', $user) }}"
      enctype="multipart/form-data">

    @csrf
    @method('PUT')

    <p>
        <label>Username</label>
        <input
            type="text"
            name="username"
            value="{{ old('username', $user->username) }}"
            required
        >
    </p>

    <p>
        <label>Full name</label>
        <input
            type="text"
            name="full_name"
            value="{{ old('full_name', $user->full_name) }}"
            required
        >
    </p>

    <p>
        <label>Email</label>
        <input
            type="email"
            name="email"
            value="{{ old('email', $user->email) }}"
            required
        >
    </p>

    <p>
        <label>Profile picture</label>
        <input
            type="file"
            name="avatar"
            accept="image/*"
        >
    </p>

    <button class="button" type="submit">Update User</button>
</form>