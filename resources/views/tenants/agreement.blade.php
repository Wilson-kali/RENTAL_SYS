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
                margin-top: 0cm;
                margin-left: 1cm;
                margin-right: 1cm;
                margin-bottom: 1cm;
            }

           
            /** Define the header rules **/
            header {
                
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
                height: 0cm;
            }
        </style>
    </head>
    <body onload="window.print();" onafterprint="window.close()">
        <!-- Define header and footer blocks before your content -->
        <header>
            <img src="{{url('images/demahead.png')}}" width="100%" height="100%"/>
        </header>

        <footer>
            
        </footer>

        <!-- Wrap the content of your PDF inside a main tag -->
        <main>
            <h5 align="center">TENANCY AGREEMENT</h5>
            <div class="row mt-3 mb-3">
                <div class="col" style="float:right">
                LANDLORD: DEMAKYD ENTERPRISES LTD<br>
                ADDRESS: P.O BOX 9808-00200 NAIROBI <br>
                PROPERTY: DEMAKYD HEIGHTS <br>
                <b>LR NO: MACHAKOS MUNICIPALITY BLOCK 11/259</b> <br><br>
                Name : {{$getemail->first_name}}&nbsp;{{$getemail->last_name}} <br>
                Email: {{$getemail->email}} <br>
                Phone: {{$getemail->phone_no}}
            </div>
            <div  class="col" style="float:left">
                
            </div>
            </div>
            <div >
            @foreach($tunits as $tunits) 
                <p>
                THIS TENANCY AGREEMENT is made this {{\Carbon\Carbon::parse($date)->format('M jS Y')}} between <strong>DEMAKYD ENTERPRISES LTD</strong>,P.O BOX 9808-00200 NAIROBI, (hereinafter called “the Lessor” which expression shall where the context so admits include (his/her/their) personal representatives and assignees) of the one part and<strong> {{$getemail->first_name}}&nbsp;{{$getemail->last_name}}</strong>., Kenya (hereinafter called “the Lessee” which expression includes where the Lessee is an individual, a limited liability company or other body corporate. Its successors and assignees and where there are two or more persons means all those jointly and severally and includes their personal representatives and assignees where the context so admits) of the other part.
                </p>
                <h4>IT IS HEREBY AGREED BETWEEN THE LESSOR AND THE LESSEE AS FOLLOWS: -</h4>
                <p>1.	The Lessor shall grant and the Lessee shall accept a Lease of ALL that one/two /three bedroomed apartment situated on Land Reference Number L.R No. Machakos Municipality Block 11/529  House No {{$tunits->name}} (Hereinafter called “the said premises). For a term of two (2) years from the {{\Carbon\Carbon::parse($date)->format('M jS Y')}} at a rent of KES {{number_format($tunits->rent,2)}} P.m. which sums are payable monthly in advance on or before the 5th day of the first month.</p>
                <p>2.	The Lessee covenants with the Lessor as follows: -</p>
                <p>a)	To pay the rent of KES {{number_format($tunits->rent,2)}} per month as aforesaid without any deductions whatsoever to DEMAKYD ENTERPRISES.</p>
                <p>b)	To pay a deposit equivalent to one (1) month’s rent to the Lessor which deposit shall be refundable, without interest, at the end of the term hereby created. The deposit shall act as security for the due performance of the Lease and the Lessor shall be entitled to apply for the same remedy any default of the Lessee hereunder.</p>
                <p>c)	To pay all electricity, water and conservancy charges in respect of the premises throughout the Term hereby created or to the date of its earlier determination as hereinafter provided.</p>
                <p>d)	It is an offence for the Lessee to tamper with any of the power and water meters, in the event of which the Lessee is liable for prosecution by the authorities if found to be tampering with the said meters.</p>
                <p>e)	To keep the interior of the Premises including all doors, windows, locks fasteners, keys, water taps and all internal sanitary apparatus, electric light fittings, bells and fixtures (hereinafter called Lessors, fixtures and fittings) therein in good and tenantable repair and proper working order and condition (fair wear and tear excepted) and to make good any damage caused by willful neglect of default of the Lessee, their servants or licensees to any portion of the said premises which the Lessor is bound to maintain under the covenants and conditions hereinafter contained.</p>
                <p>f)	To keep all the common corridors, staircases and surrounding areas, parking lots driveways gardens common drainage and plumbing in good and clean condition.</p>
                <p>g)	Not to make alterations in or additions to the said premises without the Lessor’s prior consent in writing and not to drive any nails, screws or other like items into the walls, floors or ceilings of the said premises.</p>
                <p>h)	The Lessees at their own cost may install security measures in the said Premises as the Lessee may deem appropriate or which may be necessary.</p>
                <p>i)	Not without the Lessor’s prior consent in writing to alter or interfere with the plumbing or electricity installations other than to keep in repair and to replace as and when necessary, all switches, fuses and elements forming part of the electrical installations.</p>
                <p>j)	Immediately before the determination of the said Term (however such determination may arise) to paint the internal wall and wood work and other internal parts of the said premises usually painted with two coats of good quality paint on all the internal walls of the said Premises, and to sand, varnish and polish all floors, previously so treated in order to put them into the same condition as they were at the commencement of the Term herein created.</p>
                <p>k)	To replace and be responsible for the cost of any keys that are damaged or lost during the Term and their appropriate interior and exterior doors and locks.</p>
                <p>l)	To permit the Lessor or their agents to enter and view the condition of the said Premises and upon seven days’ notice given by them forthwith to repair in accordance with such notice and in the event of the Lessee not carrying out such repairs with fourteen days of the said notice the cost shall be a debt due from the Lessee to the Lessor and shall forthwith recoverable by action as rent.</p>
                <p>m)	To use the said Premises as a private dwelling for one family only.</p>
                <p>n)	Not to permit any sale by auction to be held upon the said Premises.</p>
                <p>o)	Not to suffer any part of the said premises to be used for any illegal purpose.</p>
                <p>p)	Not to assign, underlet or part with possession of any part of the said premises.</p>
                <p>q)	During the last two (2) months of the Term to permit the Lessor to affix upon the said premises a notice for sale or re-letting and to permit persons with the authority from the Lessor or their agents at reasonable times to view the said Premises by appointment. </p>
                <p>r)	To yield up the said Premises at the expiration or sooner determination of the Lease in good and tenantable repair and condition (reasonable wear and tear excepted).</p>
                <p>s)	To use only electric or gas cookers and never to use firewood, charcoal, paraffin or other fuel in the said premises.</p>
                <p>t)	Not to do or permit or suffer to be done anything whereby any insurance of the said Premises against loss or damage by fire may become void or voidable or whereby the rates of the premium for any such insurance may be increased and to repay to the Lessor all sums paid by way of increased premium and all expenses incurred by them in or about the renewable of any such policy rendered necessary by a breach of this covenant and all such payments shall be added to the rent hereinbefore reserved and be recoverable as rent.</p>
                <p>u)	In the event of the premises or any part thereof being damaged or destroyed by fire at any time during the tenancy hereby created and the insurance money under any insurance policy against fire affected therein by the Lessor being wholly or partly irrecoverable by reason solely or in part of any act of default of the Lessee then and in every such case the Lessee will forthwith in addition to the said rent pay to the Lessor the whole or (the case may require) a fair proportion of the cost of completely rebuilding and reinstating the same. Any dispute as to the proportion to be contributed by the Lessee or otherwise in respect of this clause shall be determined by arbitration in accordance with the Arbitration Actor any statutory modifications or reenactment thereof for the time being in force.</p>
                <p>v)	Not to keep dogs or other pets in the said premises without a written consent from the Lessor.</p>
                <p>w)	To remove at own expense any nest of bees that may infest the property during this tenancy and to take every reasonable precaution to ensure that bedbugs, white ants or other destructive insects do not gain access to the said Premises and to notify the Lessor forthwith in the event of any infestations appearing. Not to do or omit to do any act, deed or thing that would constitute a breach of the Lessor’s Lease of the Premises of the Head Lease pertaining to the said premises. x) To abide by the rules and regulations as set out by the committees made up of landlords and or tenants/managing agents managing the same.</p>
                <h4>.	The Lessor covenants with the Lessee as follows: -</h4>
                <p>a)	To permit the Lessee to peaceably hold and enjoy the said premises during the said Term without any interruption by the Lessor or any person or agent rightfully claiming under or in trust for them
                    so long as the Lessee pays the rent hereby reserved and performs and observes the several covenants on their part and the conditions hereinbefore contained.
                    </p>
                <p>b)	To keep the walls, roof and structure of the premises in a good and tenantable state of repair and maintenance.</p>
                <p>4.	It shall be lawful for the Lessor to serve upon the Lessee a notice in writing specifying non- repayment of rent or breach as aforesaid and requiring the Lessee forthwith to remedy the and if the Lessee shall not within fourteen (hereafter re-enter upon the said Premises and thereupon this Tenancy Agreement shall absolutely determine but without prejudice to the right of action of the Lessor in respect of any antecedent breach of any of the covenants on the part of the Lessee herein contained.</p>
                <h4>5.	Additional charges.</h4>
                <p>a)	All outstanding balances (including uncleared funds, collection charges,) at the month end shall be automatically charged interest at a rate of two percent (2%) per month. This interest shall become part of rent due.</p>
                <p>b)	Rent not paid by the 5th day of the month in which it is due shall attract an additional collection fee of kshs.2,000/- per month. This will be automatically charged on the 15th day of the month and will become part of rent due.</p>
                <p>c)	All dishonored cheque shall be repaid with recollection charges of kshs.2,000 per dishonored cheque.</p>
                <p>6.	The Lessor shall not be liable for any damage caused by or resulting from or arising out of the fault of the Lessee, their servants, agents or licenses with reference to the maintenance or use of any pipes or sanitary water or electrical apparatus or like installation or equipment on the said premises.</p>
                <p>7.	Either party to this Agreement shall be entitled to terminate this tenancy agreement on or at any time upon giving the other party one (1) months’ notice in writing of his intention to do so and shall until the time of such determination perform and observe all the covenants and agreements herewith contained.</p>
                <p>8.	Subject to the satisfactory performance of this present lease, the lessee shall have the option to renew this Agreement on Terms to be negotiated and agreed upon by both parties hereto provided a written application is made by the Lessee at least one (1) month prior to the expiry of the Term hereby created.</p>
                <p>9.	Any difference or dispute concerning or arising out of this Agreement shall be determined by Arbitration in accordance with the provisions of the Arbitration Act or any statutory or other modifications or re-enactment thereof for the time being in force.</p>
                <p>10.	Any notice given hereunder shall be deemed to be served four (4) days after the date of posting the same.</p>
                <p>11.	The lease agreement term is two (2) years from the date of entry.</p>
                <p>12.	This Lease Agreement shall be governed by and constructed in accordance with the Laws of Kenya.</p><br>
                <h5>SIGNED BY the said Lessor)</h5><br>
                <h5>FOR AND ON BEHALF OF DEMAKYD ENTERPRISES LTD BY: </h5>
                <h5>ALFRED KIVUU</h5>
                <p>In the presence of:</p>
                <h5>SIGNED BY the said Lessee)</h5><br>
                <h5>{{$getemail->first_name}}&nbsp;{{$getemail->last_name}}</h5>
                <p>In the presence of:  </p>
                <p>Note that all payments should be banked to the Paybill details below:</p>
                <h4>PAYBILL NAME: DEMAKYD ENTERPRISES LTD</h4>
                <h4>PAYBILL NUMBER: 4114807</h4>
                <h4>ACCOUNT NO: TENANTS ID NUMBER.</h4>  
                @endforeach   
            </div>
        </main>
    </body>
</html>
