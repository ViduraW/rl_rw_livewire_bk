<?php

use Livewire\Volt\Component;
use App\Models\User;

new class extends Component {
    //edit user section
    public User $driver;
    public string $name;
    public string $email;
    public string $role = 'driver'; // Default role
    public string $phone_number;
    public string $address;
    //public string $hired_date;
    public string $license_number = '';
    public string $license_expiry;

    public function mount(User $driver)
    {
        $this->fill($driver);
        // dd($driver->meta->license_number);

        // Fill the user data
        $this->name = $driver->name;
        $this->email = $driver->email;
        // $this->role = $driver->role;
        $this->phone_number = $driver->meta->phone_number;
        $this->address = $driver->meta->address;
        $this->license_number = $driver->meta->license_number;
        $this->license_expiry = $driver->meta->license_expiry;
        // $this->position = $driver->meta->position;
    //    $this->hired_date = $driver->meta->hired_date;

    }

    public function rules()
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email,' . $this->driver->id],
            'role' => ['required', 'in:admin,staff,driver,user'],
            'phone_number' => ['nullable', 'string'],
            'address' => ['nullable', 'string'],
            // 'position' => ['nullable', 'string'],
            'license_number' => ['nullable', 'string'],
            'license_expiry' => ['nullable', 'date'],
         //   'hired_date' => ['nullable', 'date'],
        ];
    }

    public function update()
    {
        $this->validate();

        $this->driver->update([
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
        ]);

        $this->driver->meta->update([
            'phone_number' => $this->phone_number,
            'address' => $this->address,
            // 'position' => $this->position,
            'license_number' => $this->license_number,
            'license_expiry' => $this->license_expiry,
            'hired_date' => $this->hired_date,
        ]);

        session()->flash('status', 'User successfully updated.');

        $this->driver = $this->driver->fresh();
    }

}; ?>

<div>
    <form wire:submit.prevent="update">
        <div class="grid gap-6 mb-6 md:grid-cols-2 pl-2">
            <flux:input label="Name" wire:model="name" type="text" />
            <flux:input label="Email" wire:model="email" type="email" />
            <flux:input label="Role" wire:model="role" type="text" disabled />
            <flux:input label="Phone Number" wire:model="phone_number" type="text" />
            <flux:input label="Address" wire:model="address" type="text" />
            <flux:input wire:model="license_number" :label="__('License Number')" type="text" />
            <flux:input wire:model="license_expiry" :label="__('License Expiry')" type="date" />
            {{-- <flux:input label="Hired Date" wire:model="hired_date" type="date" /> --}}

        </div>
        <div class="flex gap-6 mb-6 p-4 place-items-end justify-end">
            <flux:button class="px-12 py-3 text-lg" onclick="history.back()"  end>
                Back
            </flux:button>
            <flux:button class="px-12 py-3 text-lg bg-zinc-800 hover:bg-zinc-700 force-white-text" type="submit"
                icon-trailing="arrow-path" spinner end>
                Update Driver
            </flux:button>

        </div>
            @if (session('status'))
                <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show"
                    class="p-3 rounded shadow transition-opacity duration-1000" x-transition.opacity
                    wire:key="{{ now() }}">
                    {{ session('status') }}
                </div>
            @endif
    </form>
</div>
