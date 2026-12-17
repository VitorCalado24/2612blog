<?php

use App\Models\Post;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

new #[Title('Posts')] class extends Component
{
    use WithPagination;

    public string $sortBy = 'created_at';

    public string $sortDirection = 'desc';

    #[Computed]
    public function posts()
    {
        return Post::query()
            ->tap(fn ($query) => $query->orderBy($this->sortBy, $this->sortDirection))
            ->when($this->sortBy === 'created_at', fn ($query) => $query->orderByDesc('id'))
            ->paginate(5);
    }

    public function sort(string $column): void
    {
        if ($this->sortBy === $column) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $column;
            $this->sortDirection = 'asc';
        }

        $this->resetPage();
    }
};
?>
<main class="mx-auto max-w-4xl space-y-6 p-6">
    <header class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold">Posts</h1>

        <flux:modal.trigger name="create-post">
            <flux:button variant="primary" icon="plus">Novo post</flux:button>
        </flux:modal.trigger>
    </header>

    <flux:table :paginate="$this->posts">
        <flux:table.columns>
            <flux:table.column sortable :sorted="$sortBy === 'title'" :direction="$sortDirection" wire:click="sort('title')">Title</flux:table.column>
            <flux:table.column>Content</flux:table.column>
            <flux:table.column sortable :sorted="$sortBy === 'created_at'" :direction="$sortDirection" wire:click="sort('created_at')">Date</flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @foreach ($this->posts as $post)
                <flux:table.row :key="$post->id">
                    <flux:table.cell variant="strong">{{ $post->title }}</flux:table.cell>
                    <flux:table.cell class="whitespace-pre-line">{{ $post->content }}</flux:table.cell>
                    <flux:table.cell class="whitespace-nowrap">{{ $post->created_at->format('Y-m-d') }}</flux:table.cell>
                </flux:table.row>
            @endforeach
        </flux:table.rows>
    </flux:table>

    <livewire:post.create />
</main>
