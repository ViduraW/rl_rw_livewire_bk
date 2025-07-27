<?php

use Livewire\Volt\Component;
use App\Models\Agreement;
use Livewire\WithPagination;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Log;
use Illuminate\Auth\Access\AuthorizationException;

new class extends Component {
    use WithPagination;

    public $search = '';
    public $selectedAgreement;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    #[On('delete-agreement-old')]
    public function deleteAgreementOld($id)
    {
        $id = $id['id'] ?? null;
        Log::info('Parent delete Agreement called ' . $id);
        // Validate the ID
        if (!is_numeric($id) || $id <= 0) {
            Log::error('Invalid ID provided for deletion: ' . $id);
            return;
        }

        $agreement = Agreement::find($id);
        // Perform the deletion logic here
        try {
            $this->authorize('delete', $agreement);
        } catch (AuthorizationException $e) {
            $this->dispatch('notify', [
                'title' => 'Access Denied',
                'message' => 'You are not authorized to perform this action.',
                'icon' => 'error',
            ]);

            Flux::modal('delete-modal')->close();
            dd('Authorization failed: ' . $e->getMessage());
            return;
        }

        $agreement = Agreement::findOrFail($id);
        //$this->authorize('delete', $agreement);
        $agreement->delete();

        $this->dispatch('showSuccessDelete', show: true, message: 'Agreement deleted successfully!');
    }

    #[On('deleteAgreement')]
    public function deleteAgreement($id)
    {
        $agreement = Agreement::findOrFail($id);
        $this->authorize('delete', $agreement);
        $agreement->delete();
    }

    #[On('cancelAgreementConfirmed')]
    public function cancelAgreementConfirmed($id)
    {
        $agreement = Agreement::findOrFail($id);
        $this->authorize('update', $agreement);
        $agreement->cancelled = 1;
        $agreement->save();
    }

    public function generate($agreement)
    {
        //dd($agreement['id']);
        $this->selectedAgreement = $agreement['id'];
        Flux::modal('generate-modal')->show();
    }

    public function agreementPDF($agreement)
    {
        //dd($agreement);
        $agreementData = Agreement::find($agreement);
        $data = [
            'agreement' => $agreementData,
        ];

        $pdf = Pdf::loadView('aggrements.agreement-form', $data);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->stream();
        }, 'ContractCN' . ($agreement['id'] ?? 'unknown') . 'DID' . ($agreement['user_id'] ?? 'unknown') . '.pdf');
    }

    public function agreementDDRPDF($agreement)
    {
        $agreementData = Agreement::find($agreement);
        $data = [
            'agreement' => $agreementData,
        ];

        info('Generating DDR for:', $agreementData->toArray());
        $pdf = Pdf::loadView('aggrements.ddr-form', $data);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->stream();
        }, 'DdrCN' . ($agreementData->id ?? 'unknown') . 'DID' . ($agreementData->user_id ?? 'unknown') . '.pdf');
    }

    public function handleOnClose()
    {
        $this->dispatch('alertClosed');
    }

    public function with(): array
    {
        return [
            'agreements' => Agreement::where('id', 'like', '%' . $this->search . '%')->paginate(10),
        ];
    }
}; ?>

<div class="flex h-full w-full flex-col gap-4">
    <!-- Filter Section: Fixed height -->
    <div class="relative p-6 rounded-xl border border-neutral-200 dark:border-neutral-700">
        <!-- Filter Form -->
        <div class="flex justify-between items-center mb-4">
            <div class="col-span-6 sm:col-span-3">
                <h2 class="text-xl font-semibold">Agreements</h2>
                <p>A list of all the agreements created by users</p>
            </div>

            <div class="flex justify-between items-center mb-4">
                <div class="col-span-6 sm:col-span-3 pr-4">
                    <flux:button icon="plus" variant="primary" href="{{ route('agreements.create') }}">Add New
                        Agreement
                    </flux:button>
                </div>
                <div class="col-span-6 sm:col-span-3">
                    <flux:input placeholder="Search..." icon="magnifying-glass" kbd="⌘K"
                        wire:model.live="search" />
                </div>
            </div>
        </div>
    </div>

    <!-- Responsive Table Section: Takes remaining height -->
    <div class="flex-1 overflow-auto">
        <div class="relative p-6 rounded-xl border border-neutral-200 dark:border-neutral-700 h-full">
            <table class="w-full rounded-md border-gray-300" wire:loading.class="opacity-50">
                <thead>
                    <tr class="bg-zinc-800/5 text-gray-700 text-left dark:text-white">
                        <th class="border-b border-gray-300 px-4 py-2">ID</th>
                        <th class="border-b border-gray-300 px-4 py-2">Type</th>
                        <th class="border-b border-gray-300 px-4 py-2">Agreement Date</th>
                        <th class="border-b border-gray-300 px-4 py-2">Vehicle</th>
                        <th class="border-b border-gray-300 px-4 py-2">Car Reg</th>
                        <th class="border-b border-gray-300 px-4 py-2">Driver</th>
                        <th class="border-b border-gray-300 px-4 py-2">Status</th>
                        <th class="border-b border-gray-300 px-4 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($agreements as $agreement)
                        <tr class="hover:bg-zinc-800/5 dark:hover:bg-white/10 text-gray-900 dark:text-white ">
                            <td class="border-b border-gray-300 px-4 py-3 font-medium">{{ $agreement->id }}</td>
                            <td class="border-b border-gray-300 px-4 py-3 ">
                                {{ $agreement->agreement_type == 'rideagree' ? 'RideShare Rental Agreement' : '-' }}
                            </td>
                            <td class="border-b border-gray-300 px-4 py-3 ">{{ $agreement->agreement_date }}</td>
                            <td class="border-b border-gray-300 px-4 py-3 ">
                                {{ $agreement->vehicle->brand . ' ' . $agreement->vehicle->model . ' ' . $agreement->vehicle->made_year }}
                            </td>
                            <td class="border-b border-gray-300 px-4 py-3 ">{{ $agreement->vehicle->reg_number }}</td>
                            <td class="border-b border-gray-300 px-4 py-3 ">{{ $agreement->user->name }}</td>
                            <td class="border-b border-gray-300 px-4 py-3 ">
                                @if ($agreement->cancelled == 1)
                                    <flux:badge color="red">Cancelled</flux:badge>
                                @else
                                    <flux:badge color="green">Active</flux:badge>
                                @endif
                            </td>
                            <td class="border-b border-gray-300 px-4 py-3">
                                <div>
                                    <flux:dropdown>
                                        <flux:button icon="ellipsis-vertical" class="border-0" />
                                        <flux:menu>
                                            <flux:menu.item icon="printer" wire:click="generate({{ $agreement }})">
                                                Generate PDF
                                            </flux:menu.item>

                                            <flux:tooltip gap="10" position="left">
                                                <flux:menu.item
                                                    :disabled="optional($agreement-> vehicleassignment)->status === 'out' ? true : false"
                                                    class="!text-orange-600 hover:!bg-orange-50 dark:hover:!bg-orange-900/30"
                                                    icon="no-symbol" icon-class="!fill-orange-600"
                                                    wire:click="$dispatch('openActionModal', {
                                                            title: 'Cancel Agreement?',
                                                            message: 'Are you sure you want to cancel this agreement?',
                                                            action: 'cancelAgreementConfirmed',
                                                            itemId: {{ $agreement->id }},
                                                            policy: 'update',
                                                            modelClass: '{{ str_replace('\\', '\\\\', \App\Models\Agreement::class) }}'
                                                        })">
                                                    Cancel
                                                </flux:menu.item>
                                                @if (optional($agreement->vehicleassignment)->status === 'out')
                                                    <flux:tooltip.content>
                                                        This vehicle is already out
                                                    </flux:tooltip.content>
                                                @endif

                                            </flux:tooltip>
                                            <flux:menu.item
                                                class="!text-red-600 hover:!bg-red-50 dark:hover:!bg-red-900/30"
                                                icon="trash" icon-class="!fill-red-600" kbd="⌘⌫"
                                                wire:click="$dispatch('openActionModal', { title: 'Delete Agreement', message: 'Are you sure you want to delete this agreement?', action: 'deleteAgreement', itemId: {{ $agreement->id }},  policy: 'delete' , modelClass: '{{ str_replace('\\', '\\\\', \App\Models\Agreement::class) }}'})">
                                                Delete
                                            </flux:menu.item>
                                        </flux:menu>
                                    </flux:dropdown>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div>
                {{ $agreements->links() }}
            </div>
        </div>
    </div>

    <div>
        <flux:modal name="generate-modal" class="w-full " :dismissible="false"
            x-on:close="$wire.call('handleOnClose')">
            <div class="flex flex-col items-center justify-center p-6 space-y-6">
                <div class="flex items-center justify-center">
                    <lord-icon src="https://cdn.lordicon.com/fjvfsqea.json" trigger="in" colors="primary:#109121"
                        style="width:150px;height:150px">
                    </lord-icon>
                </div>
                <div class="text-center">
                    <flux:heading size="xl">Generate PDF</flux:heading>
                </div>

                <div class="flex items-center justify-center gap-2">
                    <flux:spacer />

                    <flux:modal.close>
                        <flux:button variant="ghost">Close</flux:button>
                    </flux:modal.close>

                    <flux:button wire:click="agreementPDF({{ $selectedAgreement }})" class="bg-black" spinner>Generate
                        Agreement
                    </flux:button>
                    <div wire:loading wire:target="agreementPDF">

                        <span>
                            <lord-icon class="mt-1" src="https://cdn.lordicon.com/fjvfsqea.json" trigger="loop"
                                delay="500" state="morph-check-in-1" colors="primary:#109121"></lord-icon>
                        </span>
                    </div>

                    <flux:button wire:click="agreementDDRPDF({{ $selectedAgreement }})" class="bg-black" spinner>
                        Generate
                        DDR
                    </flux:button>
                    <div wire:loading wire:target="generateDdr">

                        <span>
                            <lord-icon clas s="mt-1" src="https://cdn.lordicon.com/fjvfsqea.json" trigger="loop"
                                delay="500" state="morph-check-in-1" colors="primary:#109121"></lord-icon>
                        </span>
                    </div>
                </div>
            </div>
        </flux:modal>

    </div>


    @push('modals')
        <livewire:alert.confirm-delete-modal />
        <livewire:alert.confirm-action-modal />
        <livewire:alert.notify-banner />
        <livewire:alert.dialog-box />
    @endpush
</div>
