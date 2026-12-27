@extends('layout')

@section('title', 'Login — Otter Studies')

@section('content')
  <section class="gallery-section">
    <h2>Login</h2>

    @if ($error)
      <p class="error">{{ $error }}</p>
    @endif

    <form method="post">
      <p>
        <label for="username">Username</label><br>
        <input type="text" id="username" name="username" required>
      </p>

      <p>
        <label for="password">Password</label><br>
        <input type="password" id="password" name="password" required>
      </p>

      <button type="submit" class="button">Login</button>
    </form>
  </section>
@endsection
