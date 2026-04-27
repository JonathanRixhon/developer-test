<form action="{{ route('login') }}" method="POST" class="login-form">
    <h2 class="login-form__title">Order your products here</h2>
    @csrf

    @error('login')
        <p class="login-form__error">{{ $message }}</p>
    @enderror

    <x-field.input type="email" name="email" value="{{ old('email') }}">Email</x-field.input>
    <x-field.input type="password" name="password">Password</x-field.input>

    <button type="submit">Login!</button>
</form>
