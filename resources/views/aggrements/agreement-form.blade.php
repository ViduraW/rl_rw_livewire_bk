<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport"
        content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Agreement</title>
    <style>
        .field-container input[type="text"],
        .field-container input[type="email"],
        .field-container input[type="tel"],
        .field-container input[type="date"],
        .field-container textarea {
            border: 0px !important;
            background: none;
        }

        label {
            padding-top: 7px;
        }

        textarea#note {
            width: 100%;
            display: block;
            max-width: 100%;
        }

        @media print {

            html,
            body {
                width: 210mm;
                height: 297mm;
                margin: 0;
                padding: 0;
            }

            form {
                margin: 0mm 0mm;
            }

            .sub-section {
                margin-bottom: 5mm;
            }

            header {
                /* background-color: #58585842; */
                padding: 5px;
                margin: 5px auto;

            }

        }

        form {
            width: 100%;
            max-width: 800px;
            margin: 20px auto;
            padding: 10px 10px;
            padding-top: 0px;
            margin-top: 0px;
            box-sizing: border-box;
            border-radius: 10px;
            /* background-color: #f8f8f8; */
            font-family: Arial, sans-serif;
            /* box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1); */
        }

        .sub-section h2 {
            font-size: 20px;
            margin-bottom: 5px;
            color: #333;
            padding-top: 15px;
        }

        .field-container {
            display: flex;
            /* Use flexbox layout */
            align-items: center;
            /* Vertically align label and input */
            /* margin-bottom: 15px; */
        }

        .field-container label {
            flex: 1;
            /* Use flex-grow to allow the label to take available space */
            margin-right: 10px;
            /* Add a small gap between label and input */
            font-weight: bold;
            color: #555;
        }

        .field-container input[type="text"],
        .field-container input[type="email"],
        .field-container input[type="tel"],
        .field-container input[type="date"],
        .field-container textarea {
            flex: 2;
            /* Use flex-grow to allow the input to take more space */
            padding: 8px;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        .field-container textarea {
            resize: vertical;
        }

        .sub-section-checkboxes label {
            display: block;
            margin-bottom: 5px;
            font-weight: normal;
            color: #555;
        }

        .settlement-status {
            margin-bottom: 15px;
        }

        button[type="submit"] {
            padding: 10px 20px;
            background-color: #4CAF50;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease;
        }

        button[type="submit"]:hover {
            background-color: #45a049;
        }

        /* Header styles */
        header {
            // padding: 5px;
            // margin: 5px auto;
            margin-bottom: 5px;
        }

        .header .grid-item {
            display: table-cell;
            padding-top: 0px;
            padding-bottom: 0px;
        }

        .header-logo {
            /* max-width: 100px; */
            /* Set the maximum width of the logo */
            padding-left: 10px;
            padding-right: 10px;
        }

        .header-text {
            font-size: 32px;
        }

        body {
            margin-top: -20px;
            padding-right: 20px;
        }

        .row {
            display: flex;
            /* Use flexbox for easy column alignment */
            flex-wrap: wrap;
            /* Allow columns to wrap to the next line if necessary */
        }

        /* Styles for the columns */
        [class*="col-sm"] {
            flex-basis: 0;
            /* Allow columns to grow and occupy available space */
            flex-grow: 1;
            max-width: 100%;
        }

        /* Define different column widths for different screen sizes */
        @media (min-width: 576px) {

            /* Small devices (col-sm-*) */
            .col-sm {
                flex: 0 0 50%;
                max-width: 50%;
            }

            /* Two columns, each taking 50% width */
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 5px 8px;
            text-align: left;
            width: 50%;
        }

        th {
            background-color: #f2f2f2;
        }

        .th-col {
            background-color: #58585842;
        }

        .col-size {
            width: 25%;
            /* Ensure equal width for all columns */
        }

        .sub-head {
            width: 100%;
            max-width: 800px;
            margin: 0px auto;
            padding-left: 20px;
            padding-right: 20px;
            box-sizing: border-box;
            border-radius: 10px;
            /* background-color: #f8f8f8; */
            font-family: Arial, sans-serif;
            /* box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1); */
        }

        .sub-head p {
            padding: 2px;
            margin: 0px;
        }

        .sub-head h2 {
            margin-top: 10px;
            margin-bottom: 0px
        }

        .sub-head h4 {
            margin-top: 5px;
        }

        .section-header {
            font-weight: bold;
            font-size: 1em;
            margin-top: 20px;
        }

        .sub-section-header {
            font-weight: bold;
            margin-top: 10px;
        }

        ul {
            list-style-type: none;
            padding-left: 0;
        }

        ul ul {
            list-style-type: disc;
            padding-left: 20px;
        }

        li {
            margin-bottom: 5px;
        }

        .table-row {
            display: table;
            width: 100%;
            table-layout: fixed;
        }

        .sub-section {
            margin-bottom: 2px;
            font-size: 13px;
        }

        .grid-container {
            display: grid;
            /* grid-template-columns: 0.6fr 1fr; */
            grid-template-columns: 25% 75%;
            /* gap: 5px; */
            /* border: 1px solid black; */
            /* padding: 10px; */

        }

        .grid-container-2 {
            display: table;
            /* grid-template-columns: 0.6fr 1fr; */
            /* gap: 5px; */
            /* border: 1px solid black; */
            /* padding: 10px; */
            width: 100%;
            table-layout: fixed;
        }

        .grid-container-3 {
            display: grid;
            /* grid-template-columns: 0.6fr 1fr; */
            grid-template-columns: 25% 45% 15% 15%;
            /* gap: 5px; */

            /* padding: 10px; */
        }


        .grid-container-2 .grid-item {
            display: table-cell;
            padding-top: 0px;
            padding-bottom: 0px;
            margin: 0px;
        }

        .grid-container-2 .grid-item p {
            padding: 0px;
        }

        .grid-container-4 {
            display: table;
            width: 100%;
            table-layout: fixed;
        }

        .grid-container-4 .grid-item {
            display: table-cell;
            padding: 4px 8px;
        }

        .row-two-cols {
            display: table;
            width: 100%;
            table-layout: fixed;
            // margin-bottom: 10px;
            font-size: 13px;
        }

        .row-two-cols .col-left {
            display: table-cell;
            width: 25%;
            font-weight: bold;
            padding: 3px 8px;
            border: 0.5px solid #000;
        }

        .row-two-cols .col-right {
            display: table-cell;
            width: 75%;
            padding: 3px 8px;
            border: 0.5px solid #000;
        }

        .sub-section .grid-item {
            padding: 5px 8px;
            border: 0.5px black solid;
            font-size: 13px;
        }

        .th-col {
            background-color: #58585842;
            font-weight: bold;

        }

        h3 {
            font-size: 14px;
            margin: 5px 0;
        }

        h4 {
            font-size: 11px;
        }

        .signature-section {
            display: table;
            width: 100%;
            table-layout: fixed;
        }

        .signature-block {
            display: table-cell;
            text-align: center;
            vertical-align: top;
            width: 33.33%;

        }

        .signature-line {
            border-bottom: 1px solid black;
            width: 80%;
            margin: 0 auto;
            padding-bottom: 10px;
        }

        .signature-image {
            height: 90px;
            margin-bottom: 5px;
        }

        .signature-name {
            font-size: 13px;
            margin-top: 7px;
        }

        .signature-role {
            font-weight: bold;
            font-size: 14px;
            margin-top: 3px;
        }

        .date-block {
            text-align: center;
        }

        .top-b-solid {
            border-top: 1px solid black;
        }
    </style>
    <script src="https://rawgit.com/jackmoore/autosize/master/dist/autosize.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css"
        integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
</head>

<body>
    <header>
        <div class="grid-container-2">
            <div class="grid-item">
                <img src="{{ public_path('images/logo_blackw.png') }}" alt="Ridelender" />
            </div>

            <div class="grid-item" style="padding-bottom: 0px;">
                <p style="margin-bottom: 0; margin-top: 40px; font-family: Arial, sans-serif;font-size: 12px;">ABN 27
                    125 362 398 Email: info@ridelender.com.au</p>
            </div>
        </div>
    </header>

    <div class="sub-head" style="font-size: 10px;">
        <div class="grid-container-2">
            <div class="grid-item">
                <p><i>SYDNEY</i> 44-46 Gibson Ave Padstow, NSW 2211 Ph: 02 9791 5192</p>
            </div>
            <div class="grid-item">
                <p><i>PERTH</i> 15B Uppill Place, Wangara, WA 6065 Ph: 08 6201 3395</p>
            </div>
        </div>
        <div class="grid-container-2" style="margin-top: 3px">
            <div class="grid-item">
                <p><i>BRISBANE</i> 2/ 37-39 Marble Dr, Kingston QLD 4114 Ph: 04 0375 7094</p>
            </div>
            <div class="grid-item">
                <p><i>MELBOURNE</i> 11/ 79-81 Maffra St, Coolaroo, VIC 3048 Ph: 03 9048 2693</p>
            </div>
        </div>

        <h2 style="text-align: center;">RideLender Ride-Share Vehicle Rental Contract</h2>
        <h4>This Vehicle Rental Agreement is made between Nasib Baik Pty Ltd trading as RideLender and the Renter and/or
            Authorised Driver subject to the terms and conditions herby set forth.</h4>
    </div>

    <form readonly>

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
            <div class="grid-container-4">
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
                <div class="grid-item"> {{ \Carbon\Carbon::parse($agreement->user->licence_expiry_date)->format('d-m-Y')
                    }}
                </div>
            </div>
            <div class="grid-container-4">
                <div class="grid-item th-col">Renter's Date of Birth</div>
                <div class="grid-item"> {{ \Carbon\Carbon::parse($agreement->user->meta->date_of_birth)->format('d-m-Y')
                    }}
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

        <div class="sub-section" style="padding-bottom: 0px !important; margin-bottom: 0px !important">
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
                <div class="col-right"> {{ $agreement->handbacknotice ?? '-' }}</div>
            </div>
            <div class="row-two-cols">
                <div class="col-left th-col">Deposit Paid</div>
                <div class="col-right">${{ number_format($agreement->deposit_paid ?? 0, 2) }}</div>
            </div>
            <div class="row-two-cols">
                <div class="col-left th-col">Remarks</div>
                <div class="col-right">{{ $agreement->payment_notes ?? '-' }}</div>
            </div>
        </div>

        <p style="font-size: 13px;text-align: justify; padding-bottom: 0px; padding-top: 0px">By signing this Vehicle
            Rental Contract the
            renter agrees to be
            bound by all its terms and conditions. The renter furthermore agrees to be bound by any changes or variances
            made by way of clause 33 of the terms and conditions after such changes or variances have taken effect by
            way of the notice period expiration. Any subsequent version of the Vehicle Rental Contract, its schedule or
            terms and conditions, generated after such changes have taken effect, shall be binding. The renter
            authorises the use of the digital signature from the initial Vehicle Rental Contract to be reproduced in any
            subsequent version; a copy of which will be made available.</p>

        @php
        $defaultSignature = public_path('storage/signatures/signature-placeholder.png');
        @endphp

        <div class="signature-section">
            {{-- Renter Signature --}}
            <div class="signature-block">
                <div class="signature-line">
                    <img class="signature-image" alt="Renter Signature" src="{{
                        file_exists(public_path('storage/' . $agreement->renter_signature)) ?  public_path('storage/' . $agreement->renter_signature ) : $defaultSignature;
                       }}">

                </div>
                <div class="signature-name">{{ ucwords($agreement->user->name) }}</div>
                <div class="signature-role">Renter</div>
            </div>

            {{-- Authorised Driver Signature --}}
            <div class="signature-block">
                <div class="signature-line">
                    <img class="signature-image" alt="Renter Signature" src="{{
                        file_exists(public_path('storage/' . $agreement->auth_driver_signature)) ?  public_path('storage/' . $agreement->auth_driver_signature ) : $defaultSignature;
                       }}">
                </div>
                <div class="signature-name">{{ ucwords($agreement->authorised_driver) }}</div>
                <div class="signature-role">Authorised Driver</div>
            </div>

            {{-- Staff Signature --}}
            <div class="signature-block">
                <div class="signature-line">
                    <img class="signature-image" alt="Staff Signature"
                        src="{{ file_exists(public_path('storage/' . $agreement->staff_signature)) ? public_path('storage/' . $agreement->staff_signature) : $defaultSignature }}">
                </div>
                <div class="signature-name">{{ ucwords($agreement->createdBy->name) }}</div>
                <div class="signature-role">RideLender Representative</div>
            </div>
        </div>

        <div style="page-break-before:always">&nbsp;</div>

        <div class="sub-section">
            <div class="sub-section-header">Terms and Conditions</div>
        </div>
        <div class="sub-section">
            <div class="sub-section-header">1.Deposit</div>
            <div class="sub-section-header">1.1 The renter agrees to pay a deposit of:</div>
            <ol type="a">
                <li>$850.00 for unlimited kilometres option non-Extra-Large (XL) Vehicles;</li>
                <li>$1,500.00 for limited kilometres option non-XL Vehicles;</li>
                <li>$1,500.00 for XL Vehicles whether limited or unlimited kilometres option;</li>
                <li>$1,750.00 for limited or unlimited kilometres option Electric Vehicles (EV).</li>
            </ol>
            <div class="sub-section-header">1.2 The deposit is fully refundable to the renter at the end of the rental
                period provided that:</div>
            <ol type="a">
                <li>all amounts due to RideLender under the rental contract have been paid;</li>
                <li>the vehicle has been returned to the rental location at the agreed date and time;</li>
                <li>there is no damage or third party loss;</li>
                <li>the exterior and interior of the vehicle are clean;</li>
                <li>the vehicle has a full tank of fuel, or fully charged battery for EVs; and</li>
                <li>there has not been a substantial breach of the rental contract.</li>
            </ol>
            <div class="sub-section-header">1.3 If the deposit is refundable, RideLender will refund in approximately 14
                business days after the end of the rental period:</div>
            <ol type="a">
                <li>$600.00 for unlimited kilometres option non-XL vehicles;</li>
                <li>$1,250.00 for limited kilometres option non-XL vehicles;</li>
                <li>$1,250.00 for XL vehicles whether limited or unlimited kilometres option;</li>
                <li>$1,500.00 for limited or unlimited kilometres option EVs;</li>
            </ol>
            <p>and the balance of $250.00 will be refunded in approximately 28 business days after the end of the rental
                period. NOTE: Days between the 25th of December and 2nd January of any year shall be taken as
                non-business days.</p>
        </div>

        <div class="sub-section">
            <div class="sub-section-header">2. Sign-up fee</div>

            <div class="sub-section-header">2.1 The renter agrees to pay a sign-up fee of $100.00 at the commencement of
                the rental contract for all rental durations less than 42 days.</div>
            <p>The sign-up fee shall be waived for renters who have previously rented a RideLender vehicle and have been
                issued a RideLender customer identification number.</p>

            <div class="sub-section-header">2.2 If the sign-up fee is refundable, it will be refunded in approximately
                14 business days after the end of the rental period provided:</div>
            <ol type="a">
                <li>the rental period exceeded 42 days;</li>
                <li>all amounts due to RideLender under the rental contract have been paid.</li>
            </ol>
        </div>

        <div class="sub-section">
            <div class="sub-section-header">3. Damage waiver fee</div>

            <div class="sub-section-header">3.1 In the first instance of an accident, damage, or theft involving the
                vehicle, the renter agrees to provide a “first damage waiver fee” to RideLender in the amount of:</div>
            <ol type="a">
                <li>$1,400.00 for non-XL vehicles;</li>
                <li>$1,850.00 for XL vehicles;</li>
                <li>$2,000.00 for EVs;</li>
            </ol>
            <p>An additional fee of $750.00 applies to the amounts in 3.1 (a), (b), and (c), if the renter is younger
                than 25 years old.</p>

            <div style="page-break-before:always">&nbsp;</div>

            <div class="sub-section-header">3.2 If the renter is involved in a second instance of an accident, damage,
                or theft involving the vehicle, being more than 12 months after the first instance, the renter shall pay
                the relevant amount particularized in clause 3.1.</div>
            <p>If the renter is involved in a second instance of an accident, damage, or theft within 12 months after
                the first instance, the renter agrees to provide a “second damage waiver fee” to RideLender in the
                amount of:</p>
            <ol type="a">
                <li>$2,000.00 for non-XL vehicles;</li>
                <li>$2,500.00 for XL vehicles;</li>
                <li>$3,250.00 for EVs;</li>
            </ol>
            <p>An additional fee of $750.00 applies to the amounts in 3.2 (a), (b), and (c), if the renter is younger
                than 25 years old.</p>

            <div class="sub-section-header">3.3 Where the renter has any unpaid dues, any monies paid shall first be
                used to clear the unpaid dues and then any balance may be attributed towards the damage waiver fee.
            </div>
            <div class="sub-section-header">3.4 If RideLender in its sole discretion agrees that an accident is not the
                fault of the renter and:</div>
            <ol type="a">
                <li>the renter obtains the full name, address and vehicle registration number of the at-fault third
                    party;</li>
                <li>the renter completes a collision report or claim form with RideLender; and</li>
                <li>RideLender is able to successfully recover from the at-fault party or the at-fault party’s insurer,
                    the full amount of monies required to repair the vehicle and compensate RideLender to the extent
                    permissible at law for loss of use related to the accident or damage, RideLender will refund to the
                    renter the damage waiver fee paid by the renter in relation to the accident for which RideLender has
                    recovered funds. Where RideLender has not been able to fully recover and compensate itself in
                    relation to the accident, then a deduction may be on the damage waiver fee before it is refunded to
                    the renter.</li>
            </ol>
            <div class="sub-section-header">3.5 Any damage waiver fee due to be paid with regard to above clauses 3.1
                and/or 3.2 shall be paid within 48 hours for the renter to be covered for the accident, damage or theft.
            </div>
            <div class="sub-section-header">3.6 Where the damage waiver fee is not received within the stipulated 48
                hours and despite RideLender’s efforts the renter has not paid nor entered into an acceptable payment
                plan within 14 days of the accident, agreed to by RideLender, to pay the damage waiver fee the renter
                shall:</div>
            <ol type="a">
                <li>not be eligible to receive any discount by way of payment of the damage waiver fee stipulated in
                    clauses 3.1 and 3.2, and thereby the renter shall be liable for RideLender’s insurer’s full accident
                    excess of $5000.00.</li>
                <li>be personally liable for the third party costs and RideLender’s costs and disbursements.</li>
            </ol>
            <div class="sub-section-header">3.7 Where a renter has defaulted in making their weekly rental payments for
                hire of the vehicle and an email by RideLender has been sent to the renter requesting payment and the
                renter has not responded by taking active steps towards settlement of the dues owed, this shall
                constitue a substantial breach of the contract. In this instance the renter will have no damage cover in
                the event of an accident and will be personally liable for all loss incurred by both the third party and
                RideLender.</div>
        </div>

        <div class="sub-section">
            <div class="sub-section-header">4. Reporting an accident or theft</div>

            <div class="sub-section-header">4.1 If the renter or an authorized driver has an accident or if the vehicle
                is stolen, the renter must report the accident or theft within 48 hours of it occurring and fully
                complete a RideLender accident report form unless the renter is hospitalized.</div>

            <div class="sub-section-header">4.2 If the vehicle is stolen or if the renter or authorized driver of the
                vehicle has an accident where:</div>
            <ol type="a">
                <li>any person is injured;</li>
                <li>the other party has failed to stop or leaves the scene of the accident without exchanging names and
                    addresses;</li>
                <li>the other party appears to be under the influence of drugs or alcohol,</li>
            </ol>
            <p>the renter or authorized driver must also report the theft or accident to the police.</p>

            <div class="sub-section-header">4.3 If the renter or an authorized driver has an accident the renter or the
                authorized driver must:</div>
            <ol type="a">
                <li>exchange names, addresses, and telephone numbers with the other driver;</li>
                <li>take the registration numbers of all vehicles involved;</li>
                <li>take as many photographs as is reasonable showing:</li>
                <ol type="i">
                    <li>the position of the vehicles before they are moved for towing or salvage;</li>
                    <li>the damage to the vehicle;</li>
                    <li>the damage to any third-party vehicle or property;</li>
                    <li>the general area where the accident occurred, including any road or traffic signs;</li>
                </ol>
                <li>obtain the names, addresses, and telephone numbers of all witnesses;</li>
                <li>not make any admission of fault or promise to pay the other party’s claim or release the other party
                    from any liability;</li>
                <li>forward all third-party correspondence or court documents to us within 7 days of receipt;</li>
                <li>cooperate with us in the prosecution of any legal proceedings that RideLender may institute or
                    defense of any legal proceedings which may be instituted against the renter or RideLender as a
                    result of an accident, including attending RideLender’s lawyer’s office or any court hearing.</li>
            </ol>
        </div>
        <div class="sub-section">
            <div class="sub-section-header">5. Authorised drivers</div>

            <div class="sub-section-header">5.1 The renter of the vehicle is the only person permitted and authorised to
                drive the vehicle unless otherwise stated on the rental contract, and only the renter can drive the
                vehicle for ridesharing purposes.</div>



            <div class="sub-section-header">5.2 It is a substantial breach of the rental contract if the renter or an
                authorised driver allows anyone who is unauthorised to drive the vehicle.</div>
            <p>If there is a substantial breach of the rental contract, there is no cover for the renter, the authorised
                driver, or the unauthorised driver for any damage, theft of the vehicle, or third party loss.</p>

            <div class="sub-section-header">5.3 There is a minimum and maximum age limit for those renting RideLender’s
                vehicles.</div>
            <p>The renter and any authorised driver must be at least 21 and not over 75 years of age and have no less
                than 12 months driving experience, unless RideLender has agreed to a variation of those restrictions
                before the commencement of the rental and it is shown in the rental contract.</p>

            <div class="sub-section-header">5.4 The renter and any authorised driver must also have a valid licence to
                drive the class of vehicle which is issued in an Australian state or territory or an international
                licence (with a translation into English if it is not issued in English) appropriate for the class of
                the vehicle.</div>
            <p>Learner drivers and provisional and probationary licence holders are not acceptable and must not drive
                the vehicle.</p>

            <div class="sub-section-header">5.5 The vehicle must not be driven if the renter’s licence or the licence of
                any authorised driver has been cancelled or suspended within 2 years of the date of the rental contract.
            </div>
        </div>

        <div class="sub-section">
            <div class="sub-section-header">6. Term of the rental contract</div>

            <div class="sub-section-header">6.1 Where the rental contract is a short fixed term:</div>
            <ol type="a">
                <li>the rental term would be 28 days which is automatically renewed for a further 28 day term at the
                    expiration of each term;</li>
                <li>short fixed term would consist of either:</li>
                <ol type="i">
                    <li>700 kilometres per week with a charge of 0.22 cents per kilometre for each kilometre in excess
                        of that limit; or</li>
                    <li>1050 kilometres per week with a charge of 0.22 cents per kilometre for each kilometre in excess
                        of that limit;</li>
                </ol>
                <li>the calculation of kilometres used shall occur in 28-day blocks and the renter will report the
                    odometer reading on the 28th day of the cycle for the purposes of assessing any excess kilometre
                    usage. The allowed limited kilometres are non-accumulative and any unused kilometres shall expire
                    with the 28-day cycle;</li>



                <li>the rental contract may be terminated by either party after giving a minimum 14 days’ notice at the
                    conclusion of the fixed term period referred to in 6.1(a), via email to the other party.</li>
            </ol>
            <div style="page-break-before:always">&nbsp;</div>
            <div class="sub-section-header">6.2 Where the rental contract is a long fixed term:</div>
            <ol type="a">
                <li>the rental term would be 100 days which is automatically renewed for a further 100 day term at the
                    expiration of each term;</li>
                <li>long fixed term includes unlimited metropolitan kilometres within a radius of 100 kilometres of each
                    city’s central business district;</li>
                <li>the rental contract may be terminated by either party after giving a minimum 14 days’ notice prior
                    to the conclusion of the fixed term period referred to in 6.2(a), via email to the other party.</li>
            </ol>

            <div class="sub-section-header">6.3 As an option, the renter may choose a rental contract with a daily term;
            </div>
            <p>which includes unlimited metropolitan kilometres within a radius of 100 kilometres of each city’s central
                business district. A daily term rental contract may be terminated by either party after giving a minimum
                7 days’ notice via email to the other party.</p>

            <div class="sub-section-header">6.4 The rental contract will terminate at the end of the 7 or 14 day notice
                period according to the term option chosen, and the vehicle must be returned to RideLender before 12pm
                the following day regardless of the time when the vehicle was originally checked out of RideLender’s
                premises.</div>
            <p>If a vehicle is not returned by 12pm, an additional day’s rental will be charged.</p>



            <div class="sub-section-header">6.5 In special circumstances RideLender may, at its sole discretion, allow a
                renter to return a vehicle at short notice subject to a break fee of $750.00.</div>

            <div class="sub-section-header">6.6 Subject to a 7-day minimum rental period and an extra weekly rental fee,
                a 24-hour notice period may be accepted where the vehicle is used as an accident replacement vehicle.
            </div>
            <p>In such a case, the vehicle must be returned by 12pm the day following the expiration of 24 hours’
                notice. If a vehicle is not returned by 12pm, an additional day’s rental will be charged.</p>
        </div>

        <div class="sub-section">
            <div class="sub-section-header">7. Opt-to-buy option</div>

            <div class="sub-section-header">7.1 Where a renter has completed 4 years renting the same vehicle stated in
                the rental contract, RideLender may offer the renter an option to buy the vehicle subject to the
                following conditions:</div>
            <ol type="a">
                <li>the renter's full and absolute acceptance that they have no right whatsoever to ownership of the
                    vehicle during the rental period, notwithstanding such a time they have paid a sum determined by
                    RideLender, in its sole discretion, to purchase the said vehicle;</li>
                <li>a participation fee of $750 having been paid at the commencement of the rental contract;</li>
                <li>the renter pays the sum of 33% of the equivalent annual rent on the said vehicle used during the
                    rental period within 24 hours of the conclusion of the 4-year rental period;</li>
                <li>the weekly rental payments received for the particular vehicle over the 4 years have been received
                    in full, and total the amount of 4 years of full weekly payments;</li>
                <li>there have not been 3 declined rental payments during the rental period;</li>
                <li>there has not been any substantial breach of the rental contract;</li>
                <li>the renter will pay for all transfer costs;</li>
                <li>the renter’s acceptance of the vehicle in its condition at the conclusion of the rental period,
                    without any alterations, restorations or improvements prior to the transfer of the vehicle.</li>
            </ol>
        </div>
        <div class="sub-section">
            <div class="sub-section-header">8. Opt-to-buy waiver</div>

            <div class="sub-section-header">8.1 The renter accepts that the vehicle shall be used wholly or
                predominantly (being more than 50% of the vehicle’s overall use) for business purposes.</div>

            <div class="sub-section-header">8.2 The renter is aware and accepts that by signing this agreement, they are
                not entitled to any protection under the Schedule 1 of the National Credit Code, National Consumer
                Credit Protection Act 2009.</div>
            <div style="page-break-before:always">&nbsp;</div>
            <div class="sub-section-header">8.3 In the event the vehicle is written-off during the rental period,
                whether or not the liability of fault for the damage, theft, or accident is attributable to the renter,
                the contract will terminate, and the renter will not be provided with another vehicle.</div>
            <p>The participation fee shall be returned to the renter, thus forfeiting the option to buy the vehicle and
                the renter shall waive RideLender from any claim for loss.</p>

            <div class="sub-section-header">8.4 Where 3 declined rental payments during the rental period have occurred,
                participation in the opt-to-buy option is voided and the participation fee shall be returned to the
                renter.</div>
            <p>The renter will forfeit the option to buy the vehicle and waive any claims for loss.</p>

            <div class="sub-section-header">8.5 During the rental period, if a renter on 3 occasions has an incident of
                damage that each time exceeds $5000.00 in loss to RideLender, the opt-to-buy option shall be voided, and
                the participation fee shall be returned to the renter.</div>
        </div>

        <div class="sub-section">
            <div class="sub-section-header">9. Opt-to-buy participation</div>

            <div class="sub-section-header">9.1 The renter agrees to pay a participation fee of $750.00, payable at the
                commencement of the rental period to be eligible for the opt-to-buy option.</div>

            <div class="sub-section-header">9.2 The rental period shall commence when the renter acquires the keys to
                the vehicle and concludes at:</div>
            <ol type="a">
                <li>the completion of the 4-year rental period; or</li>
                <li>the time at which the vehicle is validly returned to RideLender as per clause 6.4.</li>
            </ol>


            <div class="sub-section-header">9.3 During the rental period, if a renter’s vehicle that is participating in
                the opt-to-buy option requires repairs or maintenance and the renter requires a substitute rental
                vehicle, the renter may enter into a new RideLender rental contract for the substitute vehicle.</div>
            <p>The rental costs for the substitute vehicle are payable in addition to the opt-to-buy vehicle rental
                costs, and do not contribute towards the opt-to-buy vehicle rental costs.</p>
        </div>


        <div class="sub-section">
            <div class="sub-section-header">10. Tolls, Charges, and Fines</div>

            <div class="sub-section-header">10.1 The renter and any authorised driver must pay all:</div>
            <ol type="a">
                <li>tolls;</li>
                <li>speeding and traffic fines and infringements;</li>
                <li>any fines or charges imposed for parking or using the vehicle;</li>
                <li>any fees for the release of the vehicle if it has been seized by a regulatory authority.</li>
            </ol>

            <div class="sub-section-header">10.2 RideLender administration fees apply for:</div>
            <ol type="a">
                <li>each toll notice; and</li>
                <li>all traffic and parking fines, received by RideLender:</li>
                <ol type="i">
                    <li>In Victoria, a $55.00 applies per fine or notice;</li>
                    <li>In Western Australia, a $55.00 applies per parking fine notice and $25.00 for any other fine or
                        notice;</li>
                    <li>In New South Wales and Queensland, $25.00 applies per fine or notice.</li>
                </ol>
            </ol>

            <div class="sub-section-header">10.3 Each tolling notice, penalty or fine that the renter causes to be
                issued to RideLender will be returned by RideLender to the relevant authority accompanied by a statutory
                declaration or nomination notice identifying the renter as the person responsible.</div>

            <div class="sub-section-header">10.4 When RideLender has received 10 or more toll notices that a renter has
                accumulated, RideLender at its sole discretion may terminate the rental contract.</div>
        </div>
        <div style="page-break-before:always">&nbsp;</div>
        <div class="sub-section">
            <div class="sub-section-header">11. Scope of use of the vehicle</div>

            <div class="sub-section-header">11.1 The renter or any authorised driver may only use the vehicle for
                approved business and personal purposes.</div>

            <div class="sub-section-header">11.2 The vehicle must never be driven or used outside a radius of 100
                kilometres from the central business district of each state’s or territory’s capital city, with the
                general post office being the centre reference point, unless RideLender has given its written prior
                approval.</div>
            <p>With RideLender’s written approval, a fee will be charged at 0.22 cents per kilometre (GST inclusive) for
                all kilometres accumulated outside of the 100-kilometre radius. Any use outside this radius without
                RideLender’s written approval is a substantial breach, voiding any damage cover in the event of an
                accident, theft, or damage. If the rental vehicle is abandoned or not returned to its initial rental
                location the renter will be liable for recovery costs.</p>

            <div class="sub-section-header">11.3 The vehicle must not be driven by the renter or any authorised driver
                if:</div>
            <ol type="a">
                <li>the renter or any authorised driver is intoxicated or under the influence of drugs or alcohol;</li>
                <li>recklessly or dangerously; or</li>
                <li>whilst the vehicle is damaged or unsafe.</li>
            </ol>

            <div class="sub-section-header">11.4 The renter or any authorised driver must not:</div>
            <ol type="a">
                <li>fail or refuse to undergo any breath, blood, urine, or oral fluid test or drug impairment
                    assessment;</li>
                <li>use the vehicle for any illegal purpose;</li>
                <li>use the vehicle in connection with the motor trade for experiments, tests, trials, or demonstration
                    purposes; or</li>
                <li>use the vehicle in an unsafe or un-roadworthy condition.</li>
            </ol>

            <div class="sub-section-header">11.5 The renter or any authorised driver must not:</div>
            <ol type="a">
                <li>carry more passengers than the vehicle is licensed for;</li>
                <li>modify the vehicle in any way;</li>
                <li>sell, rent, lease, or dispose of the vehicle;</li>
                <li>smoke in the vehicle or allow passengers to do so;</li>
            </ol>

            <p>Additional cleaning and deodorising costs up to $750.00 must be paid if this clause is breached.</p>
        </div>
        <div class="sub-section">
            <div class="sub-section-header">12. Prohibited use</div>

            <div class="sub-section-header">12.1 The vehicle must never be driven:</div>
            <ol type="a">
                <li>on an unsealed road;</li>
                <li>off-road; or</li>
                <li>above the snow line in Victoria or New South Wales between 1 May and 31 October.</li>
            </ol>

            <div class="sub-section-header">12.2 The vehicle must not be used in any area that is prohibited by
                RideLender. Prohibited areas include:</div>
            <ol type="a">
                <li>roads that are prone to flooding or are flooded;</li>
                <li>beaches, streams, rivers, creeks, dams, and floodwaters;</li>
                <li>any road where the police or an authority has issued a warning;</li>
                <li>any road that is closed; and</li>
                <li>any road where it would be unsafe to drive the vehicle.</li>
            </ol>
        </div>

        <div class="sub-section">
            <div class="sub-section-header">13. Sublease prohibition</div>
            <p>The renter must not sublease or allow another person to use the vehicle for commercial activities,
                including ride-sharing.</p>
        </div>

        <div style="page-break-before:always">&nbsp;</div>

        <div class="sub-section">
            <div class="sub-section-header">14. Vehicle servicing and maintenance</div>

            <div class="sub-section-header">14.1 At the time when regular vehicle servicing becomes due (according to
                the vehicle’s odometer reading referenced with the windscreen service sticker), the renter must inform
                RideLender and take the vehicle to any of RideLender’s nominated mechanical service centres.</div>
            <p>The cost of the servicing is covered by RideLender. If a renter returns a vehicle past its due servicing,
                a $275.00 fee will apply for each missed service.</p>
        </div>

        <div class="sub-section">
            <div class="sub-section-header">15. Vehicle tyres</div>

            <div class="sub-section-header">15.1 When the vehicle requires tyres due to wear, the renter must inform
                RideLender and take the vehicle to any of RideLender’s nominated mechanical service centres.</div>
            <p>For the removal of any doubt, tyre damage, including punctures, is not considered wear, and the renter is
                liable for all costs to supply, fit, and remove any tyre waste.</p>
        </div>

        <div class="sub-section">
            <div class="sub-section-header">16. Vehicle glass</div>
            <p>The renter is liable for all costs to supply, fit, and remove any glass waste due to vehicle glass damage
                caused while the vehicle is in the renter's possession, including chips and/or cracks, including but not
                limited to the front windscreen.</p>
        </div>

        <div class="sub-section">
            <div class="sub-section-header">17. Vehicle towing</div>

            <div class="sub-section-header">17.1 In the event that the vehicle requires towing, the renter shall be
                liable for all towing and storage costs, notwithstanding the costs covered by a RideLender vehicle’s
                authorised roadside assistance policy.</div>

            <div class="sub-section-header">17.2 Where the vehicle is towed away due to Police direction or the like,
                the renter shall still be liable to pay all costs associated with the towing and storage of the vehicle
                until it is returned to RideLender.</div>

            <div class="sub-section-header">17.3 Where the renter has had to pay the towing and storage fees with regard
                to an accident where they are not at fault, if and when RideLender is able to recover those costs from
                the at-fault party, the same shall be forwarded to the renter.</div>
        </div>

        <div class="sub-section">
            <div class="sub-section-header">18. Vehicle fuel & cleaning</div>

            <div class="sub-section-header">18.1 The RideLender vehicle is supplied with a full tank of fuel, and the
                renter must return the vehicle with a full tank of fuel.</div>
            <p>If the vehicle has not been filled with fuel upon return, then the renter will pay a $75.00 fuelling fee
                in addition to the cost of the fuel.</p>

            <div class="sub-section-header">18.2 The RideLender vehicle is supplied clean, and the renter must ensure
                upon return that the vehicle is thoroughly cleaned; both inside and outside, including the wheel rims.
            </div>
            <p>Where the vehicle is deemed by RideLender to have not been appropriately cleaned, the renter must pay
                $100.00 for cleaning, notwithstanding further costs that may be due by application of other clauses.</p>
        </div>

        <div class="sub-section">
            <div class="sub-section-header">19. Renter obligations</div>

            <div class="sub-section-header">19.1 At the termination of the rental period, the renter must:</div>
            <ol type="a">
                <li>return the vehicle in the same condition it was in at the commencement of the rental period,
                    inclusive of all tools, tyres, accessories, and equipment, fair wear and tear excepted;</li>
                <li>pay the balance of the rental charges, including any adjustment for extra kilometres;</li>
                <li>pay up to the damage waiver fee if there is damage or third party loss as a result of an accident or
                    the vehicle is stolen;</li>
                <li>pay any costs RideLender incurs, including extra cleaning costs in reinstating the vehicle to the
                    same condition it was in at the commencement of the rental period, fair wear and tear excepted;</li>
                <li>pay for all damage arising from a major breach of the rental contract;</li>
                <li>pay for all overhead damage;</li>
                <li>pay for all underbody damage; and</li>
                <li>pay for any damage caused by the immersion of the vehicle in water.</li>
            </ol>

            <div class="sub-section-header">19.2 The renter and any authorised driver must make sure that the vehicle is
                locked when not in use or unattended and the keys or remote control device must be kept in the renter’s
                possession, or that of any authorised driver, at all times.</div>

            <div class="sub-section-header">19.3 The renter and any authorised driver must take reasonable care of the
                vehicle by:</div>
            <ol type="a">
                <li>preventing it from being damaged;</li>
                <li>making sure that it is protected from the weather;</li>
                <li>maintaining the engine and brake oils, the coolant level, and tyre pressures, and by checking these
                    no less than on a weekly basis;</li>
                <li>using the correct fuel type; and</li>
                <li>making sure it is not overloaded.</li>
            </ol>

            <div class="sub-section-header">19.4 If the vehicle develops a fault or there is a warning light or
                electronic warning message during the rental period:</div>
            <ol type="a">
                <li>the renter must inform us immediately;</li>
                <li>the renter must not drive the vehicle unless RideLender has authorised the renter to do so; and</li>
                <li>the renter must not let anyone else repair or work on the vehicle or tow or salvage it without
                    RideLender’s prior written authority to do so.</li>
            </ol>
        </div>



        <div class="sub-section">
            <div class="sub-section-header">20. RideLender obligations</div>

            <div class="sub-section-header">20.1 The vehicle provided to the renter is of acceptable quality and in good
                operating condition and is safe for ordinary use.</div>

            <div class="sub-section-header">20.2 RideLender is not liable for losses incurred by the renter which are
                caused by the renter or third parties.</div>

            <div class="sub-section-header">20.3 If the vehicle breaks down during the rental period because of
                RideLender’s negligence, RideLender will recover and repair the vehicle as soon as possible.</div>
            <p>If the vehicle cannot be repaired, RideLender will use its best endeavours to provide a replacement
                vehicle where one is available.</p>

            <div class="sub-section-header">20.4 RideLender is not responsible for any consequential loss the renter may
                suffer if the vehicle breaks down.</div>

            <div class="sub-section-header">20.5 The Australian Consumer Law provides the renter with rights that are
                not affected by the rental contract and any provision in this contract is subject to the implied terms
                and conditions of that and any corresponding Federal or State legislation.</div>
        </div>
        <div class="sub-section">
            <div class="sub-section-header">21. Global Positioning System (GPS) tracking</div>

            <div class="sub-section-header">21.1 A GPS tracking device is fitted to the vehicle to enable RideLender to
                track the geographical location of the vehicle whilst it is out of RideLender’s possession.</div>
            <p>Upon entering into this rental contract and these terms and conditions, the renter authorises RideLender
                to use the GPS device to track the vehicle until it is returned to us.</p>

            <div class="sub-section-header">21.2 The renter is prohibited from tampering with the vehicle’s GPS device.
            </div>
            <p>If it is discovered that the GPS device has been tampered with, the renter agrees that they will be
                liable for the damage or replacement cost, including any fitting charges.</p>

            <div class="sub-section-header">21.3 In the event that the renter fails to pay their rental dues and
                RideLender has been unable to settle the outstanding dues or set up and maintain a payment plan,
                RideLender may use the vehicle's GPS device to immobilise the vehicle until the dues have been paid.
            </div>
            <p>The renter shall waive RideLender from any claim for loss whatsoever as a consequence of the vehicle
                being immobilised.</p>
        </div>

        <div style="page-break-before:always">&nbsp;</div>

        <div class="sub-section">
            <div class="sub-section-header">22. Damage cover</div>

            <div class="sub-section-header">22.1 Damage cover is included in the rental charges.</div>

            <div class="sub-section-header">22.2 Subject to these terms and conditions:</div>
            <ol type="a">
                <li>if the renter or authorised driver has an accident in which the vehicle suffers damage or there is
                    third-party loss; or</li>
                <li>if the vehicle is stolen,</li>
            </ol>
            <p>RideLender will offer the renter or the authorised driver cover for the damage, theft, or third-party
                loss, but the renter must pay an amount up to the damage waiver fee for each accident or theft claim
                unless RideLender, in its sole discretion, agrees the renter was not at fault and the other party’s
                insurance company accepts liability.</p>

            <div class="sub-section-header">22.3 There is no damage cover if the vehicle is driven by any person who is
                less than 21 or more than 75 years old, and allowing such a person to drive is a major breach of the
                rental contract.</div>



            <div class="sub-section-header">22.4 There is no damage cover, and the renter and any authorised driver are
                liable for:</div>
            <ol type="a">
                <li>damage, theft of the vehicle, or third-party loss arising from a substantial breach of the rental
                    contract or the use of the vehicle by any driver who is not an authorised driver;</li>
                <li>overhead damage;</li>
                <li>underbody damage; and</li>
                <li>damage caused by immersion of the vehicle in water.</li>
            </ol>

            <div class="sub-section-header">22.5 There is no damage cover for personal items that are left in or stolen
                from the vehicle or for loss or damage to property belonging to or in the custody of:</div>
            <ol type="a">
                <li>the renter;</li>
                <li>any relative, friend, or associate of the renter;</li>
                <li>any relative, friend, or associate of an authorised driver; or</li>
                <li>the renter’s employees.</li>
            </ol>
        </div>

        <div class="sub-section">
            <div class="sub-section-header">23. Rent payable</div>
            <p>The renter agrees that rent becomes payable from the time the keys are handed over at RideLender’s
                pick-up location, or where the renter has paid a holding fee, at the commencement of the agreed time.
            </p>
        </div>

        <div class="sub-section">
            <div class="sub-section-header">24. Consequences of a substantial breach of the rental contract</div>

            <div class="sub-section-header">24.1 If the renter or any authorised driver:</div>
            <ol type="a">
                <li>breaches any of the clauses in a way that causes damage, theft of the vehicle, or third-party loss;
                    or</li>
                <li>drives the vehicle in a reckless manner so that a substantial breach of road safety legislation has
                    occurred,</li>
            </ol>
            <p>the renter and any authorised driver:</p>
            <ol type="i">
                <li>have no damage cover;</li>
                <li>are liable for all damage, theft of the vehicle, and third-party loss; and</li>
                <li>are liable for and must pay any additional costs or expenses RideLender incurs as a direct
                    consequence thereof.</li>
            </ol>

            <div class="sub-section-header">24.2 Acting reasonably, RideLender may terminate the rental contract and
                take immediate possession of the vehicle if a breach of any part of clause 24.1 has occurred.</div>
        </div>

        <div class="sub-section">
            <div class="sub-section-header">25. Other general provisions</div>

            <div class="sub-section-header">25.1 The rental contract is governed by the laws of the state in which the
                vehicle is rented, and the renter agrees that law courts in that state have non-exclusive jurisdiction
                to determine any dispute that arises between the renter and RideLender.</div>

            <div style="page-break-before:always">&nbsp;</div>

            <div class="sub-section-header">25.2 When an authorised officer or police require information relating to
                possession of a RideLender vehicle at any time, RideLender shall share the personal details of the
                renter, and the renter shall waive RideLender from any consequential loss whatsoever.</div>
        </div>

        <div class="sub-section">
            <div class="sub-section-header">26. Early returns</div>
            <p>Where the renter elects to return the vehicle early or prior to the end of the term and rent was paid in
                advance, there will not be any pro-rata refund.</p>
        </div>

        <div class="sub-section">
            <div class="sub-section-header">27. Vehicle condition report</div>

            <div class="sub-section-header">27.1 The renter’s vehicle will be subjected to a “vehicle condition report”
                at the commencement of the rental period (prior to the renter taking possession of the vehicle) and at
                the conclusion of the rental period (upon the return of the vehicle to RideLender).</div>

            <div class="sub-section-header">27.2 The vehicle condition report is to be recorded digitally using the
                RideLender application via tablet or smart mobile telephone.</div>

            <div class="sub-section-header">27.3 RideLender will not provide the vehicle to the renter until:</div>
            <ol type="a">
                <li>the condition of the vehicle is accurately recorded in the vehicle condition report; and</li>
                <li>the renter approves the recorded vehicle condition by way of digital signature using the RideLender
                    application.</li>
            </ol>

            <div class="sub-section-header">27.4 The onus is upon the renter to ensure the accuracy of the condition
                report, and they may take their own images at the commencement of the rental. Any defect or damage
                discovered after the renter takes possession of the vehicle becomes the liability of the renter.</div>
        </div>

        <div class="sub-section">
            <div class="sub-section-header">28. Payment arrangement</div>

            <div class="sub-section-header">28.1 RideLender requires the renter to authorise a direct debit request
                (DDR) through a direct debit provider.</div>
            <p>Payments are deducted weekly, according to a completed weekly rental period, or where payment is made in
                advance, prior to commencement of a nominated rental period. Monthly payments paid upfront will coincide
                with calendar months.</p>

            <div class="sub-section-header">28.2 All dishonoured rental payments and payments for monies due to
                RideLender will attract a fee of $25.00 to cover payment resubmission.</div>

            <div class="sub-section-header">28.3 The renter authorises RideLender to debit any dishonoured fees, toll
                and fines administration fees, and all or any outstanding dues when applicable.</div>

            <div class="sub-section-header">28.4 If a resubmitted payment fails to be paid, RideLender will notify the
                renter by email or text, and the renter must return the vehicle to RideLender by 10am the next business
                day.</div>
            <p>Failing to return the vehicle will result in the vehicle being immobilised and collected by us, and a
                vehicle recovery fee will be charged according to the costs outlined in clause 29.</p>

            <div class="sub-section-header">28.5 Where the renter has outstanding monies due to RideLender, and we have
                not been able to get payment or commitment to a payment plan by them, the renter consents to us listing
                them on a credit blacklist with a debt collector or agency until the debt is cleared or taking action in
                a court of law to seek recovery of our loss.</div>

            <div class="sub-section-header">28.6 The renter also gives consent to RideLender to run a credit check
                against their name whenever required, either prior to commencement of a rental period or when the renter
                has defaulted in making their payments.</div>

            <div class="sub-section-header">28.7 In the event that the vehicle has been recovered or legal proceedings
                have been initiated against a renter, those additional costs shall be added to the renter’s payable
                monies due.</div>
        </div>

        <div style="page-break-before:always">&nbsp;</div>

        <div class="sub-section">
            <div class="sub-section-header">29. Vehicle collection and recovery costs</div>

            <div class="sub-section-header">29.1 Where a renter abandons, fails to return, or ignores a RideLender
                directive to return the vehicle, the renter will be charged the following recovery fees:</div>
            <ol type="a">
                <li>$750.00 for the first attempt within the permitted 100 kilometres outlined in clause 11.2;</li>
                <li>$750.00 for each subsequent attempt within the permitted 100 kilometres outlined in clause 11.2;
                </li>
                <li>$750.00 plus a fee of $2.75 per kilometre for the first attempt outside the permitted 100 kilometres
                    outlined in clause 11.2;</li>
                <li>$750.00 plus a fee of $2.75 per kilometre for each subsequent attempt outside the permitted 100
                    kilometres outlined in clause 11.2.</li>
            </ol>
        </div>

        <div class="sub-section">
            <div class="sub-section-header">30. Goods and services tax (GST)</div>
            <p>Unless otherwise stated, or not applicable by law, all costs, fees, and charges mentioned in this rental
                contract are inclusive of GST.</p>
        </div>



        <div class="sub-section">
            <div class="sub-section-header">31. Termination of contract</div>

            <div class="sub-section-header">31.1 In the case of a short fixed term, long fixed term, or daily rental
                term, termination will be as stipulated in clause 6.4.</div>

            <div class="sub-section-header">31.2 During the opt-to-buy rental period, either party may terminate the
                contract by giving a minimum of 7 days' notice via email.</div>
            <p>The rental contract will terminate at the end of the notice period, and the vehicle must be returned to
                RideLender before 12pm the following day. For vehicles returned after 12pm, an additional day’s rent
                becomes payable.</p>

            <div class="sub-section-header">31.3 RideLender reserves the right to terminate the contract at its sole
                discretion if it reasonably believes a renter is doing any act deemed detrimental to its property or
                reputation.</div>

            <div class="sub-section-header">31.4 In the event that the vehicle is written off during the opt-to-buy
                rental period, the contract will terminate as per clause 8.3.</div>
        </div>

        <div class="sub-section">
            <div class="sub-section-header">32. Entire contract</div>

            <div class="sub-section-header">32.1 The terms and conditions of the rental contract are set out in this
                document. There are no other terms and conditions applying to the rental contract.</div>

            <div class="sub-section-header">32.2 The terms and conditions referred to in this rental contract may only
                be varied by written agreement signed by both parties, notwithstanding written notification and
                acceptance as per clause 33.</div>
        </div>

        <div class="sub-section">
            <div class="sub-section-header">33. Right to vary prices and terms</div>
            <p>RideLender reserves the right to unilaterally vary, amend, or alter the prices and terms set out in this
                contract, provided that notice of the changes is given to the renter by way of email 14 days before the
                changes take effect. The renter's non-approval to any variance, amendment, or alteration may only be
                accepted by return of the vehicle upon 7 days' notice; anything short of this will be deemed the
                renter’s full acceptance of the variance, amendment, or alteration of the rental contract.</p>
        </div>

        <div class="sub-section">
            <div class="sub-section-header">34. Definitions</div>

            <p><strong>Accident</strong> means an unintended and unforeseen incident, including:</p>
            <ol type="a">
                <li>a collision between the vehicle and another vehicle or object; or</li>
                <li>a weather event, including hail damage, that results in damage or third-party loss.</li>
            </ol>

            <p><strong>Accident excess</strong> means the amount RideLender must pay its insurer in the event of damage,
                loss, or theft.</p>

            <p><strong>Application</strong> means a computer software application.</p>
            <div style="page-break-before:always">&nbsp;</div>
            <p><strong>Authorised driver</strong> means a driver of the vehicle, other than the renter, who is approved
                by RideLender to drive the vehicle for non-ridesharing use only and who is recorded on the rental
                contract prior to the start of the rental.</p>

            <p><strong>Damage</strong> means:</p>
            <ol type="a">
                <li>any damage to the vehicle, including its parts, components, and accessories that is not fair wear
                    and tear;</li>
                <li>towing and salvage costs;</li>
                <li>assessing fees; and</li>
                <li>loss of use.</li>
            </ol>

            <p>For the removal of doubt, any damage to the windscreen, headlights, lights, or tyres that makes the
                vehicle unroadworthy is <strong>not</strong> fair wear and tear. Windscreen, glass, and/or tyre
                replacement is not covered. Towing and salvage costs are only refundable when those costs are recovered
                from the at-fault party.</p>

            <p><strong>Damage waiver fee</strong> means the damage waiver fee specified in the contract and paid by the
                renter to be eligible for damage cover.</p>

            <p><strong>Electric vehicle</strong> means a vehicle that is powered by electricity either partially or
                fully.</p>

            <p><strong>Extra-large vehicle</strong> means a vehicle with a seating capacity of 7 seats or more,
                including the driver.</p>

            <p><strong>Loss of use</strong> means our loss calculated on a daily basis at the daily rate shown in the
                rental contract because the vehicle is being repaired or replaced if it is written off as a result of an
                accident or it has been stolen.</p>

            <p><strong>Off-road</strong> means any area that is not a sealed road or an unsealed road and includes, but
                is not limited to, unformed roads, fire trails, tracks, river and tidal crossings, creek beds, beaches,
                streams, dams, rivers, floodwaters, sand, deserts, rocks, fields, and paddocks.</p>

            <p><strong>Overhead damage</strong> means:</p>
            <ol type="a">
                <li>Damage at or above the level of the top of the front windscreen of the vehicle; or</li>
                <li>Third-party loss caused by:</li>
                <ol type="i">
                    <li>contact between the part of the vehicle that is at or above the level of the top of the front
                        windscreen with objects overhanging or obstructing its path;</li>
                    <li>objects being placed on the roof of the vehicle; or</li>
                    <li>you or any person standing or sitting on the roof of the vehicle.</li>
                </ol>
            </ol>

            <p><strong>Substantial breach</strong> means a breach of any of the clauses referred to in clause 24.1 that
                causes damage, theft of the vehicle, or third-party loss.</p>

            <p><strong>Underbody damage</strong> means any damage to the vehicle caused by an impact to the underside of
                the vehicle by an impact with the road or any obstruction that does not arise as a result of an impact
                with another vehicle.</p>

            <p><strong>Unsealed road</strong> means a road that has not been sealed with hard material such as tar,
                bitumen, or concrete.</p>

            <p><strong>Vehicle</strong> means the vehicle described in the rental contract and includes its parts,
                components, and accessories, including the GPS unit.</p>

            <p><strong>We, Us, Our</strong> means Nasib Baik Pty Ltd trading as RideLender ABN 27125362398.</p>

            <p><strong>You, Your</strong> means the person, whether it is an individual, a firm, or a company that rents
                the vehicle from us and whose name is shown in the rental contract.</p>
        </div>
    </form>

</body>

</html>
