@php
  $imgUrl = $topic['image_url'] ?? '';
  $isLocal = $imgUrl !== '' && !preg_match('#^https?://#i', $imgUrl);
  $imgSrc = $isLocal ? 'uploads/' . rawurlencode(basename($imgUrl)) : $imgUrl;
@endphp

<article class="card">
  @if ($imgSrc !== '')
    <img src="{{ $imgSrc }}" alt="{{ $topic['title'] }}">
  @endif
  <div class="card-body">
    <p class="card-meta">
      @if (!empty($topic['id']))
        <span>#{{ (int) $topic['id'] }}</span>
      @endif
      {{ $topic['level'] }} &middot; {{ formatDuration((int) $topic['length']) }}
    </p>
    <h3>{{ $topic['title'] }}</h3>
    <p>{{ $topic['description'] }}</p>
    @if (!empty($showActions))
      <div class="card-link">
        <a href="edit.php?id={{ (int) $topic['id'] }}">Edit</a>
        &nbsp;|&nbsp;
        <a href="delete.php?id={{ (int) $topic['id'] }}">Delete</a>
      </div>
    @endif
  </div>
</article>