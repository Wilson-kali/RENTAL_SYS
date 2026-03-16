<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\MessageBag;
use Carbon\Carbon;
use AfricasTalking\SDK\AfricasTalking;
use App\Models\tenant;
use App\Models\apartment;
use App\Models\unit;
use App\Models\unit_category;
use App\Models\invoice;
use App\Models\tenant_unit;
use App\Models\waterbill;
use App\Models\received_payment;  
use App\Models\refund; 
use App\Models\user;
use App\Models\budget_item;
use App\Models\login_log;
use Mail;
use App\Mail\mail_platform;



class manageapartment extends Controller
{
    public function new_tenant(){
        $units=DB::table('units')
                    ->where("units.occupied_status",0)
                    ->leftJoin("apartments","apartments.id","units.apartment_id")
                    ->selectRaw("units.*,apartments.apt_name")
                    ->get();
        return view('tenants.addtenant',compact(['units']));
    }

    public function add_tenant(Request $request){
        if(DB::table("tenants")->where("tenants.id_no",$request->idno)->exists()){
            return back()->with(['error'=>'Tenant ID number exists']);
        }
        else{
        if($request->has('unitid')){
        $unit=explode('/',$request->unitid);
        $updateunit=unit::where('id',$unit[0])->update(['occupied_status'=>1]);
        $tenant= new tenant;
        $tenant->first_name=$request->fname;
        $tenant->last_name=$request->lname;
        $tenant->gender=$request->gender;
        $tenant->id_no=$request->idno;
        $tenant->phone_no=$request->phone;
        $tenant->email=$request->email;
        $tenant->account_status=0;
        $tenant->employer=$request->employer;
        $tenant->branch=$request->branch;
        $tenant->position=$request->position;
        $tenant->cellno=$request->cellno;
        $tenant->contactperson=$request->contactperson;
        $tenant->payment_date=$request->expdate;
        $tenant->save();
        $tenantid=$tenant->id_no;

        $tenantunits= new tenant_unit;
        $tenantunits->unit_id=$unit[0];
        $tenantunits->apartmentid=$unit[2];
        $tenantunits->tenant_id=$tenantid;
        $tenantunits->date_occupied=date('Y-m-d');
        $tenantunits->status=1;
        $tenantunits->save();

        $invoice= new invoice;
        $invoice->clientid=$tenantid;
        $invoice->unitid=$unit[0];
        $invoice->amount=$unit[1];
        $invoice->invtype='deposit';
        $invoice->invoice_no='INV'.rand(9,999).rand(1,999);
        $invoice->note='Deposit INVOICE FOR'.' '.\Carbon\Carbon::now()->format('M Y');
        $invoice->save();
        return redirect('tenantprofile/'.$request->idno)->with(['success'=>'Tenant added succesfully']);
        }
        else{
            return back()->with(['warning'=>'Kindly select apartment unit']);
        }
    }
    }

    public function view_tenant(){
        if((Auth::user()->role)=='admin'){
        $tenantunits=DB::table('tenant_units')
                            ->where("tenant_units.status",1)
                            ->leftJoin("units","units.id","tenant_units.unit_id")
                            ->leftJoin("apartments","apartments.id","tenant_units.apartmentid")
                            ->select(DB::Raw('tenant_units.tenant_id'),DB::Raw('max(tenant_units.apartmentid) as apartmentid'),DB::Raw('max(tenant_units.unit_id) as unit_id'),DB::Raw("group_concat(units.name SEPARATOR ', ') as name"),DB::Raw("group_concat(units.category SEPARATOR ', ') as category"),DB::Raw("max(apartments.apt_name) as apt_name"),DB::Raw("max(apartments.apt_location) as apt_location"))
                            //->select(DB::Raw('tenant_units.tenant_id'),DB::Raw('max(tenant_units.apartmentid) as apartmentid'),DB::Raw('max(tenant_units.unit_id) as unit_id'))
                            //->selectRaw("tenant_units.tenant_id,tenant_units.apartmentid,tenant_units.unit_id,units.name,units.category,apartments.apt_name,apartments.apt_location");
                            ->groupBy(DB::Raw('tenant_units.tenant_id'));
        $clients=DB::table('tenants')
                    //->leftJoin("tenant_units","tenant_units.tenant_id","tenants.id_no")
                    ->leftJoinSub($tenantunits, 'tenantunits', function ($join) {
                        $join->on('tenants.id_no', '=', 'tenantunits.tenant_id'); 
                       })               
                   // ->selectRaw("tenants.*,units.name,units.category,apartments.apt_name,apartments.apt_location")
                   // ->groupBy("tenants.id")
                    ->orderBy("tenants.id","desc")
                    ->get();
        }
        else{
            $tenantunits=DB::table('tenant_units')
                            ->where("tenant_units.apartmentid",Auth::user()->apartment)
                            ->where("tenant_units.status",1)
                            ->leftJoin("units","units.id","tenant_units.unit_id")
                            ->leftJoin("apartments","apartments.id","tenant_units.apartmentid")
                            ->select(DB::Raw('tenant_units.tenant_id'),DB::Raw('max(tenant_units.apartmentid) as apartmentid'),DB::Raw('max(tenant_units.unit_id) as unit_id'),DB::Raw("group_concat(units.name SEPARATOR ', ') as name"),DB::Raw("group_concat(units.category SEPARATOR ', ') as category"),DB::Raw("max(apartments.apt_name) as apt_name"),DB::Raw("max(apartments.apt_location) as apt_location"))
                            //->select(DB::Raw('tenant_units.tenant_id'),DB::Raw('max(tenant_units.apartmentid) as apartmentid'),DB::Raw('max(tenant_units.unit_id) as unit_id'))
                            //->selectRaw("tenant_units.tenant_id,tenant_units.apartmentid,tenant_units.unit_id,units.name,units.category,apartments.apt_name,apartments.apt_location");
                            ->groupBy(DB::Raw('tenant_units.tenant_id'));
        $clients=DB::table('tenants')
                    //->leftJoin("tenant_units","tenant_units.tenant_id","tenants.id_no")
                    ->JoinSub($tenantunits, 'tenantunits', function ($join) {
                        $join->on('tenants.id_no', '=', 'tenantunits.tenant_id'); 
                       })               
                   // ->selectRaw("tenants.*,units.name,units.category,apartments.apt_name,apartments.apt_location")
                   // ->groupBy("tenants.id")
                    ->orderBy("tenants.id","desc")
                    ->get();
        }
        return view('tenants.tenantlist',compact(['clients']));
    }

    public function edittenant_profile($idno){
        $data=tenant::where('id_no',$idno)->get();
        $day=range(1,31);
        return view('tenants.edittenant',compact(['idno','data','day']));
    }

    public function savetenant_update(Request $request,$idno){
        $update=tenant::where('id_no',$idno)->update([
            'first_name'=>$request->fname,
            'last_name'=>$request->lname, 
            'id_no'=>$request->idno,
            'phone_no'=>$request->phone,
            'email'=>$request->email,
            'payment_date'=>$request->expdate
        ]);

        $unitupdate=tenant_unit::where('tenant_id',$idno)->update(['tenant_id'=>$request->idno]);
        $water=waterbill::where('clientid',$idno)->update(['clientid'=>$request->idno]);
        $invoice=invoice::where('clientid',$idno)->update(['clientid'=>$request->idno]);
        $payment=received_payment::where('client_idno',$idno)->update(['client_idno'=>$request->idno]);
        $msg=$request->fname.' '.$request->lname.' '.'profile updated succesfully';
        return redirect('viewtenants')->with(['success'=>$msg]);
    }

    public function get_unitwaterbill($idno){
        $tunits=DB::table('tenant_units')
                    ->where("tenant_units.tenant_id",$idno)
                    ->where("tenant_units.status",1)
                    ->leftJoin("units","units.id","tenant_units.unit_id")
                    ->selectRaw("tenant_units.*,units.name")
                    ->get();
        $client=tenant::where('id_no',$idno)->get();
        return view('invoices.unitwaterbill',compact(['idno','tunits','client']));

    }

    public function fetch_unitwaterbill(Request $request,$idno){
        $data=explode('/',$request->unitid);
        $client=tenant::where('id_no',$idno)->get();
        $unid=$data[0];
        $aptid=$data[1];
        $previous=waterbill::where('unitid',$unid)->orderBy('id','desc')->first();
        return view('invoices.addwaterbill',compact(['client','previous','unid','aptid']));
    }

    //water bills function to be deleted
    public function new_waterbill($idno){
        $client=tenant::where('id_no',$idno)->get();
        $unitid=tenant_unit::where(['tenant_id'=>$idno,'status'=>1])->first();
        $unid=$unitid->unit_id;
        $aptid=$unitid->apartmentid;
        $previous=waterbill::where('unitid',$unid)->orderBy('id','desc')->first();
        return view('invoices.addwaterbill',compact(['client','previous','unid','aptid']));
    }

    public function add_waterbill(Request $request,$aptid,$unid){
        $margin=$request->creading-$request->preading;
        $newbill= new waterbill;
        $newbill->clientid=$request->idno;
        $newbill->apartmentid=$aptid;
        $newbill->unitid=$unid;
        $newbill->type='waterbill';
        $newbill->invoice_no='INV'.rand(9,999).date('is');
        $newbill->previous=$request->preading; 
        $newbill->current=$request->creading;
        $newbill->unitcharge=$request->unitcharge;
        $newbill->subtotal=$margin*$request->unitcharge;
        $newbill->date=$request->date;
        $newbill->notes=$request->notes;
        $newbill->created_by='Admin';
        $newbill->save();
        return redirect('viewtenants')->with(['success'=>'Water bill has been added succesfully']);
    }

    public function addmanual_invoice(Request $request,$idno){
        // $unitid=tenant_unit::where(['tenant_id'=>$idno,'status'=>1])->first();
        // $unid=$unitid->unit_id;
        $invoice= new invoice;
        $invoice->clientid=$idno;
        $invoice->unitid=$request->unitid;
        $invoice->amount=$request->amount;
        $invoice->invtype=$request->purpose;
        $invoice->invoice_no='INV'.rand(9,999).rand(1,999);
        $invoice->note=$request->note;
        $invoice->save(); 
        return back()->with(['success'=>'Invoice added succesfully']);
    }
    

    public function waterbill_list(){
        if((Auth::user()->role)=='admin'){
        $data=DB::table('waterbills')
                // ->whereMonth('waterbills.created_at',date('m'))
                // ->whereYear('waterbills.created_at', date('Y'))
                ->leftJoin("tenants","tenants.id_no","waterbills.clientid")
                ->leftJoin("apartments","apartments.id","waterbills.apartmentid")
                ->leftJoin("units","units.id","waterbills.unitid")
                ->selectRaw("waterbills.*,tenants.first_name,tenants.last_name,apartments.apt_name,units.name")
                ->orderBy("waterbills.date","desc")
                ->get();
        }
        else{
            $data=DB::table('waterbills')
                // ->whereMonth('waterbills.created_at',date('m'))
                // ->whereYear('waterbills.created_at', date('Y'))
                ->where("waterbills.apartmentid",Auth::user()->apartment)
                ->leftJoin("tenants","tenants.id_no","waterbills.clientid")
                ->leftJoin("apartments","apartments.id","waterbills.apartmentid")
                ->leftJoin("units","units.id","waterbills.unitid")
                ->selectRaw("waterbills.*,tenants.first_name,tenants.last_name,apartments.apt_name,units.name")
                ->orderBy("waterbills.id","desc")
                ->get();
        }
        return view('invoices.allwaterbills',compact(['data']));
    }
    public function deleteWaterBill($id){
        waterbill::where('id',$id)->delete();
        return back()->with(['success'=>'Water bill deleted succesfully']);
    }

    public function apartment_list(){
        $item=apartment::orderBy('id','desc')->get();
        return view('apartments.apartmentlist',compact(['item']));
    }

    public function add_apartment(Request $request){
        $apartment= new apartment;
        $apartment->apt_name=$request->name;
        $apartment->apt_location=$request->location;
        //$apartment->contact=$request->contact;
        $apartment->save();
        $id=$apartment->id;
        return redirect('aptunits/'.$id)->with(['success'=>'Apartment added succesfully']);
    }

    public function edit_apartmentunit($id){
        $data=DB::table('units')
                    ->where("units.id",$id)
                    ->leftJoin("apartments","apartments.id","units.apartment_id")
                    ->selectRaw("units.*,apartments.apt_name")
                    ->get();
        return view('apartments.editunit',compact(['data','id']));
    }

    public function save_unitupdate(Request $request,$id){
        $data=unit::where('id',$id)->update([
            'name'=>$request->unitname,
            'category'=>$request->category,
            'rent'=>$request->rent,
            'deposit'=>$request->deposit
        ]);
        return back()->with(['success'=>'Unit updated succesfully']);
    }

    public function apartment_units($id){
        $apt=apartment::where('id',$id)->get();
        $aptunits=unit::where('apartment_id',$id)->orderBy('id','desc')->get();
        $category=unit_category::all();
        return view('apartments.aptprofile',compact('id','apt','aptunits','category'));
    }

    public function category_list(){
        $units=unit_category::all();
        return view('apartments.categorylist',compact('units'));
    }

    public function add_category(Request $request){
        $category= new unit_category;
        $category->category_name=$request->name;
        $category->save();
        return back()->with(['success'=>'Category added succesfully']);
    }

    public function add_apartmentunit(Request $request,$id){
    $unit= new unit;
    $unit->apartment_id=$id;
    $unit->name=$request->name;
    $unit->category=$request->category;
    $unit->rent=$request->rent;
    $unit->deposit=$request->deposit;
    $unit->occupied_status=0;
    $unit->save();
    return back()->with(['success'=>'Unit added succesfully']);
    }

    public function tenant_profile($idno){
        //$tunits=tenant_unit::where(['tenant_id'=>$idno,'occupied_status'=>1])->get();
        $tunits=DB::table('tenant_units')
                    ->where("tenant_units.tenant_id",$idno)
                    ->where("tenant_units.status",1)
                    ->leftJoin("units","units.id","tenant_units.unit_id")
                    ->selectRaw("tenant_units.*,units.name")
                    ->get();
        $activeunits=DB::table('tenant_units')
                    ->where("tenant_units.tenant_id",$idno)
                    ->where("tenant_units.status",1)
                    ->leftJoin("units","units.id","tenant_units.unit_id")
                    ->selectRaw("tenant_units.*,units.name")
                    ->get();
        $details=tenant::where('id_no',$idno)->get();
        $payments=received_payment::where('client_idno',$idno)->orderBy('id','desc')->get();
        $employment=tenant::where('id_no',$idno)->get();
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
        $invoicelist=$waterbill->merge($invoices);
        $sortinvoice=$invoicelist->sortBy('date'); 
        return view('tenants.tenantprofile',compact(['idno','details','payments','employment','sorted','sortinvoice','tunits','activeunits']));
    }

    public function vacatetenant($idno){
    $profile=tenant::where('id_no',$idno)->update(['account_status'=>'1']);
    $unit=tenant_unit::where(['tenant_id'=>$idno,'status'=>1])->first();
    $unit->update(['vacate_date'=>date('Y-m-d'),'status'=>2]);
    $unitid=$unit->unit_id;
    $updateunit=unit::where('id',$unitid)->update(['occupied_status'=>0]);
    return back()->with(['success'=>'Unit vacated succesfully']);
    }

    public function vacate_tunit($unitid,$id){
    $unit=tenant_unit::where(['id'=>$id])->first();
    $unit->update(['vacate_date'=>date('Y-m-d'),'status'=>2]);
    //$unitid=$unit->unit_id;
    $updateunit=unit::where('id',$unitid)->update(['occupied_status'=>0]);
    return back()->with(['success'=>'Unit vacated succesfully succesfully']);
    }

    public function activate_tenant($idno){
    $units=DB::table('units')
                    ->where("units.occupied_status",0)
                    ->leftJoin("apartments","apartments.id","units.apartment_id")
                    ->selectRaw("units.*,apartments.apt_name")
                    ->get();
    $details=tenant::where('id_no',$idno)->get();
    return view('tenants.activationpage',compact(['units','details']));
    }

    public function update_tenant(Request $request){
        if($request->has('unitid')){
            $unit=explode('/',$request->unitid);
            $updateunit=unit::where('id',$unit[0])->update(['occupied_status'=>1]);
            $tenant= tenant::where('id_no',$request->idno)->update([
            'first_name'=>$request->fname,
            'last_name'=>$request->lname,
            'gender'=>$request->gender,
            'id_no'=>$request->idno,
            'phone_no'=>$request->phone,
            'email'=>$request->email,
            'account_status'=>0,
            'employer'=>$request->employer,
            'branch'=>$request->branch,
            'position'=>$request->position,
            'cellno'=>$request->cellno,
            'contactperson'=>$request->contactperson
            ]);
            $tenantid=$request->idno;
    
            $tenantunits= new tenant_unit;
            $tenantunits->unit_id=$unit[0];
            $tenantunits->apartmentid=$unit[2];
            $tenantunits->tenant_id=$tenantid;
            $tenantunits->date_occupied=date('Y-m-d');
            $tenantunits->status=1;
            $tenantunits->save();
    
            $invoice= new invoice;
            $invoice->clientid=$tenantid;
            $invoice->amount=$unit[1];
            $invoice->invtype='deposit';
            $invoice->invoice_no='INV'.rand(9,999).rand(1,999);
            $invoice->note=date('Y-m-d');
            $invoice->save();
            return redirect('tenantprofile/'.$request->idno)->with(['success'=>'Tenant account activated succesfully']);
            }
            else{
                return back()->with(['warning'=>'Kindly select apartment unit']);
            }
    }

    public function add_newuser(){
        $apartment=apartment::all();
        return view('users.adduser',compact(['apartment']));
    }

    public function save_newuser(Request $request){
        if(DB::table('users')->where('email',$request->email)->exists()) {
            return back()->with(['warning'=>'Email address exists']);
        }
        $user = new user;
        $user->fname=$request->fname;
        $user->lname=$request->lname;
        $user->gender=$request->gender;
        $user->account_status=0;
        $user->id_no=$request->idno;
        $user->role=$request->role;
        $user->apartment=$request->apartment;
        $user->phone_number=$request->phone;
        $user->email=$request->email;
        $user->password=Hash::make($request->password);
        $user->save();
        return back()->with(['success'=>'User created succcesfully']);

    }

    public function user_login(Request $request){
        $credentials = $request->validate([
            'email' => ['required'],
            'password' => ['required'],
            //'passwword'  => Hash::make($request->password),
        ]);
 
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
           //$name = Auth::user()->username;
           //return view('dashboard.home',compact(['name']));
           $status=Auth::user()->account_status;
           if($status==1){
            Auth::logout();
 
                $request->session()->invalidate();
             
                $request->session()->regenerateToken();
 
                return redirect('/')->with([
                'error' => 'Account is deactivated'  
            ]);
           }

           $log = new login_log;
           $log->user_id=Auth::user()->id;
           $log->date=date('Y-m-d H-i-s',strtotime('+3 hours'));
           $log->save();

           return redirect('home'); 

        }
 
        return back()->with([
            'error' => 'Invalid credentials'
        ]);
    }

    public function users_list(){
        $data=user::all();
        return view('users.userlist',compact(['data']));
    }

    public function login_page(){
        if (Auth::check()) {
        return redirect('home');
    }
    return view('users.login');
    }

    public function user_logout(Request $request)
    {
    Auth::logout();
 
    $request->session()->invalidate();
 
    $request->session()->regenerateToken();
 
    return redirect('/');
    }

    public function deactivate_user($userid){
        $deactivate=user::where('id',$userid)->update(['account_status'=>1]);
        return back()->with(['success'=>'Account deactivated succesfully']);
    }

    public function activate_user($userid){
        $deactivate=user::where('id',$userid)->update(['account_status'=>0]);
        return back()->with(['success'=>'Account activated succesfully']);
    }

    public function add_tunit($idno){
        $client=tenant::where('id_no',$idno)->get();
        $units=unit::where('occupied_status',0)->get();

        return view('tenants.addtenantunit',compact(['client','units','idno']));
    }

    public function save_unit(Request $request,$idno){
       
        if($request->has('unitid')){
        $unit=explode('/',$request->unitid);
        $updateunit=unit::where('id',$unit[0])->update(['occupied_status'=>1]);

        $tenantunits= new tenant_unit;
        $tenantunits->unit_id=$unit[0];
        $tenantunits->apartmentid=$unit[2];
        $tenantunits->tenant_id=$idno;
        $tenantunits->date_occupied=date('Y-m-d');
        $tenantunits->status=1;
        $tenantunits->save();

        $invoice= new invoice;
        $invoice->clientid=$idno;
        $invoice->unitid=$unit[0];
        $invoice->amount=$unit[1];
        $invoice->invtype='rent';
        $invoice->invoice_no='INV'.rand(9,999).rand(1,999); 
        $invoice->note='RENT INVOICE FOR'.' '.\Carbon\Carbon::now()->format('M Y');
        $invoice->save();
        return redirect('tenantprofile/'.$idno)->with(['success'=>'Tenant added succesfully']);
        }
        else{
            return back()->with(['warning'=>'Kindly select apartment unit']);
        }
    }

    public function user_logs(){
        $data=DB::table('login_logs')
                    ->leftJoin("users","users.id","login_logs.user_id")
                    ->selectRaw("login_logs.*,users.fname,users.lname")
                    ->orderBy("login_logs.id","desc")
                    ->get();
        return view('users.userlogs',compact(['data']));

    }

    public function sms_receiver(){
        $clients=tenant::all();
        return view('communication.sendsms',compact(['clients']));
    }

    public function forward_sms(Request $request){
        $username = 'benmutua'; 
        $apiKey   = '23fc2b89bc20df4a1013f528c062a3098dbbda0abcaa1ce64e0f4d4649b8d85e';
        $AT       = new AfricasTalking($username, $apiKey);

        // Get one of the services
        $sms      = $AT->sms();
        $msg= $request->msg;
        $phone=$request->phone;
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
        return back()->with(['success'=>'SMS sent succesfully']);
    }

    public function all_aptunits(){
        $aptunits=DB::table('units')
                        ->leftJoin("apartments","apartments.id","units.apartment_id")
                        ->selectRaw("units.*,apartments.apt_name")
                        ->get();
        return view("apartments.unitlist",compact(['aptunits']));
    }

    public function occupied_aptunits(){
        $aptunits=DB::table('units')
                        ->where("units.occupied_status",1)
                        ->leftJoin("apartments","apartments.id","units.apartment_id")
                        ->selectRaw("units.*,apartments.apt_name")
                        ->get();
        return view("apartments.unitlist",compact(['aptunits'])); 
    }

    public function vacant_aptunits(){
        $aptunits=DB::table('units')
                        ->where("units.occupied_status",0)
                        ->leftJoin("apartments","apartments.id","units.apartment_id")
                        ->selectRaw("units.*,apartments.apt_name")
                        ->get();
        return view("apartments.unitlist",compact(['aptunits']));
    }

    public function payments_report(){
        $date=date('Y-m-d');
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
                    //->leftJoin("tenants","tenants.id_no","received_payments.client_idno")
                    //->selectRaw("received_payments.*,tenants.first_name,tenants.last_name,tenantunits.name,tenantunits.tenant_id,tenantunits.apartmentid,tenantunits.unit_id,tenantunits.name,tenantunits.category,tenantunits.apt_name,tenantunits.apt_location")
                    ->select(DB::Raw('max(tenantunits.apt_name) as aptname'),DB::Raw('sum(received_payments.amount) as amount'))
                    ->groupBy('tenantunits.apt_name')
                    //->orderBy("received_payments.id","desc")
                    ->get();
        return view('reports.paymentsreport',compact(['data','date']));
    }

    public function filter_paymentsreport(Request $request){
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
                    ->where("received_payments.date_paid", '>=', $fdate)
                    ->where("received_payments.date_paid", '<=', $tdate)
                    ->leftJoinSub($tenantunits, 'tenantunits', function ($join) {
                        $join->on('received_payments.client_idno', '=', 'tenantunits.tenant_id'); 
                    })     
                    ->select(DB::Raw('max(tenantunits.apt_name) as aptname'),DB::Raw('sum(received_payments.amount) as amount'))
                    ->groupBy('tenantunits.apt_name')
                    //->orderBy("received_payments.id","desc")
                    ->get();
        return view('reports.paymentsreport',compact(['data','fdate','tdate']));
    }

    public function expenses_report(){
        $date=date('Y-m-d');
        $data=DB::table('budget_items')
                    ->whereMonth('budget_items.created_at',date('m'))
                    ->whereYear('budget_items.created_at', date('Y'))
                    ->select(DB::Raw('max(budget_items.apartment) as name'),DB::Raw('sum(budget_items.subtotal) as amount'))
                    ->groupBy('budget_items.apartment')
                    ->get();
        return view('reports.expensesreport',compact(['data','date']));

    }

    public function filter_expensesreport(Request $request){
        $fdate=$request->fdate;
        $tdate=$request->tdate;
        $data=DB::table('budget_items')
                    ->where("budget_items.created_at", '>=', $fdate)
                    ->where("budget_items.created_at", '<=', $tdate)
                    ->select(DB::Raw('max(budget_items.apartment) as name'),DB::Raw('sum(budget_items.subtotal) as amount'))
                    ->groupBy('budget_items.apartment')
                    ->get();
        return view('reports.expensesreport',compact(['data','fdate','tdate']));
    }

    public function delete_apartment($id){
        $aptdelete=apartment::where('id',$id)->delete();
        $unitdelete=unit::where('apartment_id',$id)->delete();
        return back()->with(['success'=>'apartment deleted succsfully']);
    }

    public function delete_unit($id){
        $unitdelete=unit::where('id',$id)->delete();
        return back()->with(['success'=>'Unit deleted succsfully']);
    }

    public function view_aptupdate($id){
        $data=apartment::where('id',$id)->get();
        return view('apartments.editapartment',compact(['id','data']));
    }

    public function save_aptupdate(Request $request,$id){
        $aptupdate=apartment::where('id',$id)->update(['apt_name'=>$request->aptname,'apt_location'=>$request->aptlocation,'contact'=>$request->contact]);
        return redirect('apartmentlist')->with(['success'=>'Apartment details updated succesfully']);
    }
    
    public function bulk_sms(){
        $data=apartment::all();
        return view('communication.bulksms',compact(['data']));
    }
    public function bulk_email(){
        $data=apartment::all();
        return view('communication.sendemail',compact(['data']));
    }

    public function sms_tenants(Request $request){
        
        $tenants=DB::table('tenant_units')
                        ->where('tenant_units.apartmentid',$request->apt)
                        ->where('tenant_units.status',1)
                        ->leftJoin('tenants','tenants.id_no','tenant_units.tenant_id')
                        ->selectRaw("tenants.phone_no as phone")
                        ->get();
        $msg= $request->msg;
        
        foreach($tenants as $tenants){
                $username = 'benmutua'; 
                $apiKey   = '23fc2b89bc20df4a1013f528c062a3098dbbda0abcaa1ce64e0f4d4649b8d85e';
                $AT       = new AfricasTalking($username, $apiKey);

                // Get one of the services
                $sms      = $AT->sms();          
                $phone=$tenants->phone;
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
                }
        return back()->with(['success'=>'Messages sent succesfully']);

    }

    public function email_tenants(Request $request){
        $tenants=DB::table('tenant_units')
                        ->where('tenant_units.apartmentid',$request->apt)
                        ->where('tenant_units.status',1)
                        ->leftJoin('tenants','tenants.id_no','tenant_units.tenant_id')
                        ->selectRaw("tenants.email as email")
                        ->get();
        $note=$request->subject;
        $output=$request->body; 
        foreach($tenants as $tenants){
          
                Mail::to($tenants->email)->send(new mail_platform($output,$note)); 

                if (Mail::failures()) {
                    // return response()->Fail('Sorry! Please try again latter');
                    // dd('Not sent');
                }else{
                    // return response()->success('Great! Successfully send in your mail');
                    // dd('sent');
                }
            //Mail::to($email)->send(new invoicingmail($unit,$rent,$getemail,$tenant,$note));
        }

        return back()->with(['success'=>'mails sents succesfuly']);


    }
    
    public function tenant_agreement($id){
         $getemail=tenant::where('id_no',$id)->first();
         $date=date('Y-m-d');
         $tunits=DB::table('tenant_units')
                    ->where('tenant_units.tenant_id',$id)
                    ->where("tenant_units.status",1)
                    ->leftJoin('units','units.id','tenant_units.unit_id')
                    ->select(DB::Raw("group_concat(units.name SEPARATOR ', ') as name"),DB::Raw("group_concat(units.rent SEPARATOR ', ') as rent"))
                    ->groupBy('tenant_units.tenant_id')
                    ->get();
                    return view('tenants.agreement',compact(['getemail','tunits','date'])); 

    }

    public function delete_tenant($idno){
        // Free up occupied units
        $tenantUnits = tenant_unit::where('tenant_id', $idno)->get();
        foreach($tenantUnits as $tenantUnit) {
            unit::where('id', $tenantUnit->unit_id)->update(['occupied_status' => 0]);
        }
        
        // Delete related records
        tenant_unit::where('tenant_id', $idno)->delete();
        waterbill::where('clientid', $idno)->delete();
        invoice::where('clientid', $idno)->delete();
        received_payment::where('client_idno', $idno)->delete();
        refund::where('client_id', $idno)->delete();
        
        // Delete tenant
        tenant::where('id_no', $idno)->delete();
        
        return back()->with(['success' => 'Tenant deleted successfully']);
    }
}
