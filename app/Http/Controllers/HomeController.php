<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Models\user;
use App\Models\tenant;
use App\Models\apartment;
use App\Models\unit;
use App\Models\unit_category;
use App\Models\invoice;
use App\Models\tenant_unit;
use App\Models\waterbill;
use App\Models\received_payment;  
use App\Models\refund;
use App\Models\budget_item;
use App\Models\budget;
use Carbon\Carbon;


class HomeController extends Controller
{

    /**
     * Show the application home.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        if((Auth::user()->role)=='admin'){
        $fromDate = Carbon::now()->subMonth()->startOfMonth()->toDateString();
        $tillDate = Carbon::now()->subMonth()->endOfMonth()->toDateString();
        // log::info($fromDate);
        // log::info($tillDate);   
        $apartments=apartment::count();
        $units=unit::count();
        $occupiedunits=unit::where('occupied_status',1)->count();
        $vacantunits=unit::where('occupied_status',0)->count();
        $totalrent=unit::sum('rent');
        $expectedrent=unit::where('occupied_status',1)->sum('rent');
        $vacantrent=unit::where('occupied_status',0)->sum('rent');
        $rentinvoice=invoice::where('invtype','rent')->sum('amount');
        $allinvoice=invoice::sum('amount');
        // $invoicecount=invoice::count();
        // $receipts=received_payment::count();
        $invoicecount=invoice::whereMonth('created_at',date('m'))->whereYear('created_at', date('Y'))->count();
        $receipts=received_payment::whereMonth('date_paid',date('m'))->whereYear('date_paid', date('Y'))->count();
        //$receipts=received_payment::count();
        $waterbillcount=waterbill::count();
        $waterbills=waterbill::sum('subtotal');
        $receivedpayments=received_payment::sum('amount');
        //$expenses=budget_item::sum('subtotal');
        //log::info($receivedpayments);
        $arrears=$allinvoice+$waterbills-$receivedpayments;
        $expensecount=budget_item::count();
        $totalexpense=budget_item::sum('subtotal');
        $budgetcount=budget::count();
        $totalbudget=budget::sum('amount');
        $waterlastmonth = waterbill::whereBetween('created_at',[$fromDate,$tillDate])->sum('subtotal');
        $waterconsumer=waterbill::whereBetween('created_at',[$fromDate,$tillDate])->max('subtotal');
        $monthlypaid=received_payment::whereMonth('date_paid',date('m'))->whereYear('date_paid', date('Y'))->sum('amount');
        $monthlyinvoice=invoice::whereMonth('created_at',date('m'))->whereYear('created_at', date('Y'))->sum('amount');
        //month chart
        $monthchart=[];
        $month=DB::table('received_payments')
                         ->whereYear("date_paid",date('Y'))
                         ->select(DB::raw('sum(amount) as amount'),  DB::raw('MONTH(date_paid)  as month'),DB::raw("max(date_paid)  as date"))
                         ->groupby('month')
                         ->get();
         foreach($month as $month){
          $monthchart[]=\Carbon\Carbon::parse($month->date)->format('M Y');
         }
 
         //dd($monthly);
         $paidchart=[];
         $year=DB::table('received_payments')
                     ->whereYear("date_paid",date('Y'))
                     ->select(DB::raw('sum(amount) as amount'),  DB::raw('MONTH(date_paid)  as month'))
                     ->groupby('month')
                     ->get();
         foreach($year as $year){
             $paidchart[]=$year->amount;
         }
        //$monthlywater=waterbill::whereBetween('created_at',[$fromDate,$tillDate])->sum('subtotal'); 
        return view('dashboard.home',compact(['apartments','units','occupiedunits','vacantunits','totalrent','expectedrent','vacantrent','allinvoice','waterbills','receivedpayments','totalexpense','expensecount','arrears','invoicecount','receipts','waterbillcount','waterlastmonth','waterconsumer','budgetcount','totalbudget','monthlypaid','monthlyinvoice','monthchart','paidchart']));
     }
     else{
        return view('dashboard.caretaker');
     }
    }

    /**
     * Show the application contact.
     *
     * @return \Illuminate\View\View
     */
    public function contact()
    {
        return view('dashboard.contact');
    }
    
}