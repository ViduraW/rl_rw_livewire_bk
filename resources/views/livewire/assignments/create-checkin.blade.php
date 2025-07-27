<?php

use Livewire\Volt\Component;
use App\Models\Vehicle;
use App\Models\Agreement;
use Livewire\WithFileUploads;
use App\Models\VehicleAssignment;
use Livewire\Attributes\On;

new class extends Component {
    use WithFileUploads;

    public ?int $selectedVehicle = 1;
    public ?int $selectedDriver = 1;
    public string $checkedin_date = '';
    public $out_condition_status = '';
    public $out_condition_notes = '';
    public $out_condition = '';
    public $show_note_input = false;
    public ?int $out_odometer = null;

    public VehicleAssignment $vehicleassignment;
    public $condition_attachments;
    public $assignment;

    public function mount(VehicleAssignment $vehicleassignment)
    {
        $this->fill($vehicleassignment);
        // dd($agreement);
        //  $this->checkedin_date = now();
    }

    public function set_currrent_datetime()
    {
        $this->checkedin_date = now();
    }

    public function out_condition_check($value)
    {
        $this->out_condition_status = $value;

        if ($value === '0') {
            $this->show_note_input = true;
        } else {
            $this->show_note_input = false;
            $this->out_condition_notes = '';
        }

        $this->out_condition = $value === '1' ? 'Good' : $this->out_condition_notes;
    }

    public function updatedOutConditionNotes($value)
    {
        if ($this->out_condition_status === '0') {
            $this->out_condition = $value;
        }
    }

    public $signatures = [
        'driver_signature' => null,
        'admin_signature' => null,
    ];

    // Listener to store signature paths
    #[On('signatureSaved')]
    public function signatureSaved($data)
    {
        info('Signature saved:', $data);
        info('Existing keys in signatures:', array_keys($this->signatures));

        if (!empty($data['key']) && !empty($data['path'])) {
            if (!array_key_exists($data['key'], $this->signatures)) {
                info('Initializing new key:', [$data['key']]);
            }

            if (!Storage::disk('public')->exists($data['path'])) {
                info('Signature file does not exist (local disk):', [$data['path']]);
            }

            // If the key exists, update it
            if (array_key_exists($data['key'], $this->signatures)) {
                $this->signatures[$data['key']] = $data['path'];
                info('Signature updated for key: ' . $data['key']);
            }
        } else {
            info('Invalid data received:', $data);
        }

        info('Signature path:', $this->signatures);
    }

    public function submit()
    {
        info('Validating form data...');
        // $this->validate();

        $condition_images_array = [];
        if (is_array($this->condition_attachments)) {
            foreach ($this->condition_attachments as $photo) {
                $filename = uniqid() . '.' . $photo->getClientOriginalExtension();
                $condition_images_array[] = $photo->storeAs('condition_attachments', $filename);
            }
        }

        // Update the existing assignment record for check-in
        $this->vehicleassignment->update([
            'status' => 'in',
            'returned_datetime' => $this->checkedin_date,
            'in_odometer' => $this->out_odometer ?? 0,
            'in_fuel_tank_full' => $this->out_fuel_tank_full ?? 0,
            'in_condition' => $this->out_condition ?? null,
            'driver_in_signature' => $this->signatures['driver_signature'] ?? null,
            'admin_confirm_in' => auth()->id(),
            'confirm_in_signature' => $this->signatures['admin_signature'] ?? null,
            'in_damage_images' => !empty($condition_images_array) ? json_encode($condition_images_array) : null,
        ]);

        info('Vehicle assignment checked in successfully:', $this->vehicleassignment->toArray());

        $this->dispatch('notify', title: 'Success', message: 'Vehicle checked in successfully.', type: 'success');
        Flux::modal('make-checkin')->close();
    }

    public function with(): array
    {
        return [
            'drivers' => Vehicle::where('id', 'selectedVehicle')->get(),
        ];
    }
}; ?>

<div>
    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl p-2">
        <flux:separator text="Vehicle Rental Information" />
        <div class="grid auto-rows-min gap-6 lg:grid-cols-2 mt-4">
            <div>
                <img class="h-36 max-w-lg rounded-lg"
                    src="{{ $vehicleassignment->vehicle->vehicle_image ? route('vehicle-image', $vehicleassignment->vehicle->vehicle_image) : asset('images/default-vehicle.png') }}"
                    alt="vehicle image" />
            </div>
            <div>
                <flux:modal.trigger name="make-checkin">
                    <flux:button
                        variant="primary"
                        :class="($vehicleassignment->status && $vehicleassignment->status === 'in') ? 'bg-amber-500 hover:bg-amber-600 text-white' : ''"
                        icon="arrow-left"
                        spinner
                    >
                        Check in
                    </flux:button>
                </flux:modal.trigger>
            </div>
        </div>
        <flux:separator text="Basic Information" />
        <div class="grid auto-rows-min gap-6 lg:grid-cols-2 mt-4">
            <div>
                <flux:label class="pr-4">Registration Number</flux:label>
                <flux:label class="pr-4">{{ $vehicleassignment->vehicle->reg_number }}</flux:label>
            </div>
            <div>
                <flux:label class="pr-4">Model</flux:label>
                <flux:label class="pr-4">{{ $vehicleassignment->vehicle->model }}</flux:label>
            </div>
            <div>
                <flux:label class="pr-4">Milage</flux:label>
                <flux:label class="pr-4">{{ $vehicleassignment->vehicle->milage }}</flux:label>
            </div>
            <div>
                <flux:label class="pr-4">Vehicle Condition</flux:label>
                <flux:label class="pr-4">{{ $vehicleassignment->vehicle->condition }}</flux:label>
            </div>
        </div>

        <flux:separator text="Last Checked Out Details" />
        <div class="grid auto-rows-min gap-6 lg:grid-cols-2 mt-4">
            <div>
                <flux:label class="pr-4">Assigned Driver</flux:label>
                <flux:label class="pr-4">{{ $vehicleassignment->driver->name }}</flux:label>
            </div>
            <div>
                <flux:label class="pr-4">License Number</flux:label>
                <flux:label class="pr-4">{{ $vehicleassignment->driver->meta->license_number }}</flux:label>
            </div>
            <div>
                <flux:label class="pr-4">Last Checked out Date</flux:label>
                <flux:label class="pr-4">{{ $vehicleassignment->issued_datetime }}</flux:label>
            </div>

        </div>
    </div>

    <flux:modal name="make-checkin" class="md:w-6xl max-h-5/6 sm:max-h-96 md:max-h-screen" :dismissible="false">
        <form wire:submit.prevent="submit">
            <div class="relative  space-y-6 ">
                <div>
                    <flux:heading size="lg">Vehicle In</flux:heading>
                    <flux:text class="mt-2">Make check-in of this vehicle</flux:text>
                    <flux:separator variant="subtle" class="mt-2" />
                </div>

                <flux:label class="pr-4">Driver's Name</flux:label>
                <flux:text class="pr-4"> {{ $vehicleassignment->driver->name }}</flux:text>

                {{-- <span class="text-sm dark:text-gray-400">
                    Model: {{ $checkedin_date }}
                </span> --}}

                <div class="flex gap-2 z-50 relative">
                    <div class="w-full">
                        <x-datetime-picker wire:model.live="checkedin_date" label="Vehicle Checkout"
                            placeholder="Vehicle Checkout Datetime" class="z-50 relative"
                            popover-class="z-[9999] relative" />
                    </div>
                    <div class="place-content-end">
                        <flux:button wire:click="set_currrent_datetime">Current</flux:button>
                    </div>
                </div>

                <flux:input label="Odometer" wire:model="out_odometer" />

                <flux:label class="pr-4">Full Tank</flux:label>
                <flux:select wire:model="out_fuel_tank_full" placeholder="Choose fuel status...">
                    <flux:select.option value="1">Yes</flux:select.option>
                    <flux:select.option value="0">No</flux:select.option>
                </flux:select>

                <flux:label class="pr-4">Out Condition</flux:label>
                <flux:select wire:model="out_condition_status" wire:change="out_condition_check($event.target.value)"
                    placeholder="Choose fuel status...">
                    <flux:select.option value="1">Good</flux:select.option>
                    <flux:select.option value="0">Add Note</flux:select.option>
                </flux:select>

                @if ($show_note_input)
                    <flux:textarea label="Out Condition Note" wire:model="out_condition_notes"
                        placeholder="Enter out condition note..." />

                    <flux:input type="file" wire:model="condition_attachments" label="Images" multiple />
                @endif


                <livewire:components.signature-pad-inside-modal wire:model.defer="signatures"
                    signatureKey="driver_signature" path="signatures/assignments" :label="__('Driver Signature')" />

                <livewire:components.signature-pad-inside-modal wire:model.defer="signatures"
                    signatureKey="admin_signature" path="signatures/assignments" :label="__('Admin Signature')" />

                <div class="flex">
                    <flux:spacer />

                    <flux:button type="submit" variant="primary">Submit</flux:button>
                </div>
            </div>
        </form>
    </flux:modal>
</div>
@push('modals')
    <livewire:alert.notify-banner />
@endpush
