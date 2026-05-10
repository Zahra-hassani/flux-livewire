<?php

use Livewire\Component;

new class extends Component
{
    //
};
?>

<div class="max-w-4xl p-9 rounded-xl ring-2 ring-black w-full flex gap-4">
    <flux:button.group>
    <flux:button>Default</flux:button>
    <flux:button variant="primary">primary</flux:button>
    <flux:button variant="primary" color="purple">primary</flux:button>
</flux:button.group>
    <flux:button variant="primary" size="xs" color="green">primary</flux:button>
    <flux:button variant="primary" size="sm" color="emerald">primary</flux:button>
    <flux:button variant="danger">Danger</flux:button>
    <flux:button variant="filled">Filled</flux:button>
    <flux:button variant="ghost">Ghost</flux:button>
    <flux:button variant="subtle">Subtle</flux:button>
    {{-- It is not the man who has too little, but the man who craves more, that is poor. - Seneca --}}
</div>