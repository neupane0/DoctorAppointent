<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment Status Update</title>
    <style>
        * { margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        .container { max-width: 600px; margin: 20px auto; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .header { background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); color: white; padding: 30px 20px; text-align: center; }
        .header h1 { font-size: 28px; margin-bottom: 5px; }
        .content { padding: 30px 20px; }
        .section { margin-bottom: 25px; }
        .section-title { font-size: 16px; font-weight: bold; color: #333; margin-bottom: 12px; border-bottom: 2px solid #dc3545; padding-bottom: 8px; }
        .detail-row { display: flex; margin-bottom: 10px; }
        .detail-label { font-weight: bold; color: #666; width: 150px; }
        .detail-value { color: #333; flex: 1; }
        .status-box { background: #f8d7da; border-left: 4px solid #dc3545; padding: 15px; border-radius: 4px; margin: 20px 0; }
        .status-box p { color: #721c24; margin: 0; }
        .footer { background: #f9f9f9; padding: 20px; text-align: center; font-size: 12px; color: #666; border-top: 1px solid #eee; }
        .button { display: inline-block; background: #dc3545; color: white; padding: 12px 30px; text-decoration: none; border-radius: 4px; margin: 15px 0; }
        .info-box { background: #e7f3ff; border-left: 4px solid #0066cc; padding: 12px; border-radius: 4px; margin: 15px 0; }
        .info-box p { color: #003300; margin: 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>⚠ Appointment Status Update</h1>
            <p>Your appointment could not be approved</p>
        </div>

        <div class="content">
            <p>Dear {{ $patientName }},</p>
            
            <p style="margin: 15px 0; color: #555;">We regret to inform you that your appointment request could not be approved. Details are as follows:</p>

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
                    <span class="detail-label">Requested Date & Time:</span>
                    <span class="detail-value">{{ \Carbon\Carbon::parse($appointmentDate)->format('F d, Y \a\t H:i A') }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Status:</span>
                    <span class="detail-value" style="color: #dc3545; font-weight: bold;">✗ Rejected</span>
                </div>
            </div>

            <div class="status-box">
                <p><strong>Status:</strong> Your appointment request has been rejected. This could be due to various reasons such as scheduling conflicts or unavailability.</p>
            </div>

            <div class="info-box">
                <p><strong>Next Steps:</strong> You can try to book another appointment by selecting a different date and time. Please log into your account to view available slots.</p>
            </div>

            <p style="margin-top: 25px; color: #666;">If you believe this is an error or need more information about why your appointment was rejected, please contact us directly.</p>

            <center>
                <a href="{{ url('/appointment') }}" class="button">Book Another Appointment</a>
            </center>

            <p style="margin-top: 25px; color: #999; font-size: 12px;">If you have any questions or concerns, please reach out to our support team.</p>
        </div>

        <div class="footer">
            <p>&copy; {{ date('Y') }} Doctor Appointment System. All rights reserved.</p>
            <p>Contact us: neupanehimal717@gmail.com</p>
        </div>
    </div>
</body>
</html>
