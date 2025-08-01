<?php

use Livewire\Volt\Component;
use App\Models\Vehicle;
use Livewire\WithPagination;

new class extends Component {
    use WithPagination;

    public $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function with()
    {
        return [
            'vehicles' => Vehicle::where('brand', 'like', '%' . $this->search . '%')
                ->orWhere('reg_number', 'like', '%' . $this->search . '%')
                ->orWhere('model', 'like', '%' . $this->search . '%')
                ->paginate(10),
        ];
    }
}; ?>

<div class="mx-auto  p-6">
    <!-- Header Section -->
    <div class="flex justify-between items-center mb-4">
        <div class="col-span-6 sm:col-span-3">
            <h2 class="text-xl font-semibold">Vehicles</h2>
            <p class="">A list of all the users in your account including their name, title, email, and
                role.</p>

        </div>

        <div class="flex justify-between items-center mb-4">
            <div class="col-span-6 sm:col-span-3 pr-4">
                <flux:button icon="plus" variant="primary" href="{{ route('vehicles.create') }}">Add Vehicle
                </flux:button>
            </div>
            <div class="col-span-6 sm:col-span-3">
                <flux:input placeholder="Search..." icon="magnifying-glass" kbd="⌘K" wire:model.live="search" />
            </div>
        </div>

    </div>

    <!-- Responsive Table -->
    <div class="overflow-x-auto">
        <div class=" mx-auto m-6 mb-4 rounded-md shadow-lg  ">
            <table class="w-full rounded-md border-gray-300" wire:loading.class="opacity-50">
                <thead>
                    <tr class="bg-zinc-800/5 text-gray-700 text-left dark:text-white">
                        <th class="border-b border-gray-300 px-4 py-2">ID</th>
                        {{-- <th class="border-b border-gray-300 px-4 py-2">Name</th> --}}
                        <th class="border-b border-gray-300 px-4 py-2">Brand</th>
                        <th class="border-b border-gray-300 px-4 py-2">Model</th>
                        <th class="border-b border-gray-300 px-4 py-2">Reg Number</th>
                        <th class="border-b border-gray-300 px-4 py-2">Status</th>
                        <th class="border-b border-gray-300 px-4 py-2">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($vehicles as $vehicle)
                        <tr class="hover:bg-zinc-800/5 dark:hover:bg-white/10 text-gray-900 dark:text-white">
                            <td class="border-b border-gray-300 px-4 py-3 font-medium ">{{ $vehicle->id }}</td>
                            {{-- <td class="border-b border-gray-300 px-4 py-3 ">{{ $vehicle->name }}</td> --}}
                            <td class="border-b border-gray-300 px-4 py-3 ">{{ $vehicle->brand }}</td>
                            <td class="border-b border-gray-300 px-4 py-3 ">{{ $vehicle->model }}</td>
                            <td class="border-b border-gray-300 px-4 py-3 ">{{ $vehicle->reg_number }}</td>
                            <td class="border-b border-gray-300 px-4 py-3 ">
                                @if (!$vehicle->status)
                                    <flux:badge color="red">Extinct</flux:badge>
                                @elseif ($vehicle->agreements->where('cancelled', false)->isEmpty())
                                    <flux:badge color="blue">Available</flux:badge>
                                @elseif ($vehicle->vehicle_assignments && $vehicle->vehicle_assignments->where('status', 'out')->count() > 0)
                                    <flux:badge color="green">Out</flux:badge>
                                @elseif ($vehicle->vehicle_assignments)
                                    <flux:badge color="blue">Available</flux:badge>
                                @else
                                    N/A
                                @endif
                            </td>
                            <td class="border-b border-gray-300 px-4 py-3">

                                <div>
                                    <flux:dropdown>
                                        <flux:button icon="ellipsis-vertical" class="border-0" />
                                        <flux:menu>
                                            <flux:menu.item icon="pencil-square" kbd="⌘E"
                                                href="{{ route('vehicles.edit', $vehicle) }}">
                                                Edit</flux:menu.item>
                                            <flux:menu.item icon="trash" variant="danger" kbd="⌘⌫">Delete
                                            </flux:menu.item>
                                        </flux:menu>
                                    </flux:dropdown>
                                </div>

                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div>
            {{ $vehicles->links() }}
        </div>
    </div>
</div>
