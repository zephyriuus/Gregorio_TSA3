@include('partials.header', [
    'title' => 'Add Customer',
    'active' => 'customers'
])

<section class="hero">
    <h1>Add Customer</h1>
    <p>Create a new customer record.</p>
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
      action="{{ route('customers.store') }}">

    @csrf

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
           href="{{ route('customers.index') }}">
            Cancel
        </a>

        <button class="button" type="submit">
            Save Customer
        </button>
    </div>
</form>

@include('partials.footer')