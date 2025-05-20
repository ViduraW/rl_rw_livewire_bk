<?php

use Livewire\Volt\Component;
use App\Models\Agreement;
use App\Models\Vehicle;
use App\Models\User;

new class extends Component {

    public $agreement = null;

    public function mount()
    {
        $this->agreement = Agreement::find(1);
    }

    public function render(): mixed
    {
        return view('livewire.test');
    }

}; ?>

<div>
    <div class="sub-section">
        <div class="grid-container-4">
            <div class="grid-item th-col">Contract Date</div>
            <div class="grid-item"> {{ \Carbon\Carbon::parse($agreement->created_at)->format('d-m-Y') }}</div>
            <div class="grid-item th-col">Contract Number</div>
            <div class="grid-item"> {{ $agreement->id }} </div>
        </div>
    </div>

    <div class="sub-section">
        <h3>Renter's Details</h3>
        <div class="grid-container-3 ">
            <div class="grid-item th-col">Renter's Name</div>
            <div class="grid-item"> {{ $agreement->user->name }}</div>
            <div class="grid-item th-col">Driver ID</div>
            <div class="grid-item"> {{ $agreement->user->id }}</div>
        </div>
        <div class="grid-container">
            <div class="grid-item th-col">Renter's Address</div>
            <div class="grid-item"> {{ $agreement->user->meta->address }}</div>
        </div>
        <div class="grid-container-4">
            <div class="grid-item th-col">Renter's Licence</div>
            <div class="grid-item"> {{ $agreement->user->meta->license_number }} </div>
            <div class="grid-item th-col">Licence Expiry Date</div>
            <div class="grid-item"> {{ \Carbon\Carbon::parse($agreement->user->licence_expiry_date)->format('d-m-Y') }}
            </div>
        </div>
        <div class="grid-container-4">
            <div class="grid-item th-col">Renter's Date of Birth</div>
            <div class="grid-item"> {{ \Carbon\Carbon::parse($agreement->user->meta->date_of_birth)->format('d-m-Y') }}
            </div>
            <div class="grid-item th-col">Renter's Telephone</div>
            <div class="grid-item"> {{ $agreement->user->meta->phone_number }}</div>
        </div>
        <div class="grid-container">
            <div class="grid-item th-col">Renter's Email</div>
            <div class="grid-item"> {{ $agreement->user->email }}</div>
            <div class="grid-item th-col">Australian Business Number (ABN)</div>
            <div class="grid-item"> {{ $agreement->user->meta->abn }}</div>
        </div>

    </div>

    <div class="sub-section">
        <h3>Vehicle Details</h3>
        <div class="grid-container-4   ">
            <div class="grid-item th-col">Registration Number</div>
            <div class="grid-item"> {{ $agreement->vehicle->reg_number }}</div>
            <div class="grid-item th-col">Make of Vehicle</div>
            <div class="grid-item"> {{ $agreement->vehicle->brand }}</div>
        </div>
        <div class="grid-container-4">
            <div class="grid-item th-col">Model of Vehicle</div>
            <div class="grid-item"> {{ $agreement->vehicle->model }}</div>
            <div class="grid-item th-col">Year of Vehicle</div>
            <div class="grid-item"> {{ $agreement->vehicle->made_year }}</div>
        </div>
    </div>

    <div class="sub-section">
        <h3>Vehicle Rental Terms</h3>
        <div class="row-two-cols">
            <div class="col-left th-col">Weekly Rent</div>
            <div class="col-right">${{ number_format($agreement->weekly_rental_cost ?? 0, 2) }}</div>
        </div>
        <div class="row-two-cols">
            <div class="col-left th-col">Rental Option</div>
            <div class="col-right">{{ $agreement->rental_option ?? '-' }}</div>
        </div>
        <div class="row-two-cols">
            <div class="col-left th-col">Minimum Term</div>
            <div class="col-right">{{ $agreement->minimum_term ?? '-' }}</div>
        </div>
        <div class="row-two-cols">
            <div class="col-left th-col">Handback Notice</div>
            <div class="col-right">{{ $agreement->handbacknotice ?? '-' }}</div>
        </div>
        <div class="row-two-cols">
            <div class="col-left th-col">Deposit Paid</div>
            <div class="col-right">${{ number_format($agreement->depositPaid ?? 0, 2) }}</div>
        </div>
        <div class="row-two-cols">
            <div class="col-left th-col">Remarks</div>
            <div class="col-right">{{ $agreement->remarks ?? '-' }}</div>
        </div>
    </div>

    <p style="font-size: 13px;text-align: justify;">By signing this Vehicle Rental Contract the renter agrees to be
        bound by all its terms and conditions. The renter furthermore agrees to be bound by any changes or variances
        made by way of clause 33 of the terms and conditions after such changes or variances have taken effect by
        way of the notice period expiration. Any subsequent version of the Vehicle Rental Contract, its schedule or
        terms and conditions, generated after such changes have taken effect, shall be binding. The renter
        authorises the use of the digital signature from the initial Vehicle Rental Contract to be reproduced in any
        subsequent version; a copy of which will be made available.</p>

    @php
    $defaultSignature = asset('signatures/signature-placeholder.png');
    @endphp


    <div class="signature-section">
        {{-- Renter Signature --}}
        <div class="signature-block">
            <div class="signature-line">
                <img class="signature-image" alt="Renter Signature" src="{{
                   asset($agreement->renter_signature)
                   }}">

            </div>
            <div class="signature-name">{{ ucwords($agreement->createdBy->name) }}</div>
            <div class="signature-role">Renter</div>
        </div>

        {{-- Authorised Driver Signature --}}
        <div class="signature-block">
            <div class="signature-line">
                {{-- <img class="signature-image" alt="Authorised Driver Signature"
                    src="{{ file_exists(public_path($auth_driver_image)) ? public_path($auth_driver_image) : $defaultSignature }}">
                --}}
            </div>
            {{-- <div class="signature-name">{{ ucwords($auth_driver) }}</div> --}}
            <div class="signature-role">Authorised Driver</div>
        </div>

        {{-- Staff Signature --}}
        <div class="signature-block">
            <div class="signature-line">
                {{-- <img class="signature-image" alt="Staff Signature"
                    src="{{ file_exists(public_path($image_staff)) ? public_path($image_staff) : $defaultSignature }}">
                --}}
            </div>
            {{-- <div class="signature-name">{{ ucwords($staffName) }}</div> --}}
            <div class="signature-role">RideLender Representative</div>
        </div>
    </div>
</div>
