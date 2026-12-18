<x-layouts.admin title="Edit Blog Post" subtitle="Update article content, featured image, categories, tags, and SEO" current="blog-posts" mobileCurrent="blog" :user="$user">
    @include('blogs.posts._form')
</x-layouts.admin>
