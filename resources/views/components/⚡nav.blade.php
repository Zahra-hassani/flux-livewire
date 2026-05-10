<?php

use Livewire\Component;

new class extends Component
{
    //
};
?>

<div class="w-full p-5 border-b dark:border-white m-0 sticky top-0 left-0 z-50 bg-white/40 backdrop-blur-md">
    <flux:navbar>
        <flux:navbar.item href="/">Home</flux:navbar.item>
        <flux:navbar.item href="#avatar">Avatars</flux:navbar.item>
        <flux:navbar.item href="#badge">Badges</flux:navbar.item>
        <flux:navbar.item href="#brand">Brands</flux:navbar.item>
        <flux:navbar.item href="#button">Buttons</flux:navbar.item>
        <flux:navbar.item href="#card">Card</flux:navbar.item>
    </flux:navbar>
    {{-- Let all your things have their places; let each part of your business have its time. - Benjamin Franklin --}}
</div>