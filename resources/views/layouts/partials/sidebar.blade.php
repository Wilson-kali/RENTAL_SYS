<nav class="sb-sidenav accordion sb-sidenav-light" id="sidenavAccordion">
            <div class="sb-sidenav-menu" style="margin-left:14px;margin-right:14px">
                <div class="nav ">
                    <div class="sb-sidenav-menu-heading">Overview</div>
                    <a class="nav-link active" href="{{url('home')}}">
                        <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                        Overview
                    </a>
                    <div class="sb-sidenav-menu-heading">Manage property</div>
                    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseLayouts" aria-expanded="false" aria-controls="collapseLayouts">
                        <div class="sb-nav-link-icon"><i class="fas fa-user-circle"></i></div>
                        Tenants
                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                    </a>
                    <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne" data-parent="#sidenavAccordion">
                        <nav class="sb-sidenav-menu-nested nav">
                        @if((Auth::user()->role)=='admin')
                        <a href="{{url('newtenant')}}" class="nav-link">Add tenant</a>
                        @endif
                        <a href="{{url('viewtenants')}}" class="nav-link">View tenants</a>
                        </nav>
                    </div>
                    @if((Auth::user()->role)=='admin')
                    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePages" aria-expanded="false" aria-controls="collapsePages">
                        <div class="sb-nav-link-icon"><i class="fas fa-receipt"></i></div>
                        Invoices
                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                    </a>
                    <div class="collapse" id="collapsePages" aria-labelledby="headingOne" data-parent="#sidenavAccordion">
                        <nav class="sb-sidenav-menu-nested nav">
                        <a href="{{url('invoicelist')}}" class="nav-link">View invoices</a>
                        </nav>
                    </div> 
                    @endif
                    @if((Auth::user()->role)=='admin')
                    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePages1" aria-expanded="false" aria-controls="collapsePages">
                        <div class="sb-nav-link-icon"><i class="fas fa-money-bill-wave"></i></div>
                        Payments
                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                    </a>
                    <div class="collapse" id="collapsePages1" aria-labelledby="headingOne" data-parent="#sidenavAccordion">
                        <nav class="sb-sidenav-menu-nested nav">
                        <a href="{{url('newpayment')}}" class="nav-link">Add payment</a>
                        <a href="{{url('paymentlist')}}" class="nav-link">view payment</a>
                        <a href="{{url('unallocpaymentlist')}}" class="nav-link">Unallocated</a>
                        </nav>
                    </div>
                    @endif
                    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePages2" aria-expanded="false" aria-controls="collapsePages">
                        <div class="sb-nav-link-icon"><i class="fas fa-tint"></i></div>
                        Water bill
                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                    </a>
                    <div class="collapse" id="collapsePages2" aria-labelledby="headingOne" data-parent="#sidenavAccordion">
                        <nav class="sb-sidenav-menu-nested nav">
                        <a href="{{url('allwaterbills')}}" class="nav-link">View all</a>
                        </nav>
                    </div>
                    @if((Auth::user()->role)=='admin')
                    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePages3" aria-expanded="false" aria-controls="collapsePages">
                        <div class="sb-nav-link-icon"><i class="fas fa-folder-open"></i></div>
                        Expenses
                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                    </a>
                    <div class="collapse" id="collapsePages3" aria-labelledby="headingOne" data-parent="#sidenavAccordion">
                        <nav class="sb-sidenav-menu-nested nav">
                        <a href="{{url('newbudget')}}" class="nav-link">Create budget</a>
                        <a href="{{url('budgetlist')}}" class="nav-link">Budget list</a>
                        </nav>
                    </div>
                    @endif
                    @if((Auth::user()->role)=='admin')
                    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePages4" aria-expanded="false" aria-controls="collapsePages">
                        <div class="sb-nav-link-icon"><i class="fas fa-university"></i></div>
                        Apartments
                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                    </a>
                    <div class="collapse" id="collapsePages4" aria-labelledby="headingOne" data-parent="#sidenavAccordion">
                        <nav class="sb-sidenav-menu-nested nav">
                        <a href="{{url('apartmentlist')}}" class="nav-link">All apartments</a>
                        <a href="{{url('categorylist')}}" class="nav-link">Unit categories</a>
                        </nav>
                    </div>
                    @endif
                    @if((Auth::user()->role)=='admin')
                    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePages004" aria-expanded="false" aria-controls="collapsePages">
                        <div class="sb-nav-link-icon"><i class="fas fa-inbox"></i></div>
                        Contact
                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                    </a>
                    <div class="collapse" id="collapsePages004" aria-labelledby="headingOne" data-parent="#sidenavAccordion">
                        <nav class="sb-sidenav-menu-nested nav">
                        <a href="{{url('smsreceiver')}}" class="nav-link">SMS</a>
                        <!--<a href="{{url('categorylist')}}" class="nav-link">Email</a>-->
                        <a href="{{url('bulksms')}}" class="nav-link">Bulk SMS</a>
                        <a href="{{url('bulkemail')}}" class="nav-link">Email</a>
                        </nav>
                    </div>
                    @endif
                    @if((Auth::user()->role)=='admin')
                    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePages5" aria-expanded="false" aria-controls="collapsePages">
                        <div class="sb-nav-link-icon"><i class="fas fa-user"></i></div>
                        Users
                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                    </a>
                    <div class="collapse" id="collapsePages5" aria-labelledby="headingOne" data-parent="#sidenavAccordion">
                        <nav class="sb-sidenav-menu-nested nav">
                        <a href="{{url('addnewuser')}}" class="nav-link">Add users</a>
                        <a href="{{url('userslist')}}" class="nav-link">View users</a>
                        <a href="{{url('userlogs')}}" class="nav-link">User logs</a>
                        </nav>
                    </div>
                    @endif
                    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePages566" aria-expanded="false" aria-controls="collapsePages">
                        <div class="sb-nav-link-icon"><i class="fas fa-folder-open"></i></div>
                        Reports
                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                    </a>
                    <div class="collapse" id="collapsePages566" aria-labelledby="headingOne" data-parent="#sidenavAccordion">
                        <nav class="sb-sidenav-menu-nested nav">
                        <a href="{{url('tenantarrears')}}" class="nav-link">Arrears</a>
                        @if(Auth::user()->role=='admin')
                        <a href="{{url('paymentsreport')}}" class="nav-link">Collections</a>
                        <a href="{{url('paymentsummary')}}" class="nav-link">Daily Collection</a>
                        <a href="{{url('expensesreport')}}" class="nav-link">Expenses</a>
                        <a href="{{url('otherreports')}}" class="nav-link">Other reports</a>
                        @endif
                        </nav>
                    </div>
                    <a class="nav-link " href="{{url('logout')}}">
                        <div class="sb-nav-link-icon"><i class="fas fa-outdent"></i></div>
                        Logout
                    </a>
            </div>
            </div>
        </nav>
