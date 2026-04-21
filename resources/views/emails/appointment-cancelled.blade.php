<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment Cancelled</title>
    <style>
        * { margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        .container { max-width: 600px; margin: 20px auto; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .header { background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%); color: white; padding: 30px 20px; text-align: center; }
        .header h1 { font-size: 28px; margin-bottom: 5px; }
        .content { padding: 30px 20px; }
        .section { margin-bottom: 25px; }
        .section-title { font-size: 16px; font-weight: bold; color: #333; margin-bottom: 12px; border-bottom: 2px solid #ffc107; padding-bottom: 8px; }
        .detail-row { display: flex; margin-bottom: 10px; }
        .detail-label { font-weight: bold; color: #666; width: 150px; }
        .detail-value { color: #333; flex: 1; }
        .status-box { background: #fff3cd; border-left: 4px solid #ffc107; padding: 15px; border-radius: 4px; margin: 20px 0; }
        .status-box p { color: #856404; margin: 0; }
        .footer { background: #f9f9f9; padding: 20px; text-align: center; font-size: 12px; color: #666; border-top: 1px solid #eee; }
        .button { display: inline-block; background: #ffc107; color: #333; padding: 12px 30px; text-decoration: none; border-radius: 4px; margin: 15px 0; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✗ Appointment Cancelled</h1>
            <p>Your appointment has been cancelled</p>
        </div>

        <div class="content">
            <p>Dear {{ $patientName }},</p>
            
            <p style="margin: 15px 0; color: #555;">Your appointment has been successfully cancelled. Here are the details:</p>

            <div class="section">
                <div class="section-title">Cancelled Appointment Details</div>
                <div class="detail-row">
                    <span class="detail-label">Doctor:</span>
                    <span class="detail-value">{{ $doctorName }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Department:</span>
                    <span class="detail-value">{{ $departmentName }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Original Date & Time:</span>
                    <span class="detail-value">{{ \Carbon\Carbon::parse($appointmentDate)->format('F d, Y \a\t H:i A') }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Status:</span>
                    <span class="detail-value" style="color: #ff6b6b;">Cancelled</span>
                </div>
            </div>

            <div class="status-box">
                <p><strong>Cancellation Confirmed:</strong> Your appointment has been cancelled and removed from our schedule. The time slot is now available for other patients.</p>
            </div>

            <p style="margin-top: 25px; color: #666;">If you still need to see a doctor, you can book a new appointment by visiting your account or using our booking system.</p>

            <center>
                <a href="{{ url('/appointment') }}" class="button">Book New Appointment</a>
            </center>

            <p style="margin-top: 25px; color: #999; font-size: 12px;">If you didn't cancel this appointment or have any concerns, please contact us immediately.</p>
        </div>

        <div class="footer">
            <p>&copy; {{ date('Y') }} Doctor Appointment System. All rights reserved.</p>
            <p>Contact us: neupanehimal717@gmail.com</p>
        </div>
    </div>
</body>
</html>
