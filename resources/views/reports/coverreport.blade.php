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
                <th colspan="5" class="text-center">COVER REPORT <br> <br> {{\Carbon\Carbon::parse($fdate)->format('M jS Y')}} to {{\Carbon\Carbon::parse($tdate)->format('M jS Y')}}</th>               
            </tr>
            <tr>
                <th colspan="5" class="text-center">EXPECTED V/S ACTUAL RENT COLLECTION</th>               
            </tr>
            <tr>
                <th>No.</th>
                <th>Apartment</th>
                <th>Expected Rent</th>
                <th>Actual Collection</th>
                <th>Difference</th>
            </tr>
                @foreach($data as $key=>$data)
                @php($exp = isset($exp) ? $exp : 0)
                @php($actual = isset($actual) ? $actual : 0)
                @php($diff = isset($diff) ? $diff : 0)
                <tr>
                    <td>{{$key+1}}</td>
                    <td>{{$data->apartment}}</td>
                    <td style="text-align:right;">{{number_format((float)$data->invoice + (float)$data->waterbills - (float)$data->refund)}}</td>
                    <td style="text-align:right;">{{number_format($data->receipt)}}</td>
                    <td style="text-align:right;">
                        @if(((float)$data->receipt - ((float)$data->invoice + (float)$data->waterbills - (float)$data->refund) >= 0))
                        {{number_format((float)$data->receipt - ((float)$data->invoice + (float)$data->waterbills - (float)$data->refund))}}
                        @else
                        ( {{number_format(abs((float)$data->receipt - ((float)$data->invoice + (float)$data->waterbills - (float)$data->refund)))}} )
                        @endif
                    </td>
                    @php($exp += ((float)$data->invoice + (float)$data->waterbills - (float)$data->refund))
                    @php($actual += $data->receipt)
                    @php($diff += (float)$data->receipt - ((float)$data->invoice + (float)$data->waterbills - (float)$data->refund))
                </tr>
                @endforeach
                @if(isset($exp) && isset($actual) && isset($diff))
                <tr>
                    <th></th>
                    <th>TOTALS</th>
                    <th style="text-align:right;">{{number_format($exp)}}</th>
                    <th style="text-align:right;">{{number_format($actual)}}</th>
                    <th style="text-align:right;">
                        @if($diff >= 0)
                        {{number_format($diff)}}
                        @else
                        ( {{number_format(abs($diff))}} )
                        @endif
                    </th>
                </tr>
                @endif
        </table>
        </main>
    </body>
  
</html>
