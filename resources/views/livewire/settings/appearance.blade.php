<?php

use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new 
#[Layout('components.layouts.chat-layout')]
class extends Component {
    //
}; ?>

<div class="h-full overflow-y-auto p-4 md:p-8 custom-scrollbar">
    <section class="w-full max-w-4xl mx-auto">
        @include('partials.settings-heading')

        <x-settings.layout :heading="__('Appearance')" :subheading="__('Update the appearance settings for your account')">
            <flux:radio.group x-data variant="segmented" x-model="$flux.appearance">
                <flux:radio value="light" icon="sun">{{ __('Light') }}</flux:radio>
                <flux:radio value="dark" icon="moon">{{ __('Dark') }}</flux:radio>
                <flux:radio value="system" icon="computer-desktop">{{ __('System') }}</flux:radio>
            </flux:radio.group>
        </x-settings.layout>
    </section>
</div>
