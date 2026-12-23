<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>User Transaction History Report</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            background: white;
            color: #333;
            font-size: 11px;
            line-height: 1.4;
        }
        
        .report-container {
            width: 100%;
            margin: 0;
            padding: 20px;
        }
        
        .report-header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
        }
        
        .report-header h1 {
            font-size: 18px;
            margin-bottom: 5px;
            color: #1a1a1a;
        }
        
        .report-info {
            font-size: 10px;
            color: #666;
            margin-top: 10px;
        }
        
        .report-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        
        .report-table thead {
            background-color: #f0f0f0;
            border-bottom: 2px solid #999;
        }
        
        .report-table th {
            padding: 10px;
            text-align: left;
            font-weight: bold;
            border: 1px solid #ddd;
            background-color: #e8e8e8;
            font-size: 11px;
        }
        
        .report-table td {
            padding: 8px 10px;
            border: 1px solid #ddd;
            font-size: 10px;
        }
        
        .report-table tbody tr:nth-child(odd) {
            background-color: #fafafa;
        }
        
        .report-table tbody tr:hover {
            background-color: #f5f5f5;
        }
        
        .report-footer {
            margin-top: 20px;
            text-align: right;
            font-size: 9px;
            color: #999;
            border-top: 1px dashed #ccc;
            padding-top: 10px;
        }
        
        @media print {
            body {
                margin: 0;
                padding: 0;
                background: white;
            }
            .report-container {
                padding: 10mm;
            }
        }
    </style>
</head>
<body>
    <div class="report-container">
        <div class="report-header">
            <h1>User Transaction History Report</h1>
            <div class="report-info">
                <p>Generated on: <?php echo date('F d, Y \a\t H:i:s A'); ?></p>
                <p><strong>Total Records:</strong> <?php echo $total_records; ?></p>
            </div>
        </div>
        
        <?php if (!empty($data)): ?>
            <table class="report-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User Name</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Booking ID</th>
                        <th>Amount</th>
                        <th>Type</th>
                        <th>Transaction ID</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $total_amount = 0;
                    foreach ($data as $row): 
                        $total_amount += (float)$row['amount'];
                    ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['id']); ?></td>
                            <td><?php echo htmlspecialchars($row['username']); ?></td>
                            <td><?php echo htmlspecialchars($row['mobile']); ?></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td><?php echo htmlspecialchars($row['booking_id']); ?></td>
                            <td style="text-align: right;">₹<?php echo number_format((float)$row['amount'], 2); ?></td>
                            <td><?php echo htmlspecialchars($row['payment_mode']); ?></td>
                            <td><?php echo htmlspecialchars($row['transaction_id']); ?></td>
                            <td><?php echo date('d-m-Y', strtotime($row['date'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr style="background-color: #e8e8e8; font-weight: bold;">
                        <td colspan="5">TOTAL</td>
                        <td style="text-align: right;">₹<?php echo number_format($total_amount, 2); ?></td>
                        <td colspan="3"></td>
                    </tr>
                </tbody>
            </table>
        <?php else: ?>
            <p style="color: #cc0000; font-weight: bold;">No data available for this report.</p>
        <?php endif; ?>
        
        <div class="report-footer">
            <p>📋 To save as PDF: Press <strong>Ctrl+P</strong> (Windows) or <strong>Cmd+P</strong> (Mac), then select "Save as PDF"</p>
            <p>Report generated by EcoRider Admin System - <?php echo date('d-m-Y H:i'); ?></p>
        </div>
    </div>
</body>
</html>
