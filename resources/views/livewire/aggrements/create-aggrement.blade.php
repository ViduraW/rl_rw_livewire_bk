<?php

use Livewire\Volt\Component;
use App\Models\Agreement;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Barryvdh\DomPDF\Facade\Pdf;

new class extends Component {
    public $activeTab = 'agreement';
    public $agreement = null;

    public ?int $vehicle_id = null;
    public ?int $driver_id = null;
    public string $agreement_date = '';
    public string $agreement_type = 'rideagree';
    public bool $cancelled = false;
    // public bool $uploaded = false;
    public string $deposit_paid = '';
    public string $remarks = '';
    public ?float $weekly_rental_cost = null;
    public string $rental_option = '';
    public string $minimum_term = '';
    public string $handbacknotice = '';
    public string $authorised_driver = '';
    public string $authorised_driver_license = '';
    public ?string $date_of_first_payment = null;
    public string $frequency = '';
    public string $number_of_payments = '';
    public string $stop_payment_after = '';
    public bool $accident_replacement = false;
    public bool $cash = false;
    public bool $ddr = false;
    public bool $eftpos = false;
    public bool $bank_transfer = false;
    public string $payment_notes = '';
    public bool $no_inspection_report = false;
    public bool $no_vehicle_rego = false;
    public bool $rent_to_own_duration = false;

    public string $first_amount = '';
    public string $regular_amount = '';
    public string $financial_institution = '';
    public string $branch = '';
    public string $account_name = '';
    public string $bsb = '';
    public string $account_number = '';
    public string $final_insurance_document = '';
    public string $inspection_report = '';
    public string $vehicle_rego = '';
    public bool $documents_filled_signed_ridelender = false;
    public string $documents_filled_signed_ridelender_note = '';
    public bool $entered_into_payway = false;
    public bool $ddr_filled_signed = false;
    public bool $bond_paid = false;
    public string $payment_details_note = '';

    public $signatures = [
        'renter_signature' => null,
        'staff_signature' => null,
        'auth_driver_signature' => null,
        'extra_ddr_signature' => null,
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

    public function rules()
    {
        return [
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'driver_id' => ['required', 'exists:users,id'],
            'agreement_date' => ['required', 'date'],
            // 'agreement_type' => ['nullable', 'string'],
            'weekly_rental_cost' => ['required', 'numeric', 'min:0'],
            'rental_option' => ['required', 'string'],
            'minimum_term' => ['nullable', 'string', 'max:255'],
            'handbacknotice' => ['nullable', 'string', 'max:255'],
            'authorised_driver' => ['nullable', 'string', 'max:255'],
            'authorised_driver_license' => ['nullable', 'string', 'max:255'],
            'date_of_first_payment' => ['required', 'date'],
            'frequency' => ['required', 'string'],
            'number_of_payments' => ['required', 'string', 'max:255'],
            'stop_payment_after' => ['required_if:number_of_payments,stop_after', 'string', 'max:255'],
            'first_amount' => ['required', 'numeric', 'min:0'],
            'regular_amount' => ['required', 'numeric', 'min:0'],
            'financial_institution' => ['nullable', 'string', 'max:255'],
            'branch' => ['nullable', 'string', 'max:255'],
            'account_name' => ['nullable', 'string', 'max:255'],
            'bsb' => ['nullable', 'string', 'max:255'],
            'account_number' => ['nullable', 'string', 'max:255'],
            'final_insurance_document' => ['required', 'string'],
            'inspection_report' => ['required', 'string'],
            'vehicle_rego' => ['required', 'string'],
            'documents_filled_signed_ridelender' => ['nullable', 'boolean'],
            'documents_filled_signed_ridelender_note' => ['nullable', 'string', 'max:255'],
            'entered_into_payway' => ['nullable', 'boolean'],
            'ddr_filled_signed' => ['nullable', 'boolean'],
            'bond_paid' => ['nullable', 'boolean'],
            'payment_details_note' => ['nullable', 'string', 'max:255'],
            'signatures.renter_signature' => ['required'],
            'signatures.staff_signature' => ['required'],
            'remarks' => ['nullable', 'string', 'max:100'],
        ];
    }

    public function messages()
    {
        return [
            'stop_payment_after.required_if' => 'Stop payment after is required when number of payments is Stop After.',
            'signatures.renter_signature.required' => 'Renter signature is required.',
            'signatures.staff_signature.required' => 'Staff signature is required.',
        ];
    }

    public function onChangeRentalOption($agreementType)
    {
        info('Setting weekly rental cost for agreement type: ' . (string) $agreementType);
        if ($agreementType === 'shortfixedterm700kms') {
            $this->minimum_term = '42 days';
            $this->handbacknotice = '7 days';
        } elseif ($agreementType === 'shortfixedterm1050kms') {
            $this->minimum_term = '42 days';
            $this->handbacknotice = '14 days';
        } elseif ($agreementType === 'longfixedterm') {
            $this->minimum_term = '100 days';
            $this->handbacknotice = '14 days';
        } elseif ($agreementType === 'dailyterm') {
            $this->minimum_term = '7 days';
            $this->handbacknotice = '7 days';
        }
    }

    // Get Vehicleid
    // Method to update the selectedVehicle property when the event is emitted
    #[On('vehicleSelected')]
    public function vehicleSelected($vehicleId)
    {
        info('Get Vehicle : ' . $vehicleId);
        $this->vehicle_id = $vehicleId;
    }

    // Get Driverid
    // Method to update the selectedDriver property when the event is emitted
    #[On('driverSelected')]
    public function driverSelected($driverId)
    {
        info('Get Driver: ' . $driverId);
        $this->driver_id = $driverId;
    }

    #[On('alertClosed')]
    public function alertClosed()
    {
        info('Alert closed');
        $this->reset();
        $this->resetChildComponents();
        $this->activeTab = 'agreement';
    }

    public function resetChildComponents()
    {
        $this->dispatch('resetDriverSelection');
        $this->driver_id = null; // Reset vehicle selection

        $this->dispatch('resetVehicleSelection');
        $this->vehicle_id = null; // Reset driver selection
    }

    public function submit()
    {
        // Validate the form data
        info('Validating form data...');
        $this->validate();

        $agreement = Agreement::create([
            'vehicle_id' => $this->vehicle_id,
            'user_id' => $this->driver_id,
            'created_by' => Auth::id(),
            'agreement_date' => $this->agreement_date,
            'agreement_type' => $this->agreement_type,
            'rental_option' => $this->rental_option,
            'cancelled' => $this->cancelled,
            //'uploaded' => $this->uploaded,
            'weekly_rental_cost' => $this->weekly_rental_cost,
            'minimum_term' => $this->minimum_term,
            'handbacknotice' => $this->handbacknotice,
            'deposit_paid' => $this->deposit_paid,
            'remarks' => $this->remarks,
            'authorised_driver' => $this->authorised_driver,
            'authorised_driver_license' => $this->authorised_driver_license,
            'date_of_first_payment' => $this->date_of_first_payment,
            'frequency' => $this->frequency,
            'number_of_payments' => $this->number_of_payments,
            'first_amount' => $this->first_amount,
            'regular_amount' => $this->regular_amount,
            'financial_institution' => $this->financial_institution,
            'branch' => $this->branch,
            'account_name' => $this->account_name,
            'bsb' => $this->bsb,
            'account_number' => $this->account_number,
            'final_insurance_document' => $this->final_insurance_document,
            'inspection_report' => $this->inspection_report,
            'vehicle_rego' => $this->vehicle_rego,
            'documents_filled_signed_ridelender' => $this->documents_filled_signed_ridelender,
            'documents_filled_signed_ridelender_note' => $this->documents_filled_signed_ridelender_note,
            'entered_into_payway' => $this->entered_into_payway,
            'ddr_filled_signed' => $this->ddr_filled_signed,
            'accident_replacement' => $this->accident_replacement,
            'bond_paid' => $this->bond_paid,
            'cash' => $this->cash,
            'ddr' => $this->ddr,
            'eftpos' => $this->eftpos,
            'bank_transfer' => $this->bank_transfer,
            'payment_notes' => $this->payment_details_note,
            'renter_signature' => $this->signatures['renter_signature'],
            'staff_signature' => $this->signatures['staff_signature'],
            'auth_driver_signature' => $this->signatures['auth_driver_signature'],
            'extra_ddr_signature' => $this->signatures['extra_ddr_signature'],
        ]);
        $this->agreement = $agreement;
        info('Agreement created successfully:', $agreement->toArray());
        $this->dispatch('showSuccessAlert', message: 'Agreement created successfully!', agreement: $this->agreement);
    }

    public function mount()
    {
        $this->agreement_date = now()->format('Y-m-d');
    }

    //  #[On('generateAgreement')]
    public function GenerateAgreement()
    {
        info('Generating agreement for:', $this->agreement->toArray());
        //$this->dispatch('alertClosed');
    }

    // #[On('generateAgreement')]
    public function exportPDF()
    {
        //$this->agreementPDF();
        //$this->ddrPDF();
    }

    #[On('generateAgreement')]
    public function agreementPDF()
    {
        $data = [
            'agreement' => $this->agreement,
        ];

        $pdf = Pdf::loadView('aggrements.agreement-form', $data);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->stream();
        }, 'ContractCN' . $this->agreement->id . 'DID' . $this->agreement->user_id . '.pdf');
    }

    #[On('generateDDR')]
    public function agreementDDRPDF()
    {
        $data = [
            'agreement' => $this->agreement,
        ];

        info('Generating DDR for:', $this->agreement->toArray());
        $pdf = Pdf::loadView('aggrements.ddr-form', $data);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->stream();
        }, 'DdrCN' . $this->agreement->id . 'DID' . $this->agreement->user_id . '.pdf');
    }

    // #[On('generateAgreement')]
    public function generateAndReturnUrls()
    {
        $data = ['agreement' => $this->agreement];

        // Generate both PDFs
        $pdf1 = Pdf::loadView('aggrements.pdf-form', $data)->output();
        $pdf2 = Pdf::loadView('aggrements.pdf-form', $data)->output();

        // Save them to public storage
        $file1Path = 'agreements/contract_' . $this->agreement->id . '.pdf';
        $file2Path = 'agreements/ddr_' . $this->agreement->id . '.pdf';

        Storage::put('public/' . $file1Path, $pdf1);
        Storage::put('public/' . $file2Path, $pdf2);

        // Dispatch URLs to the frontend
        $this->dispatch('pdfsReady', [
            'contractUrl' => asset('storage/' . $file1Path),
            'ddrUrl' => asset('storage/' . $file2Path),
        ]);
    }
}; ?>


<div x-data="{ tab: @entangle('activeTab') }" class="container mx-auto  p-6">


    <!-- Mobile Dropdown -->
    <div class="sm:hidden mb-4">
        <label for="tabs" class="sr-only">Select a tab</label>
        <select id="tabs" x-model="tab"
            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
            <option value="agreement">agreement</option>
            <option value="ddr">DDR</option>
            <option value="checklist">Check List</option>
            {{-- <option value="invoice">Invoice</option> --}}
        </select>
    </div>

    <!-- Tabs for Desktop -->
    <ul
        class="hidden sm:flex text-sm font-medium text-center text-gray-500 rounded-lg shadow-sm dark:text-gray-400 mb-6">
        <li class="w-full">

            <button @click="tab = 'agreement'"
                :class="tab === 'agreement' ? 'text-white bg-zinc-800 rounded-lg hover:bg-zinc-700' :
                    'bg-white hover:bg-gray-50'"
                class="inline-block w-full p-4 border border-gray-200 rounded-s-lg focus:outline-none ">Agreement</button>

        </li>
        <li class="w-full">
            <button @click="tab = 'ddr'"
                :class="tab === 'ddr' ? 'text-white bg-zinc-800 rounded-lg hover:bg-zinc-700' : 'bg-white hover:bg-gray-50'"
                class="inline-block w-full p-4 border-t border-b border-gray-200 focus:outline-none ">DDR</button>
        </li>
        <li class="w-full">
            <button @click="tab = 'checklist'"
                :class="tab === 'checklist' ? 'text-white bg-zinc-800 rounded-lg hover:bg-zinc-700' :
                    'bg-white hover:bg-gray-50'"
                class="inline-block w-full p-4 border-t border-b border-gray-200 focus:outline-none">Check List</button>
        </li>
        {{-- <li class="w-full">
            <button @click="tab = 'invoice'"
                :class="tab === 'invoice' ? 'text-white bg-blue-600' : 'bg-white hover:bg-gray-50'"
                class="inline-block w-full p-4 border border-gray-200 rounded-e-lg focus:outline-none">Invoice</button>
        </li> --}}
    </ul>

    <form wire:submit.prevent="submit">
        <!-- Tab Panels -->
        <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl">
            <div x-show="tab === 'agreement'">
                <flux:separator variant="subtle" class="mb-6" text="Agreement Section" />
                <div class="grid auto-rows-min gap-6 lg:grid-cols-2 mt-4">
                    <div>
                        <x-select wire:model.lazy="driver_id" label="Select a Driver" placeholder="Select one Driver"
                            :async-data="route('available-drivers.search', ['foo' => 'bar'])" option-label="name_with_license" option-value="id" lazy />
                        <flux:error name="driver_id" />
                    </div>
                    <div>
                        <x-select wire:model.lazy="vehicle_id" label="Select a Vehicle" placeholder="Select one Vehicle"
                            :async-data="route('available-vehicles.search', ['foo' => 'bar'])" option-label="reg_brand" option-value="id" lazy />
                        <flux:error name="vehicle_id" />
                    </div>

                    <flux:input wire:model="agreement_date" :label="__('Agreement Date')" type="date" />

                    <flux:input value="RideShare Rental Agreement" readonly
                        class="border-none bg-transparent focus:ring-0" :label="__('Agreement Type')" />


                    <flux:input wire:model="weekly_rental_cost" :label="__('Weekly Rental Cost')" type="text" />

                    <flux:select wire:model.live="rental_option" :label="__('Rental Option')"
                        wire:change="onChangeRentalOption($event.target.value)" placeholder="To Be Selected">
                        <flux:select.option value="shortfixedterm700kms">Short fixed term (Limited 700KMs per week)
                        </flux:select.option>
                        <flux:select.option value="shortfixedterm1050kms">Short fixed term (Limited 1050KMs per week)
                        </flux:select.option>
                        <flux:select.option value="longfixedterm">Long fixed term (Unlimited KMs within 100KMs of CBD)
                        </flux:select.option>
                        <flux:select.option value="dailyterm">Daily term (Unlimited KMs within 100KMs of CBD)
                        </flux:select.option>
                    </flux:select>
                    <div>
                        <flux:label class="pr-4">Minimum Term</flux:label>
                        <flux:badge color="green">{{ $minimum_term }}</flux:badge>
                    </div>
                    <div>
                        <flux:label class="pr-4">Handback Notice</flux:label>
                        <flux:badge color="blue">{{ $handbacknotice }}</flux:badge>
                    </div>
                    <flux:input wire:model="deposit_paid" :label="__('Deposit Paid')" type="text" />
                    <div>
                        <div class="flex items-center gap-1">
                            <flux:label>Remarks
                            </flux:label>
                            <flux:tooltip toggleable>
                                <flux:button icon="information-circle" size="sm" variant="ghost" />
                                <flux:tooltip.content class="max-w-[20rem] space-y-2">
                                    <p>*Maximum character count is 100.</p>
                                </flux:tooltip.content>
                            </flux:tooltip>
                        </div>
                        <flux:textarea wire:model="remarks" />
                    </div>
                </div>
                <flux:label class=" mt-6">Authorised Driver</flux:label>
                <flux:separator />

                <div class="grid auto-rows-min gap-6 lg:grid-cols-2 mt-4">

                    <flux:input wire:model="authorised_driver" :label="__('Authorised Driver')" type="text" />
                    <flux:input wire:model="authorised_driver_license" :label="__('Driver License')" type="text" />
                </div>

                <div class="flex justify-end mt-4">
                    <flux:button @click="tab = 'ddr'">Next</flux:button>
                </div>
            </div>

            <div x-show="tab === 'ddr'" x-cloak>
                <flux:separator variant="subtle" class="mb-6" text="DDR Section" />
                <flux:label class=" mt-6">Part B - Schedule</flux:label>
                <flux:separator />
                <div class="grid auto-rows-min gap-4 lg:grid-cols-2 mt-4">
                    <flux:input wire:model="date_of_first_payment" :label="__('First Payment Date')" type="date" />
                </div>
                <div class="grid auto-rows-min gap-4 lg:grid-cols-2 mt-4">
                    <flux:radio.group wire:model="frequency" label="Payment Frequency">
                        <div
                            class="grid auto-rows-min gap-4 lg:grid-cols-2 mt-4 @if ($errors->get('frequency')) border border-red-500 rounded-md p-1 @endif">
                            <flux:radio value="weekly" label="Weekly" />
                            <flux:radio value="quarterly" label="Quarterly" />
                            <flux:radio value="fortnightly" label="Fortnightly" />
                            <flux:radio value="six-monthly " label="Six-monthly " />
                            <flux:radio value="monthly" label="Monthly" />
                            <flux:radio value="yearly" label="Yearly" />
                        </div>
                    </flux:radio.group>
                    <flux:radio.group wire:model="number_of_payments" label="Number of Payments">
                        <div
                            class="mt-4 @if ($errors->get('number_of_payments')) border border-red-500 rounded-md p-1 @endif">
                            <div class="grid auto-rows-min gap-4 lg:grid-cols-2 ">
                                <flux:radio value="continue_until_further_notice"
                                    label="Continue Until Further Notice" />
                            </div>
                            <div class="flex items-center mt-4 gap-1">
                                <flux:radio value="stop_after" label="Stop After" class="w-1/3" />

                                <div class="w-16">
                                    <flux:input wire:model="stop_payment_after" type="number" />
                                    <flux:error name="stop_payment_after" />
                                </div>
                                <flux:label class="">payments</flux:label>
                            </div>
                        </div>
                    </flux:radio.group>
                </div>
                <flux:label class=" mt-6">Part C - Payment Amount</flux:label>
                <flux:separator />
                <div class="grid auto-rows-min gap-4 lg:grid-cols-2 mt-4">
                    <flux:input icon="currency-dollar" wire:model="first_amount" :label="__('First Payment Amount')"
                        type="text" />
                    <flux:input icon="currency-dollar" wire:model="regular_amount"
                        :label="__('Regular Payment Amount')" type="text" />
                </div>
                <flux:label class=" mt-6">Part B - Cheque/Savings Account or Credit Card Authorization</flux:label>
                <flux:separator />
                <div class="grid auto-rows-min gap-4 lg:grid-cols-2 mt-4">
                    <flux:input wire:model="financial_institution" :label="__('Financial Institution')"
                        type="text" />
                    <flux:input wire:model="branch" :label="__('Branch')" type="text" />
                    <flux:input wire:model="account_name" :label="__('Account Name')" type="text" />
                    <flux:input wire:model="bsb" :label="__('BSB')" type="text" />
                    <flux:input wire:model="account_number" :label="__('Account Number')" type="text" />
                </div>

                <div class="flex justify-between mt-4">
                    <flux:button @click="tab = 'agreement'">Back</flux:button>
                    <flux:button @click="tab = 'checklist'">Next</flux:button>
                </div>
            </div>

            <div x-show="tab === 'checklist'" x-cloak>
                <flux:separator variant="subtle" text="Check List Section" />
                <flux:label class=" mt-6">Uber Website</flux:label>
                <flux:separator />
                <div class="mt-4">
                    <flux:radio.group wire:model="final_insurance_document">
                        <div
                            class="grid auto-rows-min gap-4 lg:grid-cols-2 mt-4 @if ($errors->get('final_insurance_document')) border border-red-500 rounded-md p-1 @endif">
                            <flux:radio value="available" label="Final Insurance Document" />
                        </div>
                        <flux:error name="final_insurance_document" />
                    </flux:radio.group>
                    <flux:radio.group wire:model="inspection_report">
                        <div
                            class="grid auto-rows-min gap-4 lg:grid-cols-2 mt-4 @if ($errors->get('inspection_report')) border border-red-500 rounded-md p-1 @endif">
                            <flux:radio value="available" label="Inspection Report" />
                            <flux:radio value="not_available" label="(N/A) UberEats Only" />
                        </div>
                        <flux:error name="inspection_report" />
                    </flux:radio.group>
                </div>
                <flux:radio.group wire:model="vehicle_rego">
                    <div
                        class="grid auto-rows-min gap-4 lg:grid-cols-2 mt-4 @if ($errors->get('vehicle_rego')) border border-red-500 rounded-md p-1 @endif">
                        <flux:radio value="available" label="Vehicle Rego" />
                        <flux:radio value="not_available" label="(N/A) Vehicle Rego" />
                    </div>
                    <flux:error name="vehicle_rego" />
                </flux:radio.group>
                <div class="grid auto-rows-min gap-4 lg:grid-cols-2 mt-4">
                    <flux:checkbox wire:model=" documents_filled_signed_ridelender"
                        :label="__('Documents filled in & signed on ridelender agreement')" />
                    <flux:input wire:model="documents_filled_signed_ridelender_note" placeholder="Notes"
                        type=" text" />
                </div>
                <flux:label class=" mt-6">Payment Details</flux:label>
                <flux:separator />
                <div class="grid auto-rows-min gap-4 lg:grid-cols-2 mt-4">
                    <flux:checkbox wire:model="entered_into_payway" :label="__('Entered into PayWay')" />
                    <flux:checkbox wire:model="ddr_filled_signed" :label="__('DDR Filled & Signed')" />
                    <flux:checkbox wire:model="bond_paid" :label="__('Bond Paid')" />
                    <flux:checkbox wire:model="accident_replacement" :label="__('Accident Replacement')" />

                </div>
                <div class="grid auto-rows-min gap-4 lg:grid-cols-2 mt-4">
                    <flux:checkbox wire:model="cash" :label="__('Cash')" />
                    <flux:checkbox wire:model="ddr" :label="__('DDR')" />
                    <flux:checkbox wire:model="eftpos" :label="__('EFTPOS')" />
                    <flux:checkbox wire:model="bank_transfer" :label="__('Bank Transfer')" />
                    <flux:textarea wire:model="payment_details_note" :label="__('Payment Notes')" />

                    {{--
                    <flux:input wire:model="renter_signature" :label="__('Renter Signature')" type="text" /> --}}
                </div>

                <flux:label class=" mt-6">Signatures</flux:label>
                <flux:separator />

                <div class="grid auto-rows-min gap-4 lg:grid-cols-2 mt-4">


                    <div>

                        <div class="flex flex-col gap-2">
                            <div class="flex flex-col">
                                <flux:modal.trigger name="renter_signature">
                                    <button type="button" @class([
                                        'relative items-center font-medium justify-center gap-2 whitespace-nowrap h-10 text-sm rounded-lg px-4 inline-flex',
                                        'hover:bg-zinc-50 dark:bg-zinc-700 dark:hover:bg-zinc-600/75',
                                        'border border-zinc-200 hover:border-zinc-200 border-b-zinc-300/80 dark:border-zinc-600 dark:hover:border-zinc-600',
                                        'shadow-xs dark:shadow-zinc-900/50:border-l-[1px]',
                                        'text-zinc-800 dark:text-white',
                                    ])>
                                        Renter Signature @if (!empty($signatures['renter_signature']))
                                            <span>
                                                <lord-icon class="mt-1" src="https://cdn.lordicon.com/lomfljuq.json"
                                                    trigger="loop" delay="3000" state="morph-check-in-1"
                                                    colors="primary:#109121"></lord-icon>
                                            </span>
                                        @endif
                                    </button>
                                </flux:modal.trigger>
                                <flux:error name="signatures.renter_signature" />
                            </div>

                            <div class="flex flex-col ">
                                <flux:modal.trigger name="staff_signature">
                                    <button type="button" @class([
                                        'relative items-center font-medium justify-center gap-2 whitespace-nowrap h-10 text-sm rounded-lg px-4 inline-flex',
                                        'hover:bg-zinc-50 dark:bg-zinc-700 dark:hover:bg-zinc-600/75',
                                        'border border-zinc-200 hover:border-zinc-200 border-b-zinc-300/80 dark:border-zinc-600 dark:hover:border-zinc-600',
                                        'shadow-xs dark:shadow-zinc-900/50:border-l-[1px]',
                                        'text-zinc-800 dark:text-white',
                                    ])>
                                        Staff Signature @if (!empty($signatures['staff_signature']))
                                            <span>
                                                <lord-icon class="mt-1" src="https://cdn.lordicon.com/lomfljuq.json"
                                                    trigger="loop" delay="3000" state="morph-check-in-1"
                                                    colors="primary:#109121"></lord-icon>
                                            </span>
                                        @endif
                                    </button>
                                </flux:modal.trigger>
                                <flux:error name="signatures.staff_signature" />
                            </div>
                        </div>


                        <flux:modal name="renter_signature" class=" max-w-none !important ">
                            <livewire:components.signature-pad wire:model.defer="signature"
                                signatureKey="renter_signature" path="signatures" :label="__('Renter Signature')" />
                        </flux:modal>

                        <flux:modal name="staff_signature" class=" max-w-none !important ">
                            <livewire:components.signature-pad wire:model.defer="signature"
                                signatureKey="staff_signature" path="signatures" :label="__('Staff Signature')" />
                        </flux:modal>

                    </div>

                    <div>
                        <div class="flex flex-col gap-2">
                            <flux:modal.trigger name="auth_driver_signature">
                                <button type="button" @class([
                                    'relative items-center font-medium justify-center gap-2 whitespace-nowrap h-10 text-sm rounded-lg px-4 inline-flex',
                                    'hover:bg-zinc-50 dark:bg-zinc-700 dark:hover:bg-zinc-600/75',
                                    'border border-zinc-200 hover:border-zinc-200 border-b-zinc-300/80 dark:border-zinc-600 dark:hover:border-zinc-600',
                                    'shadow-xs dark:shadow-zinc-900/50:border-l-[1px]',
                                    'text-zinc-800 dark:text-white',
                                ])>
                                    Auth Driver Signature @if (!empty($signatures['auth_driver_signature']))
                                        <span>
                                            <lord-icon class="mt-1" src="https://cdn.lordicon.com/lomfljuq.json"
                                                trigger="loop" delay="3000" state="morph-check-in-1"
                                                colors="primary:#109121"></lord-icon>
                                        </span>
                                    @endif
                                </button>
                            </flux:modal.trigger>

                            <flux:modal.trigger name="extra_ddr_signature">
                                <button type="button" @class([
                                    'relative items-center font-medium justify-center gap-2 whitespace-nowrap h-10 text-sm rounded-lg px-4 inline-flex',
                                    'hover:bg-zinc-50 dark:bg-zinc-700 dark:hover:bg-zinc-600/75',
                                    'border border-zinc-200 hover:border-zinc-200 border-b-zinc-300/80 dark:border-zinc-600 dark:hover:border-zinc-600',
                                    'shadow-xs dark:shadow-zinc-900/50:border-l-[1px]',
                                    'text-zinc-800 dark:text-white',
                                ])>
                                    Extra DDR Signature @if (!empty($signatures['extra_ddr_signature']))
                                        <span>
                                            <lord-icon class="mt-1" src="https://cdn.lordicon.com/lomfljuq.json"
                                                trigger="loop" delay="3000" state="morph-check-in-1"
                                                colors="primary:#109121"></lord-icon>
                                        </span>
                                    @endif
                                </button>
                            </flux:modal.trigger>
                        </div>

                        <flux:modal name="auth_driver_signature" class=" max-w-none !important ">
                            <livewire:components.signature-pad wire:model.defer="signature"
                                signatureKey="auth_driver_signature" path="signatures" :label="__('Auth Driver Signature')" />
                        </flux:modal>

                        <flux:modal name="extra_ddr_signature" class=" max-w-none !important ">
                            <livewire:components.signature-pad wire:model.defer="signature"
                                signatureKey="extra_ddr_signature" path="signatures" :label="__('Extra DDR Signature')" />
                        </flux:modal>
                    </div>
                </div>

                <div class="flex justify-between mt-4">
                    <flux:button @click="tab = 'ddr'">Back</flux:button>
                    <flux:button class="bg-zinc-800 hover:bg-zinc-700 force-white-text" type="submit" spinner>Submit
                    </flux:button>
                </div>
            </div>
        </div>

    </form>
</div>

<script>
    Livewire.on('pdfsReady', ({
        contractUrl,
        ddrUrl
    }) => {
        window.open(contractUrl, '_blank');
        window.open(ddrUrl, '_blank');
    });
</script>
