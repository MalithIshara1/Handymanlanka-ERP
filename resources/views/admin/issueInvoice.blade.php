<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Invoice</title>
    {{-- <link rel="stylesheet" href="style.css" media="all" /> --}}

    <style>

        @page {
            size: A4;
            margin: 20mm;
        }

        * {
            box-sizing: border-box;
        }

        :root {
            --color-dark-slate: #557698;
            --color-steel-blue: #3a506b;
            --color-teal: #449593;
            --color-vibrant-cyan: #00B3AA;
            --color-white: #ffffff;
            --color-black: #000000;
        }

        .clearfix:after {
        content: "";
        display: table;
        clear: both;
        }

        a {
        color: #5D6975;
        text-decoration: underline;
        }

        body {

            position: relative;
            width: 100%;
            max-width: 21cm;  
            height: auto;
            color: #001028;
            background: #FFFFFF; 
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;

            /* position: relative;
            width: 21cm;  
            height: 29.7cm; 
            margin: 0 auto; 
            color: #001028;
            background: #FFFFFF; 
            font-family: Arial, sans-serif; 
            font-size: 12px; 
            font-family: Arial; */
        }

        header {
        padding: 10px 0;
        margin-bottom: 30px;
        }

        #logo {
        text-align: center;
        margin-bottom: 10px;
        }

        #logo img {
        width: 90px;
        }

        h1 {
        border-top: 1px solid  #5D6975;
        border-bottom: 1px solid  #5D6975;
        color: #5D6975;
        font-size: 2.4em;
        line-height: 1.4em;
        font-weight: normal;
        text-align: center;
        margin: 0 0 20px 0;
        background: url("data:image/png;base64,{{ base64_encode(file_get_contents(public_path('images/dimension.png'))) }}");
        }

        #project {
        float: left;
        }

        #project span {
        color: #5D6975;
        text-align: left;
        width: 52px;
        margin-right: 10px;
        display: inline-block;
        font-size: 0.8em;
        }

        #company {
        float: right;
        text-align: right;
        }

        #project div,
        #company div {
        white-space: nowrap;        
        }

        .view-processed-items-label {
            margin: 20px 0;
        }

        .processed-items-container-table {
            table-layout: fixed;
            width: 100%;
            max-width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
            word-wrap: break-word;
        }

        .processed-items-container-table th,
        .processed-items-container-table td {
            padding: 5px;
            text-align: left;
            border-bottom: 1px solid #ccc;
        }

        .processed-items-container-table th {
            /* text-align: center; */
            color: var(--color-steel-blue);
            font-weight: 600;
            word-break: break-word;
        }

        .processed-items-container-table td {
            color: var(--color-steel-blue);
        }

        .processed-items-container-table span{
            color: var(--color-steel-blue);
            font-weight: bold;
        }

        .processed-items-container-table tr:nth-child(2n-1) td {
        background: #F5F5F5;
        }

        .processed-items-container-table .sequence {
            width: 5%;
        }

        .watermark {
          position: fixed;
          top: 50%;
          left: 40%;
          transform: translate(-50%, -50%);
          z-index: -1;
          opacity: 0.1;
          width: 50%;
          pointer-events: none;
        }

        #notices .notice {
        color: #5D6975;
        font-size: 1.2em;
        }

        footer {
        color: #5D6975;
        width: 100%;
        height: 30px;
        position: absolute;
        bottom: 0;
        border-top: 1px solid #C1CED9;
        padding: 8px 0;
        text-align: center;
        }

    </style>

  </head>
  <body>
    <div class="watermark">
      <img src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('images/handy_logo.png'))) }}" alt="watermark" width="500px">
    </div>

    <header class="clearfix">

      <div id="logo">
        <img src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('images/handy_logo.png'))) }}" style="width: 90px;">
      </div>
      <h1>INVOICE</h1>
      <div id="company" class="clearfix">
        <div>Handyman Lanka</div>
        <div>96/17, Munidasa Kumaratunga Mawatha,<br /> Kegalle, Sri Lanka (71000)
        </div>
        <div>+94 35 2221633 <br /> +94 70 3331633
        </div>
        <div><a href="mailto:handymanlankaltd@gmail.com">handymanlankaltd@gmail.com</a></div>
      </div>

      <div id="project">
        <div><span>ISSUE ID:</span> {{ $issues->issueId }}</div>
        <div><span>PROJECT:</span> {{ $issues->projectName }}</div>
        <div><span>PROJECT ID:</span> {{ $issues->projectId }}</div>
        <div><span>ISSUED TO:</span> {{ $issues->employeeName }}</div>
        <div><span>ISSUED BY:</span> {{ $issues->issuedBy }}</div>
        <div><span>ISSUE DATE:</span> {{\Carbon\Carbon::parse($issues->issueDate)->format('Y-m-d')}}</div>
        <div><span>STATUS:</span> {{ $issues->status }}</div>
      </div>

    </header>

    <main>
        <label class="view-processed-items-label">Issued Items:</label>
        <table class="processed-items-container-table">
            <thead>
                <tr>
                    <th class="sequence"></th>
                    <th>Items Category</th>
                    <th>Items</th>
                    <th>Quantity</th>
                </tr>
            </thead>
            <tbody>

                @foreach ($issueItems as $issueItem)
                    
                    <tr>
                        <td>{{ $issueItem->sequenceNumber }}</td>
                        <td>{{ $issueItem->categoryName }}</td>
                        <td>{{ $issueItem->itemName }}</td>
                        <td>{{ $issueItem->quantity }}</td>
                    </tr>
                    
                @endforeach

            </tbody>
        </table>

      {{-- <div id="notices">
        <div>NOTICE:</div>
        <div class="notice">A finance charge of 1.5% will be made on unpaid balances after 30 days.</div>
      </div> --}}

    </main>

    <footer>
      Invoice was created on a computer and is valid without the signature and seal.
    </footer>

  </body>
</html>