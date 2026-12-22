<?php

namespace App\Http\Requests;

use App\Services\SeoMetadataService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class SaveBlogPostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:191'],
            'intro' => ['required', 'string', 'max:2000'],
            'content' => ['required', 'string', 'max:200000'],
            'status' => ['required', 'in:draft,scheduled,published'],
            'published_at' => ['nullable', 'date'],
            'featured_image' => ['sometimes', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_featured_image' => ['sometimes', 'boolean'],
            'category_ids' => ['sometimes', 'array'],
            'category_ids.*' => ['integer', 'distinct', 'exists:blog_categories,id'],
            'tag_ids' => ['sometimes', 'array'],
            'tag_ids.*' => ['integer', 'distinct', 'exists:blog_tags,id'],
            ...SeoMetadataService::rules(),
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $plain = trim(html_entity_decode(strip_tags((string) $this->input('content')), ENT_QUOTES | ENT_HTML5));
                if ($plain === '') {
                    $validator->errors()->add('content', 'The article content cannot be empty.');
                }

                if ($this->input('status') === 'scheduled' && $this->input('save_action') !== 'publish' && blank($this->input('published_at'))) {
                    $validator->errors()->add('published_at', 'Please choose a publish date and time for a scheduled post.');
                }
            },
        ];
    }
}
