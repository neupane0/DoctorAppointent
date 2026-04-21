<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment Approved</title>
    <style>
        * { margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        .container { max-width: 600px; margin: 20px auto; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .header { background: linear-gradient(135deg, #28a745 0%, #20c997 100%); color: white; padding: 30px 20px; text-align: center; }
        .header h1 { font-size: 28px; margin-bottom: 5px; }
        .content { padding: 30px 20px; }
        .section { margin-bottom: 25px; }
        .section-title { font-size: 16px; font-weight: bold; color: #333; margin-bottom: 12px; border-bottom: 2px solid #28a745; padding-bottom: 8px; }
        .detail-row { display: flex; margin-bottom: 10px; }
        .detail-label { font-weight: bold; color: #666; width: 150px; }
        .detail-value { color: #333; flex: 1; }
        .status-box { background: #d4edda; border-left: 4px solid #28a745; padding: 15px; border-radius: 4px; margin: 20px 0; }
        .status-box p { color: #155724; margin: 0; }
        .footer { background: #f9f9f9; padding: 20px; text-align: center; font-size: 12px; color: #666; border-top: 1px solid #eee; }
        .button { display: inline-block; background: #28a745; color: white; padding: 12px 30px; text-decoration: none; border-radius: 4px; margin: 15px 0; }
        .important { background: #cce5ff; border-left: 4px solid #004085; padding: 12px; border-radius: 4px; margin: 15px 0; }
        .important p { color: #004085; margin: 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✓ Appointment Approved</h1>
            <p>Your appointment has been confirmed</p>
        </div>

        <div class="content">
            <p>Dear {{ $patientName }},</p>
            
            <p style="margin: 15px 0; color: #555;">Great news! Your appointment has been approved by our administration team. Your appointment is now confirmed.</p>

            <div class="section">
                <div class="section-title">Confirmed Appointment Details</div>
                <div class="detail-row">
                    <span class="detail-label">Doctor:</span>
                    <span class="detail-value">{{ $doctorName }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Department:</span>
                    <span class="detail-value">{{ $departmentName }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Date & Time:</span>
                    <span class="detail-value">{{ \Carbon\Carbon::parse($appointmentDate)->format('F d, Y \a\t H:i A') }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Status:</span>
                    <span class="detail-value" style="color: #28a745; font-weight: bold;">✓ Approved</span>
                </div>
            </div>

            <div class="status-box">
                <p><strong>✓ Confirmed:</strong> Your appointment is now confirmed. Please mark this date and time in your calendar.</p>
            </div>

            <div class="important">
                <p><strong>Reminder:</strong> Please arrive 10-15 minutes early. Bring any medical documents or reports relevant to your appointment. If you need to reschedule or cancel, please do so at least 24 hours in advance.</p>
            </div>

            <p style="margin-top: 25px; color: #666;">If you have any questions or need assistance, please don't hesitate to contact us.</p>

            <center>
                <a href="{{ url('/') }}" class="button">View Appointment</a>
            </center>

            <p style="margin-top: 25px; color: #999; font-size: 12px;">If you did not request this appointment or have concerns, please contact us immediately.</p>
        </div>

        <div class="footer">
            <p>&copy; {{ date('Y') }} Doctor Appointment System. All rights reserved.</p>
            <p>Contact us: neupanehimal717@gmail.com</p>
        </div>
    </div>
</body>
</html>
