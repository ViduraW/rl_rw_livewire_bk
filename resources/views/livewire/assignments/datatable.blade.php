<?php

use Livewire\Volt\Component;
use App\Models\Agreement;
use Livewire\WithPagination;

new class extends Component {
    use WithPagination;

    public $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function with(): array
    {
        return [
            'agreements' => Agreement::where('id', 'like', '%' . $this->search . '%')
                ->where('cancelled', 0)
                ->whereDoesntHave('vehicleAssignment', function ($query) {
                    $query->where('status', 'out');
                })
                ->paginate(5),
        ];
    }
}; ?>

<div class="flex h-full w-full flex-col gap-4">
    <!-- Filter Section: Fixed height -->
    <div class="relative p-6 rounded-xl border border-neutral-200 dark:border-neutral-700">
        <!-- Filter Form -->
        <div class="flex justify-between items-center mb-4">
            <div class="col-span-6 sm:col-span-3">
                <h2 class="text-xl font-semibold">Available Vehicles for Checkout</h2>
                <p>A list of vehicle related to the agreements</p>
            </div>

            <div class="flex justify-between items-center mb-4">
                {{-- <div class="col-span-6 sm:col-span-3 pr-4">
                    <flux:button icon="plus" variant="primary" href="{{ route('agreements.create') }}">Add New
                        Agreement
                    </flux:button>
                </div> --}}
                <div class="col-span-6 sm:col-span-3">
                    <flux:input placeholder="Search..." icon="magnifying-glass" kbd="⌘K" wire:model.live="search" />
                </div>
            </div>
        </div>
    </div>

    <!-- Responsive Table Section: Takes remaining height -->
    <div class="flex-1 overflow-auto">
        <div class="relative p-6 rounded-xl border border-neutral-200 dark:border-neutral-700 h-full">

            @foreach ($agreements as $agreement)
                <a href="{{ route('assignment.checkout', $agreement) }}">
                    <x-card title="R/No:  {{ $agreement->vehicle->reg_number }}" rounded="2xl" class="mb-3">
                        <div class="grid auto-rows-min gap-4 md:grid-cols-3">
                            <div class="grid auto-rows-min gap-4 col-span-2 md:grid-cols-2 items-center">
                                <div class="flex items-center">
                                    {{ $agreement->vehicle->brand . ' ' . $agreement->vehicle->model . ' ' . $agreement->vehicle->made_year }}
                                </div>
                                <div class="flex items-center">
                                    {{ $agreement->user->name }}
                                </div>
                            </div>
                            <div class="flex items-center col-end-7 justify-end h-full">

                                <span class="inline-flex items-center">
                                    <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" d="M9 5l7 7-7 7" />
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </x-card>
                </a>
            @endforeach
            <div>
                {{ $agreements->links() }}
            </div>
        </div>
    </div>
</div>
