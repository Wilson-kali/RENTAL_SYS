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
                margin-top: 5cm;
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
                height: 3cm;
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
            <h5 align="center">WATERBILL STATEMENT</h5>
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
            <table id="table" class="table table-bordered">
                  <tr>
                    <th>Date</th>
                    <th>Description</th>
                    <th><div class="row">Previous reading<p style="color:blue;margin-left:5px">M<sup>3</sup></p></div></th>
                    <th><div class="row">Current reading <p style="color:blue;margin-left:5px">M<sup>3</sup></p></div></th>
                    <th><div class="row">Consumption <p style="color:blue;margin-left:5px">M<sup>3</sup></p></div></th>
                    <th>Monthly charge(Ksh)</th>
                    <th>Sub total(Ksh)</th>
                  </tr>
                    @foreach($data as $item)
                  <tr>
                    <td>{{\Carbon\Carbon::parse($item->date)->format('M jS Y')}}</td>
                    <td>{{$item->notes}}</td>
                    <td>{{$item->previous}}</td>
                    <td>{{$item->current}}</td>
                    <td>{{(float)$item->current - (float)$item->previous}}</td>
                    <td>{{number_format($item->unitcharge,2)}}</td>
                    <td>{{number_format($item->subtotal,2)}}</td>
                  </tr>
                  @endforeach
            </table>
            </div>
        </main>
    </body>
</html>
