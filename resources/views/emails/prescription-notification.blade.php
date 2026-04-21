<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Prescription Is Ready</title>
    <style>
        * { margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        .container { max-width: 600px; margin: 20px auto; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .header { background: linear-gradient(135deg, #00b894 0%, #00a884 100%); color: white; padding: 30px 20px; text-align: center; }
        .header h1 { font-size: 28px; margin-bottom: 5px; }
        .content { padding: 30px 20px; }
        .section { margin-bottom: 25px; }
        .section-title { font-size: 16px; font-weight: bold; color: #333; margin-bottom: 12px; border-bottom: 2px solid #00b894; padding-bottom: 8px; }
        .detail-row { display: flex; margin-bottom: 10px; }
        .detail-label { font-weight: bold; color: #666; width: 140px; }
        .detail-value { color: #333; flex: 1; }
        .alert-box { background: #c3fae8; border-left: 4px solid #00b894; padding: 15px; border-radius: 4px; margin: 20px 0; }
        .alert-box p { color: #2c5aa0; margin: 0; }
        .footer { background: #f9f9f9; padding: 20px; text-align: center; font-size: 12px; color: #666; border-top: 1px solid #eee; }
        .button { display: inline-block; background: #00b894; color: white; padding: 12px 30px; text-decoration: none; border-radius: 4px; margin: 15px 0; }
        .medicine-list { background: #f9f9f9; padding: 15px; border-radius: 4px; margin: 15px 0; }
        .medicine-item { padding: 8px 0; border-bottom: 1px solid #eee; }
        .medicine-item:last-child { border-bottom: none; }
        .medicine-item strong { color: #00b894; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✓ Your Prescription Is Ready</h1>
            <p>Prescription from Dr. {{ $doctorName }}</p>
        </div>

        <div class="content">
            <p>Dear {{ $patientName }},</p>
            
            <p style="margin: 15px 0; color: #555;">Your prescription has been prepared and is ready for pickup or delivery. Please review the details below:</p>

            <div class="section">
                <div class="section-title">Doctor Information</div>
                <div class="detail-row">
                    <span class="detail-label">Doctor:</span>
                    <span class="detail-value">{{ $doctorName }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Appointment Date:</span>
                    <span class="detail-value">{{ \Carbon\Carbon::parse($appointment->scheduled_date)->format('F d, Y') }}</span>
                </div>
            </div>

            <div class="section">
                <div class="section-title">Prescribed Medicines</div>
                @if($medicines)
                    <div class="medicine-list">
                        {!! nl2br(e($medicines)) !!}
                    </div>
                @else
                    <p style="color: #666;">Please log into your account to view the complete prescription details.</p>
                @endif
            </div>

            @if($instructions)
            <div class="section">
                <div class="section-title">Instructions & Notes</div>
                <div style="background: #f0f0f0; padding: 12px; border-radius: 4px;">
                    {!! nl2br(e($instructions)) !!}
                </div>
            </div>
            @endif

            <div class="alert-box">
                <p><strong>ℹ Important:</strong> Please follow the dosage and instructions provided by your doctor. If you experience any adverse reactions or have questions about the medications, contact your doctor or healthcare provider immediately.</p>
            </div>

            <p style="margin-top: 25px; color: #666;">You can pick up your medications from any authorized pharmacy using this prescription. Make sure to bring a valid ID.</p>

            <center>
                <a href="{{ url('/profile/accountDetails') }}" class="button">View Full Prescription</a>
            </center>

            <p style="margin-top: 25px; color: #999; font-size: 12px;">For any questions or issues regarding your prescription, please contact your healthcare provider or our support team.</p>
        </div>

        <div class="footer">
            <p>&copy; {{ date('Y') }} Doctor Appointment System. All rights reserved.</p>
            <p>Contact us: neupanehimal717@gmail.com</p>
        </div>
    </div>
</body>
</html>
