<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\tenant;
use App\Models\apartment;
use App\Models\unit;
use App\Models\invoice;
use App\Models\tenant_unit;
use App\Models\waterbill;
use App\Models\received_payment;
use App\Models\refund;
use Mail;
use PDF;
use App\Mail\invoicingmail;

class DemoCron extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'demo:cron';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
       //return 0;
        log::info('Cron is running');
        $data=DB::table('tenant_units')
                    ->where("tenant_units.status",1)
                    ->leftJoin("units","units.id","tenant_units.unit_id")
                    ->leftJoin("tenants","tenants.id_no","tenant_units.tenant_id")
                    ->get();

        foreach($data as $key=>$value){
            //Add invoice
            $invoice= new invoice;
            $invoice->clientid=$data[$key]->tenant_id;
            $invoice->unitid=$data[$key]->unit_id;
            $invoice->amount=$data[$key]->rent;
            $invoice->invtype='rent';
            $invoice->invoice_no='INV'.date('is').rand(9,999);
            $invoice->note='RENT STATEMENT FOR'.' '.\Carbon\Carbon::now()->format('M Y');
            $invoice->save();
            

            //email invoice
            $idno=$data[$key]->tenant_id;
            $waterbill=DB::table('waterbills')
                    ->where("waterbills.clientid",$idno)
                    ->select(DB::Raw('waterbills.type as type'),DB::Raw('waterbills.invoice_no as ref'),DB::Raw('waterbills.subtotal as amount'),DB::Raw('waterbills.notes as note'),DB::Raw('waterbills.date as date'))
                    ->get();
            $invoices=DB::table('invoices')
                        ->where("invoices.clientid",$idno)
                        ->select(DB::Raw('invoices.invtype as type'),DB::Raw('invoices.invoice_no as ref'),DB::Raw('invoices.amount as amount'),DB::Raw('invoices.note as note'),DB::Raw('invoices.created_at as date'))
                        ->get();
            $paymentstatement=DB::table('received_payments')
                        ->where("received_payments.client_idno",$idno)
                        ->select(DB::Raw('received_payments.type as type'),DB::Raw('received_payments.ref_no as ref'),DB::Raw('received_payments.amount as amount'),DB::Raw('received_payments.date_paid as note'),DB::Raw('received_payments.date_paid as date'))
                        ->get();
            $refunds=DB::table('refunds')
                        ->where("refunds.client_id",$idno)
                        ->select(DB::Raw('refunds.type as type'),DB::Raw('refunds.invoice_id as ref'),DB::Raw('refunds.amount as amount'),DB::Raw('refunds.notes as note'),DB::Raw('refunds.created_at as date'))
                        ->get();
            $compiledstatement=$waterbill->merge($invoices)->merge($paymentstatement)->merge($refunds);
            $sorted =$compiledstatement->sortBy('date');




            $unitid=$data[$key]->unit_id;
            $date=date('Y-m-d');
            // $rent=$data[$key]->rent;
            // $tenant=$data[$key]->tenant_id;
            $note='Rent Invoice for'.' '.\Carbon\Carbon::now()->format('M Y');
            $getemail=tenant::where('id_no',$idno)->first();
            $unitname=unit::where('id',$unitid)->first();
            //$unit=$unitname->name;
            $email=$getemail->email;
            $pdf = PDF::loadView('mails.letterhead',compact('sorted','getemail','unitname','date'));
            $pdf->setPaper("a4", "portrait");

            $output = $pdf->output();

                // return new Response($output, 200, [
                //     'Content-Type' => 'application/pdf',
                //     'Content-Disposition' =>  $billinginvoice,
                // ]);
                // $message = new clientinvoice();
                // $message->attachData($pdf->output(), "$billinginvoice.pdf");
                // Mail::to('maingipatrick825@gmail.com')->send($message);
            
                Mail::to($email)->send(new invoicingmail($output,$note)); 
    
                if (Mail::failures()) {
                    // return response()->Fail('Sorry! Please try again latter');
                    // dd('Not sent');
                }else{
                    // return response()->success('Great! Successfully send in your mail');
                    // dd('sent');
                }
            //Mail::to($email)->send(new invoicingmail($unit,$rent,$getemail,$tenant,$note));
       }

        // cpanel cron job command line /usr/bin/php /https://alphamike.co.ke/php artisan schedule:run >> /dev/null 2>&1
       // /usr/local/bin/php /home/janifreshk/alphamike.co.ke/artisan schedule:run >> /dev/null 2>&1
       // /usr/local/bin/php /home/janifreshk/demakyd.janifresh.ke/artisan schedule:run
    }
}
