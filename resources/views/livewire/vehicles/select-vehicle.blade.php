<?php

use App\Models\Vehicle;
use Livewire\Volt\Component;

new class extends Component {
    public ?int $selectedVehicle = null;

    protected $listeners = ['resetVehicleSelection'];

    public function resetVehicleSelection()
    {
        // Reset the selected driver in the child component
        $this->selectedVehicle = null;  // Reset driver selection
    }

    public function with(): array
    {
        return [
            'vehicles' => Vehicle::all(),
        ];
    }

    public function updatedSelectedVehicle($vehicleId)
    {
        // Emit the event to the parent component
        info(   'Vehicle selected: ' . $vehicleId);
       // $this->emit('vehicleSelected', $vehicleId);
        $this->dispatch('vehicleSelected', $vehicleId);
    }
};
?>

<div class="relative z-10">
    {{-- <label for="vehicle" class="text-sm font-medium select-none text-zinc-800 dark:text-white">Select a
        Vehicle</label> --}}

    <div x-data="{
            open: false,
            search: '',
            selectedId: @entangle('selectedVehicle').live,
            vehicles: @js($vehicles),
            get filteredVehicles() {
                if (!this.search.trim()) return this.vehicles;
                return this.vehicles.filter(vehicle =>
                    vehicle.model.toLowerCase().includes(this.search.toLowerCase()) ||
                    vehicle.brand.toLowerCase().includes(this.search.toLowerCase()) ||
                    vehicle.reg_number.toLowerCase().includes(this.search.toLowerCase())
                );
            },
            selectVehicle(vehicle) {
                this.selectedId = vehicle.id;
                this.open = false;
            }
        }" class="relative">

        <!-- Button for opening the dropdown -->
        <button @click="open = !open" type="button"
            class="relative cursor-pointer w-full text-normal border-gray-300 dark:border-gray-600 rounded-md bg-white dark:bg-gray-800 py-2 pl-3 pr-10 text-left shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 focus:border-sky-500 focus:ring-sky-500">
            <span class="block truncate text-gray-900 dark:text-gray-100"
                x-text="selectedId ? `${filteredVehicles.find(vehicle => vehicle.id === selectedId)?.brand} ${filteredVehicles.find(vehicle => vehicle.id === selectedId)?.model} (Reg: ${filteredVehicles.find(vehicle => vehicle.id === selectedId)?.reg_number})` : 'Select a Vehicle'">
            </span>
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
        <div x-show="open" wire:model='selectedVehicle' @click.away="open = false" x-cloak
            class="absolute z-50 mt-1 max-h-60 w-full overflow-auto rounded-md bg-white dark:bg-gray-800 py-1 text-base shadow-lg">
            <input type="text" x-model="search" placeholder="Search..."
                class="block w-full border-0 border-b border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 pb-2 pl-3 text-gray-900 dark:text-gray-100 focus:ring-0">
            <ul class=" max-h-60 overflow-auto">
                <template x-for="vehicle in filteredVehicles" :key="vehicle.id">
                    <li @click="selectVehicle(vehicle)" :class="{
                            'cursor-pointer select-none py-2 pl-3 pr-9 hover:bg-gray-100 hover:text-gray-800 dark:hover:bg-gray-700 dark:hover:text-gray-200': true,
                            'bg-gray-400 text-white': selectedId === vehicle.id
                        }">
                        <span x-text="`${vehicle.id} - ${vehicle.brand} ${vehicle.model} (Reg: ${vehicle.reg_number})`"
                            class="font-normal block truncate text-black dark:text-white">
                        </span>
                    </li>
                </template>
            </ul>
        </div>
    </div>

    <!-- Display selected vehicle info -->
    @if ($selectedVehicle)
    <div class="mt-4 text-green-600 dark:text-green-400">
        Selected Vehicle: {{ $vehicles->firstWhere('id', $selectedVehicle)->brand }}
        {{ $vehicles->firstWhere('id', $selectedVehicle)->model }}
        (Reg: {{ $vehicles->firstWhere('id', $selectedVehicle)->reg_number }})
    </div>
    @endif
</div>