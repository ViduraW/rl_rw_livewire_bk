<?php

use App\Models\User;
use Livewire\Volt\Component;

new class extends Component {
    public ?int $selectedDriver = null;

    protected $listeners = ['resetDriverSelection'];

    public function resetDriverSelection()
    {
        // Reset the selected driver in the child component
        $this->selectedDriver = null;  // Reset driver selection
    }

    public function with(): array
    {
        return [
            'drivers' => User::where('role', 'driver')->get(),
        ];
    }

    public function updatedSelectedDriver($driverId)
    {
        // Emit the event to the parent component
        info('Driver selected: ' . $driverId);
        // $this->emit('driverSelected', $driverId);
        $this->dispatch('driverSelected', $driverId);
    }

};
?>

<div class="relative z-10">
    {{-- <label for="driver" class="text-sm font-medium select-none text-zinc-800 dark:text-white">Select a
        Driver</label> --}}

    <div x-data="{
            open: false,
            search: '',
            selectedId: @entangle('selectedDriver').live,
            drivers: @js($drivers),
            get filteredDrivers() {
                if (!this.search.trim()) return this.drivers;
                return this.drivers.filter(driver => driver.name.toLowerCase().includes(this.search.toLowerCase()));
            },
            selectDriver(driver) {
                this.selectedId = driver.id;
                this.open = false;
            }
        }" class="relative">
        <!-- Button for opening the dropdown -->
        <button @click="open = !open" type="button"
            class="relative cursor-pointer w-full text-normal border-gray-300 dark:border-gray-600 rounded-md bg-white dark:bg-gray-800 py-2 pl-3 pr-10 text-left shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 focus:border-sky-500 focus:ring-sky-500  ">
            <span class="block truncate text-gray-900 dark:text-gray-100"
                x-text="selectedId ? `${filteredDrivers.find(driver => driver.id === selectedId)?.name} (ID: ${selectedId})` : 'Select a Driver'"></span>
            <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
                <svg class="h-5 w-5 text-gray-800 dark:text-gray-300" viewBox="0 0 20 20" fill="currentColor"
                    aria-hidden="true">
                    <path fill-rule="evenodd"
                        d="M10 3a.75.75 0 01.55.24l3.25 3.5a.75.75 0 11-1.1 1.02L10 4.852 7.3 7.76a.75.75 0 01-1.1-1.02l3.25-3.5A.75.75 0 0110 3zm-3.76 9.2a.75.75 0 011.06.04l2.7 2.908 2.7-2.908a.75.75 0 111.1 1.02l-3.25 3.5a.75.75 0 01-1.1 0l-3.25-3.5a.75.75 0 01.04-1.06z"
                        clip-rule="evenodd" />
                </svg>
            </span>
        </button>

        <!-- Dropdown list -->
        <div x-show="open" @click.away="open = false" x-cloak
            class="absolute z-50 mt-1 max-h-60 w-full overflow-auto rounded-md bg-white dark:bg-gray-800 py-1 text-base shadow-lg">
            <input type="text" x-model="search" placeholder="Search..."
                class="block w-full border-0 border-b border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 pb-2 pl-3 text-gray-900 dark:text-gray-100 focus:ring-0">
            <ul class=" max-h-60 overflow-auto">
                <template x-for="driver in filteredDrivers" :key="driver.id">
                    <li @click="selectDriver(driver)" :class="{
                            'cursor-pointer select-none py-2 pl-3 pr-9 hover:bg-gray-100 hover:text-gray-800 dark:hover:bg-gray-700 dark:hover:text-gray-200': true,
                            'bg-gray-400 text-white': selectedId === driver.id
                        }">
                        <span x-text="`${driver.id} ${driver.name}`"
                            class="font-normal block truncate text-black dark:text-white"></span>
                    </li>
                </template>
            </ul>

        </div>
    </div>

    <!-- Display selected driver info -->
    @if ($selectedDriver)
    <div class="mt-4 text-green-600 dark:text-green-400">
        Selected Driver: {{ $drivers->firstWhere('id', $selectedDriver)->name }}
    </div>
    @endif
</div>