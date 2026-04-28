<form action="{{ route('logout') }}" method="POST" class="logout-form">
    @csrf

    <p class="logout-form__status">
        Logged in as {{ Auth::user()->name }} <button class="logout-form__logout" type="submit">Logout</button>
    </p>
</form>
