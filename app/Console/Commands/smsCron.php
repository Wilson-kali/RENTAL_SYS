<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Models\tenant;
use App\Models\apartment;
use App\Models\unit;
use App\Models\invoice;
use App\Models\tenant_unit;
use App\Models\received_payment;
use App\Models\paybill_transaction;
use App\Models\budget;
use App\Models\budget_item;
use Carbon\Carbon;
use AfricasTalking\SDK\AfricasTalking;

class smsCron extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sms:cron';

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
        $invoices=DB::table('invoices')
        ->select(DB::Raw('sum(invoices.amount) as invoice'),DB::Raw('max(invoices.clientid) as client'))
        ->groupBy(DB::Raw('invoices.clientid'));
        $waterbill=DB::table('waterbills')
                ->select(DB::Raw('sum(waterbills.subtotal) as waterbill'),DB::Raw('max(waterbills.clientid) as clientid'))
                ->groupBy(DB::Raw('waterbills.clientid'));
        $payments=DB::table('received_payments')
                ->select(DB::Raw('sum(received_payments.amount) as paid'),DB::Raw('max(received_payments.client_idno) as clientidno'))
                ->groupBy(DB::Raw('received_payments.client_idno'));
        $tunits=DB::table('tenant_units')
                ->where("tenant_units.status",1)
                ->leftJoin("units","units.id","tenant_units.unit_id")
                ->leftJoin("apartments","apartments.id","tenant_units.apartmentid")
                ->select(DB::Raw('max(tenant_units.tenant_id) as tenantid'),DB::Raw("group_concat(units.name SEPARATOR ',') as unitname"),DB::Raw('max(apartments.apt_name) as aptname'))
                ->groupBy(DB::Raw('tenant_units.tenant_id'));
        $monthlypayments=DB::table('received_payments')
                ->whereMonth('date_paid',date('m'))
                ->whereYear('date_paid',date('Y'))
                ->select(DB::Raw('sum(received_payments.amount) as mpaid'),DB::Raw('max(received_payments.client_idno) as clientidn'))
                ->groupBy(DB::Raw('received_payments.client_idno'));

        $tenants=DB::table('tenants')
                ->leftJoinSub($tunits, 'tunits', function ($join3) {
                    $join3->on('tenants.id_no', '=', 'tunits.tenantid'); 
                })
                ->leftJoinSub($invoices, 'invoices', function ($join) {
                    $join->on('tenants.id_no', '=', 'invoices.client'); 
                })
                ->leftJoinSub($waterbill, 'waterbill', function ($join1) {
                    $join1->on('tenants.id_no', '=', 'waterbill.clientid'); 
                })  
                ->leftJoinSub($payments, 'payments', function ($join2) {
                    $join2->on('tenants.id_no', '=', 'payments.clientidno'); 
                })
                ->get(); 

        foreach($tenants as $item){
            if(($item->invoice + $item->waterbill - $item->paid)>0){
                $username = 'demakyd'; 
                $apiKey   = '4ad9aa70ae27d85e812888ad865ac5d0f615e129614dd30912bc24f2b516d57d';
                $AT       = new AfricasTalking($username, $apiKey);

                // Get one of the services
                $sms      = $AT->sms();
                $bal= number_format($item->invoice + $item->waterbill - $item->paid);
                $msg= 'Dear '.$item->first_name.', Your rent arrears of Ksh'.$bal.' is due today.Kindly make necessary arrangements to pay.';
                $phone=$item->phone_no;
                if(strlen($phone)==9){
                    $phoneno='0'.$phone;
                }
                else{
                    $phoneno=$phone;
                }
                // Use the service
                $result   = $sms->send([
                    'to' => $phoneno,
                    'from' => 'DEMAKYD',
                    //'enqueue' => 'true',
                    'message' => $msg
                ]);
                //log::info($result);
            }    
        }
        //return back()->with(['success'=>'Arrears sms sent succesfully']);
    }
}
