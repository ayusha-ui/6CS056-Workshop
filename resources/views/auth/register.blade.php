
<x-layouts.app>
    <h1>Register</h1>



    <form action="{{ route('register.submit') }}" method="POST">
        @csrf

        <x-form-input
    name="name"
    label="Name"
    :value="old('name')"
    required
/>

<x-form-input
    name="email"
    label="Email"
    type="email"
    :value="old('email')"
    required
/>

<x-form-input
    name="password"
    label="Password"
    type="password"
    required
/>

<x-form-input
    name="password_confirmation"
    label="Confirm Password"
    type="password"
    required
/>

        <button type="submit">Register</button>
    </form>

    <p>
        Already have an account?
        <a href="{{ route('login') }}">Login here</a>
    </p>
</x-layouts.app>
