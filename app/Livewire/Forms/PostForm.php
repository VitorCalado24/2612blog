<?php

namespace App\Livewire\Forms;

use App\Models\Post;
use Livewire\Form;

class PostForm extends Form
{
    public string $title = '';

    public string $content = '';

    protected function rules(): array
    {
        return [
            'title' => 'required|string|min:3|max:255|unique:posts,title',
            'content' => 'required|min:3|string',
        ];
    }

    public function store(): void
    {
        $this->validate();
        Post::create($this->only(['title', 'content']));
        $this->reset();
    }
}
