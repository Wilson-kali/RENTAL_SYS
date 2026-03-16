<html>
    <head>
    <link rel="stylesheet" href="{{ asset('css/app.css')}}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
        <style>
            /** 
                Set the margins of the page to 0, so the footer and the header
                can be of the full height and width !
             **/
            @page {
                margin: 0cm 0cm;
            }

            /** Define now the real margins of every page in the PDF **/
            body {
                margin-top: 4cm;
                margin-left: 1cm;
                margin-right: 1cm;
                margin-bottom: 1cm;
            }

            #table{
                margin-top: 4cm;
            }

            /** Define the header rules **/
            header {
                position: fixed;
                top: 0cm;
                left: 0cm;
                right: 0cm;
                height: 4cm;
            }

            /** Define the footer rules **/
            footer {
                position: fixed;
                bottom: 0cm; 
                left: 0cm; 
                right: 0cm;
                height: 1cm;
            }
        </style>
    </head>
    <body>
        <!-- Define header and footer blocks before your content -->
        <header>
            <img src="images/demahead.png" width="100%" height="100%"/>
        </header>

        <footer>
            <img src="images/demafooter.png" width="100%" height="100%"/>
        </footer>

        <!-- Wrap the content of your PDF inside a main tag -->
        <main>
            <h5 align="center">TENANT STATEMENT</h5>
            <div class="row">
                <div style="float:left">
                <h5>Tenant info</h5>
                Name : {{$getemail->first_name}}&nbsp;{{$getemail->last_name}} <br>
                Email: {{$getemail->email}} <br>
                Phone: {{$getemail->phone_no}} <br>
            </div>
            <div  style="float:right">
                <h5>Apartment info</h5>
                @foreach($tunits as $tunits)
                Apartment : {{$tunits->name}}
                @endforeach  <br>
                Date      : {{\Carbon\Carbon::parse($date)->format('M jS Y')}} <br>
            </div>
            </div>
            <div>
            <table id="table" class="table table-bordered table-sm">
                                          <tr>
                        <th>Date</th>
                        <th>Description</th>
                        <th>Reference</th>
                        <th>Debit(DR)</th>
                        <th>Credit(CR)</th>
                        <th>Balance</th>
                      </tr>
                        @foreach($sorted as $sorted)
                                @php($drbal = isset($drbal) ? $drbal : 0)
                                @php($crbal = isset($crbal) ? $crbal : 0)
                                @php($bal = isset($bal) ? $bal : 0)
                                @if($sorted->type=='payment'||$sorted->type=='refund')
                                @php($bal -= $sorted->amount)
                                @else
                                @php($bal += $sorted->amount)
                                @endif
                                    <tr>
                                    <td>{{\Carbon\Carbon::parse($sorted->date)->format('M jS Y')}}</td>
                                    <td>
                                    @if($sorted->type=='payment')
                                    Rent receipt
                                    @elseif($sorted->type=='garbage')
                                    Garbage invoice
                                    @elseif($sorted->type=='waterbill')
                                    Water invoice
                                    @elseif($sorted->type=='refund') 
                                    Deposit refund
                                    @elseif($sorted->type=='rent') 
                                    Rent invoice
                                    @elseif($sorted->type=='deposit') 
                                    Deposit invoice
                                    @elseif($sorted->type=='arrears') 
                                    Rent arrears
                                    @elseif($sorted->type=='electricity') 
                                    Electricity deposit
                                    @elseif($sorted->type=='internet') 
                                    Internet
                                    @elseif($sorted->type=='repairs') 
                                    {{$sorted->note}}
                                    @endif  
                                    </td>
                                    <td>{{$sorted->ref}}</td>
                                    <td>
                                    @if($sorted->type=='garbage'||$sorted->type=='waterbill'||$sorted->type=='rent'|| $sorted->type=='deposit'|| $sorted->type=='arrears' || $sorted->type=='electricity' || $sorted->type=='internet' || $sorted->type=='repairs')
                                    {{number_format($sorted->amount,2)}}
                                    @else
                                    &nbsp;
                                    @endif
                                    </td>
                                    <td>
                                    @if($sorted->type=='payment'||$sorted->type=='refund') 
                                    {{number_format($sorted->amount,2)}}
                                    @else
                                    &nbsp;
                                    @endif
                                    </td>
                                    <td>
                                     {{number_format($bal,2)}}
                                    </td>
                                    @if($sorted->type=='garbage'||$sorted->type=='waterbill'||$sorted->type=='rent'|| $sorted->type=='deposit'|| $sorted->type=='arrears' || $sorted->type=='electricity' || $sorted->type=='internet' || $sorted->type=='repairs')
                                    @php($drbal += $sorted->amount)
                                    @endif
                                    @if($sorted->type=='payment'||$sorted->type=='refund')
                                    @php($crbal += $sorted->amount)
                                    @endif
                                    </tr>
                                    @endforeach
                                    @if(isset($drbal)&&isset($crbal))
                                    <tr>
                                      <td colspan="3"><b>Total</b></td>
                                      <td><b>{{number_format($drbal)}}</b></td>
                                      <td><b>{{number_format($crbal)}}</b></td>
                                      <td><b>{{number_format(((float)$drbal-(float)$crbal),2)}}</b></td>
                                    </tr>
                                    @endif
                    </table>
            </div>
        </main>
    </body>
</html>
