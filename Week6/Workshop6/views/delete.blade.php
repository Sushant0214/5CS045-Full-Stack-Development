@extends('layout')

@section('title', 'Delete Topic — Otter Studies')

@section('content')
  <section class="gallery-section">
    <h2>Delete Topic</h2>

    @if ($error)
      <p class="error">{{ $error }}</p>
    @endif

    <p>
      Are you sure you want to delete
      <strong>{{ $record['title'] }}</strong>
      ({{ $record['level_name'] }})?
    </p>

    <form method="post">
      <button type="submit" class="button">Yes, delete</button>
      <a href="index.php">Cancel</a>
    </form>
  </section>
@endsection
