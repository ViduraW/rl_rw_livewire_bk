<?php

use Livewire\Volt\Component;
use App\Models\VehicleBrand;
use App\Models\VehicleModel;
use Livewire\WithFileUploads;
use App\Models\Vehicle;

new class extends Component {
    use WithFileUploads;

    public string $vin_number = '';
    public string $reg_number = '';
    public ?string $registration_expiry_date = null;
    public ?string $inspection_report_expiry = null;
    public $year;
    public $brand;
    public $model;
    public $vehicle_type;
    public string $vehicle_notes = '';
    public $vehicle_image;
    public $vehicle_types = ['EV', 'Hybrid', 'Plugin Hybrid', 'Petrol', 'Diesel'];

    public $years = [];
    public $brands;
    public $models = [];

    public function mount()
    {
        $this->years = range(2000, date('Y')); // Generate a list of years from 2000 to the current year
        $this->brands = VehicleBrand::all();
    }

    public function updatedBrand()
    {
        $this->models = VehicleModel::where('brand_id', $this->brand)->get();
        $this->model = null; // Reset vehicle model when brand changes
    }

    public function rules()
    {
        return [
            'vin_number' => ['required', 'string', 'max:17'],
            'reg_number' => ['required', 'string'],
            'registration_expiry_date' => ['nullable'],
            'inspection_report_expiry' => ['nullable'],
            'year' => 'required|in:' . implode(',', range(2000, date('Y'))),
            'brand' => ['required'],
            'model' => ['required'],
            'vehicle_type' => ['required', 'string'],
            'vehicle_notes' => ['nullable', 'string'],
            'vehicle_image' => ['nullable', 'image', 'max:1024'], // Max 1MB per image
        ];
    }

    public function submit()
    {
        $this->validate();

        $vehicle_image_path = $this->vehicle_image->store('vehicles');

        $vehicle = Vehicle::create([
            'vin_number' => $this->vin_number,
            'reg_number' => $this->reg_number,
            'registration_expiry_date' => $this->registration_expiry_date,
            'inspection_report_expiry' => $this->inspection_report_expiry,
            'made_year' => $this->year,
            'brand' => $this->brand,
            'model' => $this->model,
            'vehicle_type' => $this->vehicle_type,
            'vehicle_notes' => $this->vehicle_notes,
            'vehicle_image' => $vehicle_image_path ? $vehicle_image_path : null,
            'status' => '1',
            'created_by' => Auth::id(),
        ]);
        session()->flash('status', __('Vehicle created successfully!'));
        $this->reset();
        //return redirect()->route('vehicles.index');
    }
}; ?>

<div>
    <form wire:submit.prevent="submit">
        <div class="gap-6 md:grid-cols-2 p-4 bg-yellow-500 ">
            <div class="col-span-6 sm:col-span-3 dark:text-black">
                <h2 class="text-xl font-semibold">Create Vehicle</h2>
                <p class="">Create a new vehicle</p>
            </div>
        </div>
        <div class="grid gap-6 mb-6 md:grid-cols-2 p-4">

            <flux:input wire:model="vin_number" :label="__('VIN Number')" type="text" maxlength="17" class="uppercase"
                badge="Required" />

            <flux:input wire:model="reg_number" :label="__('Rego Number')" type="text" badge="Required" />

            <flux:field>
                <flux:label badge="Required">Select Year</flux:label>
                <x-select wire:model="year" placeholder="Select one year" :options="$years" badge="Required" />
            </flux:field>

            <x-select wire:model.live="brand" label="Select Brand" placeholder="Select one brand" :options="$brands"
                option-label="name" option-value="id" />

            <x-select wire:model="model" label="Select Model" placeholder="Select one model" :options="$models"
                option-label="name" option-value="name" />

            <flux:field>
                <flux:label badge="Required">Vehicle Type</flux:label>
                <x-select wire:model="vehicle_type" placeholder="Select vehicle type.." :options="$vehicle_types" />
            </flux:field>

            <flux:textarea wire:model="vehicle_notes" :label="__('Vehicle Notes')" />

            <div class="flex flex-col gap-4">
                <flux:input wire:model="registration_expiry_date" :label="__('Registration Expiry Date')"
                    type="date" />
                <flux:input wire:model="inspection_report_expiry" :label="__('Inspection Report Expiry')"
                    type="date" />
            </div>

            <div class="flex flex-col gap-2 ">
                <flux:input type="file" wire:model="vehicle_image" class="gap-4" label="Vehicle Image" />

                @if ($vehicle_image)
                    <flux:avatar.group>
                        <flux:avatar class="w-32 h-32">
                            <img src="{{ $vehicle_image->temporaryUrl() }}"
                                class="w-full h-full object-cover rounded-full" />
                        </flux:avatar>
                    </flux:avatar.group>
                @endif
            </div>
        </div>

        <div class="grid col-span-2 gap-2">
            <div class="flex gap-6 mb-6 p-4 place-items-end justify-end">
                <flux:button class="px-12 py-3 text-lg" onclick="history.back()" icon-trailing="plus-circle" end>
                    Back
                </flux:button>
                <flux:button class="px-12 py-3 text-lg bg-zinc-800 hover:bg-zinc-700 force-white-text" type="submit"
                    icon-trailing="plus-circle" spinner end>
                    Create
                </flux:button>
            </div>
        </div>
    </form>

    @if (session('status'))
        <div x-data="{ show: true }" x-init="setTimeout(() => {
            show = false;
            setTimeout(() => window.location.href = '{{ route('vehicles.index') }}', 500);
        }, 3000)" x-show="show"
            class="p-3 text-white rounded shadow transition-opacity duration-1000" x-transition.opacity
            wire:key="{{ now() }}">
            {{ session('status') }}
        </div>
    @endif
</div>
