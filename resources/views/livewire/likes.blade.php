<div class="mt-3">
    <kbd class="p-2 me-3" role="button" wire:click="like">
        <i class="fas fa-thumbs-up text-primary"></i>
        <b>{{ $tl }}</b>
    </kbd>
    <kbd class="p-2 me-3" role="button" wire:click="dislike">
        <i class="fas fa-thumbs-down text-danger"></i>
        <b>{{ $td }}</b>
    </kbd>
</div>