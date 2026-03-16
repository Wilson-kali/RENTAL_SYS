<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Models\tenant;
use App\Models\apartment;
use App\Models\refund;
use App\Models\unit;
use App\Models\invoice;
use App\Models\tenant_unit;
use App\Models\received_payment;
use App\Models\paybill_transaction;
use App\Models\budget;
use App\Models\budget_item;
use App\Models\budget_facilitation;
use Carbon\Carbon;
use AfricasTalking\SDK\AfricasTalking;
use App\Models\waterbill;
use Mail;
use PDF;
use App\Mail\invoicingmail;

class invoicing extends Controller
{
    public function invoice_list(){
        $unitsa=DB::table('units')
                            ->leftJoin("apartments","apartments.id","units.apartment_id")
                            ->selectRaw("units.id as unid,units.name,units.category,apartments.apt_name,apartments.apt_location");
        
        $data=DB::table('invoices')
                // ->whereMonth('invoices.created_at',date('m'))
                // ->whereYear('invoices.created_at', date('Y'))
                ->leftJoin("tenants","tenants.id_no","invoices.clientid")
                //->leftJoin("units","units.id","invoices.unitid")
                //->leftJoin("apartments","apartments.id","units.apartment_id")
                //->selectRaw("invoices.*,tenants.first_name,tenants.last_name,units.name,units.category,apartments.apt_name,apartments.apt_location")
                ->leftJoinSub($unitsa, 'unitsa', function ($join) {
                    $join->on('invoices.unitid', '=', 'unitsa.unid'); 
                   })
                ->selectRaw("invoices.id,invoices.clientid,invoices.amount,invoices.invoice_no,invoices.note,invoices.created_at,tenants.first_name,tenants.last_name,unitsa.name,unitsa.category,unitsa.apt_name,unitsa.apt_location")
                ->OrderBy("invoices.created_at","desc")
                ->get();
     return view('invoices.invoicelist',compact(['data']));
    }

    public function delete_tenantinvoice($id){
        $invoice=invoice::where('id',$id)->delete();

        return back()->with(['success'=>'invoice deleted succsfully']);
    }

    public function new_payment(){
        $clients=tenant::all();
        return view('payments.addpayments',compact(['clients']));
    }

    public function add_payment(Request $request){
        if(DB::table('received_payments')->where("received_payments.ref_no",$request->reference)->exists()){
            return back()->with(['error'=>'Payment reference no. has already been used']);
        }
        else{
        $newpayment= new received_payment;
        $newpayment->client_idno=$request->clientidno;
        $newpayment->amount=$request->amount;
        $newpayment->ref_no=$request->reference;
        $newpayment->type='payment';
        $newpayment->mode=$request->mode;
        $newpayment->created_by=Auth::user()->id;
        $newpayment->date_paid=$request->date;
        $newpayment->save();

       
        return redirect('tenantprofile/'.$request->clientidno)->with(['success'=>'Payment has been added succesfully']) ;
        }
    }

    public function payment_list(){
        $tenantunits=DB::table('tenant_units')
                            ->where("tenant_units.status",1)
                            ->leftJoin("units","units.id","tenant_units.unit_id")
                            ->leftJoin("apartments","apartments.id","tenant_units.apartmentid")
                            ->select(DB::Raw('tenant_units.tenant_id'),DB::Raw('max(tenant_units.apartmentid) as apartmentid'),DB::Raw('max(tenant_units.unit_id) as unit_id'),DB::Raw("group_concat(units.name SEPARATOR ', ') as name"),DB::Raw("group_concat(units.category SEPARATOR ', ') as category"),DB::Raw("max(apartments.apt_name) as apt_name"),DB::Raw("max(apartments.apt_location) as apt_location"))
                            //->select(DB::Raw('tenant_units.tenant_id'),DB::Raw('max(tenant_units.apartmentid) as apartmentid'),DB::Raw('max(tenant_units.unit_id) as unit_id'))
                            //->selectRaw("tenant_units.tenant_id,tenant_units.apartmentid,tenant_units.unit_id,units.name,units.category,apartments.apt_name,apartments.apt_location");
                            ->groupBy(DB::Raw('tenant_units.tenant_id'));
        $data=DB::table('received_payments')
                    ->whereMonth('received_payments.date_paid',date('m'))
                    ->whereYear('received_payments.date_paid', date('Y'))
                    ->leftJoinSub($tenantunits, 'tenantunits', function ($join) {
                        $join->on('received_payments.client_idno', '=', 'tenantunits.tenant_id'); 
                    })     
                    ->leftJoin("tenants","tenants.id_no","received_payments.client_idno")
                    //->leftJoin("tenant_units","tenant_units.tenant_id","received_payments.client_idno")
                    //->leftJoin("units","units.id","tenant_units.unit_id")
                    //->leftJoin("apartments","apartments.id","tenant_units.apartmentid")
                    ->selectRaw("received_payments.*,tenants.first_name,tenants.last_name,tenantunits.name,tenantunits.tenant_id,tenantunits.apartmentid,tenantunits.unit_id,tenantunits.name,tenantunits.category,tenantunits.apt_name,tenantunits.apt_location")
                    ->orderBy("received_payments.id","desc")
                    ->get();
        return view('payments.paymentlist',compact(['data']));

    }

    public function new_budget(){
        return view('expenses.createbudget');
    }

    public function add_budget(Request $request){
        $budgetid='BGT'.rand(9,999).date('is');
        $budget= new budget;
        $budget->budget_id=$budgetid;
        $budget->status=0;
        $budget->amount=$request->amount;
        $budget->cash=$request->cash; 
        $budget->created_by='Patrick';
        $budget->date=$request->date;
        $budget->save();
        return redirect('budgetprofile/'.$budgetid)->with(['success'=>'Budget created succesfully']);
    }

    public function budget_list(){
        $data=budget::orderBy('id','desc')->get();
        return view('expenses.budgetlist',compact(['data']));
    }

    public function budget_profile($budgetid){
        //$budget=budget::where('budget_id',$budgetid)->get();
        $fbudget=DB::table('budget_facilitations')
                            ->where('budget_facilitations.budgetid',$budgetid)
                            ->select(DB::Raw('budget_facilitations.budgetid as idbudget'),DB::Raw('sum(budget_facilitations.amount) as cashreceived'))
                            ->groupBy('budget_facilitations.budgetid');
        $budget=DB::table('budgets')
                        ->where('budgets.budget_id',$budgetid)
                        ->leftJoinSub($fbudget, 'fbudget', function ($join) {
                            $join->on('budgets.budget_id', '=', 'fbudget.idbudget'); 
                        }) 
                        ->get();
        $budgetitem=budget_item::where('budget_id',$budgetid)->get();
        $apt=apartment::all();
        return view('expenses.budgetview',compact(['budgetid','budget','budgetitem','apt']));
    }

    public function add_budgetcash(Request $request,$budgetid){
        $cashreceived= new budget_facilitation;
        $cashreceived->budgetid=$budgetid;
        $cashreceived->amount=$request->amount;
        $cashreceived->save();
        return back()->with(['success'=>'Cah received added succesfully']);
    }

    public function updatebudgetamount(Request $request,$budgetid){
        $edit=budget::where('budget_id',$budgetid)->update(['amount'=>$request->amount]);
        return back()->with(['success'=>'Amount updated succesfully']);
    }

    public function close_budget($budgetid){
        $close=budget::where('budget_id',$budgetid)->update(['status'=>1]);
        return back()->with(['success'=>'Budget closed succesfully']);
    }

    public function add_budgetitems(Request $request,$budgetid){
        $budgetitem= new budget_item;
        $budgetitem->budget_id=$budgetid;
        $budgetitem->apartment=$request->apartment;
        $budgetitem->description=$request->item;
        $budgetitem->quantity=$request->quantity;
        $budgetitem->unitprice=$request->unitprice;
        $budgetitem->subtotal=$request->quantity*$request->unitprice;
        $budgetitem->save();
        return back()->with(['success'=>'Item added succesfully']);
    }

    public function payment_update($id){
        $data=received_payment::where('id',$id)->get();
        return view('payments.editpayment',compact(['data','id']));
    }

    public function update_receivedpay(Request $request,$id){
        $data=received_payment::where('id',$id)->update(['client_idno'=>$request->idno]);
        return redirect('paymentlist')->with(['success'=>'Payment updated succesfully']);
    }

    public function tenant_arrears(){
        if((Auth::user()->role)=='admin'){
        $refunds=DB::table('refunds')
                        ->select(DB::Raw('sum(refunds.amount) as refund'),DB::Raw('max(refunds.client_id) as refclient'))
                        ->groupBy(DB::Raw('refunds.client_id'));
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
                        ->leftJoinSub($monthlypayments, 'mpayments', function ($join4) {
                            $join4->on('tenants.id_no', '=', 'mpayments.clientidn'); 
                        })
                        ->leftJoinSub($refunds, 'refunds', function ($join5) {
                            $join5->on('tenants.id_no', '=', 'refunds.refclient');  
                        })
                        ->get(); 
        }
        else{
        $refunds=DB::table('refunds')
                        ->select(DB::Raw('sum(refunds.amount) as refund'),DB::Raw('max(refunds.client_id) as refclient'))
                        ->groupBy(DB::Raw('refunds.client_id'));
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
                        ->where("tenant_units.apartmentid",Auth::user()->apartment)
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
                        ->JoinSub($tunits, 'tunits', function ($join3) {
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
                        ->leftJoinSub($monthlypayments, 'mpayments', function ($join4) {
                            $join4->on('tenants.id_no', '=', 'mpayments.clientidn'); 
                        })
                        ->leftJoinSub($refunds, 'refunds', function ($join5) {
                            $join5->on('tenants.id_no', '=', 'refunds.refclient');  
                        })
                        ->get(); 
        }
        return view('invoices.arrears',compact(['tenants']));      
                        
    }

    public function filter_payments(Request $request){
        $fdate=$request->fdate;
        $tdate=$request->tdate;
        $tenantunits=DB::table('tenant_units')
                        ->where("tenant_units.status",1)
                        ->leftJoin("units","units.id","tenant_units.unit_id")
                        ->leftJoin("apartments","apartments.id","tenant_units.apartmentid")
                        ->select(DB::Raw('tenant_units.tenant_id'),DB::Raw('max(tenant_units.apartmentid) as apartmentid'),DB::Raw('max(tenant_units.unit_id) as unit_id'),DB::Raw("group_concat(units.name SEPARATOR ', ') as name"),DB::Raw("group_concat(units.category SEPARATOR ', ') as category"),DB::Raw("max(apartments.apt_name) as apt_name"),DB::Raw("max(apartments.apt_location) as apt_location"))
                        //->select(DB::Raw('tenant_units.tenant_id'),DB::Raw('max(tenant_units.apartmentid) as apartmentid'),DB::Raw('max(tenant_units.unit_id) as unit_id'))
                        //->selectRaw("tenant_units.tenant_id,tenant_units.apartmentid,tenant_units.unit_id,units.name,units.category,apartments.apt_name,apartments.apt_location");
                        ->groupBy(DB::Raw('tenant_units.tenant_id'));
        $data=DB::table('received_payments')
                    ->whereDate("received_payments.date_paid", '>=', $fdate)
                    ->whereDate("received_payments.date_paid", '<=', $tdate)
                    ->leftJoinSub($tenantunits, 'tenantunits', function ($join) {
                        $join->on('received_payments.client_idno', '=', 'tenantunits.tenant_id'); 
                    })     
                    ->leftJoin("tenants","tenants.id_no","received_payments.client_idno")
                    //->leftJoin("tenant_units","tenant_units.tenant_id","received_payments.client_idno")
                    //->leftJoin("units","units.id","tenant_units.unit_id")
                    //->leftJoin("apartments","apartments.id","tenant_units.apartmentid")
                    ->selectRaw("received_payments.*,tenants.first_name,tenants.last_name,tenantunits.name,tenantunits.tenant_id,tenantunits.apartmentid,tenantunits.unit_id,tenantunits.name,tenantunits.category,tenantunits.apt_name,tenantunits.apt_location")
                    ->orderBy("received_payments.id","desc")
                    ->get();
                    return view('payments.paymentlist',compact(['data']));

    }

    public function send_sms_arrears(){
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
                    $username = 'benmutua'; 
                    $apiKey   = '23fc2b89bc20df4a1013f528c062a3098dbbda0abcaa1ce64e0f4d4649b8d85e';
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
                        'from' => 'BENIN',
                        //'enqueue' => 'true',
                        'message' => $msg
                    ]);
                    //log::info($result);
                }    
            }
            return back()->with(['success'=>'Arrears sms sent succesfully']);
    }

    public function arrears_txt($idno){
        $invoices=DB::table('invoices')
                ->where("invoices.clientid",$idno)
                ->select(DB::Raw('sum(invoices.amount) as invoice'),DB::Raw('max(invoices.clientid) as client'))
                ->groupBy(DB::Raw('invoices.clientid'));
            $waterbill=DB::table('waterbills')
                ->where("waterbills.clientid",$idno)
                ->select(DB::Raw('sum(waterbills.subtotal) as waterbill'),DB::Raw('max(waterbills.clientid) as clientid'))
                ->groupBy(DB::Raw('waterbills.clientid'));
            $payments=DB::table('received_payments')
                ->where("received_payments.client_idno",$idno)
                ->select(DB::Raw('sum(received_payments.amount) as paid'),DB::Raw('max(received_payments.client_idno) as clientidno'))
                ->groupBy(DB::Raw('received_payments.client_idno'));
            $tunits=DB::table('tenant_units')
                ->where("tenant_units.tenant_id",$idno)
                ->where("tenant_units.status",1)
                ->leftJoin("units","units.id","tenant_units.unit_id")
                ->leftJoin("apartments","apartments.id","tenant_units.apartmentid")
                ->select(DB::Raw('max(tenant_units.tenant_id) as tenantid'),DB::Raw("group_concat(units.name SEPARATOR ',') as unitname"),DB::Raw('max(apartments.apt_name) as aptname'))
                ->groupBy(DB::Raw('tenant_units.tenant_id'));
            $monthlypayments=DB::table('received_payments')
                ->where("received_payments.client_idno",$idno)
                ->whereMonth('date_paid',date('m'))
                ->whereYear('date_paid',date('Y'))
                ->select(DB::Raw('sum(received_payments.amount) as mpaid'),DB::Raw('max(received_payments.client_idno) as clientidn'))
                ->groupBy(DB::Raw('received_payments.client_idno'));

            $tenants=DB::table('tenants')
                ->where("tenants.id_no",$idno)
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
                $username = 'benmutua'; 
                $apiKey   = '23fc2b89bc20df4a1013f528c062a3098dbbda0abcaa1ce64e0f4d4649b8d85e';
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
                    'from' => 'BENIN',
                    //'enqueue' => 'true',
                    'message' => $msg
                ]);
                //log::info($result);
            }    
            }
            
            return back()->with(['success'=>'Arrears sms sent succesfully']);
     }
     public function add_refund(Request $request,$idno){
            $refund= new refund;
            $refund->client_id=$idno;
            $refund->invoice_id='REFINV'.date('is').rand(9,999);
            $refund->type='refund';
            $refund->amount=$request->amount;
            $refund->notes=$request->notes;
            $refund->created_by=Auth::user()->id;
            $refund->save();
            return back()->with(['success'=>'Refund added succesfully']);
     }

     
     public function other_reports(){
        $apartment=apartment::all();
        $item=apartment::all();
        return view('reports.reportspage',compact(['apartment','item'])); 
     }

     public function report_section(Request $request){
        $fdate=$request->fdate;
        $tdate=$request->tdate;
        if($request->type=='cover'){

        // $fdate=Carbon::now()->startOfMonth();
        // $tdate=Carbon::now()->lastOfMonth();
        
        $inv=DB::table('invoices')
                        ->whereDate('invoices.created_at','>=',$fdate)
                        ->whereDate('invoices.created_at','<=',$tdate) 
                        ->select(DB::Raw('sum(invoices.amount) as invamount'),DB::Raw('max(invoices.clientid) as invclientid'))
                        ->groupBy(DB::Raw('invoices.clientid'));
        $paid=DB::table('received_payments')
                        ->whereDate('received_payments.date_paid','>=',$fdate)
                        ->whereDate('received_payments.date_paid','<=',$tdate)
                        //->leftJoin('tenant_units','tenant_units.tenant_id','received_payments.client_idno')
                        //->select(DB::Raw('sum(received_payments.amount) as acualamount'),DB::Raw('max(tenat_units.unit_id) as actualunitid'))
                        ->select(DB::Raw('sum(received_payments.amount) as paidamount'),DB::Raw('max(received_payments.client_idno) as paidclientid'))
                        ->groupBy(DB::Raw('received_payments.client_idno'));

        $waterbill=DB::table('waterbills')
                        ->whereDate('waterbills.date','>=',$fdate)
                        ->whereDate('waterbills.date','<=',$tdate)
                        ->select(DB::Raw('sum(waterbills.subtotal) as wbsubtotal'),DB::Raw('max(waterbills.clientid) as wbclientid'))
                        ->groupBy(DB::Raw('waterbills.clientid'));
        
        $refunds=DB::table('refunds')
                        ->whereDate('refunds.created_at','>=',$fdate)
                        ->whereDate('refunds.created_at','<=',$tdate)
                        ->select(DB::Raw('sum(refunds.amount) as refamount'),DB::Raw('max(refunds.client_id) as refclientid'))
                        ->groupBy(DB::Raw('refunds.client_id'));
        
        $occupied=DB::table('tenant_units')
                        ->where('tenant_units.status',1)
                        ->leftJoin('apartments','apartments.id','tenant_units.apartmentid')
                        ->select(DB::Raw('max(apartments.apt_name) as aptname'),DB::Raw('max(tenant_units.tenant_id) as occupiedid'))
                        ->groupBy(DB::Raw('tenant_units.tenant_id'));

        $data=DB::table('tenants')
                        ->JoinSub($occupied, 'occupied', function ($join5) {
                            $join5->on('tenants.id_no', '=', 'occupied.occupiedid'); 
                        })
                        ->leftJoinSub($inv, 'inv', function ($join1) {
                            $join1->on('tenants.id_no', '=', 'inv.invclientid'); 
                        })
                        ->leftJoinSub($paid, 'paid', function ($join2) {
                            $join2->on('tenants.id_no', '=', 'paid.paidclientid'); 
                        })
                        ->leftJoinSub($waterbill, 'waterbill', function ($join3) {
                            $join3->on('tenants.id_no', '=', 'waterbill.wbclientid'); 
                        })
                        ->leftJoinSub($refunds, 'refunds', function ($join4) {
                            $join4->on('tenants.id_no', '=', 'refunds.refclientid'); 
                        })
                       
                        ->select(DB::Raw('sum(inv.invamount) as invoice'),DB::Raw('sum(paid.paidamount) as receipt'),DB::Raw('sum(waterbill.wbsubtotal) as waterbills'),DB::Raw('sum(refunds.refamount) as refund'),DB::Raw('max(occupied.aptname) as apartment'))
                        ->groupBy('occupied.aptname')
                        ->get();
            $pdf = PDF::loadView('reports.coverreport',compact('data','fdate','tdate'));
            $pdf->setPaper("a4", "portrait");
            $pdfname='COVER REPORT '.$fdate.' to '.$tdate;
            return $pdf->download($pdfname.'.pdf');
                        //dd($data);

                    }
        elseif($request->type=='balance'){
        $refunds=DB::table('refunds')
                        // ->where("refunds.created_at", '>=', $fdate)
                        ->whereDate("refunds.created_at", '<=', $tdate)
                        ->select(DB::Raw('sum(refunds.amount) as refund'),DB::Raw('max(refunds.client_id) as refclient'))
                        ->groupBy(DB::Raw('refunds.client_id'));
        $invoices=DB::table('invoices')
                        //  ->where("invoices.created_at", '>=', $fdate)
                        ->whereDate("invoices.created_at", '<=', $tdate)
                        ->select(DB::Raw('sum(invoices.amount) as invoice'),DB::Raw('max(invoices.clientid) as client'))
                        ->groupBy(DB::Raw('invoices.clientid'));
       $waterbill=DB::table('waterbills')
                        // ->where("waterbills.created_at", '>=', $fdate)
                        ->whereDate("waterbills.created_at", '<=', $tdate)
                        ->select(DB::Raw('sum(waterbills.subtotal) as waterbill'),DB::Raw('max(waterbills.clientid) as clientid'))
                        ->groupBy(DB::Raw('waterbills.clientid'));
        $payments=DB::table('received_payments')
                        // ->where("received_payments.date_paid", '>=', $fdate)
                        ->whereDate("received_payments.date_paid", '<=', $tdate)
                        ->select(DB::Raw('sum(received_payments.amount) as paid'),DB::Raw('max(received_payments.client_idno) as clientidno'))
                        ->groupBy(DB::Raw('received_payments.client_idno'));
        $tunits=DB::table('tenant_units')
                        ->where("tenant_units.status",1)
                        ->leftJoin("units","units.id","tenant_units.unit_id")
                        ->leftJoin("apartments","apartments.id","tenant_units.apartmentid")
                        ->select(DB::Raw('max(tenant_units.tenant_id) as tenantid'),DB::Raw("group_concat(units.name SEPARATOR ',') as unitname"),DB::Raw('max(apartments.apt_name) as aptname'))
                        ->groupBy(DB::Raw('tenant_units.tenant_id'));
        $monthlypayments=DB::table('received_payments')
                        // ->where("received_payments.date_paid", '>=', $fdate)
                        ->whereDate("received_payments.date_paid", '<=', $tdate)
                        // ->whereMonth('date_paid',date('m'))
                        // ->whereYear('date_paid',date('Y'))
                        ->select(DB::Raw('sum(received_payments.amount) as mpaid'),DB::Raw('max(received_payments.client_idno) as clientidn'))
                        ->groupBy(DB::Raw('received_payments.client_idno'));

        $pending=DB::table('tenants')
                        ->JoinSub($tunits, 'tunits', function ($join3) {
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
                        ->leftJoinSub($monthlypayments, 'mpayments', function ($join4) {
                            $join4->on('tenants.id_no', '=', 'mpayments.clientidn'); 
                        })
                        ->leftJoinSub($refunds, 'refunds', function ($join5) {
                            $join5->on('tenants.id_no', '=', 'refunds.refclient');  
                        })
                        // ->select(DB::Raw('sum(invoices.invoice) as inv'),DB::Raw('sum(refunds.refund) as ref'),DB::Raw('sum(waterbill.waterbill) as wb'),DB::Raw('sum(payments.paid) as pay'),DB::Raw('max(tunits.aptname) as apartment'))
                        // ->groupBy('tunits.aptname')
                        ->get();
                    
                    $data=[];
                    foreach($pending as $pending){
                        if(($pending->invoice - $pending->refund +$pending->waterbill - $pending->paid)>0){
                            $data[]=$pending;
                        }
                    }

                        $groups = array();
                        foreach ($data as $item) {
                            $key = $item->aptname;
                            if (!array_key_exists($key, $groups)) {
                                $groups[$key] = array(
                                    'apartment' => $item->aptname,
                                    'invoice' => $item->invoice,
                                    'refund' => $item->refund,
                                    'waterbill' => $item->waterbill,
                                    'paid' => $item->paid,
                                );
                            } else {
                                $groups[$key]['invoice'] = $groups[$key]['invoice'] + $item->invoice;
                                $groups[$key]['refund'] = $groups[$key]['refund'] + $item->refund;
                                $groups[$key]['waterbill'] = $groups[$key]['waterbill'] + $item->waterbill;
                                $groups[$key]['paid'] = $groups[$key]['paid'] + $item->paid;
                            }
                        }
                       //dd($groups);

                       $pdf = PDF::loadView('reports.balances',compact('groups','tdate'));
                       $pdf->setPaper("a4", "portrait");
                       $pdfname='BALANCES REPORT '.' As at '.$tdate;
                       return $pdf->download($pdfname.'.pdf');


        
        
     }
     else{

        return back()->with(['warning'=>'No item selected']);

     }

    }

    public function balance_report(Request $request){
        $fdate=$request->fdate;
        $tdate=$request->tdate;

            $refunds=DB::table('refunds')
                        // ->where("refunds.created_at", '>=', $fdate)
                        ->whereDate("refunds.created_at", '<=', $tdate)
                        ->select(DB::Raw('sum(refunds.amount) as refund'),DB::Raw('max(refunds.client_id) as refclient'))
                        ->groupBy(DB::Raw('refunds.client_id'));
            $invoices=DB::table('invoices')
                        //  ->where("invoices.created_at", '>=', $fdate)
                        ->whereDate("invoices.created_at", '<=', $tdate)
                        ->select(DB::Raw('sum(invoices.amount) as invoice'),DB::Raw('max(invoices.clientid) as client'))
                        ->groupBy(DB::Raw('invoices.clientid'));
            $waterbill=DB::table('waterbills')
                        // ->where("waterbills.created_at", '>=', $fdate)
                        ->whereDate("waterbills.created_at", '<=', $tdate)
                        ->select(DB::Raw('sum(waterbills.subtotal) as waterbill'),DB::Raw('max(waterbills.clientid) as clientid'))
                        ->groupBy(DB::Raw('waterbills.clientid'));
            $payments=DB::table('received_payments')
                        // ->where("received_payments.date_paid", '>=', $fdate)
                        ->whereDate("received_payments.date_paid", '<=', $tdate)
                        ->select(DB::Raw('sum(received_payments.amount) as paid'),DB::Raw('max(received_payments.client_idno) as clientidno'))
                        ->groupBy(DB::Raw('received_payments.client_idno'));
            $tunits=DB::table('tenant_units')
                        ->where("tenant_units.apartmentid",$request->type)
                        ->where("tenant_units.status",1)
                        ->leftJoin("units","units.id","tenant_units.unit_id")
                        ->leftJoin("apartments","apartments.id","tenant_units.apartmentid")
                        ->select(DB::Raw('max(tenant_units.tenant_id) as tenantid'),DB::Raw("group_concat(units.name SEPARATOR ',') as unitname"),DB::Raw('max(apartments.apt_name) as aptname'))
                        ->groupBy(DB::Raw('tenant_units.tenant_id'));
            $monthlypayments=DB::table('received_payments')
                        ->whereDate("received_payments.date_paid", '>=', $fdate)
                        ->whereDate("received_payments.date_paid", '<=', $tdate)
                        // ->whereMonth('date_paid',date('m'))
                        // ->whereYear('date_paid',date('Y'))
                        ->select(DB::Raw('sum(received_payments.amount) as mpaid'),DB::Raw('max(received_payments.client_idno) as clientidn'))
                        ->groupBy(DB::Raw('received_payments.client_idno'));

            $groups=DB::table('tenants')
                        ->JoinSub($tunits, 'tunits', function ($join3) {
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
                        ->leftJoinSub($monthlypayments, 'mpayments', function ($join4) {
                            $join4->on('tenants.id_no', '=', 'mpayments.clientidn'); 
                        })
                        ->leftJoinSub($refunds, 'refunds', function ($join5) {
                            $join5->on('tenants.id_no', '=', 'refunds.refclient');  
                        })
                        // ->select(DB::Raw('sum(invoices.invoice) as inv'),DB::Raw('sum(refunds.refund) as ref'),DB::Raw('sum(waterbill.waterbill) as wb'),DB::Raw('sum(payments.paid) as pay'),DB::Raw('max(tunits.aptname) as apartment'))
                        // ->groupBy('tunits.aptname')
                        ->get();

                        $apt=apartment::where('id',$request->type)->first();
                        $pdf = PDF::loadView('reports.aptbalance',compact('groups','tdate','apt'));
                        $pdf->setPaper("a4", "portrait");
                        $pdfname=$apt->apt_name.' BALANCES '.' As at '.$tdate;
                        return $pdf->download($pdfname.'.pdf');
    }

    public function collect_report(Request $request){
        $fdate=$request->fdate;
        $tdate=$request->tdate;
        $tenantunits=DB::table('tenant_units')
                        ->where("tenant_units.status",1)
                        ->where("tenant_units.apartmentid",$request->type)
                        ->leftJoin("units","units.id","tenant_units.unit_id")
                        ->leftJoin("apartments","apartments.id","tenant_units.apartmentid")
                        ->select(DB::Raw('tenant_units.tenant_id'),DB::Raw('max(tenant_units.apartmentid) as apartmentid'),DB::Raw('max(tenant_units.unit_id) as unit_id'),DB::Raw("group_concat(units.name SEPARATOR ', ') as name"),DB::Raw("group_concat(units.category SEPARATOR ', ') as category"),DB::Raw("max(apartments.apt_name) as apt_name"),DB::Raw("max(apartments.apt_location) as apt_location"))
                        //->select(DB::Raw('tenant_units.tenant_id'),DB::Raw('max(tenant_units.apartmentid) as apartmentid'),DB::Raw('max(tenant_units.unit_id) as unit_id'))
                        //->selectRaw("tenant_units.tenant_id,tenant_units.apartmentid,tenant_units.unit_id,units.name,units.category,apartments.apt_name,apartments.apt_location");
                        ->groupBy(DB::Raw('tenant_units.tenant_id'));
        $data=DB::table('received_payments')
                        ->whereDate("received_payments.date_paid", '>=', $fdate)
                        ->whereDate("received_payments.date_paid", '<=', $tdate)
                        ->JoinSub($tenantunits, 'tenantunits', function ($join) {
                            $join->on('received_payments.client_idno', '=', 'tenantunits.tenant_id'); 
                        })     
                        ->leftJoin("tenants","tenants.id_no","received_payments.client_idno")
                        //->leftJoin("tenant_units","tenant_units.tenant_id","received_payments.client_idno")
                        //->leftJoin("units","units.id","tenant_units.unit_id")
                        //->leftJoin("apartments","apartments.id","tenant_units.apartmentid")
                        ->selectRaw("received_payments.*,tenants.first_name,tenants.last_name,tenantunits.name,tenantunits.tenant_id,tenantunits.apartmentid,tenantunits.unit_id,tenantunits.name,tenantunits.category,tenantunits.apt_name,tenantunits.apt_location")
                        ->orderBy("received_payments.id","desc")
                        ->get();

                        $apt=apartment::where('id',$request->type)->first();
                        $pdf = PDF::loadView('reports.payments',compact('data','tdate','apt','fdate'));
                        $pdf->setPaper("a4", "portrait");
                        $pdfname=$apt->apt_name.' COLLECTIONS '.$fdate.' to '.$tdate;
                        return $pdf->download($pdfname.'.pdf');
    }
    public function paymentSummary(){
        $data=DB::table('received_payments')
                        ->selectRaw("sum(amount) as amount,DATE(date_paid) as date")
                        ->groupBy('date')
                        ->orderBy('date','desc')
                        ->get();
        return view('payments.paymentsummary',compact(['data']));
    }
    public function unallocpayment_list(){
        $tenantunits=DB::table('tenant_units')
                            ->where("tenant_units.status",1)
                            ->leftJoin("units","units.id","tenant_units.unit_id")
                            ->leftJoin("apartments","apartments.id","tenant_units.apartmentid")
                            ->select(DB::Raw('tenant_units.tenant_id'),DB::Raw('max(tenant_units.apartmentid) as apartmentid'),DB::Raw('max(tenant_units.unit_id) as unit_id'),DB::Raw("group_concat(units.name SEPARATOR ', ') as name"),DB::Raw("group_concat(units.category SEPARATOR ', ') as category"),DB::Raw("max(apartments.apt_name) as apt_name"),DB::Raw("max(apartments.apt_location) as apt_location"))
                            //->select(DB::Raw('tenant_units.tenant_id'),DB::Raw('max(tenant_units.apartmentid) as apartmentid'),DB::Raw('max(tenant_units.unit_id) as unit_id'))
                            //->selectRaw("tenant_units.tenant_id,tenant_units.apartmentid,tenant_units.unit_id,units.name,units.category,apartments.apt_name,apartments.apt_location");
                            ->groupBy(DB::Raw('tenant_units.tenant_id'));
        $data=DB::table('received_payments')
                    ->whereMonth('received_payments.date_paid',date('m'))
                    ->whereYear('received_payments.date_paid', date('Y'))
                    ->leftJoinSub($tenantunits, 'tenantunits', function ($join) {
                        $join->on('received_payments.client_idno', '=', 'tenantunits.tenant_id'); 
                    })     
                    ->leftJoin("tenants","tenants.id_no","received_payments.client_idno")
                    //->leftJoin("tenant_units","tenant_units.tenant_id","received_payments.client_idno")
                    //->leftJoin("units","units.id","tenant_units.unit_id")
                    //->leftJoin("apartments","apartments.id","tenant_units.apartmentid")
                    ->selectRaw("received_payments.*,tenants.first_name,tenants.last_name,tenantunits.name,tenantunits.tenant_id,tenantunits.apartmentid,tenantunits.unit_id,tenantunits.name,tenantunits.category,tenantunits.apt_name,tenantunits.apt_location")
                    ->orderBy("received_payments.date_paid","asc")
                    ->get();
        return view('payments.unallocpayments',compact(['data']));

    }
    public function filter_unallocpayments(Request $request){
        $fdate=$request->fdate;
        $tdate=$request->tdate;
        $tenantunits=DB::table('tenant_units')
                        ->where("tenant_units.status",1)
                        ->leftJoin("units","units.id","tenant_units.unit_id")
                        ->leftJoin("apartments","apartments.id","tenant_units.apartmentid")
                        ->select(DB::Raw('tenant_units.tenant_id'),DB::Raw('max(tenant_units.apartmentid) as apartmentid'),DB::Raw('max(tenant_units.unit_id) as unit_id'),DB::Raw("group_concat(units.name SEPARATOR ', ') as name"),DB::Raw("group_concat(units.category SEPARATOR ', ') as category"),DB::Raw("max(apartments.apt_name) as apt_name"),DB::Raw("max(apartments.apt_location) as apt_location"))
                        //->select(DB::Raw('tenant_units.tenant_id'),DB::Raw('max(tenant_units.apartmentid) as apartmentid'),DB::Raw('max(tenant_units.unit_id) as unit_id'))
                        //->selectRaw("tenant_units.tenant_id,tenant_units.apartmentid,tenant_units.unit_id,units.name,units.category,apartments.apt_name,apartments.apt_location");
                        ->groupBy(DB::Raw('tenant_units.tenant_id'));
        $data=DB::table('received_payments')
                    ->whereDate("received_payments.date_paid", '>=', $fdate)
                    ->whereDate("received_payments.date_paid", '<=', $tdate)
                    ->leftJoinSub($tenantunits, 'tenantunits', function ($join) {
                        $join->on('received_payments.client_idno', '=', 'tenantunits.tenant_id'); 
                    })     
                    ->leftJoin("tenants","tenants.id_no","received_payments.client_idno")
                    //->leftJoin("tenant_units","tenant_units.tenant_id","received_payments.client_idno")
                    //->leftJoin("units","units.id","tenant_units.unit_id")
                    //->leftJoin("apartments","apartments.id","tenant_units.apartmentid")
                    ->selectRaw("received_payments.*,tenants.first_name,tenants.last_name,tenantunits.name,tenantunits.tenant_id,tenantunits.apartmentid,tenantunits.unit_id,tenantunits.name,tenantunits.category,tenantunits.apt_name,tenantunits.apt_location")
                    ->orderBy("received_payments.date_paid","asc")
                    ->get();
                    return view('payments.unallocpayments',compact(['data']));

    }
    public function bulk_invoice_form(){
        return view('invoices.bulkinvoice');
    }

    public function get_bulk_preview(Request $request){
        $month = $request->month;
        $year = $request->year;
        $type = $request->type;
        
        $monthName = Carbon::createFromFormat('m', $month)->format('F');
        $description = strtoupper($type) . ' INVOICE FOR ' . $monthName . ' ' . $year;
        
        // Get tenants who haven't been invoiced for this month/type
        $existingInvoices = DB::table('invoices')
            ->whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
            ->where('invtype', $type)
            ->pluck('clientid');
            
        $tenants = DB::table('tenant_units')
            ->where('tenant_units.status', 1)
            ->whereNotIn('tenant_units.tenant_id', $existingInvoices)
            ->leftJoin('units', 'units.id', 'tenant_units.unit_id')
            ->leftJoin('tenants', 'tenants.id_no', 'tenant_units.tenant_id')
            ->leftJoin('apartments', 'apartments.id', 'tenant_units.apartmentid')
            ->select(
                'tenants.id_no', 'tenants.first_name', 'tenants.last_name',
                'units.id as unit_id', 'units.name as unit_name', 'units.rent',
                'apartments.apt_name', 'tenant_units.tenant_id'
            )
            ->get();
            
        return response()->json([
            'tenants' => $tenants,
            'description' => $description,
            'month' => $month,
            'year' => $year,
            'type' => $type
        ]);
    }

    public function process_bulk_invoice(Request $request){
        $selectedTenants = $request->selected_tenants;
        $month = $request->month;
        $year = $request->year;
        $type = $request->type;
        $description = $request->description;
        
        $invoiceCount = 0;
        
        foreach($selectedTenants as $tenantData){
            $invoice = new invoice;
            $invoice->clientid = $tenantData['tenant_id'];
            $invoice->unitid = $tenantData['unit_id'];
            $invoice->amount = $type == 'rent' ? $tenantData['rent'] : 200; // Default amount for other types
            $invoice->invtype = $type;
            $invoice->invoice_no = 'INV' . date('His') . rand(100, 999);
            $invoice->note = $description;
            $invoice->save();
            $invoiceCount++;
        }
        
        return response()->json([
            'success' => true,
            'message' => $invoiceCount . ' invoices created successfully'
        ]);
    }
}
