<?php

use Livewire\Volt\Component;
use App\Models\User;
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
            'drivers' => User::where('name', 'like', '%' . $this->search . '%')
                ->where('role', 'driver')
                ->paginate(10),
        ];
    }
}; ?>

<div class="mx-auto  p-6">
    <!-- Header Section -->
    <div class="flex justify-between items-center mb-4">
        <div class="col-span-6 sm:col-span-3">
            <h2 class="text-xl font-semibold">Drivers</h2>
            <p class="">A list of all the drivers in your account including their name, title, email, and
                role.</p>

        </div>

        <div class="flex justify-between items-center mb-4">
            <div class="col-span-6 sm:col-span-3 pr-4">
                <flux:button icon="plus" variant="primary" href="{{ route('drivers.create') }}">Add New Driver
                </flux:button>
            </div>
            <div class="col-span-6 sm:col-span-3">
                <flux:input placeholder="Search..." icon="magnifying-glass" kbd="⌘K" wire:model.live="search" />
            </div>
        </div>

    </div>

    <!-- Responsive Table -->
    <div class="overflow-x-auto">
        <div class="mx-auto m-6 mb-4 rounded-md shadow-lg  ">
            <table class="w-full rounded-md border-gray-300" wire:loading.class="opacity-50">
                <thead>
                    <tr class="bg-zinc-800/5 text-gray-700 text-left dark:text-white">
                        <th class="border-b border-gray-300 px-4 py-2">ID</th>
                        <th class="border-b border-gray-300 px-4 py-2">Name</th>
                        <th class="border-b border-gray-300 px-4 py-2">Email</th>
                        <th class="border-b border-gray-300 px-4 py-2">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($drivers as $driver)
                    <tr class="hover:bg-zinc-800/5 dark:hover:bg-white/10 text-gray-900 dark:text-white cursor-pointer"
                        @click="window.location.href='{{ route('drivers.view', $driver) }}'">
                        <td class="border-b border-gray-300 px-4 py-3 font-medium">{{ $driver->id }}</td>
                        <td class="border-b border-gray-300 px-4 py-3">{{ $driver->name }}</td>
                        <td class="border-b border-gray-300 px-4 py-3">{{ $driver->email }}</td>
                        <td class="border-b border-gray-300 px-4 py-3">
                            <div @click.stop>
                                <flux:dropdown>
                                    <flux:button icon="ellipsis-vertical" class="border-0" />
                                    <flux:menu>
                                        <flux:menu.item icon="pencil-square" kbd="⌘E"
                                            href="{{ route('drivers.edit', $driver) }}">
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
            {{ $drivers->links() }}
        </div>
    </div>
</div>
