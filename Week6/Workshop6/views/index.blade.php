@extends('layout')

@section('title', 'Topics — Otter Studies')

@section('content')
  <div>
    <section>
      <h2>Topics</h2>

      <form method="get" action="index.php" class="search-form">
        <input type="search" name="q" placeholder="Search by title" value="{{ $search }}">
        <select name="filter">
          <option value="">All levels</option>
          @foreach ($difficultyLevels as $level)
            <option value="{{ $level['level_id'] }}" {{ $filter === (string) $level['level_id'] ? 'selected' : '' }}>
              {{ $level['level_name'] }}
            </option>
          @endforeach
        </select>
        <button type="submit" class="button">Search</button>
        <a href="index.php">Clear</a>
      </form>

      @if (empty($topics))
        <p>No topics found.</p>
      @else
        <div class="gallery">
          @foreach ($topics as $topic)
            @include('partials.topic-card', ['topic' => $topic, 'showActions' => $username !== null])
          @endforeach
        </div>
      @endif

      @if ($totalPages > 1)
        <div class="pagination">
          @for ($i = 1; $i <= $totalPages; $i++)
            <a href="index.php?{{ http_build_query(['q' => $search, 'filter' => $filter, 'page' => $i]) }}" class="{{ $i === $page ? 'active-page' : '' }}">{{ $i }}</a>
          @endfor
        </div>
      @endif
    </section>

    @if (!empty($beginnerTopics))
      <section class="gallery-section">
        <h2>Beginner Topics</h2>
        <div class="gallery">
          @foreach ($beginnerTopics as $topic)
            @include('partials.topic-card', ['topic' => $topic, 'showActions' => false])
          @endforeach
        </div>
      </section>
    @endif
  </div>

  <aside id="about">
    <h2>About</h2>
    <figure>
      <video src="robin.mp4" controls preload="none" width="100%"></video>
    </figure>
    <figure>
      <audio src="If%20I%20Can%20Stop%20One%20Heart%20From%20Breaking%20Honkai%20Star%20Rail.mp3" controls preload="none" style="width: 100%"></audio>
      <figcaption>If I Can Stop One Heart From Breaking</figcaption>
    </figure>

    <h3>On this page</h3>
    <ul>
      @foreach ($courseSummaries as $summary)
        <li>{{ $summary }}</li>
      @endforeach
    </ul>
    <p>Total duration: {{ $formattedTotalDuration }}</p>
  </aside>
@endsection
