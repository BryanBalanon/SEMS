<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reservation Status Updated - SEMS System</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f8f9fa;
        }
        .container {
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #007bff;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #007bff;
            margin: 0;
            font-size: 24px;
        }
        .content {
            margin-bottom: 30px;
        }
        .reservation-details {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 6px;
            margin: 20px 0;
        }
        .reservation-code {
            background-color: #007bff;
            color: white;
            padding: 10px 15px;
            border-radius: 4px;
            font-weight: bold;
            text-align: center;
            margin: 15px 0;
        }
        .footer {
            text-align: center;
            color: #6c757d;
            font-size: 14px;
            border-top: 1px solid #dee2e6;
            padding-top: 20px;
        }
        .status-approved {
            background-color: #d4edda;
            color: #155724;
            padding: 8px 12px;
            border-radius: 4px;
            display: inline-block;
            font-weight: bold;
        }
        .status-denied {
            background-color: #f8d7da;
            color: #721c24;
            padding: 8px 12px;
            border-radius: 4px;
            display: inline-block;
            font-weight: bold;
        }
        .status-picked-up {
            background-color: #cce5ff;
            color: #004085;
            padding: 8px 12px;
            border-radius: 4px;
            display: inline-block;
            font-weight: bold;
        }
        .status-returned {
            background-color: #d1ecf1;
            color: #0c5460;
            padding: 8px 12px;
            border-radius: 4px;
            display: inline-block;
            font-weight: bold;
        }
        .status-completed {
            background-color: #d4edda;
            color: #155724;
            padding: 8px 12px;
            border-radius: 4px;
            display: inline-block;
            font-weight: bold;
        }
        .remarks {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            padding: 15px;
            border-radius: 6px;
            margin: 15px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📧 Reservation Status Updated!</h1>
        </div>
        
        <div class="content">
            <p>Dear <strong>{{ $recipientName }}</strong>,</p>
            
            <p>Your equipment reservation status has been updated in the SEMS (Sports Equipment Management System).</p>
            
            <div class="reservation-details">
                <h3>📋 Reservation Details:</h3>
                <p><strong>Reservation Code:</strong></p>
                <div class="reservation-code">{{ $reservation->reservation_code }}</div>
                
                <p><strong>New Status:</strong> 
                    @if($status === 'approved')
                        <span class="status-approved">✅ Approved</span>
                    @elseif($status === 'denied')
                        <span class="status-denied">❌ Denied</span>
                    @elseif($status === 'picked_up')
                        <span class="status-picked-up">📦 Picked Up</span>
                    @elseif($status === 'returned')
                        <span class="status-returned">🔄 Returned</span>
                    @elseif($status === 'completed')
                        <span class="status-completed">✅ Completed</span>
                    @else
                        <span class="status-pending">{{ ucfirst(str_replace('_', ' ', $status)) }}</span>
                    @endif
                </p>
                
                <p><strong>Borrow Date:</strong> {{ \Carbon\Carbon::parse($reservation->borrow_date)->format('F j, Y') }}</p>
                <p><strong>Return Date:</strong> {{ \Carbon\Carbon::parse($reservation->return_date)->format('F j, Y') }}</p>
                <p><strong>Department:</strong> {{ $reservation->department ?? 'Not specified' }}</p>
                <p><strong>Reason:</strong> {{ $reservation->reason }}</p>
                
                @if($reservation->additional_details)
                    <p><strong>Additional Details:</strong> {{ $reservation->additional_details }}</p>
                @endif
            </div>
            
            <h3>📧 Equipment Requested:</h3>
            <ul>
                @foreach($reservation->items as $item)
                    <li><strong>{{ $item->equipment->name }}</strong> - Quantity: {{ $item->quantity_requested }}</li>
                @endforeach
            </ul>
            
            @if($remarks)
                <div class="remarks">
                    <h4>💬 Remarks from Staff:</h4>
                    <p>{{ $remarks }}</p>
                </div>
            @endif
            
            @if($status === 'approved')
                <p><strong>🎉 Congratulations!</strong> Your reservation has been approved. You can now pick up your equipment on the specified borrow date.</p>
            @elseif($status === 'denied')
                <p><strong>⚠️ Notice:</strong> Your reservation has been denied. Please contact the staff for more information or submit a new reservation.</p>
            @elseif($status === 'picked_up')
                <p><strong>📦 Equipment Picked Up:</strong> Your equipment has been successfully picked up. Please return it by the specified return date.</p>
            @elseif($status === 'returned')
                <p><strong>🔄 Equipment Returned:</strong> Thank you for returning the equipment on time!</p>
            @elseif($status === 'completed')
                <p><strong>✅ Reservation Completed:</strong> Your reservation has been successfully completed.</p>
            @endif
        </div>
        
        <div class="footer">
            <p>Thank you for using SEMS!</p>
            <p>If you have any questions, please contact the system administrator.</p>
            <p><small>This is an automated message. Please do not reply to this email.</small></p>
        </div>
    </div>
</body>
</html>
