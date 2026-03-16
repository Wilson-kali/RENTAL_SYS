<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Models\paybill_transaction;
use App\Models\received_payment;
use App\Models\tenant;
use App\Models\waterbill;
use App\Models\tenant_unit;
use Carbon\Carbon;
use AfricasTalking\SDK\AfricasTalking;

class Mpesaresponse extends Controller
{
    public function validation(Request $request){
        // Log::info('Validation endpoint hit');
        // Log::info($request->all());

        return [
            'ResultCode' => 0,
            'ResultDesc' => 'Accept Service',
            'ThirdPartyTransID' => rand(3000, 10000)
        ];
       
    }

    public function confirmation(Request $request){

        $callbackData=$request->all();
        $callbackData=json_encode($callbackData);
        $callbackData=json_decode($callbackData);

        $tillpayment=new paybill_transaction;
        $tillpayment->TransactionType=$callbackData->TransactionType;
        $tillpayment->TransID=$callbackData->TransID;
        $tillpayment->TransTime=$callbackData->TransTime;
        $tillpayment->TransAmount=$callbackData->TransAmount;
        $tillpayment->BusinessShortCode=$callbackData->BusinessShortCode;
        $tillpayment->BillRefNumber=$callbackData->BillRefNumber;
        $tillpayment->InvoiceNumber=$callbackData->InvoiceNumber;
        $tillpayment->OrgAccountBalance=$callbackData->OrgAccountBalance;
        $tillpayment->ThirdPartyTransID=$callbackData->ThirdPartyTransID;
        $tillpayment->MSISDN=$callbackData->MSISDN;
        $tillpayment->FirstName=$callbackData->FirstName;
        $tillpayment->inserted_by='Mpesa Api';
        $tillpayment->save();   

        $newpayment= new received_payment;
        $newpayment->client_idno=$callbackData->BillRefNumber;
        $newpayment->amount=$callbackData->TransAmount;
        $newpayment->ref_no=$callbackData->TransID;
        $newpayment->type='payment';
        $newpayment->mode='Mpesa';
        $newpayment->created_by='Mpesa API';
        $newpayment->date_paid=date('Y-m-d H-i-s',strtotime('+3 hours'));
        $newpayment->save();
        
         //send mpesa notification
        $idno=$callbackData->BillRefNumber;
        $mpesa=number_format($callbackData->TransAmount);
        if(DB::table('tenants')->where('tenants.id_no',$idno)->exists()){
            $tenants=DB::table('tenants')
                ->where("tenants.id_no",$idno)
                ->get(); 

            foreach($tenants as $item){
                $username = 'benmutua'; 
                $apiKey   = '23fc2b89bc20df4a1013f528c062a3098dbbda0abcaa1ce64e0f4d4649b8d85e';
                $AT       = new AfricasTalking($username, $apiKey);

                // Get one of the services
                $sms      = $AT->sms();
                $break=PHP_EOL;
                $msg='Dear '.$item->first_name.', We acknowledge the receipt of your rent payment of Kes '.$mpesa.$break.'Thank You';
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
                    'from' => 'BENIN',
                    //'enqueue' => 'true',
                    'message' => $msg
                ]);
                //log::info($result);
           }
       }
    }
        
}
