<!DOCTYPE html>
<html lang="en">
<head>
    <title>Expenses - {{ $periodTitle }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        .header-table {
            width: 100%;
            margin-bottom: 20px;
            border: none;
        }
        .header-table td {
            border: none;
            vertical-align: top;
        }
        .header-table h1 {
            margin: 0;
            font-size: 20px;
        }
        .company-details {
            text-align: right;
            font-size: 10px;
            line-height: 1.4;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        .table th, .table td {
            border: 1px solid black;
            padding: 5px;
            text-align: left;
        }
        .header {
            margin-bottom: 20px;
        }
        .summary {
            margin-top: 30px;
            page-break-inside: avoid;
        }
        .summary h2, .summary h3 {
            border-bottom: 1px solid #ccc;
            padding-bottom: 5px;
            margin-bottom: 10px;
            font-size: 16px;
        }
        .summary-table {
            width: 50%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }
        .summary-table th, .summary-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .footer {
            position: fixed;
            bottom: -25px; /* Position the footer slightly off-page */
            left: 0px;
            right: 0px;
            height: 50px;
            text-align: center;
            font-size: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <table class="header-table">
            <tr>
                <td style="width: 20%;">
                    {{-- Make sure your logo is in the public/images folder --}}
                    @if(file_exists(public_path('images/logo.png')))
                        <img src="{{ public_path('images/logo.png') }}" alt="Logo" style="max-width: 120px;"/>
                    @else
                        <h2 style="margin:0;">{{ config('app.name', 'SmartStore') }}</h2>
                    @endif
                </td>
                <td style="width: 60%; text-align: center;">
                    <h1>Expenses Report</h1>
                    <p>For {{ $periodTitle }}</p>
                </td>
                <td style="width: 20%;" class="company-details">
                    <strong>{{ config('app.company_name', 'SmartStore Inc.') }}</strong><br>
                    {!! nl2br(e(config('app.company_address', "123 Main Street\nAnytown, ST 12345"))) !!}
                </td>
            </tr>
        </table>
    </div>
    <table class="table">
        <thead>
            <tr>
                <th>Date</th>
                <th>Category</th>
                <th>Amount</th>
                <th>Description</th>
            </tr>
        </thead>
        <tbody>
            @foreach($expenses as $expense)
                <tr>
                    <td>{{ $expense->expense_date->format('Y-m-d') }}</td>
                    <td>{{ $expense->expenseCategory->name }}</td>
                    <td>{{ $expense->amount }}</td>
                    <td>{{ $expense->description }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if($expenses->isNotEmpty())
    <div class="summary">
        <h2>Report Summary</h2>
        <table class="summary-table">
            <tr>
                <th style="width: 50%;">Total Number of Expenses</th>
                <td>{{ $totalCount }}</td>
            </tr>
            <tr>
                <th>Total Amount</th>
                <td><strong>{{ number_format($totalAmount, 2) }} MAD</strong></td>
            </tr>
        </table>

        <h3>Summary by Category</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>Category</th>
                    <th style="text-align: center;"># of Expenses</th>
                    <th style="text-align: right;">Total Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($summaryByCategory as $summary)
                    <tr>
                        <td>{{ $summary['name'] }}</td>
                        <td style="text-align: center;">{{ $summary['count'] }}</td>
                        <td style="text-align: right;">{{ number_format($summary['total'], 2) }} MAD</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <div class="footer">
        <script type="text/php">
            // This script is executed by DomPDF for each page
            if (isset($pdf)) {
                // Define the text, font, and size
                $text = "Page {PAGE_NUM} of {PAGE_COUNT}";
                $font = $fontMetrics->getFont("helvetica", "normal");
                $size = 9;

                // Calculate the text width to center it
                $width = $fontMetrics->getTextWidth($text, $font, $size);
                $x = ($pdf->get_width() - $width) / 2;
                $y = $pdf->get_height() - 35; // Position from the bottom
                $pdf->page_text($x, $y, $text, $font, $size);
            }
        </script>
    </div>
</body>
</html>