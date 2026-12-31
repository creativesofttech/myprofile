<x-layouts.admin title="Edit AI Social Creative" subtitle="Update client Instagram creative details" current="ai-social-posts" mobileCurrent="ai-studio" :user="$user">
    @include('ai-studio.social._form', ['post' => $post])
</x-layouts.admin>
