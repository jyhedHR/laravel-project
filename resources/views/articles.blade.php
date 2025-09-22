<div style="max-width: 800px; margin: 30px auto; font-family: Arial, sans-serif;">
    <h1>List of Articles</h1>


<x-alert :type="'success'">
    Welcome to the articles section!
</x-alert>


    {{-- Loop through articles --}}
    @foreach ($articles as $article)
        <x-article-card :title="$article['title']" :content="$article['content'] ?? 'Staff'">

        </x-article-card>
    @endforeach
</div>
