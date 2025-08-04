<?php

namespace App\Console\Commands;

use App\Models\Customer;
use App\Mail\NewCustomerMail;
use App\Mail\LoyalCustomerMail;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendCustomerStatusEmails extends Command
{

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:send-customer-status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Kirim email customer status (new & loyal) setiap 1 jam';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Kirim ke customer baru
        $newCustomers = Customer::where('status', 'NEW CUSTOMER')->get();

        foreach ($newCustomers as $customer) {
            Mail::to($customer->email)->send(new NewCustomerMail($customer));
        }

        // Kirim ke customer loyal
        $loyalCustomers = Customer::where('status', 'LOYAL CUSTOMER')->get();

        foreach ($loyalCustomers as $customer) {
            Mail::to($customer->email)->send(new LoyalCustomerMail($customer));
        }

        $this->info('Email status customer terkirim.');
    }
}
