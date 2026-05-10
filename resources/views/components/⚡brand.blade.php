<?php

use Livewire\Component;

new class extends Component
{
    //
};
?>

<div class="text-white max-w-4xl p-9 rounded-xl ring-2 ring-black flex w-full justify-between items-center gap-4">
    <flux:brand class="text-white" href="#" name="Launchpad">
    <x-slot name="logo" class="size-6 rounded-full bg-cyan-500 text-white text-xs font-bold">
        <flux:icon name="rocket-launch" variant="micro" />
    </x-slot>
</flux:brand>
    <flux:brand href="#" name="Loading">
    <x-slot name="logo" class="size-6 rounded-full bg-cyan-500 text-white text-xs font-bold">
        <flux:icon name="loading" variant="micro" />
    </x-slot>
</flux:brand>
    <flux:brand href="#" name="Thunderbolt">
    <x-slot name="logo" class="size-6 rounded-full text-amber-500 text-xl font-bold">
        <flux:icon name="bolt" variant="solid" />
    </x-slot>
</flux:brand>
<flux:brand href="#" name="Home">
    <x-slot name="logo" class="size-6 p-1 rounded-full bg-cyan-500 text-white text-xl font-bold">
        <flux:icon name="home" variant="outline" />
    </x-slot>
</flux:brand>
    {{-- An unexamined life is not worth living. - Socrates --}}
</div>