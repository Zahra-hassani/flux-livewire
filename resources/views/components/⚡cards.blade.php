<?php

use Livewire\Component;

new class extends Component
{
    //
};
?>

<div class="flex justify-center items-center gap-4 w-full max-w-4xl p-9 rounded-xl ring-2 ring-black">
    <flux:card>
        <flux:heading size="lg" class="flex items-center gap-2"> <svg width="30" height="30" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
  <g fill="none" stroke="#6366f1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
    <path d="M4 20h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.93a2 2 0 0 1-1.66-.9l-.82-1.2A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13c0 1.1.9 2 2 2Z" stroke="#6366f1" stroke-width="2" fill="none"/><path d="M2 13h20v5a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-5z" fill="#6366f1" opacity="0.15"/>
  </g>
  <g transform="translate(13.200000000000001, 13.200000000000001) scale(0.45)">
     <g fill="#ef4444" stroke="none">
        <defs><linearGradient id="grad-aero-warn" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#FEF08A"/><stop offset="100%" stop-color="#EAB308"/></linearGradient></defs>
    <path d="M12 3L2 21h20L12 3z" fill="url(#grad-aero-warn)" stroke="#A16207" stroke-width="0.5"/>
    <path d="M12 8v6" stroke="#854D0E" stroke-width="3" stroke-linecap="round"/>
    <circle cx="12" cy="17" r="2" fill="#854D0E"/>
    <path d="M12 4l-7 14" stroke="white" stroke-width="1.5" opacity="0.4"/>
    
     </g>
  </g>
</svg> Something went wrong!</flux:heading>
        <flux:text class="mt-2 mb-4">
            Could not delete this item.<br>
            Please try again.
        </flux:text>
        <flux:button variant="primary">Ok</flux:button>
    </flux:card>
    <br>
    <flux:card>
        <flux:heading class="flex items-center gap-2"><svg width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
  <g fill="#000270" stroke="none">
    <defs><linearGradient id="grad-aero-file" x1="0" y1="0" x2="1" y2="1"><stop offset="0%" stop-color="#60A5FA"/><stop offset="100%" stop-color="#2563EB"/></linearGradient></defs>
    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6z" fill="url(#grad-aero-file)" stroke="#1D4ED8" stroke-width="0.5"/>
    <path d="M14 2v6h6" fill="#1E3A8A" opacity="0.2"/>
    <path d="M14 3v5h5" stroke="white" stroke-width="1" opacity="0.5"/>
    <path d="M4 10h10" stroke="white" stroke-width="1" opacity="0.3" transform="translate(2, 0)"/>
    <path d="M4 14h8" stroke="white" stroke-width="1" opacity="0.3" transform="translate(2, 0)"/>
    
  </g>
  <g transform="translate(13, 13) scale(0.45)">
     <g fill="none" stroke="#fcfdfd" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <defs><linearGradient id="grad-lock-act" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#34D399"/><stop offset="100%" stop-color="#059669"/></linearGradient></defs>
    <rect x="5" y="11" width="14" height="10" rx="2" fill="url(#grad-lock-act)" stroke="#064E3B" stroke-width="0.5"/>
    <circle cx="12" cy="16" r="1.5" fill="white"/>
    <path d="M7 11V7a5 5 0 0 1 10 0v4" stroke="#475569" stroke-width="3" stroke-linecap="round" fill="none">
        <animate attributeName="d" values="M7 11V7a5 5 0 0 1 10 0v4; M7 11V7a5 5 0 0 1 10 0v0; M7 11V7a5 5 0 0 1 10 0v4" dur="2s" repeatCount="indefinite"/>
        <animateTransform attributeName="transform" type="translate" values="0,0; 0,-2; 0,0" dur="2s" repeatCount="indefinite"/>
    </path>
    
     </g>
  </g>
</svg> Unlock this file?</flux:heading>
<flux:text class="mt-2 mb-4">
    Are you sure you want to unlock this file?
</flux:text>
<flux:button variant="primary">Yes, unlock</flux:button>
<flux:button variant="danger">Cancel</flux:button>
    </flux:card>
    {{-- Be present above all . - Naval Ravikant --}}
</div>