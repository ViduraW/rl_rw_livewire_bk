<x-layouts.app title="Drivers">
    <div class="flex h-full w-full flex-col gap-2">
        <!-- Filter Section: Fixed height -->
        <div class="relative p-4 rounded-xl border border-neutral-200 dark:border-neutral-700">
            <!-- Filter Form -->
            <div class="flex justify-between items-center mb-4">
                <div class="col-span-6 sm:col-span-3">
                    <h2 class="text-xl font-semibold">Drivers</h2>
                    <p class="">A list of all the drivers in your account including their name, title, email,
                        and
                        role.</p>
                </div>

                <div class="flex justify-between items-center ">
                    <div class="col-span-6 sm:col-span-3 pr-4">
                        <flux:button icon="plus" variant="primary" href="{{ route('drivers.create') }}">Add
                            Driver
                        </flux:button>
                    </div>
                </div>
            </div>
        </div>
            <livewire:tables.drivers.driver-table />
    </div>
</x-layouts.app>
