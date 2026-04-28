<form action="{{ route('login') }}" method="POST" class="login-form">
    <h2 class="login-form__title">Login Form</h2>
    @csrf

    @error('login')
        <p class="login-form__error">{{ $message }}</p>
    @enderror

    <x-field.input type="email" name="login-email" value="{{ old('email') }}">Email</x-field.input>
    <x-field.input type="password" name="password">Password</x-field.input>

    <button class="button" type="submit">Login!</button>
</form>
