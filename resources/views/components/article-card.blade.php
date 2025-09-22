<div>

@props(['title' => 'Untitled', 'content' => 'Unknown'])

<article class="article-card">
    <header class="article-card__header">
        <h3 class="article-card__title">{{ $title }}</h3>
        <p class="article-card__content">By {{ $content }}</p>
    </header>

    <div class="article-card__body">
        {{ $slot }}
    </div>

    <footer class="article-card__footer">
        <a href="#" class="article-card__read-more">Read more →</a>
    </footer>
</article>

</div>
