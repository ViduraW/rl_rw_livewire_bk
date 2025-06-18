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
                ->paginate(10),
        ];
    }
}; ?>

<div class="flex h-full w-full flex-col gap-4">
    <!-- Filter Section: Fixed height -->
    <div class="relative p-6 rounded-xl border border-neutral-200 dark:border-neutral-700">
        <!-- Filter Form -->
        <div class="flex justify-between items-center mb-4">
            <div class="col-span-6 sm:col-span-3">
                <h2 class="text-xl font-semibold">Agreements</h2>
                <p>A list of all the agreements created by users</p>
            </div>

            <div class="flex justify-between items-center mb-4">
                <div class="col-span-6 sm:col-span-3 pr-4">
                    <flux:button icon="plus" variant="primary" href="{{ route('agreements.create') }}">Add New
                        Agreement
                    </flux:button>
                </div>
                <div class="col-span-6 sm:col-span-3">
                    <flux:input placeholder="Search..." icon="magnifying-glass" kbd="⌘K" wire:model.live="search" />
                </div>
            </div>
        </div>
    </div>

    <!-- Responsive Table Section: Takes remaining height -->
    <div class="flex-1 overflow-auto">
        <div class="relative p-6 rounded-xl border border-neutral-200 dark:border-neutral-700 h-full">
            <table class="w-full rounded-md border-gray-300" wire:loading.class="opacity-50">
                <thead>
                    <tr class="bg-zinc-800/5 text-gray-700 text-left dark:text-white">
                        <th class="border-b border-gray-300 px-4 py-2">ID</th>
                        <th class="border-b border-gray-300 px-4 py-2">Agreement Date</th>
                        <th class="border-b border-gray-300 px-4 py-2">Vehicle</th>
                        <th class="border-b border-gray-300 px-4 py-2">Driver</th>
                        <th class="border-b border-gray-300 px-4 py-2">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($agreements as $agreement)
                    <tr class="hover:bg-zinc-800/5 dark:hover:bg-white/10 text-gray-900 dark:text-white ">
                        <td class="border-b border-gray-300 px-4 py-3 font-medium">{{ $agreement->id }}</td>
                        <td class="border-b border-gray-300 px-4 py-3 ">{{ $agreement->agreement_date }}</td>
                        <td class="border-b border-gray-300 px-4 py-3 ">{{ $agreement->vehicle->brand . " " .
                            $agreement->vehicle->model . " " . $agreement->vehicle->made_year }}</td>
                        <td class="border-b border-gray-300 px-4 py-3 ">{{ $agreement->user->name }}</td>
                        <td class="border-b border-gray-300 px-4 py-3 "> @if ($agreement->cancelled == 1)
                            Cancelled
                            @else Active @endif </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div>
                {{ $agreements->links() }}
            </div>
        </div>
    </div>
</div>
