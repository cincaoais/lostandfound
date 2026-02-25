<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Claim Approved - Lost & Found System</title>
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
                background: linear-gradient(135deg, #10b981 0%, #059669 100%);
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
            .success-message {
                background-color: #d1fae5;
                border: 1px solid #a7f3d0;
                border-radius: 8px;
                padding: 20px;
                margin: 20px 0;
                text-align: center;
            }
            .success-message h2 {
                color: #065f46;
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
            .qr-section {
                background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
                color: white;
                padding: 30px;
                border-radius: 12px;
                text-align: center;
                margin: 30px 0;
            }
            .qr-code {
                background-color: white;
                padding: 20px;
                border-radius: 12px;
                margin: 20px auto;
                display: inline-block;
            }
            .qr-code img {
                display: block;
                margin: 0 auto;
            }
            .qr-instructions {
                background-color: #fef3c7;
                border: 1px solid #fbbf24;
                border-radius: 8px;
                padding: 20px;
                margin: 20px 0;
            }
            .qr-instructions h3 {
                color: #92400e;
                margin: 0 0 10px 0;
            }
            .qr-instructions ul {
                color: #78350f;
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
            .expiry-warning {
                background-color: #fef2f2;
                border: 1px solid #fecaca;
                border-radius: 8px;
                padding: 15px;
                margin: 20px 0;
                color: #b91c1c;
                text-align: center;
            }
            .button {
                display: inline-block;
                background: linear-gradient(135deg, #10b981 0%, #059669 100%);
                color: white;
                padding: 15px 30px;
                text-decoration: none;
                border-radius: 8px;
                margin: 20px 0;
                font-weight: bold;
                font-size: 16px;
            }
            .fallback-code {
                background-color: #f3f4f6;
                border: 2px dashed #d1d5db;
                border-radius: 8px;
                padding: 15px;
                margin: 15px 0;
                text-align: center;
                font-family: monospace;
                font-size: 16px;
                font-weight: bold;
                color: #374151;
            }
        </style>
    </head>
    <body>
        <div class="email-container">
            <div class="header">
                <h1>🎉 Claim Approved!</h1>
            </div>

            <div class="content">
                <div class="success-message">
                    <h2>Great news, {{ $claim->claimer->userName }}!</h2>
                    <p>Your claim request has been approved by our admin team. You can now collect your item using the QR code below.</p>
                </div>

                <div class="item-details">
                    <h3>📋 Claim Information</h3>
                    <div class="detail-row">
                        <span class="detail-label">Claim ID:</span>
                        <span class="detail-value">#{{ str_pad($claim->id, 6, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Verification Code:</span>
                        <span class="detail-value">{{ $claim->verification_code }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Status:</span>
                        <span class="detail-value" style="color: #10b981; font-weight: bold;">Approved - Ready for Collection</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Approved On:</span>
                        <span class="detail-value">{{ $claim->approved_at->format('F d, Y \a\t g:i A') }}</span>
                    </div>
                    @if($claim->admin_notes)
                    <div class="detail-row">
                        <span class="detail-label">Admin Notes:</span>
                        <span class="detail-value">{{ $claim->admin_notes }}</span>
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


                <div class="qr-section">
                    <h2 style="margin: 0 0 15px 0;">📱 Collection QR Code</h2>
                    <p style="margin: 0 0 20px 0;">Show this QR code to the admin during collection</p>

                    <div class="qr-code">
                        @if(isset($qrCodeBase64) && $qrCodeBase64)
                        <!-- Display generated QR code image -->
                        <img src="data:image/png;base64,{{ $qrCodeBase64 }}" 
                             alt="QR Code for Verification" 
                             style="width: 200px; height: 200px; display: block; margin: 0 auto; border: 2px solid #e5e7eb; border-radius: 8px;">
                        @elseif(isset($qrCodeImage) && $qrCodeImage)
                        <!-- Fallback: Raw image data -->
                        <img src="data:image/png;base64,{{ base64_encode($qrCodeImage) }}" 
                             alt="QR Code for Verification" 
                             style="width: 200px; height: 200px; display: block; margin: 0 auto; border: 2px solid #e5e7eb; border-radius: 8px;">
                        @else
                        <!-- Fallback: External QR service -->
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&format=png&data={{ urlencode($verificationUrl ?? '') }}" 
                             alt="QR Code for Verification" 
                             style="width: 200px; height: 200px; display: block; margin: 0 auto; border: 2px solid #e5e7eb; border-radius: 8px;"
                             onerror="this.style.display='none'; document.getElementById('qr-fallback-{{ $claim->id }}').style.display='block';">

                        <!-- Final fallback if external service fails -->
                        <div id="qr-fallback-{{ $claim->id }}" style="display: none; padding: 40px; font-size: 18px; color: #374151; text-align: center; border: 2px dashed #d1d5db; border-radius: 8px;">
                            <p style="margin: 0; font-size: 16px; color: #ef4444;">QR Code Generation Failed</p>
                            <p style="margin: 10px 0 0 0; font-size: 14px; color: #6b7280;">Please use the verification code below</p>
                        </div>
                        @endif
                    </div>

                    <div class="fallback-code" style="text-align: center; margin-top: 15px; padding: 15px; background-color: #f3f4f6; border-radius: 6px; border: 1px solid #d1d5db;">
                        <strong style="font-size: 16px; color: #374151;">Verification Code: {{ $claim->verification_code }}</strong>
                        <br>
                        <small style="color: #6b7280; font-size: 12px;">Use this code if QR scanning fails</small>
                    </div>

                    <p style="margin: 15px 0 0 0; font-size: 14px; opacity: 0.9; text-align: center;">
                        Can't scan? Show the verification code above to the admin
                    </p>

                    
                </div>
                <div class="qr-instructions">
                    <h3>📋 Collection Instructions</h3>
                    <ul>
                        <li><strong>Bring valid identification</strong> (Student ID or IC)</li>
                        <li><strong>Show this QR code</strong> to the administrator</li>
                        <li><strong>Verify your identity</strong> when requested</li>
                        <li><strong>Confirm the item details</strong> before collection</li>
                        <li>Collection is available during <strong>office hours only</strong></li>
                    </ul>
                </div>

                <div class="expiry-warning">
                    <strong>⏰ Important:</strong> This QR code will expire on <strong>{{ $claim->expires_at->format('F d, Y \a\t g:i A') }}</strong> (7 days from approval).
                    Please collect your item before this date.
                </div>

                <div style="text-align: center; margin: 30px 0;">
                    <p style="margin-bottom: 15px; color: #6b7280;">Track your claim status and collection details:</p>
                    <a href="{{ route('claims.status', $claim->id) }}" class="button">
                        View Claim Status
                    </a>
                    <br>
                    <a href="mailto:support@tarumt.edu.my?subject=Claim%20Collection%20Inquiry%20-%20{{ str_pad($claim->id, 6, '0', STR_PAD_LEFT) }}" 
                       style="display: inline-block; margin-top: 10px; color: #6b7280; text-decoration: underline;">
                        Contact Support for Collection
                    </a>
                </div>

                <hr style="margin: 30px 0; border: none; border-top: 1px solid #e9ecef;">

                <div style="font-size: 14px; color: #6c757d;">
                    <p><strong>Need help?</strong></p>
                    <p>If you have any questions about collecting your item, please contact our support team:</p>
                    <p>📧 Email: <a href="mailto:support@tarumt.edu.my">support@tarumt.edu.my</a></p>
                    <p>📍 Location: Lost & Found Office, TAR UMT</p>
                    <p>🕒 Office Hours: Monday - Friday, 9:00 AM - 5:00 PM</p>
                </div>
            </div>

            <div class="footer">
                <p><strong>Lost and Found System - TAR UMT</strong></p>
                <p>This is an automated email. Please do not reply to this message.</p>
                <p>Generated on {{ now()->format('F d, Y \a\t g:i A') }}</p>
            </div>
        </div>
    </body>
</html>