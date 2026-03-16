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
                margin-top: 1cm;
                margin-left: 1cm;
                margin-right: 1cm;
                margin-bottom: 1cm;
                /* font-size:16px; */
            }

            #table{
                margin-top: 1cm;
 
            }

            /** Define the header rules **/
            header {
                position: fixed;
                top: 0cm;
                left: 0cm;
                right: 0cm;
                height: 3cm;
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
            <!-- <img src="" width="100%" height="100%"/> -->
        </header>

        <footer>
           <!--<img src="" width="100%" height="100%"/>-->
        </footer>

        <!-- Wrap the content of your PDF inside a main tag -->
        <main>
        <table class="table table-bordered table-sm">
            <tr >
                <th colspan="6" class="text-center">{{$apt->apt_name}} BALANCES<br> <br>AS AT {{\Carbon\Carbon::parse($tdate)->format('M jS Y')}}</th>               
            </tr>
            <tr>
            <tr>
                    <th>#</th>
                    <th>Tenant</th>
                    <th>Phone no.</th>
                    <th>Unit</th>
                    <th>Paid</th>
                    <th>Arrears(Ksh)</th>
                  </tr>
            </tr>
            @foreach($groups as $key=>$item)
                    @if(((float)$item->invoice - (float)$item->refund + (float)$item->waterbill - (float)$item->paid)>0 && isset($item->aptname))
                    @php($totaldue = isset($totaldue) ? $totaldue : 0)
                    <tr>
                    <td>{{$key+1}}</td>
                    <td>{{$item->first_name}}&nbsp;{{$item->last_name}}</td>
                    <td>{{$item->phone_no}}</td>
                    <td>{{$item->unitname}}</td>
                    <td style="text-align:right;">{{number_format($item->mpaid)}}</td>
                    <td style="text-align:right;">{{number_format((float)$item->invoice - (float)$item->refund + (float)$item->waterbill - (float)$item->paid)}}</td>
                    </tr>
                    @php($totaldue += (float)$item->invoice - (float)$item->refund + (float)$item->waterbill - (float)$item->paid)
                    @endif
                    @endforeach
                    @if(isset($totaldue))
                    <tr>
                    <th colspan="5" style="text-align:right;">Total</th>
                    <th style="text-align:right;">{{number_format($totaldue)}}</th>
                    </tr>
                    @endif
        </table>
        </main>
    </body>
  
</html>
