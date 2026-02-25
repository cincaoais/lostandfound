<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Claim Update - Lost & Found System</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f7f7f7;
        }
        .email-container {
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 300;
        }
        .content {
            padding: 40px 30px;
        }
        .rejection-message {
            background-color: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
            text-align: center;
        }
        .rejection-message h2 {
            color: #b91c1c;
            margin: 0 0 10px 0;
            font-size: 24px;
        }
        .item-details {
            background-color: #f8fafc;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .item-details h3 {
            color: #374151;
            margin: 0 0 15px 0;
            font-size: 18px;
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 10px;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #e5e7eb;
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .detail-label {
            font-weight: 600;
            color: #4b5563;
        }
        .detail-value {
            color: #1f2937;
        }
        .rejection-reason {
            background-color: #fef2f2;
            border-left: 4px solid #ef4444;
            padding: 20px;
            margin: 20px 0;
        }
        .rejection-reason h3 {
            color: #b91c1c;
            margin: 0 0 10px 0;
        }
        .rejection-reason p {
            color: #7f1d1d;
            margin: 0;
        }
        .next-steps {
            background-color: #f0f9ff;
            border: 1px solid #7dd3fc;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .next-steps h3 {
            color: #0c4a6e;
            margin: 0 0 15px 0;
        }
        .next-steps ul {
            color: #075985;
            margin: 10px 0;
            padding-left: 20px;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 20px 30px;
            text-align: center;
            border-top: 1px solid #e9ecef;
            font-size: 14px;
            color: #6c757d;
        }
        .button {
            display: inline-block;
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            color: white;
            padding: 15px 30px;
            text-decoration: none;
            border-radius: 8px;
            margin: 20px 0;
            font-weight: bold;
            font-size: 16px;
        }
        .support-box {
            background-color: #f9fafb;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>📋 Claim Update</h1>
        </div>
        
        <div class="content">
            <div class="rejection-message">
                <h2>Claim Status Update</h2>
                <p>We have reviewed your claim request and need to provide you with an important update.</p>
            </div>

            <div class="item-details">
                <h3>📋 Claim Information</h3>
                <div class="detail-row">
                    <span class="detail-label">Claim ID:</span>
                    <span class="detail-value">#{{ str_pad($claim->id, 6, '0', STR_PAD_LEFT) }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Status:</span>
                    <span class="detail-value" style="color: #ef4444; font-weight: bold;">Not Approved</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Reviewed On:</span>
                    <span class="detail-value">{{ $claim->approved_at->format('F d, Y \a\t g:i A') }}</span>
                </div>
                @if($claim->approvedBy)
                <div class="detail-row">
                    <span class="detail-label">Reviewed By:</span>
                    <span class="detail-value">{{ $claim->approvedBy->adminName }}</span>
                </div>
                @endif
            </div>

            <div class="item-details">
                <h3>📦 Item Details</h3>
                <div class="detail-row">
                    <span class="detail-label">Description:</span>
                    <span class="detail-value">{{ $claim->item->description }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Category:</span>
                    <span class="detail-value">{{ $claim->item->category }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Location Found:</span>
                    <span class="detail-value">{{ $claim->item->location }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Date Found:</span>
                    <span class="detail-value">{{ $claim->item->date->format('F d, Y') }}</span>
                </div>
            </div>

            <div class="rejection-reason">
                <h3>📝 Review Details</h3>
                <p><strong>Reason:</strong> {{ $claim->rejection_reason }}</p>
            </div>

            <div class="next-steps">
                <h3>🔄 What can you do next?</h3>
                <ul>
                    <li><strong>Review the reason</strong> provided by the administrator</li>
                    <li><strong>Gather additional evidence</strong> if you believe this item belongs to you</li>
                    <li><strong>Submit a new claim</strong> with more detailed information</li>
                    <li><strong>Contact our support team</strong> if you have questions about this decision</li>
                    <li><strong>Visit the Lost & Found office</strong> to discuss this claim in person</li>
                </ul>
                <p style="margin-top: 15px; font-size: 14px; color: #475569;">
                    <strong>Note:</strong> This decision was made to ensure items are returned to their rightful owners. We appreciate your understanding.
                </p>
            </div>

            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ route('items.found') }}" class="button">
                    Browse Found Items
                </a>
            </div>

            <div class="support-box">
                <h3 style="color: #374151; margin: 0 0 15px 0;">💬 Need Help?</h3>
                <p style="margin: 0 0 10px 0; color: #4b5563;">If you believe this decision was made in error or if you have additional evidence, please don't hesitate to contact us:</p>
                <ul style="margin: 10px 0; color: #4b5563;">
                    <li>📧 Email: <a href="mailto:support@tarumt.edu.my" style="color: #3b82f6;">support@tarumt.edu.my</a></li>
                    <li>📍 Visit: Lost & Found Office, TAR UMT</li>
                    <li>📞 Phone: +603-4145-0123 (Office Hours)</li>
                    <li>🕒 Office Hours: Monday - Friday, 9:00 AM - 5:00 PM</li>
                </ul>
            </div>

            <hr style="margin: 30px 0; border: none; border-top: 1px solid #e9ecef;">
            
            <div style="font-size: 14px; color: #6c757d;">
                <p><strong>Important Reminders:</strong></p>
                <ul>
                    <li>Claims are reviewed carefully to ensure items are returned to rightful owners</li>
                    <li>You can submit a new claim with additional evidence if available</li>
                    <li>Our team is here to help - please reach out if you have questions</li>
                    <li>Continue checking our found items page for newly posted items</li>
                </ul>
            </div>
        </div>
        
        <div class="footer">
            <p><strong>Lost and Found System - TAR UMT</strong></p>
            <p>This is an automated email. Please do not reply to this message.</p>
            <p>For assistance, contact: <a href="mailto:support@tarumt.edu.my">support@tarumt.edu.my</a></p>
            <p>Generated on {{ now()->format('F d, Y \a\t g:i A') }}</p>
        </div>
    </div>
</body>
</html>