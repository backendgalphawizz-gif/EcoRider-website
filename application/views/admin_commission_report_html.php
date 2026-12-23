<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Commission Report</title>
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
            <h1>Admin Commission Report</h1>
            <div class="report-info">
                <p>Generated on: <?php echo date('F d, Y \a\t H:i:s A'); ?></p>
                <p><strong>Total Records:</strong> <?php echo $total_records; ?></p>
            </div>
        </div>
        
        <?php if (!empty($data)): ?>
            <table class="report-table">
                <thead>
                    <tr>
                        <th>Trip ID</th>
                        <th>Base Fare</th>
                        <th>GST</th>
                        <th>Night Charge</th>
                        <th>Total Amount</th>
                        <th>Admin Commission</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $total_fare = 0;
                    $total_gst = 0;
                    $total_commission = 0;
                    foreach ($data as $row): 
                        $total_fare += $row['base_fare'];
                        $total_gst += $row['gst_amount'];
                        $total_commission += $row['admin_commision'];
                    ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['trip_id']); ?></td>
                            <td style="text-align: right;">₹<?php echo number_format($row['base_fare'], 2); ?></td>
                            <td style="text-align: right;">₹<?php echo number_format($row['gst_amount'], 2); ?></td>
                            <td style="text-align: right;">₹<?php echo number_format($row['night_charge'], 2); ?></td>
                            <td style="text-align: right;"><strong>₹<?php echo number_format($row['total_amount'], 2); ?></strong></td>
                            <td style="text-align: right;">₹<?php echo number_format($row['admin_commision'], 2); ?></td>
                            <td><?php echo htmlspecialchars($row['status']); ?></td>
                            <td><?php echo date('d-m-Y', strtotime($row['date'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr style="background-color: #e8e8e8; font-weight: bold;">
                        <td colspan="1">TOTAL</td>
                        <td style="text-align: right;">₹<?php echo number_format($total_fare, 2); ?></td>
                        <td style="text-align: right;">₹<?php echo number_format($total_gst, 2); ?></td>
                        <td colspan="1"></td>
                        <td style="text-align: right;">₹<?php echo number_format($total_fare + $total_gst, 2); ?></td>
                        <td style="text-align: right;">₹<?php echo number_format($total_commission, 2); ?></td>
                        <td colspan="2"></td>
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
