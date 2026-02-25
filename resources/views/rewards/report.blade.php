<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reward Claim Report - {{ $user->username }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            margin: 0;
            padding: 20px;
            color: #333;
            line-height: 1.4;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #dc2626;
            padding-bottom: 20px;
        }
        
        .logo {
            max-width: 250px;
            height: auto;
            margin-bottom: 10px;
        }
        
        .university-name {
            font-size: 18px;
            font-weight: bold;
            color: #dc2626;
            margin: 5px 0;
        }
        
        .report-title {
            font-size: 24px;
            font-weight: bold;
            color: #1e40af;
            margin: 15px 0 5px 0;
        }
        
        .report-subtitle {
            font-size: 14px;
            color: #6b7280;
        }
        
        .user-info {
            background-color: #f8fafc;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #dc2626;
        }
        
        .user-info h3 {
            margin: 0 0 10px 0;
            color: #dc2626;
            font-size: 16px;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
        }
        
        .info-label {
            font-weight: bold;
            color: #374151;
        }
        
        .info-value {
            color: #6b7280;
        }
        
        .summary-stats {
            margin-bottom: 30px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-top: 15px;
        }
        
        .stat-card {
            background-color: #f0f9ff;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            border: 1px solid #e0e7ff;
        }
        
        .stat-number {
            font-size: 20px;
            font-weight: bold;
            color: #1e40af;
            display: block;
        }
        
        .stat-label {
            font-size: 11px;
            color: #6b7280;
            margin-top: 5px;
        }
        
        .section-title {
            font-size: 18px;
            font-weight: bold;
            color: #374151;
            margin: 25px 0 15px 0;
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 5px;
        }
        
        .claims-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 12px;
        }
        
        .claims-table th,
        .claims-table td {
            border: 1px solid #e5e7eb;
            padding: 8px 6px;
            text-align: left;
            vertical-align: top;
        }
        
        .claims-table th {
            background-color: #f9fafb;
            font-weight: bold;
            color: #374151;
            font-size: 11px;
        }
        
        .status-pending { 
            color: #d97706; 
            font-weight: bold;
        }
        
        .status-approved { 
            color: #059669; 
            font-weight: bold;
        }
        
        .status-rejected { 
            color: #dc2626; 
            font-weight: bold;
        }
        
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 10px;
            color: #6b7280;
            border-top: 1px solid #e5e7eb;
            padding-top: 20px;
        }
        
        .no-claims {
            text-align: center;
            padding: 40px;
            color: #6b7280;
            font-style: italic;
        }
        
        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 60px;
            color: rgba(220, 38, 38, 0.1);
            z-index: -1;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="watermark">TARUMT</div>
    
    <div class="header">
    <!-- FIXED: Use base64 encoded image for PDF -->
    @php
        $logoPath = public_path('images/tarumtLogo.png');
        $logoExists = file_exists($logoPath);
        $logoBase64 = $logoExists ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath)) : null;
    @endphp
    
    @if($logoBase64)
        <img src="{{ $logoBase64 }}" alt="TARUMT Logo" class="logo">
    @else
        <!-- Fallback text if logo not found -->
        <div style="font-size: 24px; font-weight: bold; color: #dc2626; margin-bottom: 15px; text-align: center;">
            <div style="border: 3px solid #dc2626; padding: 15px; display: inline-block; border-radius: 10px;">
                TARUMT
            </div>
            <div style="font-size: 14px; margin-top: 10px; font-weight: normal;">
                Tunku Abdul Rahman University of Management and Technology
            </div>
        </div>
    @endif
    
    <div class="university-name">TUNKU ABDUL RAHMAN UNIVERSITY OF MANAGEMENT AND TECHNOLOGY</div>
    <div class="report-title">Reward Claim Report</div>
    <div class="report-subtitle">Lost & Found System - Digital Student Affairs</div>
</div>

    <div class="user-info">
        <h3>User Information</h3>
        <div class="info-row">
            <span class="info-label">Username:</span>
            <span class="info-value">{{ $user->username }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Email:</span>
            <span class="info-value">{{ $user->email }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Current Points:</span>
            <span class="info-value">{{ number_format($currentPoints) }} points</span>
        </div>
        <div class="info-row">
            <span class="info-label">Report Generated:</span>
            <span class="info-value">{{ $generatedDate->format('F j, Y \a\t g:i A') }}</span>
        </div>
    </div>

    <div class="summary-stats">
        <h3 class="section-title">Summary Statistics</h3>
        <div class="stats-grid">
            <div class="stat-card">
                <span class="stat-number">{{ $totalClaims }}</span>
                <div class="stat-label">Total Claims</div>
            </div>
            <div class="stat-card">
                <span class="stat-number">{{ $approvedClaims }}</span>
                <div class="stat-label">Approved</div>
            </div>
            <div class="stat-card">
                <span class="stat-number">{{ $pendingClaims }}</span>
                <div class="stat-label">Pending</div>
            </div>
            <div class="stat-card">
                <span class="stat-number">{{ number_format($totalPointsSpent) }}</span>
                <div class="stat-label">Points Spent</div>
            </div>
        </div>
    </div>

    <h3 class="section-title">Detailed Claim History</h3>
    
    @if($claimHistory->count() > 0)
        <table class="claims-table">
            <thead>
                <tr>
                    <th style="width: 12%;">Date</th>
                    <th style="width: 20%;">Reward Item</th>
                    <th style="width: 25%;">Description</th>
                    <th style="width: 10%;">Points</th>
                    <th style="width: 10%;">Status</th>
                    <th style="width: 23%;">Admin Notes</th>
                </tr>
            </thead>
            <tbody>
                @foreach($claimHistory as $claim)
                <tr>
                    <td>{{ $claim->claimDate->format('M d, Y') }}</td>
                    <td>{{ $claim->rewardItem ? $claim->rewardItem->name : 'N/A' }}</td>
                    <td>{{ $claim->rewardItem ? $claim->rewardItem->description : 'Item not available' }}</td>
                    <td>{{ $claim->rewardItem ? number_format($claim->rewardItem->pointcost) : '0' }}</td>
                    <td class="status-{{ $claim->status }}">
                        {{ ucfirst($claim->status) }}
                    </td>
                    <td>{{ $claim->admin_notes ?: '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="no-claims">
            No reward claims found for this account.
        </div>
    @endif

    <div class="footer">
        <p><strong>This is an official document generated by the Lost & Found System</strong></p>
        <p>Tunku Abdul Rahman University of Management and Technology (TARUMT)</p>
        <p>Digital Student Affairs Department</p>
        <p>Generated on {{ $generatedDate->format('F j, Y \a\t g:i A') }} | Report ID: {{ strtoupper(substr(md5($user->userID . $generatedDate->timestamp), 0, 8)) }}</p>
    </div>
</body>
</html>
