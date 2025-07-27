<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class TestController extends Controller
{
    public function sendTestEmail()
    {
        Mail::raw('This is a test email from Laravel using MailHog.', function ($message) {
            $message->to('test@example.com')
                    ->subject('Test Email');
        });

        return 'Test email sent! Check MailHog at http://localhost:8025';
    }
}
