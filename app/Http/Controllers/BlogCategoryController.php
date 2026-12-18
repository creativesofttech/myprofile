<?php

namespace App\Http\Controllers;

use App\Models\BlogCategory;

class BlogCategoryController extends BlogTaxonomyController
{
    protected function model(): string
    {
        return BlogCategory::class;
    }

    protected function table(): string
    {
        return 'blog_categories';
    }

    protected function kind(): string
    {
        return 'categories';
    }

    protected function singular(): string
    {
        return 'Category';
    }

    protected function plural(): string
    {
        return 'Categories';
    }

    protected function routePrefix(): string
    {
        return 'admin.blog-categories';
    }
}
