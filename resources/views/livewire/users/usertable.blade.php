<?php

use Livewire\Volt\Component;
use App\Models\User;
use Livewire\WithPagination;

new class extends Component {
    use WithPagination;

    public $search = '';
    public $sortField;
    public $sortDirection = 'asc';
    public $filters = [
        'admin' => false,
        'staff' => false,
        'user' => false,
    ];
    public $rowcount = 10;

    public function mount()
    {
        // Ensure filters is an array on component mount
        $this->filters = is_array($this->filters) ? $this->filters : [];
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatedSortField($value)
    {
        if ($this->sortField === $value) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $value;
            $this->sortDirection = 'asc';
        }
    }

    public function clearSort()
    {
        $this->reset('sortField'); // Reset selection and uncheck radios
    }

    public function clearFilters()
    {
        // Set all filters to false (unchecked)
        foreach ($this->filters as $key => $value) {
            $this->filters[$key] = false;
        }
    }

    public function clearAll()
    {
        $this->clearSort();
        $this->clearFilters();
    }


    public function with(): array
    {
        // return [
        //     'users' => User::where('name', 'like', '%' . $this->search . '%')
        //         ->when($this->sortField, fn($query) => $query->orderBy($this->sortField, $this->sortDirection))
        //         ->paginate(10),
        // ];

        $selectedRoles = array_keys(array_filter($this->filters));

        return [
            'users' => User::query()
                ->where('role', '!=', 'driver') // Always exclude drivers
                ->when(
                    $this->search,
                    fn($query) =>
                    $query->where('name', 'like', '%' . $this->search . '%')
                )
                ->when(
                    !empty($selectedRoles),
                    fn($query) =>
                    $query->whereIn('role', $selectedRoles)
                )
                ->when(
                    $this->sortField,
                    fn($query) =>
                    $query->orderBy($this->sortField, $this->sortDirection)
                )
                ->paginate($this->rowcount),
        ];
    }
}; ?>

<div class="mx-auto  p-6 ">
    <!-- Header Section -->
    <div class="flex justify-between items-center mb-4">
        <div class="col-span-6 sm:col-span-3">
            <h2 class="text-xl font-semibold">Users</h2>
            <p class="">A list of all the users in your account including their name, title, email, and
                role.</p>

        </div>
        <div class="flex justify-between items-center mb-4">


            <div class="col-span-4 sm:col-span-3 pr-4">
                <flux:button icon="plus" variant="primary" href="{{ route('users.create') }}">Add User</flux:button>
            </div>
            <div class="col-span-4 sm:col-span-3 pr-4">
                <flux:input placeholder="Search..." icon="magnifying-glass" kbd="⌘K" wire:model.live="search" />
            </div>
            <div class="col-span-4 sm:col-span-3">
                <flux:dropdown>
                    <flux:button icon-trailing="chevron-down">Options</flux:button>
                    <flux:menu>

                        <flux:menu.submenu heading="Sort by">
                            <flux:menu.radio.group wire:model.live="sortField">
                                <flux:menu.radio value="name" label="Sort by Name"
                                    description="Sorts the list in alphabetical order">
                                    Name
                                </flux:menu.radio>

                                <flux:menu.radio value="created_at" label="Sort by Date"
                                    description="Sorts the list by creation date">
                                    Created Date
                                </flux:menu.radio>
                            </flux:menu.radio.group>
                            @if(isset($sortField))
                            <flux:menu.separator />
                            <flux:button wire:click="clearSort" icon-trailing="x-mark">Clear Sort</flux:button>

                            @endif
                        </flux:menu.submenu>

                        <flux:menu.submenu heading="Filter">
                            <flux:menu.checkbox value="admin" wire:model.live="filters.admin">Admin
                            </flux:menu.checkbox>
                            <flux:menu.checkbox value="staff" wire:model.live="filters.staff">Staff</flux:menu.checkbox>
                            <flux:menu.checkbox value="user" wire:model.live="filters.user">User</flux:menu.checkbox>

                            @if(array_filter($filters))
                            <flux:menu.separator />
                            <flux:button wire:click="clearFilters" icon-trailing="x-mark">Clear Filter</flux:button>
                            @endif
                            <flux:menu.separator />
                        </flux:menu.submenu>
                        @if(isset($sortField) || array_filter($filters))
                        <flux:menu.separator />
                        <flux:button wire:click="clearAll" icon-trailing="x-mark">Clear All</flux:button>
                        @endif
                    </flux:menu>
                </flux:dropdown>
            </div>
        </div>
    </div>
    <div class="flex justify-between items-center ">
        <div class="flex justify-between items-center mb-4">
            <flux:select wire:model.live="rowcount">
                <option value="10">10</option>
                <option value="20">20</option>
                <option value="30">30</option>
            </flux:select>
        </div>
        <div class="flex justify-between items-center mb-4">
            <span class="p-2">
                @if(isset($sortField))
                sort by: {{ $sortField }}
                @endif
            </span>
            <span class="p-2">
                @if(array_filter($filters))
                filter by:
                @foreach(array_filter($filters) as $key => $value)
                <span>{{ ucfirst($key) }}, </span>
                @endforeach
                @endif
            </span>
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
                    @foreach ($users as $user)
                    <tr class="hover:bg-zinc-800/5 dark:hover:bg-white/10 text-gray-900 dark:text-white">
                        <td class="border-b border-gray-300 px-4 py-3 font-medium ">{{ $user->id }}</td>
                        <td class="border-b border-gray-300 px-4 py-3 ">{{ $user->name }}</td>
                        <td class="border-b border-gray-300 px-4 py-3 ">{{ $user->email }}</td>
                        <td class="border-b border-gray-300 px-4 py-3">

                            <div>
                                <flux:dropdown>
                                    <flux:button icon="ellipsis-vertical" class="border-0" />
                                    <flux:menu>
                                        <flux:menu.item icon="pencil-square" kbd="⌘E"
                                            href="{{ route('users.edit', $user) }}">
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
            {{ $users->links() }}
        </div>
    </div>
</div>
