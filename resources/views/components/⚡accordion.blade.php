<?php

use Livewire\Component;

new class extends Component
{
    public $Faqs = [
        [
            "Who am i?",
            "Hi, I'm Zahra Hassani"
        ],
        [
            "Where are you from?",
            "I'm from Ghazni, Afghanistan."
        ],
        [
            "What are your hobbies?",
            "I like studying books and walking."
        ],
    ];
};
?>

<div class="text-white">
    <flux:accordion transition>
        @foreach ($Faqs as $faq)
        <flux:accordion.item>
            <flux:accordion.header>{{ $faq[0] }}</flux:accordion.header>
            <flux:accordion.content>{{ $faq[1] }}</flux:accordion.content>
        </flux:accordion.item>
        @endforeach
    </flux:accordion>
    {{-- Live as if you were to die tomorrow. Learn as if you were to live forever. - Mahatma Gandhi --}}
</div>