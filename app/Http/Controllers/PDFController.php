<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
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
 
use App\Mail\clientinvoice;

class PDFController extends Controller
{
    public function download_invoice(Request $request,$idno)
    {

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


            $date=date('Y-m-d');
            $tunits=DB::table('tenant_units')
            ->where("tenant_units.tenant_id",$idno)
            ->where("tenant_units.status",1)
            ->leftJoin("units","units.id","tenant_units.unit_id")
            ->select(DB::Raw("group_concat(units.name SEPARATOR ',') as name"))
            ->groupBy('tenant_units.tenant_id')
            ->get();
             $getemail=tenant::where('id_no',$idno)->first();
            $name=$getemail->first_name.' '.$getemail->last_name.'_'.'RENT STATEMENT';
            $pdf = PDF::loadView('mails.rentstatement',compact('sorted','getemail','date','tunits'));
            $pdf->setPaper("a4", "portrait");
            $pdfname=$name.'.pdf';
            return $pdf->download($pdfname);

            //$output = $pdf->output();

             } 
        
        public function dl_paymentreceipt($id){
            $pdata=received_payment::where('id',$id)->get();
            $data=received_payment::where('id',$id)->first();
            $idno=$data->client_idno;
            $date=date('Y-m-d');
            $tunits=DB::table('tenant_units')
            ->where("tenant_units.tenant_id",$idno)
            ->where("tenant_units.status",1)
            ->leftJoin("units","units.id","tenant_units.unit_id")
            ->select(DB::Raw("group_concat(units.name SEPARATOR ',') as name"))
            ->groupBy('tenant_units.tenant_id')
            ->get();
            $getemail=tenant::where('id_no',$idno)->first();
            $pdf = PDF::loadView('mails.receipt',compact('pdata','data','getemail','date','tunits'));
            $pdf->setPaper("a4", "portrait");
            return $pdf->download('Receipt.pdf');


        }
         public function dl_waterstatement($idno){
                $data=waterbill::where('clientid',$idno)->orderBy('id','asc')->get();
                $date=date('Y-m-d');
                $tunits=DB::table('tenant_units')
                            ->where("tenant_units.tenant_id",$idno)
                            ->where("tenant_units.status",1)
                            ->leftJoin("units","units.id","tenant_units.unit_id")
                            ->select(DB::Raw("group_concat(units.name SEPARATOR ',') as name"))
                            ->groupBy('tenant_units.tenant_id')
                            ->get();
                
                $getemail=tenant::where('id_no',$idno)->first();
                $pdf = PDF::loadView('mails.waterstatement',compact('data','getemail','date','tunits'));
                $pdf->setPaper("a4", "portrait");
                $name=$getemail->first_name.' '.$getemail->last_name.'_'.'WATER STATEMENT.pdf';
                return $pdf->download($name);
            }


    
}
