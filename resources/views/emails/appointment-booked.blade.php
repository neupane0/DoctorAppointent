<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment Confirmation</title>
    <style>
        * { margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        .container { max-width: 600px; margin: 20px auto; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px 20px; text-align: center; }
        .header h1 { font-size: 28px; margin-bottom: 5px; }
        .content { padding: 30px 20px; }
        .section { margin-bottom: 25px; }
        .section-title { font-size: 16px; font-weight: bold; color: #333; margin-bottom: 12px; border-bottom: 2px solid #667eea; padding-bottom: 8px; }
        .detail-row { display: flex; margin-bottom: 10px; }
        .detail-label { font-weight: bold; color: #666; width: 150px; }
        .detail-value { color: #333; flex: 1; }
        .status-box { background: #d4edda; border-left: 4px solid #28a745; padding: 15px; border-radius: 4px; margin: 20px 0; }
        .status-box p { color: #155724; margin: 0; }
        .footer { background: #f9f9f9; padding: 20px; text-align: center; font-size: 12px; color: #666; border-top: 1px solid #eee; }
        .button { display: inline-block; background: #667eea; color: white; padding: 12px 30px; text-decoration: none; border-radius: 4px; margin: 15px 0; }
        .important { background: #fff3cd; border-left: 4px solid #ffc107; padding: 12px; border-radius: 4px; margin: 15px 0; }
        .important p { color: #856404; margin: 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✓ Appointment Booked</h1>
            <p>Your appointment request has been received</p>
        </div>

        <div class="content">
            <p>Dear {{ $patientName }},</p>
            
            <p style="margin: 15px 0; color: #555;">Thank you for booking an appointment with us. Your appointment details are as follows:</p>

            <div class="section">
                <div class="section-title">Appointment Details</div>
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
                    <span class="detail-value" style="color: #ffc107;">Pending Verification</span>
                </div>
            </div>

            <div class="status-box">
                <p><strong>ℹ Notice:</strong> Your appointment is awaiting admin verification. You will receive another email once it has been approved or if any changes are needed.</p>
            </div>

            <div class="important">
                <p><strong>Important:</strong> Please make sure to arrive at least 10-15 minutes before your scheduled appointment time. Bring any relevant medical documents or test reports if applicable.</p>
            </div>

            <p style="margin-top: 25px; color: #666;">If you need to cancel or reschedule, please log in to your account and use the appointment management section.</p>

            <center>
                <a href="{{ url('/') }}" class="button">View Your Appointments</a>
            </center>

            <p style="margin-top: 25px; color: #999; font-size: 12px;">If you did not book this appointment or have any questions, please contact us immediately.</p>
        </div>

        <div class="footer">
            <p>&copy; {{ date('Y') }} Doctor Appointment System. All rights reserved.</p>
            <p>Contact us: neupanehimal717@gmail.com</p>
        </div>
    </div>
</body>
</html>
