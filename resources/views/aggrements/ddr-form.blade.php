<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Direct Debit Request Form</title>
    <style>
        @page {
            margin: 40px 50px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #000;
            line-height: 1.2;
        }

        h1,
        h2 {
            font-size: 16px;
            text-align: center;
            margin-bottom: 10px;
        }

        .section-title {
            font-weight: bold;
            margin-top: 30px;
            border-bottom: 1px solid #444;
            font-size: 14px;
            padding-bottom: 5px;
        }

        .field {
            margin: 5px 0;
        }

        .label {
            font-weight: bold;
            width: 200px;
            display: inline-block;
        }

        .value {
            display: inline-block;
        }

        .checkbox {
            display: inline-block;
            margin-right: 10px;
        }

        .note {
            font-style: italic;
            color: #666;
            margin-top: 20px;
        }

        .page-break {
            page-break-after: always;
        }

        ul {
            margin-left: 20px;
            padding-left: 10px;
        }

        .grid-container-2 {
            display: table;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
            margin-top: 20px;
            table-layout: fixed;
            width: 100%;
        }

        .grid-container-2 .grid-item {
            display: table-cell;
        }
    </style>
</head>

<body>

    {{-- PAGE 1 --}}
    <h1>Nasib Baik Pty Ltd (507184)</h1>
    <h2>Direct Debit Request (DDR)</h2>

    <div class="section-title">You may contact us as follows</div>
    <div class="field"><span class="label">Phone:</span> <span class="value">(02) 9724 3138</span></div>
    <div class="field"><span class="label">Email:</span> <span class="value">info@ridelender.com.au</span></div>
    <div class="field"><span class="label">Mail:</span> <span class="value">25 Christina Rd, Villawood, NSW 2163</span>
    </div>

    <p class="note">All communication addressed to us should include your Customer Name.</p>

    <div class="section-title">PART A – Your Details</div>
    <div class="field"><span class="label">Customer Number:</span> <span class="value">3506</span></div>
    <div class="field"><span class="label">Customer Name:</span> <span class="value">sdsdsd TEST</span></div>
    <div class="field"><span class="label">Phone Number:</span> <span class="value">00000000000</span></div>
    <div class="field"><span class="label">Email Address:</span> <span class="value">sdsdsd77fgfgf@gmail.com</span>
    </div>
    <div class="field"><span class="label">Address:</span> <span class="value">0000000000 00000000000</span></div>
    <div class="field"><span class="label">State:</span> <span class="value">WA</span></div>
    <div class="field"><span class="label">Postcode:</span> <span class="value">01500</span></div>

    <div class="section-title">PART B – Schedule</div>
    <div class="field"><span class="label">Date of First Payment:</span> <span class="value">08 Apr 2025</span></div>
    <div class="field">
        <span class="label">Frequency:</span>
        <span class="checkbox">☑ Weekly</span>
        <span class="checkbox">☐ Fortnightly</span>
        <span class="checkbox">☐ Monthly</span>
        <span class="checkbox">☐ Quarterly</span>
        <span class="checkbox">☐ Six-Monthly</span>
        <span class="checkbox">☐ Yearly</span>
    </div>
    <div class="field"><span class="label">Number of Payments:</span> <span class="value">Stop after 8 payments</span>
    </div>

    <div class="page-break"></div>

    {{-- PAGE 2 --}}
    <div class="section-title">PART C – Payment Amounts</div>
    <div class="field"><span class="label">First Amount:</span> <span class="value"></span>Leave blank if same as
        regular amount </div>
    <div class="field"><span class="label">Regular Amount:</span> <span class="value"></span>Payment amount for each
        debit </div>
    <div class="field"><span class="label">Variable Amount:</span> <span class="value">Any amount up to $5000 when
            applicable</span></div>
    <p style="text-decoration:underline ">
        The variable amount may be used to cover any dishonor fees, toll admin fees, or outstanding dues up to the value
        of $5000.
    </p>

    <div class="section-title">PART D – Cheque/Savings Account or Credit Card Authorization</div>
    <p>
        I/We request and authorize Nasib Baik Pty Ltd to arrange, through its own financial institution, a
        debit to your nominated account any amount Nasib Baik Pty Ltd has deemed payable by you. This
        debit or charge will be made through the Bulk Electronic System (BECS) from your account held at
        the financial institution you have nominated below, and will be subject to the terms and
        conditions of the Direct Debit Service Agreement.
    </p>

    <div class="section-title">Banking Information</div>
    <div class="field"><span class="label">Financial Institution:</span> <span class="value">F ins</span></div>
    <div class="field"><span class="label">Branch:</span> <span class="value">Branch1</span></div>
    <div class="field"><span class="label">Account Name:</span> <span class="value">AN_right</span></div>
    <div class="field"><span class="label">BSB:</span> <span class="value">BSB_12123</span></div>
    <div class="field"><span class="label">Account Number:</span> <span class="value">ANUM_45613123</span></div>
    <p style="margin-top: 20px;">
        I/We request and authorize acknowledgment by signing and/or providing us with a valid instruction in respect of
        your Direct Debit Request. You have understood and agreed to the terms and conditions governing the debit
        arrangements between you and Nasib Baik Pty Ltd as set out in this Request and in your Direct Debit Request
        Service Agreement.
    </p>

    <div class="field"><span class="label">Signature:</span> ____________________________</div>
    <div class="field"><span class="label">Date:</span> ____________________</div>
    <div class="field"><span class="label">Second Signature:</span> ____________________________</div>
    <div class="field"><span class="label">Date:</span> ____________________</div>

    <p class="note">If debiting from a joint bank account, both signatures are required.</p>

    <div class="page-break"></div>

    {{-- PAGE 3 --}}

    <table width="100%" style="margin-top: 20px;">
        <tr>
            <td align="left" width="50%">
                <img src="{{ public_path('images/westpac.png') }}" alt="Left Logo" style="height: 40px;">
            </td>
            <td align="right" width="50%">
                <img src="{{ public_path('images/logo_blackw.png') }}" alt="Right Logo" style="height: 40px;">
            </td>
        </tr>
    </table>


    <h1 style="text-align: left">Customer Direct Debit Request (DDR) Service Agreement</h1>

    <p>
        This is your Direct Service Agreement with NASIB BAIK PTY LTD (507 184). It explains what your obligations
        are when undertaking a Direct Debit arrangement with us. It also details what our obligations are to you as
        your Debit provider.
    </p>
    <h1 style="text-align: left">How to Contact Us </h1>

    <h1 style="text-align: left">Enquiries</h1>
    <p>
        You can contact us directly or alternatively contact your financial institution. Enquiries should be made at
        least 7 working days prior to the scheduled drawing date.
    </p>

    <div class="field"><span class="label">Phone:</span> <span class="value">02 9724 3138</span></div>
    <div class="field"><span class="label">Email:</span> <span class="value">info@ridelender.com.au</span></div>
    <div class="field"><span class="label">Mail:</span> <span class="value">25 Christina Rd, Villawood, NSW 2163</span>
    </div>

    <p class="note">All communication addressed to us should include your Customer Number.</p>


    <h1 style="text-align: left">Definitions</h1>

    <p><strong>account</strong> means the account held at your financial institution from which we are authorized to
        arrange for funds to be debited.</p>
    <p><strong>agreement</strong> means this Direct Debit Request Service Agreement between you and us.</p>
    <p><strong>banking day</strong> means a day other than a Saturday or a public holiday listed throughout Australia.
    </p>
    <p><strong>debit day</strong> means the day that payment by you to us is due.</p>
    <p><strong>direct debit request</strong> means the Direct Debit Request between us and you.</p>
    <p><strong>us or we</strong> means NASIB BAIK PTY LTD (507184) you have authorized by requesting a Direct Debit
        request.</p>
    <p><strong>you</strong> means the customer who has signed or authorized by other means the Direct Debit Request.</p>
    <p><strong>your financial institution</strong> means the financial institution nominated by you on the DDR which the
        account is maintained.</p>


    <div class="page-break"></div>

    {{-- PAGE 4 --}}
    <table width="100%" style="margin-top: 20px;">
        <tr>
            <td align="left" width="50%">
                <img src="{{ public_path('images/westpac.png') }}" alt="Left Logo" style="height: 40px;">
            </td>
            <td align="right" width="50%">
                <img src="{{ public_path('images/logo_blackw.png') }}" alt="Right Logo" style="height: 40px;">
            </td>
        </tr>
    </table>

    <div class="section-title">Debiting Your Account</div>
    <p>
        By signing a Direct Debit Request or by providing us with a valid instruction. You have authorized us to arrange
        for funds to be debited from your account. You should refer to the Direct Debit Request and the argument for the
        terms of the arrangement between us and you.
    </p>
    <p>
        We will only arrange for funds to be debited from your account as authorized in the Direct Debit Request,a
        billing advice which specifies the amount payable by you to us and when it is due.
    </p>
    <p>
        Or
    </p>
    <p>
        We will only arrange for funds to be debited from your account if we have sent to the address nominated by you
        in the Direct Debit Request a billing advice which specifies the amount payable by you to us and when it is due.
    </p>
    <p>
        If the debit day false on a day that is not a banking day, we may direct your financial institution to debit
        your account on the following banking day, If you are unsure about which day account has or will be debited you
        should ask your financial institution.
    </p>

    <div class="section-title">Amendment by us</div>
    <p>
        We may vary details of this agreement or a Direct Debit Request
        at any time by giving you at least fourteen (14) days written notice.
    </p>


    <div class="section-title">Amendments by you </div>
    <p>You may change stop or debit payment or terminate this agreement by providing us with at least 7 days
        notification
        by writing to:
    </p>
    <ul style="list-style-type: none;">
        <li>25 Christina Rd,</li>
        <li>Villawood, NSW 2163</li>
        <li>or</li>
        <li>By telephoning us on 02 9724 3138 during business hours.</li>
        <li>or</li>
        <li>Arranging it through your financial institution which is required to act promptly on your instructions.
        </li>
    </ul>

    <div class="section-title">Your obligations</div>
    <p>
        It is your responsibility to ensure that there are sufficient clear funds available in your account to allow a
        debit
        payment to be made in accordance with the <i>Direct Debit Request</i>.
    </p>
    <p>
        If there are insufficient clear funds in your account to meet a debit payment:
    </p>
    <ul>
        <li>You may be charged a fee and/or interest by your financial institution</li>
        <li>You may also incur fees or charges imposed or incurred by us</li>
        <li>You must arrange for the debit payment to be made by another method or arrange for sufficient clear funds to
            be in your account by an agreed time so that we can process the debit payment</li>
    </ul>
    <p>
        You should check your account statement to verify that the amounts debited from your account are correct.
    </p>


    <div class="page-break"></div>
    <table width="100%" style="margin-top: 20px;">
        <tr>
            <td align="left" width="50%">
                <img src="{{ public_path('images/westpac.png') }}" alt="Left Logo" style="height: 40px;">
            </td>
            <td align="right" width="50%">
                <img src="{{ public_path('images/logo_blackw.png') }}" alt="Right Logo" style="height: 40px;">
            </td>
        </tr>
    </table>

    <div class="section-title">Dispute</div>
    <p>
        If you believe that there has been an error in debating your account, you should notify us directly on
        02 9724 3138 confirm that notice in writing with us as soon as possible so that we can resolve your query more
        quickly. Alternatively you can take it up directly with your financial institution.
    </p>
    <p>
        If we conclude as a result of our investigations that your account has been incorrectly debited we will respond
        to your query by arranging for your financial institution to adjust your account (including interest and
        changes) accordingly. We will also notify you in writing of the amount by which your amount has been adjusted.
        If we conclude as a result of our investigations that your account has not been incorrectly debited. We will
        respond to your query by providing you with reasons and any evidence for this finding in writing
    </p>

    <div class="section-title">Account</div>

    <ul>
        <li>
            With your financial institution whether direct debiting is available from your account,
            as direct debiting is not available on all accounts offered by financial institutions.
        </li>
        <li>
            Your account details which you have provided to us are correct by checking them against a recent account
            statement.
        </li>
        <li>
            With your financial institution before completing the Direct Debit Request if you have any queries about how
            to complete the <i>Direct Debit Request</i>
        </li>
    </ul>


    <div class="section-title">Confidentiality</div>
    <p>
        We will keep any information (including your account details) in your <i>Direct Debit Request </i> confidential.
        We will make reasonable effort to keep any such information that we have about you secure and to ensure that any
        of our employees or agents who have access to information about you do not make any unauthorized use,
        modification, reproduction or disclosure of that information.
    </p>
    <p>
        We will only disclose information that we have about you:
    </p>
    <ul>
        <li>
            to the extent especially required by law or
        </li>
        <li>
            for the purpose of this agreement (including disclosure information in connection with any query or claim)
        </li>
    </ul>

    <div class="section-title">Notice </div>

    <p>
        If you wish to notify us in writing about anything relating to this agreement, you should write to
    </p>

    <ul style="list-style-type: none;">
        <li>25 Christina Rd,</li>
        <li>Villawood, NSW 2163</li>
    </ul>
    <p>
        We will notify you by sending a notice in the ordinary post to the address you have given us in the
        <i>Direct Debit Request</i>
    </p>
    <p>
        Any notice will be deemed to have been received on the third banking day after posting
    </p>

</body>

</html>