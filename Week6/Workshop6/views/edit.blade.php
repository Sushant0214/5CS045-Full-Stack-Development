@extends('layout')

@section('title', 'Edit Topic — Otter Studies')

@section('content')
  <section class="gallery-section">
    <h2>Edit Topic</h2>

    @if (!empty($errors))
      <ul class="errors">
        @foreach ($errors as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    @endif

    <form method="post" enctype="multipart/form-data">
      <p>
        <label for="title">Title</label><br>
        <input type="text" id="title" name="title" maxlength="100" required value="{{ $title }}">
      </p>

      <p>
        <label for="description">Description</label><br>
        <textarea id="description" name="description" rows="4" cols="45" maxlength="500" required>{{ $description }}</textarea>
      </p>

      <p>
        <label for="level_id">Difficulty Level</label><br>
        <select id="level_id" name="level_id" required>
          @foreach ($levels as $level)
            <option value="{{ (int) $level['level_id'] }}" {{ $levelId === (string) $level['level_id'] ? 'selected' : '' }}>
              {{ $level['level_name'] }}
            </option>
          @endforeach
        </select>
      </p>

      <p>
        <label for="duration_weeks">Duration (weeks)</label><br>
        <input type="number" id="duration_weeks" name="duration_weeks" min="1" max="520" required value="{{ $durationWeeks }}">
      </p>

      <p>
        <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB — leave empty to keep current)</label><br>
        <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">
      </p>

      <button type="submit" class="button">Save changes</button>
      <a href="index.php">Cancel</a>
    </form>
  </section>
@endsection