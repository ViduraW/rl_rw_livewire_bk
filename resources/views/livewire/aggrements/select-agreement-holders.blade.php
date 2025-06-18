<?php

use Livewire\Volt\Component;
use App\Models\User;

new class extends Component {
    public string $search = '';
    public ?int $selectedDriver = null;

    public function updatingSearch()
    {
       // $this->resetPage();
    }

    public function with(): array
    {
        return [
             'drivers' => User::where('name', 'like', '%' . $this->search . '%')
                ->where('role', 'driver')->get(),
        ];
    }
}; ?>

<div x-data="{ open: false, search: '' }" class="relative z-10 gap-4">
    <!-- Search Input -->
    <div class="col-span-6 sm:col-span-3">
        <flux:input placeholder="Search..." icon="magnifying-glass" kbd="⌘K" wire:model.live="search"
            @input="open = search.length > 0 ? true : false" x-model="search" />
    </div>

    <!-- Driver Select Dropdown -->
    <flux:select wire:model="selectedDriver" placeholder="Choose industry..." x-show="open"
        class="absolute top-full mt-2 w-full">
        @foreach ($drivers as $driver)
        <flux:select.option value="{{ $driver->id }}">{{ $driver->name }}</flux:select.option>
        @endforeach
    </flux:select>
</div>
