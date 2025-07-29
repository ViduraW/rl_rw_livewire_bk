<?php

use Livewire\Volt\Component;
use App\Models\VehicleAssignment;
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
            'assignments' => VehicleAssignment::where('id', 'like', '%' . $this->search . '%')->paginate(10),
        ];
    }
}; ?>

<div class="flex h-full w-full flex-col gap-4">
    <!-- Filter Section: Fixed height -->
    <div class="relative p-6 rounded-xl border border-neutral-200 dark:border-neutral-700">
        <!-- Filter Form -->
        <div class="flex justify-between items-center mb-4">
            <div class="col-span-6 sm:col-span-3">
                <h2 class="text-xl font-semibold">In/Out Vehicles History</h2>
                <p>A list of vehicle related to the check in & out</p>
            </div>

            <div class="flex justify-between items-center mb-4">
                {{-- <div class="col-span-6 sm:col-span-3 pr-4">
                    <flux:button icon="plus" variant="primary" href="{{ route('assignments.create') }}">Add New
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

            @foreach ($assignments as $assignment)
                <a href="{{ route('assignment.checkin', $assignment) }}">
                    <x-card title="R/No:  {{ $assignment->vehicle->reg_number }}" rounded="2xl" class="mb-3">
                        <div class="grid auto-rows-min gap-4 md:grid-cols-4 ">
                            <div class="grid auto-rows-min gap-4 col-span-3 md:grid-cols-5 items-center">
                                <div class="flex items-center">
                                    {{ $assignment->vehicle->brand . ' ' . $assignment->vehicle->model . ' ' . $assignment->vehicle->made_year }}
                                </div>
                                <div class="flex items-center">
                                    {{ $assignment->driver->name }}
                                </div>
                                <div class="flex items-center">
                                    @if ($assignment->status === 'in')
                                        <flux:badge variant="solid" color="amber">
                                            {{ ucfirst($assignment->status) }}
                                        </flux:badge>
                                    @elseif ($assignment->status === 'out')
                                        <flux:badge variant="solid" color="emerald">
                                            {{ ucfirst($assignment->status) }}
                                        </flux:badge>
                                    @else
                                        <flux:badge variant="solid" color="gray">
                                            {{ ucfirst($assignment->status) }}
                                        </flux:badge>
                                    @endif
                                </div>
                                <div class="flex items-center">
                                    <flux:badge variant="solid" color="emerald">
                                        {{-- <p class="font-semibold ">C/In : </p> --}}
                                        <p>{{ $assignment->issued_datetime }}</p>
                                    </flux:badge>
                                </div>
                                @if ($assignment->status === 'in')
                                    <div class="flex items-center">
                                        <flux:badge variant="solid" color="amber">
                                            {{-- <p class="font-semibold ">C/In : </p> --}}
                                            <p>{{ $assignment->returned_datetime }}</p>
                                        </flux:badge>
                                    </div>
                                @endif
                            </div>
                            <div class="flex items-center col-end-7 justify-end h-full">

                                <span class="inline-flex items-center">
                                    <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" d=" M9 5l7 7-7 7" />
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </x-card>
                </a>
            @endforeach
            <div>
                {{ $assignments->links() }}
            </div>
        </div>
    </div>
</div>
