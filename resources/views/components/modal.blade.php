<div x-data="{ open: false }">
    <div @click="open = true">
        {{ $trigger }}
    </div>

    <div x-show="open" class="modal">
        <div class="modal-content">
            {{ $content }}

            <button @click="open = false">Close</button>
        </div>
    </div>
</div>