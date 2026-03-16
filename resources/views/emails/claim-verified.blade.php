<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Item Collection Confirmed - Lost & Found System</title>
    
<style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 400px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 24px;
            margin-bottom: 5px;
        }
        
        .header p {
            opacity: 0.9;
            font-size: 14px;
        }
        
        .content {
            padding: 30px 20px;
        }
        
        .claim-info {
            background: #f8fafc;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .info-row:last-child {
            border-bottom: none;
        }
        
        .info-label {
            font-weight: 600;
            color: #4b5563;
            font-size: 14px;
        }
        
        .info-value {
            color: #1f2937;
            font-size: 14px;
            text-align: right;
            max-width: 60%;
        }
        
        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            background: #dbeafe;
            color: #1d4ed8;
        }
        
        .verification-form {
            background: #fefefe;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            padding: 20px;
            margin-top: 20px;
        }
        
        .form-group {
            margin-bottom: 16px;
        }
        
        .form-label {
            display: block;
            font-weight: 600;
            color: #374151;
            margin-bottom: 6px;
            font-size: 14px;
        }
        
        .form-input {
            width: 100%;
            padding: 12px;
            border: 2px solid #d1d5db;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.2s;
        }
        
        .form-input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        
        .form-textarea {
            resize: vertical;
            min-height: 80px;
        }
        
        .verify-button {
            width: 100%;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            border: none;
            padding: 16px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }
        
        .verify-button:hover {
            transform: translateY(-2px);
        }
        
        .verify-button:active {
            transform: translateY(0);
        }
        
        .footer {
            text-align: center;
            padding: 20px;
            color: #6b7280;
            font-size: 12px;
        }
        
        .warning {
            background: #fef3c7;
            border: 1px solid #fbbf24;
            border-radius: 8px;
            padding: 12px;
            margin: 16px 0;
            color: #92400e;
            font-size: 14px;
        }
        
        @media (max-width: 480px) {
            .container {
                margin: 10px;
                border-radius: 16px;
            }
            
            .content {
                padding: 20px 16px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>✅ Collection Confirmed!</h1>
        </div>
        
        <div class="content">
            <div class="success-message">
                <h2>Item Successfully Collected!</h2>
                <p>Hello {{ $claim->claimer->userName }}, your item has been successfully collected and the verification process is now complete.</p>
            </div>

            <div class="verification-details">
                <h3>🎯 Verification Completed</h3>
                <p><strong>Verified On:</strong> {{ $claim->verified_at->format('F d, Y \a\t g:i A') }}</p>
                @if($claim->verifiedBy)
                <p><strong>Verified By:</strong> {{ $claim->verifiedBy->adminName }}</p>
                @endif
                <p><strong>Collection Status:</strong> <span style="background-color: rgba(255,255,255,0.2); padding: 4px 8px; border-radius: 4px;">COMPLETED</span></p>
            </div>

            <div class="item-details">
                <h3>📋 Final Claim Summary</h3>
                <div class="detail-row">
                    <span class="detail-label">Claim ID:</span>
                    <span class="detail-value">#{{ str_pad($claim->id, 6, '0', STR_PAD_LEFT) }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Verification Code:</span>
                    <span class="detail-value">{{ $claim->verification_code }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Final Status:</span>
                    <span class="detail-value" style="color: #10b981; font-weight: bold;">✅ Verified & Collected</span>
                </div>
            </div>

            <div class="item-details">
                <h3>📦 Collected Item</h3>
                <div class="detail-row">
                    <span class="detail-label">Description:</span>
                    <span class="detail-value">{{ $claim->item->description }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Category:</span>
                    <span class="detail-value">{{ $claim->item->category }}</span>
                </div>
                @if($claim->item->color)
                <div class="detail-row">
                    <span class="detail-label">Color:</span>
                    <span class="detail-value">{{ $claim->item->color }}</span>
                </div>
                @endif
                @if($claim->item->size)
                <div class="detail-row">
                    <span class="detail-label">Size:</span>
                    <span class="detail-value">{{ $claim->item->size }}</span>
                </div>
                @endif
                <div class="detail-row">
                    <span class="detail-label">Found At:</span>
                    <span class="detail-value">{{ $claim->item->location }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Date Found:</span>
                    <span class="detail-value">{{ $claim->item->date->format('F d, Y') }}</span>
                </div>
            </div>

            @if($claim->verification_notes)
            <div class="item-details">
                <h3>📝 Verification Notes</h3>
                <p style="margin: 0; padding: 10px; background-color: #f0f9ff; border-radius: 6px; color: #1e40af;">
                    {{ $claim->verification_notes }}
                </p>
            </div>
            @endif

            <div class="timeline">
                <h3>📅 Process Timeline</h3>
                <div class="timeline-item">
                    <div class="timeline-icon timeline-completed"></div>
                    <div class="timeline-text">
                        <strong>Claim Submitted:</strong> {{ $claim->created_at->format('M d, Y \a\t g:i A') }}
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-icon timeline-completed"></div>
                    <div class="timeline-text">
                        <strong>Claim Approved:</strong> {{ $claim->approved_at->format('M d, Y \a\t g:i A') }}
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-icon timeline-completed"></div>
                    <div class="timeline-text">
                        <strong>Item Collected & Verified:</strong> {{ $claim->verified_at->format('M d, Y \a\t g:i A') }}
                    </div>
                </div>
            </div>

            <div class="thank-you-box">
                <h3 style="margin: 0 0 10px 0;">🙏 Thank You!</h3>
                <p style="margin: 0;">Thank you for using our Lost & Found System. We're glad we could help reunite you with your item!</p>
            </div>

            <div class="feedback-box">
                <h3 style="color: #374151; margin: 0 0 15px 0;">💭 Help Us Improve</h3>
                <p style="margin: 0 0 15px 0; color: #4b5563;">Your experience matters to us. Please consider providing feedback about your experience with our Lost & Found System.</p>
                <div style="text-align: center;">
                    <a href="mailto:feedback@lostandfound.com?subject=Lost%20&%20Found%20Feedback%20-%20Claim%20{{ str_pad($claim->id, 6, '0', STR_PAD_LEFT) }}" class="button">
                        📝 Share Feedback
                    </a>
                    <a href="{{ route('items.found') }}" class="button">
                        🔍 Browse Lost Items
                    </a>
                </div>
            </div>

            <hr style="margin: 30px 0; border: none; border-top: 1px solid #e9ecef;">
            
            <div style="font-size: 14px; color: #6c757d;">
                <p><strong>📋 Important Information:</strong></p>
                <ul>
                    <li>This claim is now <strong>permanently closed</strong> and cannot be reopened</li>
                    <li>Keep this email as a <strong>record of your successful collection</strong></li>
                    <li>If you find additional lost items, please <strong>report them through our system</strong></li>
                    <li>Help others by <strong>turning in any found items</strong> to our office</li>
                </ul>
                
                <p style="margin-top: 20px;"><strong>🤝 Spread the Word:</strong></p>
                <p>Help us build a more caring community by encouraging others to use our Lost & Found System when they find lost items.</p>
            </div>
        </div>
        
        <div class="footer">
            <p><strong>Secure Lost and Found System</strong></p>
            <p>Building a caring community, one found item at a time.</p>
            <p>📧 Contact us: <a href="mailto:support@lostandfound.com">support@lostandfound.com</a></p>
            <p>Generated on {{ now()->format('F d, Y \a\t g:i A') }}</p>
            <hr style="margin: 15px 0; border: none; border-top: 1px solid #d1d5db;">
            <p style="font-size: 12px; opacity: 0.8;">This is an automated confirmation email. Please do not reply to this message.</p>
        </div>
    </div>
</body>
</html>