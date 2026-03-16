@extends('layouts.app', [
    'class' => '',
    'elementActive' => 'home'
])

@section('content')
@include('layouts.partials.flashmsg')
 <main>
            <div class="container-fluid">
                <div class="row mt-2 mb-4">
                <div class="col-2">
                    <h3 >Overview</h3>
                </div>
                    </div>
                
                <div class="row">
                    <div class="col-xl-3 col-md-6 mb-2">
                        <div class="card text-white mb-2" style="background-color:#FF5733">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs  mb-1">Apartments</div>
                                        <div class="h5 mt-1 font-weight-bold text-gray-800">{{number_format($apartments)}}</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="far fa-building fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer d-flex align-items-center justify-content-between">
                                <a class="small text-white stretched-link" href="#">View</a>
                                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-2">
                        <div class="card  text-white mb-2" style="background-color:#FF5733">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs  mb-1">Units <span class="badge bg-info"> {{number_format($units)}}</span></div>
                                        <div class="h5 mt-1 font-weight-bold text-gray-800">Ksh {{number_format($totalrent)}}</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-home fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer d-flex align-items-center justify-content-between">
                                <a class="small text-white stretched-link" href="#">View</a>
                                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-2">
                        <div class="card  text-white mb-2" style="background-color:#FF5733">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs  mb-1">Occupied units <span class="badge bg-info">{{number_format($occupiedunits)}}</span></div>
                                        <div class="h5 mt-1 font-weight-bold text-gray-800">Ksh {{number_format($expectedrent)}}</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-house-user fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer d-flex align-items-center justify-content-between">
                                <a class="small text-white stretched-link" href="#">View</a>
                                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-2">
                        <div class="card  text-white mb-2" style="background-color:#FF5733">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs  mb-1">Vacant units <span class="badge bg-info">{{number_format($vacantunits)}}</span></div>
                                        <div class="h5 mt-1 font-weight-bold text-gray-800">Ksh {{number_format($vacantrent)}}</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-house-damage fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer d-flex align-items-center justify-content-between">
                                <a class="small text-white stretched-link" href="#">View</a>
                                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--<div class="row">
                                     <div class="col-xl-3  col-md-6 mb-2">
                        <div class="card  text-white mb-2" style="background-color:#5BFF33">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs  mb-1">Rent,deposit & garbage <span class="badge bg-secondary"> {{number_format($invoicecount)}}</span></div>
                                        <div class="h5 mt-1 font-weight-bold text-gray-800">Ksh {{number_format($monthlyinvoice)}} </div>
                                    </div>
                                    <div class="col-auto mr-0">
                                        <i class="fas fa-piggy-bank fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer d-flex align-items-center justify-content-between">
                                <a class="small text-white stretched-link" href="#">View</a>
                                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-2">
                        <div class="card text-white mb-2" style="background-color:#49EAFA">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs  mb-1">Water bills <span class="badge bg-warning">{{number_format($waterbillcount)}}</span></div>
                                        <div class="h5 mt-1 font-weight-bold text-gray-800">Ksh {{number_format($waterbills)}}</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-minus-square fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer d-flex align-items-center justify-content-between">
                                <a class="small text-white stretched-link" href="#">View</a>
                                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-2">
                        <div class="card text-white mb-2" style="background-color:#49EAFA">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs  mb-1">Water consumption</div>
                                        <div class="h5 mt-1 font-weight-bold text-gray-800">last month: Ksh {{number_format($waterlastmonth)}}</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-minus-square fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer d-flex align-items-center justify-content-between">
                                <a class="small text-white stretched-link" href="#">View</a>
                                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-2">
                        <div class="card text-white mb-2" style="background-color:#49EAFA">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs  mb-1">Highest water consumer <span class="badge bg-primary"></span></div>
                                        <div class="h5 mt-1 font-weight-bold text-gray-800">last month: Ksh {{number_format($waterconsumer)}}</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-minus-square fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer d-flex align-items-center justify-content-between">
                                <a class="small text-white stretched-link" href="#">View</a>
                                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xl-3 col-md-6 mb-2">
                        <div class="card  bg-warning text-white mb-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs  mb-1">Expenses <span class="badge bg-secondary"> {{number_format($expensecount)}}</span></div>
                                        <div class="h5 mt-1 font-weight-bold text-gray-800">Ksh {{number_format($totalexpense)}}</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-folder-open fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer d-flex align-items-center justify-content-between">
                                <a class="small text-white stretched-link" href="#">View</a>
                                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-2">
                        <div class="card bg-warning text-white mb-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs  mb-1">Budgets <span class="badge bg-success">{{number_format($budgetcount)}}</span></div>
                                        <div class="h5 mt-1 font-weight-bold text-gray-800">Ksh {{number_format($totalbudget)}}</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-folder-open fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer d-flex align-items-center justify-content-between">
                                <a class="small text-white stretched-link" href="#">View</a>
                                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-2">
                        <div class="card text-white mb-2" style="background-color:#5BFF33">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs  mb-1">Received payments <span class="badge bg-success">{{number_format($receipts)}}</span></div>
                                        <div class="h5 mt-1 font-weight-bold text-gray-800">Ksh {{number_format($monthlypaid)}}</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-folder-open fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer d-flex align-items-center justify-content-between">
                                <a class="small text-white stretched-link" href="#">View</a>
                                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-2">
                        <div class="card text-white mb-2" style="background-color:#FA7A49">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs  mb-1">Arrears</div>
                                        <div class="h5 mt-1 font-weight-bold text-gray-800">Ksh {{number_format($arrears)}}</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-folder-open fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer d-flex align-items-center justify-content-between">
                                <a class="small text-white stretched-link" href="#">View</a>
                                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                            </div>
                        </div>
                    </div>

                </div>
                </div>-->
                <div class="row">
                <div id="container3" class="col-xl-8" style="height: 400px;">

                 </div>
                 <div class="col-xl-4">
                    <table class="table table-bordeless">
                     <tr>
                        <td style="background-color:#5BFF33">
                        <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs  mb-1">Rent,deposit & garbage <span class="badge bg-info"> {{number_format($invoicecount)}}</span></div>
                                        <div class="h5 mt-1 font-weight-bold text-gray-800">Ksh {{number_format($monthlyinvoice)}} </div>
                                    </div>
                                    <div class="col-auto mr-0">
                                        <i class="fas fa-piggy-bank fa-2x text-gray-300"></i>
                                    </div>
                        </td>
                     </tr>
                     <tr>
                        <td style="background-color:#49EAFA">
                        <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs  mb-1">Water consumption</div>
                                        <div class="h5 mt-1 font-weight-bold text-gray-800">Ksh {{number_format($waterlastmonth)}}</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-minus-square fa-2x text-gray-300"></i>
                                    </div>
                                </div> 
                        </td>
                     </tr>
                     <tr>
                        <td style="background-color:#5BFF33">
                        <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs  mb-1">Received payments <span class="badge bg-success">{{number_format($receipts)}}</span></div>
                                        <div class="h5 mt-1 font-weight-bold text-gray-800">Ksh {{number_format($monthlypaid)}}</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-folder-open fa-2x text-gray-300"></i>
                                    </div>
                                </div>  
                        </td>
                     </tr>
                     <tr>
                        <td style="background-color:#FA7A49">
                        <div class="row no-gutters align-items-center" >
                                    <div class="col mr-2">
                                        <div class="text-xs  mb-1">Arrears</div>
                                        <div class="h5 mt-1 font-weight-bold text-gray-800">Ksh {{number_format($arrears)}}</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-folder-open fa-2x text-gray-300"></i>
                                    </div>
                                </div>  
                        </td>
                     </tr>
                    </table>
                </div>
                </div>
            
        </main>
@endsection