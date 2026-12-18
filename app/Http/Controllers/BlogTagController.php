<?php

namespace App\Http\Controllers;

use App\Models\BlogTag;

class BlogTagController extends BlogTaxonomyController
{
    protected function model(): string
    {
        return BlogTag::class;
    }

    protected function table(): string
    {
        return 'blog_tags';
    }

    protected function kind(): string
    {
        return 'tags';
    }

    protected function singular(): string
    {
        return 'Tag';
    }

    protected function plural(): string
    {
        return 'Tags';
    }

    protected function routePrefix(): string
    {
        return 'admin.blog-tags';
    }
}
