<html>

<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@400;700&display=swap" rel="stylesheet">


    <style>
        :host,
        :root {
            --fa-font-regular: normal 400 1em/1 "Font Awesome 6 Free"
        }

        @font-face {
            font-family: "Font Awesome 6 Free";
            font-style: normal;
            font-weight: 400;
            font-display: block;
            src: url(../webfonts/fa-regular-400.woff2) format("woff2"), url(../webfonts/fa-regular-400.ttf) format("truetype")
        }

        .fa-regular,
        .far {
            font-family: "Font Awesome 6 Free";
            font-weight: 400
        }

        :host,
        :root {
            --fa-font-solid: normal 900 1em/1 "Font Awesome 6 Free"
        }

        @font-face {
            font-family: "Font Awesome 6 Free";
            font-style: normal;
            font-weight: 900;
            font-display: block;
            src: url(../webfonts/fa-solid-900.woff2) format("woff2"), url(../webfonts/fa-solid-900.ttf) format("truetype")
        }

        .fa-solid,
        .fas {
            font-family: "Font Awesome 6 Free";
            font-weight: 900
        }

        @font-face {
            font-family: "Font Awesome 5 Brands";
            font-display: block;
            font-weight: 400;
            src: url(../webfonts/fa-brands-400.woff2) format("woff2"), url(../webfonts/fa-brands-400.ttf) format("truetype")
        }

        @font-face {
            font-family: "Font Awesome 5 Free";
            font-display: block;
            font-weight: 900;
            src: url(../webfonts/fa-solid-900.woff2) format("woff2"), url(../webfonts/fa-solid-900.ttf) format("truetype")
        }

        @font-face {
            font-family: "Font Awesome 5 Free";
            font-display: block;
            font-weight: 400;
            src: url(../webfonts/fa-regular-400.woff2) format("woff2"), url(../webfonts/fa-regular-400.ttf) format("truetype")
        }

        @font-face {
            font-family: "FontAwesome";
            font-display: block;
            src: url(../webfonts/fa-solid-900.woff2) format("woff2"), url(../webfonts/fa-solid-900.ttf) format("truetype")
        }

        @font-face {
            font-family: "FontAwesome";
            font-display: block;
            src: url(../webfonts/fa-brands-400.woff2) format("woff2"), url(../webfonts/fa-brands-400.ttf) format("truetype")
        }

        @font-face {
            font-family: "FontAwesome";
            font-display: block;
            src: url(../webfonts/fa-regular-400.woff2) format("woff2"), url(../webfonts/fa-regular-400.ttf) format("truetype");
            unicode-range: U+f003, U+f006, U+f014, U+f016-f017, U+f01a-f01b, U+f01d, U+f022, U+f03e, U+f044, U+f046, U+f05c-f05d, U+f06e, U+f070, U+f087-f088, U+f08a, U+f094, U+f096-f097, U+f09d, U+f0a0, U+f0a2, U+f0a4-f0a7, U+f0c5, U+f0c7, U+f0e5-f0e6, U+f0eb, U+f0f6-f0f8, U+f10c, U+f114-f115, U+f118-f11a, U+f11c-f11d, U+f133, U+f147, U+f14e, U+f150-f152, U+f185-f186, U+f18e, U+f190-f192, U+f196, U+f1c1-f1c9, U+f1d9, U+f1db, U+f1e3, U+f1ea, U+f1f7, U+f1f9, U+f20a, U+f247-f248, U+f24a, U+f24d, U+f255-f25b, U+f25d, U+f271-f274, U+f278, U+f27b, U+f28c, U+f28e, U+f29c, U+f2b5, U+f2b7, U+f2ba, U+f2bc, U+f2be, U+f2c0-f2c1, U+f2c3, U+f2d0, U+f2d2, U+f2d4, U+f2dc
        }

        @font-face {
            font-family: "FontAwesome";
            font-display: block;
            src: url(../webfonts/fa-v4compatibility.woff2) format("woff2"), url(../webfonts/fa-v4compatibility.ttf) format("truetype");
            unicode-range: U+f041, U+f047, U+f065-f066, U+f07d-f07e, U+f080, U+f08b, U+f08e, U+f090, U+f09a, U+f0ac, U+f0ae, U+f0b2, U+f0d0, U+f0d6, U+f0e4, U+f0ec, U+f10a-f10b, U+f123, U+f13e, U+f148-f149, U+f14c, U+f156, U+f15e, U+f160-f161, U+f163, U+f175-f178, U+f195, U+f1f8, U+f219, U+f250, U+f252, U+f27a
        }
    </style>

    <style type="text/css">
        @page {
            margin: 0px 1px 20px 0px;
        }

        .main {
            /* background-image: url(/assets/images/pdf-bg.png); */
            background-image: url(https://hrmsapp.s3.ap-south-1.amazonaws.com/uploads/background.png);
            background-repeat: no-repeat;
            background-size: 100%;
            background-position: top;
            /* font-size: 25px; */
            text-align: center;
            height: 98%;
            width: 100%;
            max-width: 770px;
            overflow: hidden;
            margin: 0px auto;
            z-index: 100;
        }

        #head {
            width: 620px;
            position: relative;
            margin: 10px auto 20px;
            padding-top: 50px;
        }

        .logo {
            min-width: 100px;
        }

        #corpo {
            width: 650px;
            position: relative;
            margin: 20px auto 0px;
        }

        table {

            border-collapse: collapse;
            width: 100%;
            position: relative;
        }

        td {
            padding: 3px;
            font-family: 'Roboto Condensed', sans-serif;
            font-size: 12px;
        }


        .navigation {
            padding: 0;
            display: inline-block;
            list-style: none;
        }

        .navigation li {
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 5px;
            list-style: none;
        }

        .navigation li a {
            color: rgba(0, 0, 0, .4);
        }

        .navigation li .fas {
            border: 2px solid #2d2d2d;
            width: 25px;
            height: 25px;
            border-radius: 50%;
            background-color: #0CCF61;
        }

        .navigation li .fas::before {
            margin-top: 5px;
        }

        .navigation li .fas::before {
            margin-top: 6px;
            display: block;
            z-index: 999;
        }

        body {
            font-family: 'Poppins', sans-serif;
            font-weight: 400;
            font-size: 15px;
            line-height: 1.8;
            color: #303030;
        }


        .email-table thead th {
            text-align: center;
            font-weight: bold;
            line-height: 1.5;
            word-break: break-word;
            padding: 12px 20px;
            font-weight: 700;
            margin-top: 35px !important;
            font-family: 'Roboto Condensed', sans-serif;
            font-size: 12px
            padding-left: 10px;
            padding-right: 10px;
        }


        .email-table td {
            text-align: center;
            padding: 8px 15px;
            border: 1px solid #d3d3d3;
            font-weight: 400;
            text-align: left;
        }

        .email-table tr td:nth-child(1) {
            font-weight: 700;
        }

        .email-table tr:nth-child(even) {
            background-color: #ddd;
        }

        .email-section {
            padding: 0 2.5em;
        }

        table {
            border-spacing: 0 !important;
            border-collapse: collapse !important;
            table-layout: fixed !important;
        }

        .navigation li .fas.fa-map-marker-alt:before {
            margin-left: 8px;
        }

        .to {
            color: #2d2d2d;
            font-weight: bold;
            font-size: 12px
            border-bottom: 2px solid #63d062;
            max-width: 200px;
            margin-bottom: 6px;
        }

        .inner-table td{
            border: none !important;
            padding: 0px !important;
        }
        
    </style>
</head>

<?php
$total_income = $salary->basic_salary + $salary->hra + $salary->conveyance_allownce + $salary->medical_allowance + $salary->special_allowance;
$totalIncome = number_format($total_income, 2, '.', ''); 
$total_deduction = $salary->pf + $salary->professional_tax + $salary->tds;
$totalDeduction = number_format($total_deduction, 2, '.', ''); 
$net_salary = $total_income - $total_deduction;
$netSalary = number_format($net_salary, 2, '.', ''); 

//convert number to words
   $number = $net_salary;
   $no = floor($number);
   $point = round($number - $no, 2) * 100;
   $hundred = null;
   $digits_1 = strlen($no);
   $i = 0;
   $str = array();
   $words = array('0' => '', '1' => 'One', '2' => 'Two',
    '3' => 'Three', '4' => 'Four', '5' => 'Five', '6' => 'Six',
    '7' => 'Seven', '8' => 'Eight', '9' => 'Nine',
    '10' => 'Ten', '11' => 'Eleven', '12' => 'Twelve',
    '13' => 'Thirteen', '14' => 'Fourteen',
    '15' => 'Fifteen', '16' => 'Sixteen', '17' => 'Seventeen',
    '18' => 'Eighteen', '19' =>'Nineteen', '20' => 'Twenty',
    '30' => 'Thirty', '40' => 'Forty', '50' => 'Fifty',
    '60' => 'Sixty', '70' => 'Seventy',
    '80' => 'Eighty', '90' => 'Ninety');
   $digits = array('', 'Hundred', 'Thousand', 'Lakh', 'Crore');
   while ($i < $digits_1) {
     $divider = ($i == 2) ? 10 : 100;
     $number = floor($no % $divider);
     $no = floor($no / $divider);
     $i += ($divider == 10) ? 1 : 2;
     if ($number) {
        $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
        $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
        $str [] = ($number < 21) ? $words[$number] .
            " " . $digits[$counter] . $plural . " " . $hundred
            :
            $words[floor($number / 10) * 10]
            . " " . $words[$number % 10] . " "
            . $digits[$counter] . $plural . " " . $hundred;
     } else $str[] = null;
  }
  $str = array_reverse($str);
  $result = implode('', $str);
  $points = ($point) ?
    "." . $words[$point / 10] . " " . 
          $words[$point = $point % 10] : '';
//   echo $result . "Rupees  " . $points . " Paise";
         $result . "Only  " ;


?>

<body>
    <div class="main">
        <div id="head" style="margin-bottom: 0px !important;">
            <table class="header" role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                <tbody>
                    <tr>
                        <td colspan="6">
                           <img src="https://hrmsapp.s3.ap-south-1.amazonaws.com/uploads/logo.png" alt="logo" class="logo" /> 
                        </td>
                        <td colspan="6" style="text-align: right">
<ul style="list-style-type: none; text-align: left;">
    <li style="position: relative;color: #7A8089; font-size: 10px; font-weight: 700;display: flex; align-items: center;padding-left: 30px;"><img src="https://hrmsapp.s3.ap-south-1.amazonaws.com/uploads/web.png" alt="" style="position: absolute; top: 4px; left: 0;width: 16px; height: 16px;margin-right: 10px;"/>www.theswipewire.com</li>
    <li style="position: relative;color: #939598; font-size: 10px;display: flex; align-items: center;padding-left: 30px;"><img src="https://hrmsapp.s3.ap-south-1.amazonaws.com/uploads/mail.png" alt="" style="position: absolute; top: 4px; left: 0;width: 16px; height: 16px;margin-right: 10px"/>info@theswipewire.com</li>
    <li style="position: relative;color: #939598; font-size: 10px;display: flex; align-items: center;padding-left: 30px;"><img src="https://hrmsapp.s3.ap-south-1.amazonaws.com/uploads/location.png" alt="" style="position: absolute; top: 4px; left: 0;width: 16px; height: 16px;margin-right: 10px"/><span style="text-transform: uppercase; font-weight: 700; ">SWIPEWIRE TECHNOLOGIES PRIVATE LIMITED,</span>Tyche Tower, </li>
    <li style="position: relative;color: #939598; font-size: 10px; padding-left: 30px; line-height:1.5;">3rd floor 734, MGR Main ltd, MGR Nagar,<br/> Perungudi, Chennai, Tamil Nadu - 600096.</li>
</ul>
                           </td>
                    </tr>
                </tbody>
            </table>
            <hr style="background-color: #C3C3C3;height: 2px;border: none;max-width: 94%;" />
        </div>
        <div id="corpo">
            <table class="email-table  email-section" role="presentation" border="0" cellpadding="0" cellspacing="0"
                width="100%">
                <thead style="background-color: #38414F">
                    <tr>
                        <th colspan="12" style="background-color: #38414F; color: #ffffff; font-size: 14px;" class="no">Salary Slip -
                            {{$salary->salary_month}} {{$salary->year}}</th>
                    </tr>
                </thead>

                <tbody>
                    <tr style="background-color: #fff">
                        <td colspan="6">Employee Name</td>
                        <td colspan="6">{{$user->name}}</td>
                    </tr>
                    <tr style="background-color: #fff">
                        <td colspan="6">Employee Code</td>
                        <td colspan="6">{{$user->emp_id}}</td>
                    </tr>
                    <tr style="background-color: #fff">
                        <td colspan="6">Designation</td>
                        <td colspan="6">{{$user->designation}}</td>
                    </tr>
                    <tr style="background-color: #fff">
                        <td colspan="6">PAN Number</td>
                        <td colspan="6">{{$emp_details->pan_number}}</td>
                    </tr>
                    <tr style="background-color: #fff">
                        <td colspan="6">Bank Account Number</td>
                        <td colspan="6">{{$salary->account_number}}</td>
                    </tr>
                    <tr style="background-color: #fff">
                        <td colspan="6">Bank Name</td>
                        <td colspan="6">{{$salary->bank_name}}</td>
                    </tr>


                </tbody>
            </table>

            <table class="email-table  email-section" role="presentation" border="0" cellpadding="0" cellspacing="0"
                width="100%" style="margin-top: 30px;">
                <thead style="background-color: #BCBEC0">
                    <tr>
                        <th colspan="6" style="background-color: #BCBEC0; color: #000000; border: 1ps solid #D6D7D9; font-size: 14px;"
                            class="no">Income</th>
                        <th colspan="6" style="background-color: #BCBEC0; color: #000000; border: 1ps solid #D6D7D9; font-size: 14px;"
                            class="no">Deduction</th>
                    </tr>
                </thead>

                <tbody>
                    <tr style="background-color: #fff">
                        <td colspan="6" style="background-color: #F5F5F5;">

                            <table class="inner-table" role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">            
                                <tbody>
                                    <tr>
                                        <td colspan="6" style="border-right: none;font-weight: 700; color: #000000;">
                                            Particulars
                                        </td>
                                        <td colspan="6" style="border-right: none;font-weight: 700;text-align: right; color: #000000;">
                                            Amount (Rs.)
                                        </td>
                                    </tr>
                                </tbody>
                            </table>  
                        </td>
                        <td colspan="6" style="background-color: #F5F5F5;">
                            <table class="inner-table" role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">            
                                <tbody>
                                    <tr>
                                        <td colspan="6" style="border-right: none;font-weight: 700; color: #000000;">
                                            Particulars
                                        </td>
                                        <td colspan="6" style="border-right: none;font-weight: 700;text-align: right; color: #000000;">
                                            Amount (Rs.)
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                    </tr>
                    <tr style="background-color: #fff">
                        <td colspan="6">

                            <table class="inner-table" role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">            
                                <tbody>
                                    <tr >
                                        <td colspan="6" style="border-right: none;font-weight: 400;">
                                            Basic Salay
                                        </td>
                                        <td colspan="6" style="border-right: none;text-align: right;font-weight: 400;">
                                            {{$salary->basic_salary}}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                        </td>
                        <td colspan="6">

                            <table class="inner-table" role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">            
                                <tbody>
                                    <tr>
                                        <td colspan="6" style="border-right: none;font-weight: 400;">
                                            Provident Fund (PF)
                                        </td>
                                        <td colspan="6" style="border-right: none;text-align: right;font-weight: 400;">
                                            {{$salary->pf}}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                        </td>
                    </tr>
                    <tr style="background-color: #fff">
                        <td colspan="6">

                            <table class="inner-table" role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">            
                                <tbody>
                                    <tr>
                                        <td colspan="6" style="border-right: none;font-weight: 400;">
                                            HRA
                                        </td>
                                        <td colspan="6" style="border-right: none;text-align: right;font-weight: 400;">
                                            {{$salary->hra}}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                        </td>
                        <td colspan="6">

                            <table class="inner-table" role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">            
                                <tbody>
                                    <tr>
                                        <td colspan="6" style="border-right: none;font-weight: 400;">
                                            Professional Tax
                                        </td>
                                        <td colspan="6" style="border-right: none;text-align: right;font-weight: 400;">
                                            {{$salary->professional_tax}}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                        </td>
                    </tr>
                    <tr style="background-color: #fff">
                        <td colspan="6">

                            <table class="inner-table" role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">            
                                <tbody>
                                    <tr>
                                        <td colspan="6" style="border-right: none;font-weight: 400;">
                                            Conveyance Allowance
                                        </td>
                                        <td colspan="6" style="border-right: none;text-align: right;font-weight: 400;">
                                            {{$salary->conveyance_allownce}}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                        </td>
                        <td colspan="6">

                            <table class="inner-table" role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">            
                                <tbody>
                                    <tr>
                                        <td colspan="6" style="border-right: none;font-weight: 400;">
                                            TDS
                                        </td>
                                        <td colspan="6" style="border-right: none;text-align: right;font-weight: 400;">
                                            {{$salary->tds}}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                        </td>
                    </tr>
                    <tr style="background-color: #fff">
                        <td colspan="6">

                            <table class="inner-table" role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">            
                                <tbody>
                                    <tr>
                                        <td colspan="6" style="border-right: none;font-weight: 400;">
                                            Medical Allowance
                                        </td>
                                        <td colspan="6" style="border-right: none;text-align: right;font-weight: 400;">
                                            {{$salary->medical_allowance}}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                        </td>
                        <td colspan="6">

                            <table class="inner-table" role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">            
                                <tbody>
                                    <tr>
                                        <td colspan="6" style="border-right: none;font-weight: 400;">
                                           -
                                        </td>
                                        <td colspan="6" style="border-right: none;text-align: right;font-weight: 400;">
                                           -
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                           
                        </td>
                    </tr>
                    <tr style="background-color: #fff">
                        <td colspan="6">

                            <table class="inner-table" role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">            
                                <tbody>
                                    <tr>
                                        <td colspan="6" style="border-right: none;font-weight: 400;">
                                            Special Allowance
                                        </td>
                                        <td colspan="6" style="border-right: none;text-align: right;font-weight: 400;">
                                            {{$salary->special_allowance}}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                        </td>
                        <td colspan="6">
                            <table class="inner-table" role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">            
                                <tbody>
                                    <tr>
                                        <td colspan="6" style="border-right: none;font-weight: 400;">
                                            -
                                        </td>
                                        <td colspan="6" style="border-right: none;text-align: right;font-weight: 400;">
                                            -
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            
                        </td>
                    </tr>

                    <tr  style="background-color: #DCDBDB;">
                        <td colspan="6">

                            <table class="inner-table" role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">            
                                <tbody>
                                    <tr>
                                        <td colspan="6" style="border-right: none;font-weight: 700;">
                                            Total
                                        </td>
                                        <td colspan="6" style="border-right: none;text-align: right;font-weight: 700;">
                                            {{$totalIncome}}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            
                        </td>
                        <td colspan="6" style="background-color: #DCDBDB;">
                            
                            <table class="inner-table" role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">            
                                <tbody>
                                    <tr>
                                        <td colspan="6" style="border-right: none;font-weight: 700;">
                                            Total
                                        </td>
                                        <td colspan="6" style="border-right: none;text-align: right;font-weight: 700;">
                                            {{$totalDeduction}}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            
                        </td>
                    </tr>



                </tbody>
            </table>
            <table class="email-table  email-section" style="padding-bottom: 0px;" role="presentation" border="0" cellpadding="0" cellspacing="0"
                width="100%" style="margin-top: 20px;">

                <tbody>
                    <tr style="background-color: #E41E38">
                        <td colspan="7" style="border-right: none;">
                        </td>
                        <td colspan="5" style="border-left: none;">

                            <table class="inner-table" role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">            
                                <tbody>
                                    <tr>
                                        <td colspan="6" style="border-right: none;font-weight: 700;color: #ffffff">
                                            Net Salary
                                        </td>
                                        <td colspan="6" style="border-right: none;text-align: right;font-weight: 700; color: #ffffff;">
                                            {{$netSalary}}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                        </td>
                    </tr>

                    <tr style="background-color: #ffffff;">
                        {{-- <td colspan="12" style=" ">In Words: <span style="font-weight: 400; padding-left: 15px;">Fourty Five Thousand Only --}}
                       
                        <td colspan="12" style=" ">In Words: <span style="font-weight: 400; padding-left: 15px;">{{$result . "Only  " }}
                            </span>
                        </td>
                    </tr>
                    <tr style="background-color: #ffffff; padding-top: 0;">
                        <td colspan="12" style="padding-top: 0px; padding-bottom: 0px ">
                            <p style="color: #939598; font-size: 10px; text-align: center;padding: 8px 0; font-weight: 400;">This is System Generated Pay Slip not Require any Signature
                                <span style="font-weight: 700;color: #000000; display: block; padding-top: 5px;">Generated by Swipewire</span>
                            </p>
                        </td>
                    </tr>

                </tbody>
            </table>


        </div>
    </div>
</body>

</html>
