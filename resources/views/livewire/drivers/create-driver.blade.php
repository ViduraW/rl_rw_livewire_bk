<?php

use Livewire\Volt\Component;
use App\Models\User;
use App\Models\UserMeta;
use Illuminate\Validation\Rule as ValidationRule;
use Livewire\WithFileUploads;
use App\Traits\ImageUploadTrait;
use Illuminate\Support\Facades\Password;

new class extends Component {
    use WithFileUploads;
    use ImageUploadTrait;

    public string $name = '';
    public string $last_name = '';
    public string $email = '';
    //public string $password = '';
    public string $role = 'driver'; // driver
    public string $phone_number = '';
    public string $address = '';

    // Driver fields
    public string $license_number = '';
    public ?string $license_expiry = null;
    public $license_front_image;
    public $license_back_image;

    // Staff fields
    public string $position = '';
    public ?string $hired_date = null;

    // Super Admin fields
    public bool $super_admin = false;

    public function rules()
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],

            // Unique email validation
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:6'],
            'phone_number' => ['nullable', 'string'],
            // 'role' => ['required', ValidationRule::in(['admin', 'staff', 'driver', 'user'])],
            'address' => ['nullable', 'string'],

            // Validation based on role
            'license_number' => ['nullable', 'string', 'required_if:role,driver'],
            'license_expiry' => ['nullable', 'date', 'required_if:role,driver'],
            'hired_date' => ['nullable', 'date', 'required_if:role,staff'],
            'license_front_image' => ['required', 'image', 'max:2048'],
            'license_back_image' => ['required', 'image', 'max:2048'],
            'super_admin' => ['boolean'],
        ];
    }

    public function submit()
    {
        //  $this->validate();
        $license_front_path = $this->license_front_image ? $this->saveDriverLicenseImage($this->license_front_image) : null;
        $license_back_path = $this->license_back_image ? $this->saveDriverLicenseImage($this->license_back_image) : null;
        // dd($license_front_path);

        $user = User::create([
            'name' => $this->name,
            'last_name' => $this->last_name,
            'email' => $this->email,
            'password' => Hash::make(Str::random(16)), // secure temp password
            'role' => $this->role,
        ]);

        // Insert additional data into user_meta
        UserMeta::create([
            'user_id' => $user->id,
            'phone_number' => $this->phone_number,
            'address' => $this->address,
            'license_number' => $this->role === 'driver' ? $this->license_number : null,
            'license_expiry' => $this->role === 'driver' ? $this->license_expiry : null,
            'license_front' => $this->role === 'driver' ? $license_front_path : null,
            'license_back' => $this->role === 'driver' ? $license_back_path : null,
            'position' => $this->role === 'staff' || 'admin' ? $this->position : null,
            'hired_date' => $this->role === 'staff' || 'admin' ? $this->hired_date : null,
            'super_admin' => $this->role === 'admin' ? $this->super_admin : false,
        ]);

        Password::sendResetLink(['email' => $user->email]);

        session()->flash('status', 'Driver Created successfully.');
        $this->reset();
        // return redirect(route('drivers.index'));
    }
}; ?>

<div>
    <form wire:submit.prevent="submit">
        <div class="gap-6 md:grid-cols-2 p-4 bg-yellow-500 ">
            <div class="col-span-6 sm:col-span-3 dark:text-black">
                <h2 class="text-xl font-semibold">Create Driver</h2>
                <p class="">Create a new driver</p>
            </div>
        </div>
        <div class="grid gap-6 md:grid-cols-2 p-4">
            <flux:input wire:model="name" :label="__('First Name')" type="text" />
            <flux:input wire:model="last_name" :label="__('Last Name')" type="text" />
            <flux:input wire:model="email" :label="__('Email')" type="email" />
            {{-- <flux:input wire:model="password" :label="__('Password')" type="password" /> --}}
            {{-- <flux:input wire:model="role" :label="__('Role')" type="text" value="driver" disabled /> --}}

            <flux:input wire:model="phone_number" :label="__('Phone Number')" type="text" />
            <flux:input wire:model="address" :label="__('Address')" type="text" />
        </div>

        <div class="grid gap-6 mb-6 md:grid-cols-2 p-4">
            <div class="grid col-span-2 gap-2">
                <flux:label class=" mt-6">{{ __('Licenses Details') }}</flux:label>
                <flux:separator />
            </div>

            <flux:input wire:model="license_number" :label="__('License Number')" type="text" />
            <flux:input wire:model="license_expiry" :label="__('License Expiry')" type="date" />

            {{-- <flux:input wire:model="hired_date" :label="__('Hired Date')" type="date" /> --}}

            <div class="grid gap-6 mb-6 md:grid-cols-2 p-4">
                <div class="flex flex-col gap-2 ">
                    <flux:input type="file" wire:model="license_front_image" class="gap-4"
                        label="License Front Image" />

                    @if ($license_front_image)
                        <flux:avatar.group>
                            <flux:avatar class="w-56 h-36">
                                <img src="{{ $license_front_image->temporaryUrl() }}"
                                    class="w-full h-full object-cover" />
                            </flux:avatar>
                        </flux:avatar.group>
                    @endif
                </div>

                <div class="flex flex-col gap-2 ">
                    <flux:input type="file" wire:model="license_back_image" class="gap-4"
                        label="License Back Image" />

                    @if ($license_back_image)
                        <flux:avatar.group>
                            <flux:avatar class="w-56 h-36">
                                <img src="{{ $license_back_image->temporaryUrl() }}"
                                    class="w-full h-full object-cover" />
                            </flux:avatar>
                        </flux:avatar.group>
                    @endif
                </div>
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
        <div class="flex gap-6 mb-6 p-4 place-items-end justify-end" x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)"
            x-show="show" x-transition.opacity>
            <x-alert title="Success Message!" positive rounded="lg">
                {{ session('status') }}`
            </x-alert>
        </div>
    @endif

</div>
