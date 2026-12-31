<x-layouts.admin title="Edit AI Snippet" subtitle="Update reusable developer code snippet" current="ai-code-snippets" mobileCurrent="ai-studio" :user="$user">
    @include('ai-studio.snippets._form', ['snippet' => $snippet])
</x-layouts.admin>
