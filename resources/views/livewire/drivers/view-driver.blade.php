<?php

use Livewire\Volt\Component;
use App\Models\User;
use Livewire\WithPagination;

new class extends Component {
    public $activeTab = 'overview';
    public User $driver;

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
        $this->hired_date = $driver->meta->hired_date;
        $this->license_front = $driver->meta->license_front;
        $this->license_back = $driver->meta->license_back;
    }
}; ?>

<div class="flex h-full w-full flex-col gap-4">
    {{-- {{ dd($driver->agreements) }} --}}
    <!-- Filter Section: Fixed height -->
    <div class="relative p-6 rounded-xl border border-neutral-200 dark:border-neutral-700">

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="flex gap-4">
                <div>
                    <flux:avatar class="w-56 h-36">
                        <img src="{{ $driver->meta->license_front ? route('driver-license', $driver->meta->license_front) : asset('images/default-licen-f.png') }}"
                            class="w-full h-full object-cover" />
                    </flux:avatar>
                </div>
                <div>
                    <flux:avatar class="w-56 h-36">
                        <img src="{{ $driver->meta->license_back ? route('driver-license', $driver->meta->license_back) : asset('images/default-licen-b.png') }}"
                            class="w-full h-full object-cover" />
                    </flux:avatar>
                </div>
            </div>





            <!-- Driver Details Column -->
            <div class="pl-6">
                <h2 class="text-xl font-semibold">Driver Details</h2>
                <p>All user related details</p>
                <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-2 w-full">

                    <div class="w-full"><span class="font-medium pr-4">Name:</span> {{ $driver->name ?? '' }}</div>
                    <div class="w-full"><span class="font-medium pr-4">Email:</span> {{ $driver->email ?? '' }}</div>
                    <div class="w-full"><span class="font-medium pr-4">Phone:</span>
                        {{ $driver->meta->phone_number ?? '' }}
                    </div>
                    <div class="w-full"><span class="font-medium pr-4">License Number:</span>
                        {{ $driver->meta->license_number ?? '' }}</div>

                </div>
            </div>

            <div class="grid auto-rows-min gap-6 lg:grid-cols-2 mt-4">

            </div>

        </div>
    </div>

    <!-- Responsive Table Section: Takes remaining height -->
    <div class="flex-1 overflow-auto">
        <div class="relative  rounded-xl border border-neutral-200 dark:border-neutral-700 h-full">
            <div x-data="{ tab: @entangle('activeTab') }" class="container mx-auto  p-6 ">
                <!-- Mobile Dropdown -->
                <div class="sm:hidden mb-4">
                    <label for="tabs" class="sr-only">Select a tab</label>
                    <select id="tabs" x-model="tab"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                        <option value="overview">overview</option>
                        <option value="agreements">Agreements</option>
                        <option value="inoutreport">In Out Reports</option>
                        {{-- <option value="invoice">Invoice</option> --}}
                    </select>
                </div>

                <!-- Tabs for Desktop -->
                <ul
                    class="hidden sm:flex text-sm font-medium text-center text-gray-500 rounded-lg shadow-sm dark:text-gray-400 mb-6">
                    <li class="w-full">

                        <button @click="tab = 'overview'"
                            :class="tab === 'overview' ? 'text-white bg-zinc-800 rounded-lg hover:bg-zinc-700' :
                                'bg-white hover:bg-gray-50'"
                            class="inline-block w-full p-4 border border-gray-200 rounded-s-lg focus:outline-none ">Overview</button>

                    </li>
                    <li class="w-full">
                        <button @click="tab = 'agreements'"
                            :class="tab === 'agreements' ? 'text-white bg-zinc-800 rounded-lg hover:bg-zinc-700' :
                                'bg-white hover:bg-gray-50'"
                            class="inline-block w-full p-4 border-t border-b border-gray-200 focus:outline-none ">Agreements</button>
                    </li>
                    <li class="w-full">
                        <button @click="tab = 'inoutreport'"
                            :class="tab === 'inoutreport' ? 'text-white bg-zinc-800 rounded-lg hover:bg-zinc-700' :
                                'bg-white hover:bg-gray-50'"
                            class="inline-block w-full p-4 border-t border-b border-gray-200 focus:outline-none">In Out
                            Reports</button>
                    </li>

                </ul>

                <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl">
                    <div x-show="tab === 'overview'">
                        <flux:separator variant="subtle" text="Overview" />
                        <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-2 w-full p-6 gap-4">
                            <div class="w-full"><span class="font-medium pr-4">First Name:</span>
                                {{ $driver->name ?? '' }}
                            </div>
                            <div class="w-full"><span class="font-medium pr-4">Last Name:</span>
                                {{ $driver->last_name ?? '' }}
                            </div>
                            <div class="w-full"><span class="font-medium pr-4">Email:</span> {{ $driver->email ?? '' }}
                            </div>
                            <div class="w-full"><span class="font-medium pr-4">Phone:</span>
                                {{ $driver->meta->phone_number ?? '' }}</div>
                            <div class="w-full"><span class="font-medium pr-4">Address:</span>
                                {{ $driver->meta->address ?? '' }}</div>
                            <div class="w-full"><span class="font-medium pr-4">ABN:</span>
                                {{ $driver->meta->abn ?? '' }}</div>
                            <div class="w-full"><span class="font-medium pr-4">License Number:</span>
                                {{ $driver->meta->license_number ?? '' }}</div>
                            <div class="w-full"><span class="font-medium pr-4">License Expiry:</span>
                                {{ $driver->meta->license_expiry ?? '' }}</div>
                            <div class="w-full"><span class="font-medium pr-4">Position:</span>
                                {{ $driver->meta->position ?? '' }}</div>
                            <div class="w-full"><span class="font-medium pr-4">Hired Date:</span>
                                {{ $driver->meta->hired_date ?? '' }}</div>
                            <div class="w-full"><span class="font-medium pr-4">Super Admin:</span>
                                {{ $driver->meta->super_admin ? 'Yes' : 'No' }}</div>
                            <div class="w-full"><span class="font-medium pr-4">Meta Created At:</span>
                                {{ $driver->meta->created_at ?? '' }}</div>
                            <div class="w-full"><span class="font-medium pr-4">Meta Updated At:</span>
                                {{ $driver->meta->updated_at ?? '' }}</div>
                        </div>

                    </div>

                    <div x-show="tab === 'agreements'" x-cloak>
                        <flux:separator variant="subtle" text="Agreements" />
                        <div class="grid auto-rows-min gap-4  mt-4">
                            <!-- Responsive Table -->
                            <div class="overflow-x-auto">
                                <div class="mx-auto m-6 mb-4 rounded-md shadow-lg  ">
                                    <table class="w-full rounded-md border-gray-300" wire:loading.class="opacity-50">
                                        <thead>
                                            <tr class="bg-zinc-800/5 text-gray-700 text-left dark:text-white">
                                                <th class="border-b border-gray-300 px-4 py-2">Agreement ID</th>
                                                <th class="border-b border-gray-300 px-4 py-2">Type</th>
                                                <th class="border-b border-gray-300 px-4 py-2">Car Make</th>
                                                <th class="border-b border-gray-300 px-4 py-2">Model</th>
                                                <th class="border-b border-gray-300 px-4 py-2">Car Reg</th>
                                                <th class="border-b border-gray-300 px-4 py-2">Staff</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($driver->agreements as $agreement)
                                                <tr
                                                    class="hover:bg-zinc-800/5 dark:hover:bg-white/10 text-gray-900 dark:text-white">
                                                    <td class="border-b border-gray-300 px-4 py-3 font-medium ">
                                                        {{ $agreement->id }}</td>
                                                    <td class="border-b border-gray-300 px-4 py-3 ">
                                                        {{ $agreement->agreement_type == 'rideagree' ? 'RideShare Rental Agreement' : '-' }}
                                                    </td>
                                                    <td class="border-b border-gray-300 px-4 py-3 ">
                                                        {{ $agreement->vehicle->brand }}</td>
                                                    <td class="border-b border-gray-300 px-4 py-3 ">
                                                        {{ $agreement->vehicle->model }}</td>
                                                    <td class="border-b border-gray-300 px-4 py-3 ">
                                                        {{ $agreement->vehicle->reg_number }}</td>
                                                    <td class="border-b border-gray-300 px-4 py-3 ">
                                                        {{ $agreement->user->name }} {{ $agreement->user->last_name }}
                                                    </td>

                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <div>
                                    {{-- {{ $driver->agreements->links() }} --}}
                                </div>
                            </div>
                        </div>


                    </div>

                    <div x-show="tab === 'inoutreport'" x-cloak>
                        <flux:separator variant="subtle" text="In / Out Report" />

                        <div class="grid auto-rows-min gap-4  mt-4">
                            <!-- Responsive Table -->
                            <div class="overflow-x-auto">
                                <div class="mx-auto m-6 mb-4 rounded-md shadow-lg  ">
                                    <table class="w-full rounded-md border-gray-300" wire:loading.class="opacity-50">
                                        <thead>
                                            <tr class="bg-zinc-800/5 text-gray-700 text-left dark:text-white">
                                                <th class="border-b border-gray-300 px-4 py-2">ID</th>
                                                <th class="border-b border-gray-300 px-4 py-2">Vehicle</th>
                                                <th class="border-b border-gray-300 px-4 py-2">Status</th>
                                                <th class="border-b border-gray-300 px-4 py-2">Out Date & Time</th>
                                                <th class="border-b border-gray-300 px-4 py-2">Out Odometer</th>
                                                <th class="border-b border-gray-300 px-4 py-2">In Date & Time</th>
                                                <th class="border-b border-gray-300 px-4 py-2">In Odometer</th>

                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($driver->vehicle_assignments as $assignment)
                                                <tr
                                                    class="hover:bg-zinc-800/5 dark:hover:bg-white/10 text-gray-900 dark:text-white">
                                                    <td class="border-b border-gray-300 px-4 py-3 font-medium ">
                                                        {{ $assignment->id }}</td>
                                                    <td class="border-b border-gray-300 px-4 py-3 ">
                                                        {{ $assignment->vehicle->reg_number }}</td>
                                                    <td class="border-b border-gray-300 px-4 py-3 ">
                                                        <div class="flex items-center">
                                                            @if ($assignment->status === 'in')
                                                                <flux:badge variant="solid" color="amber">
                                                                    {{ ucfirst($assignment->status) }}
                                                                </flux:badge>
                                                            @elseif ($assignment->status === 'out')
                                                                <flux:badge variant="solid" color="emerald">
                                                                    {{ ucfirst($assignment->status) }}
                                                                </flux:badge>
                                                            @else
                                                                <flux:badge variant="solid" color="gray">
                                                                    {{ ucfirst($assignment->status) }}
                                                                </flux:badge>
                                                            @endif
                                                        </div>
                                                    </td>
                                                    <td class="border-b border-gray-300 px-4 py-3 ">
                                                        {{ $assignment->issued_datetime }}</td>
                                                    <td class="border-b border-gray-300 px-4 py-3 ">
                                                        {{ $assignment->out_odometer }}</td>
                                                    <td class="border-b border-gray-300 px-4 py-3 ">
                                                        {{ $assignment->returned_datetime ? '' : 'Not Returned' }}</td>
                                                    <td class="border-b border-gray-300 px-4 py-3 ">
                                                        {{ $assignment->in_odometer ? '' : 'Not Returned' }}</td>

                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <div>
                                    {{-- {{ $driver->agreements->links() }} --}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>


        </div>
    </div>
</div>
