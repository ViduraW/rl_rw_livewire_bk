<?php

use Livewire\Volt\Component;
use App\Models\User;

new class extends Component {
    //edit user section
    public User $user;
    public string $name;
    public string $email;
    public string $role; // Default role
    public string $phone_number;
    public string $address;
    public string $position;
    public string $hired_date;

    public function mount(User $user)
    {
        $this->fill($user);
        // dd($user);

        // Fill the user data
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role = $user->role;
        $this->phone_number = $user->meta->phone_number;
        $this->address = $user->meta->address;
        $this->position = $user->meta->position;
        $this->hired_date = $user->meta->hired_date;

    }

    public function rules()
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email,' . $this->user->id],
            'role' => ['required', 'in:admin,staff,driver,user'],
            'phone_number' => ['nullable', 'string'],
            'address' => ['nullable', 'string'],
            'position' => ['nullable', 'string'],
            'hired_date' => ['nullable', 'date'],
        ];
    }

    public function update()
    {
        $this->validate();

        $this->user->update([
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
        ]);

        $this->user->meta->update([
            'phone_number' => $this->phone_number,
            'address' => $this->address,
            'position' => $this->position,
            'hired_date' => $this->hired_date,
        ]);

        session()->flash('status', 'User successfully updated.');

        $this->user = $this->user->fresh();
    }

}; ?>

<div>
    <form wire:submit.prevent="update">
        <div class="grid gap-6 mb-6 md:grid-cols-2 pl-2">
            <flux:input label="Name" wire:model="name" type="text" />
            <flux:input label="Email" wire:model="email" type="email" />
            <flux:select label="Role" wire:model="role">
                <option value="admin">Admin</option>
                <option value="staff">Staff</option>
                <option value="user">User</option>
            </flux:select>
            <flux:input label="Phone Number" wire:model="phone_number" type="text" />
            <flux:input label="Address" wire:model="address" type="text" />
            <flux:input label="Position" wire:model="position" type="text" />
            <flux:input label="Hired Date" wire:model="hired_date" type="date" />

            <flux:button type="submit" variant="primary">Update User</flux:button>
    </form>
    @if (session('status'))
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show"
            class="p-3  text-white rounded shadow transition-opacity duration-1000" x-transition.opacity
            wire:key="{{ now() }}">
            {{ session('status') }}
        </div>
    @endif
</div>