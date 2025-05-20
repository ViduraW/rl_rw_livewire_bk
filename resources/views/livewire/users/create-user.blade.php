<?php

use Livewire\Volt\Component;
use App\Models\User;
use App\Models\UserMeta;
use Illuminate\Validation\Rule as ValidationRule;

new class extends Component {

    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $role = 'user'; // Default role
    public string $phone_number = '';
    public string $address = '';

    // Driver fields
    public ?string $license_number = null;
    public ?string $license_expiry = null;

    // Staff fields
    public ?string $position = null;
    public ?string $hired_date = null;

    // Admin fields
    public bool $super_admin = false;

    public function rules()
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:6'],
            'role' => ['required', ValidationRule::in(['admin', 'staff', 'driver', 'user'])],
            'phone_number' => ['nullable', 'string'],
            'address' => ['nullable', 'string'],

            // Validation based on role
            'license_number' => ['nullable', 'string', 'required_if:role,driver'],
            'license_expiry' => ['nullable', 'date', 'required_if:role,driver'],
            'position' => ['nullable', 'string', 'required_if:role,staff'],
            'hired_date' => ['nullable', 'date', 'required_if:role,staff'],
            'super_admin' => ['boolean'],
        ];
    }

    public function submit()
    {
        $this->validate();
        // dd($this->role);
        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'role' => $this->role,
        ]);

        // Insert additional data into user_meta
        UserMeta::create([
            'user_id' => $user->id,
            'phone_number' => $this->phone_number,
            'address' => $this->address,
            'license_number' => $this->role === 'driver' ? $this->license_number : null,
            'license_expiry' => $this->role === 'driver' ? $this->license_expiry : null,
            'position' => $this->role === 'staff' || 'admin' ? $this->position : null,
            'hired_date' => $this->role === 'staff' || 'admin' ? $this->hired_date : null,
            'super_admin' => $this->role === 'admin' ? $this->super_admin : false,
        ]);

        session()->flash('status', 'Driver Created successfully.');
        $this->reset();
        // redirect()->route('users.index');
    }
}; ?>

<div>
    <form wire:submit.prevent="submit">
        <div class="grid gap-6 mb-6 md:grid-cols-2 pl-2">
            <flux:input wire:model="name" :label="__('Name')" type="text" />
            <flux:input wire:model="email" :label="__('Email')" type="email" />
            <flux:input wire:model="password" :label="__('Password')" type="password" />
            <flux:select wire:model="role" :label="__('Role')">
                <option value="user">User</option>
                <option value="staff">Staff</option>
                <option value="admin">Admin</option>
            </flux:select>
            <flux:input wire:model="phone_number" :label="__('Phone Number')" type="text" />
            <flux:input wire:model="address" :label="__('Address')" type="text" />
            <flux:input wire:model="position" :label="__('Position')" type="text" />
            <flux:input wire:model="hired_date" :label="__('Hired Date')" type="date" />
            <flux:button type="submit" icon-trailing="plus-circle" spinner>Create</flux:button>
    </form>
    @if(session('status'))
        <div x-data="{ show: true }"
            x-init="setTimeout(() => { show = false; setTimeout(() => window.location.href = '{{ route('drivers.index') }}', 500); }, 3000)"
            x-show="show" class="p-3 text-white rounded shadow transition-opacity duration-1000" x-transition.opacity
            wire:key="{{ now() }}">
            {{ session('status') }}
        </div>
    @endif
</div>