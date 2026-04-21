<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Results Available</title>
    <style>
        * { margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        .container { max-width: 600px; margin: 20px auto; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .header { background: linear-gradient(135deg, #0084ff 0%, #0063e1 100%); color: white; padding: 30px 20px; text-align: center; }
        .header h1 { font-size: 28px; margin-bottom: 5px; }
        .content { padding: 30px 20px; }
        .section { margin-bottom: 25px; }
        .section-title { font-size: 16px; font-weight: bold; color: #333; margin-bottom: 12px; border-bottom: 2px solid #0084ff; padding-bottom: 8px; }
        .detail-row { display: flex; margin-bottom: 12px; padding: 8px 0; border-bottom: 1px solid #eee; }
        .detail-label { font-weight: bold; color: #666; width: 140px; }
        .detail-value { color: #333; flex: 1; }
        .alert-box { background: #d1ecf1; border-left: 4px solid #17a2b8; padding: 15px; border-radius: 4px; margin: 20px 0; }
        .alert-box p { color: #0c5460; margin: 0; }
        .footer { background: #f9f9f9; padding: 20px; text-align: center; font-size: 12px; color: #666; border-top: 1px solid #eee; }
        .button { display: inline-block; background: #0084ff; color: white; padding: 12px 30px; text-decoration: none; border-radius: 4px; margin: 15px 0; }
        .result-table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        .result-table th { background: #f0f0f0; padding: 10px; text-align: left; font-weight: bold; }
        .result-table td { padding: 10px; border-bottom: 1px solid #eee; }
        .normal { color: #28a745; font-weight: bold; }
        .abnormal { color: #dc3545; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✓ Your Test Results Are Ready</h1>
            <p>Lab results available for your review</p>
        </div>

        <div class="content">
            <p>Dear {{ $patientName }},</p>
            
            <p style="margin: 15px 0; color: #555;">Your medical test results are now ready. Please review the details below:</p>

            <div class="section">
                <div class="section-title">Appointment Information</div>
                <div class="detail-row">
                    <span class="detail-label">Appointment Date:</span>
                    <span class="detail-value">{{ \Carbon\Carbon::parse($appointment->scheduled_date)->format('F d, Y \a\t H:i A') }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Doctor:</span>
                    <span class="detail-value">{{ $appointment->doctor->name ?? 'Doctor' }}</span>
                </div>
            </div>

            <div class="section">
                <div class="section-title">Test Results</div>
                <table class="result-table">
                    <tr>
                        <th>Test Name</th>
                        <td>{{ $testName }}</td>
                    </tr>
                    <tr>
                        <th>Test Date</th>
                        <td>{{ \Carbon\Carbon::parse($testDate)->format('F d, Y') }}</td>
                    </tr>
                    <tr>
                        <th>Result</th>
                        <td class="normal">{{ $result }}</td>
                    </tr>
                    <tr>
                        <th>Reference Range</th>
                        <td>{{ $referenceRange }}</td>
                    </tr>
                </table>
            </div>

            <div class="alert-box">
                <p><strong>ℹ Information:</strong> Please log into your account to view the complete test report with detailed analysis and recommendations from your doctor.</p>
            </div>

            <p style="margin-top: 25px; color: #666;">If you have any questions about your results or need clarification, please consult with your doctor during your next appointment or contact our support team.</p>

            <center>
                <a href="{{ url('/profile/accountDetails') }}" class="button">View Complete Results</a>
            </center>

            <p style="margin-top: 25px; color: #999; font-size: 12px;">This is an automated message. If you have concerns about your test results, please reach out to your healthcare provider immediately.</p>
        </div>

        <div class="footer">
            <p>&copy; {{ date('Y') }} Doctor Appointment System. All rights reserved.</p>
            <p>Contact us: neupanehimal717@gmail.com</p>
        </div>
    </div>
</body>
</html>
