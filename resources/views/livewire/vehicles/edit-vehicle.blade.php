<?php

use Livewire\Volt\Component;
use App\Models\Vehicle;
use App\Models\VehicleBrand;
use App\Models\VehicleModel;
use Livewire\WithFileUploads;

new class extends Component {
    use WithFileUploads;

    public Vehicle $vehicle;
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
    public $existing_image;
    public $vehicle_types = ['EV', 'Hybrid', 'Plugin Hybrid', 'Petrol', 'Diesel'];

    public $years = [];
    public $brands;
    public $models = [];

    public $statuses = [['id' => '1', 'name' => 'Active'], ['id' => '0', 'name' => 'Extinct']];
    public $vehicle_status = 1;

    public function mount(Vehicle $vehicle)
    {
        //dd($vehicle->vehicle_type);
        $this->vehicle = $vehicle;
        $this->vin_number = $vehicle->vin_number ?? '';
        $this->reg_number = $vehicle->reg_number ?? '';
        $this->registration_expiry_date = $vehicle->registration_expiry_date;
        $this->inspection_report_expiry = $vehicle->inspection_report_expiry;
        $this->year = $vehicle->made_year ? (int) $vehicle->made_year : null;
        $this->brand = VehicleBrand::where('name', $vehicle->brand)->value('id') ?? null;
        $this->model = VehicleModel::where('name', $vehicle->model)->value('id') ?? null;
        $this->vehicle_type = $vehicle->vehicle_type;
        $this->vehicle_notes = $vehicle->vehicle_notes ?? '';
        $this->years = range(2000, date('Y'));
        $this->brands = VehicleBrand::all();
        $this->models = VehicleModel::all();
        $this->vehicle_status = $vehicle->status;
        $this->existing_image = $vehicle->vehicle_image ?? null;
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

    public function update()
    {
        // dd($this->vehicle_image ? $vehicle_image_path : $this->existing_image);
        //dd($this->all());
        $this->validate();

        $vehicle_image_path = $this->vehicle_image ? $this->vehicle_image->store('vehicles') : null;

        //dd($this->vehicle_image ? $vehicle_image_path : $this->existing_image);

        $this->vehicle->update([
            'vin_number' => $this->vin_number,
            'reg_number' => $this->reg_number,
            'registration_expiry_date' => $this->registration_expiry_date,
            'inspection_report_expiry' => $this->inspection_report_expiry,
            'made_year' => $this->year,
            'brand' => optional(VehicleBrand::find($this->brand))->name,
            'model' => optional(VehicleModel::find($this->model))->name,
            'vehicle_type' => $this->vehicle_type,
            'vehicle_notes' => $this->vehicle_notes,
            'vehicle_image' => $this->vehicle_image ? $vehicle_image_path : $this->existing_image,
            'status' => $this->vehicle_status,
            // 'created_by' => Auth::id(),
        ]);

        $this->dispatch('notify', title: 'Success', message: 'Vehicle updated successfully.', type: 'success', redirect: route('vehicles.index'));
        $this->vehicle = $this->vehicle->fresh();
    }
}; ?>

<div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
    <div class="relative h-full flex-1 overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
        <form wire:submit.prevent="update">
            <div class="gap-6 md:grid-cols-2 p-4 bg-yellow-500 ">
                <div class="col-span-6 sm:col-span-3 dark:text-black">
                    <h2 class="text-xl font-semibold">Edit Vehicle</h2>
                    <p class="">Update vehicle details</p>
                </div>
            </div>
            <div class="grid gap-6 mb-6 md:grid-cols-2 p-4">

                <flux:input wire:model="vin_number" :label="__('VIN Number')" type="text" maxlength="17"
                    class="uppercase" badge="Required" />

                <flux:input wire:model="reg_number" :label="__('Rego Number')" type="text" badge="Required" />

                <flux:field>
                    <flux:label badge="Required">Select Year</flux:label>
                    <x-select wire:model="year" placeholder="Select one year" :options="$years" badge="Required" />
                </flux:field>

                <x-select wire:model.live="brand" label="Select Brand" placeholder="Select one brand" :options="$brands"
                    option-label="name" option-value="id" />

                <x-select wire:model="model" label="Select Model" placeholder="Select one model" :options="$models"
                    option-label="name" option-value="id" />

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

                <div class="flex flex-col gap-4">
                    <x-select wire:model="vehicle_status" label="Select Status" placeholder="Select Vehicle Status"
                        :options="$statuses" option-label="name" option-value="id" />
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
                    @elseif ($existing_image)
                        <flux:avatar.group>
                            <flux:avatar class="w-32 h-32">
                                <img src="{{ $existing_image ? route('vehicle-image', $existing_image) : asset('images/default-vehicle.png') }}"
                                    class="w-full h-full object-cover rounded-full" />
                            </flux:avatar>
                        </flux:avatar.group>
                    @endif
                </div>
            </div>

            <div class="grid col-span-2 gap-2">
                <div class="flex gap-6 mb-6 p-4 place-items-end justify-end">
                    <flux:button class="px-12 py-3 text-lg" onclick="history.back()" end>
                        Back
                    </flux:button>
                    <flux:button class="px-12 py-3 text-lg bg-zinc-800 hover:bg-zinc-700 force-white-text"
                        type="submit" icon-trailing="arrow-path" spinner end>
                        Update Vehicle
                    </flux:button>
                </div>
            </div>
        </form>
    </div>
</div>
@push('modals')
    <livewire:alert.notify-banner />
@endpush
