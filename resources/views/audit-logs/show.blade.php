<div class="log-details">
    <div class="detail-header">
        <div class="log-icon">
            @if($auditLog->userID)
                <i class="fas fa-user" style="color: #28a745;"></i>
            @elseif($auditLog->adminID)
                <i class="fas fa-user-shield" style="color: #007bff;"></i>
            @else
                <i class="fas fa-cog" style="color: #6c757d;"></i>
            @endif
        </div>
        <div class="log-title">
            <h4>{{ $auditLog->action }}</h4>
            <p class="log-timestamp">
                {{ $auditLog->timestamp ? $auditLog->timestamp->format('F j, Y \a\t g:i A') : 'No timestamp available' }}
            </p>
        </div>
    </div>

    <div class="detail-content">
        <div class="detail-grid">
            <div class="detail-item">
                <label>Log ID</label>
                <div class="value">#{{ $auditLog->id }}</div>
            </div>

            <div class="detail-item">
                <label>Action Type</label>
                <div class="value">
                    <span class="action-badge {{ strtolower(str_replace(' ', '-', $auditLog->action)) }}">
                        {{ $auditLog->action }}
                    </span>
                </div>
            </div>

            @if($auditLog->user)
                <div class="detail-item">
                    <label>User</label>
                    <div class="value">
                        <div class="user-details">
                            <strong>{{ $auditLog->user->name }}</strong>
                            <small>User ID: {{ $auditLog->user->userID }}</small>
                            @if(isset($auditLog->user->email))
                                <small>Email: {{ $auditLog->user->email }}</small>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            @if($auditLog->admin)
                <div class="detail-item">
                    <label>Admin</label>
                    <div class="value">
                        <div class="user-details">
                            <strong>{{ $auditLog->admin->name }}</strong>
                            <small>Admin ID: {{ $auditLog->admin->adminID }}</small>
                            @if(isset($auditLog->admin->email))
                                <small>Email: {{ $auditLog->admin->email }}</small>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            @if($auditLog->status)
                <div class="detail-item">
                    <label>Status</label>
                    <div class="value">
                        <span class="status-badge">{{ $auditLog->status->name }}</span>
                    </div>
                </div>
            @endif

            @if($auditLog->clientID)
                <div class="detail-item">
                    <label>Related Item ID</label>
                    <div class="value">
                        <span class="client-id">#{{ $auditLog->clientID }}</span>
                    </div>
                </div>
            @endif

            <div class="detail-item full-width">
                <label>Comment/Details</label>
                <div class="value">
                    <div class="comment-box">
                        {{ $auditLog->comment ?: 'No additional details provided.' }}
                    </div>
                </div>
            </div>

            <div class="detail-item">
                <label>Timestamp</label>
                <div class="value">
                    @if($auditLog->timestamp)
                        <div class="timestamp-details">
                            <div>{{ $auditLog->timestamp->format('l, F j, Y') }}</div>
                            <div>{{ $auditLog->timestamp->format('g:i:s A') }}</div>
                            <small>{{ $auditLog->timestamp->diffForHumans() }}</small>
                        </div>
                    @else
                        <span class="no-data">No timestamp available</span>
                    @endif
                </div>
            </div>

            <div class="detail-item">
                <label>Log Type</label>
                <div class="value">
                    @if($auditLog->userID)
                        <span class="log-type user">
                            <i class="fas fa-user"></i>
                            User Activity
                        </span>
                    @elseif($auditLog->adminID)
                        <span class="log-type admin">
                            <i class="fas fa-user-shield"></i>
                            Admin Activity
                        </span>
                    @else
                        <span class="log-type system">
                            <i class="fas fa-cog"></i>
                            System Activity
                        </span>
                    @endif
                </div>
            </div>
        </div>

        @if($auditLog->clientID)
            <div class="related-info">
                <h5><i class="fas fa-link"></i> Related Information</h5>
                <div class="related-content">
                    <p>This log entry is related to item with ID: <strong>#{{ $auditLog->clientID }}</strong></p>
                    @if($auditLog->status)
                        <p>Status at time of action: <span class="status-badge">{{ $auditLog->status->name }}</span></p>
                    @endif
                </div>
            </div>
        @endif

        <div class="context-info">
            <h5><i class="fas fa-info-circle"></i> Context Information</h5>
            <div class="context-grid">
                <div class="context-item">
                    <label>Created</label>
                    <div>{{ $auditLog->created_at ? $auditLog->created_at->format('M j, Y g:i A') : 'N/A' }}</div>
                </div>
                <div class="context-item">
                    <label>Last Updated</label>
                    <div>{{ $auditLog->updated_at ? $auditLog->updated_at->format('M j, Y g:i A') : 'N/A' }}</div>
                </div>
                <div class="context-item">
                    <label>Database ID</label>
                    <div>#{{ $auditLog->id }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .log-details {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }

    .detail-header {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid #e9ecef;
        margin-bottom: 1.5rem;
    }

    .log-icon {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }

    .log-title h4 {
        margin: 0;
        color: #495057;
        font-weight: 600;
    }

    .log-timestamp {
        margin: 0.25rem 0 0 0;
        color: #6c757d;
        font-size: 0.9rem;
    }

    .detail-content {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 1rem;
    }

    .detail-item {
        background: #f8f9fa;
        padding: 1rem;
        border-radius: 8px;
        border: 1px solid #e9ecef;
    }

    .detail-item.full-width {
        grid-column: 1 / -1;
    }

    .detail-item label {
        display: block;
        font-weight: 600;
        color: #495057;
        margin-bottom: 0.5rem;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .detail-item .value {
        color: #212529;
        font-size: 0.95rem;
        line-height: 1.4;
    }

    .user-details strong {
        display: block;
        margin-bottom: 0.25rem;
        color: #495057;
    }

    .user-details small {
        display: block;
        color: #6c757d;
        font-size: 0.85rem;
        margin-bottom: 0.1rem;
    }

    .comment-box {
        background: white;
        padding: 0.75rem;
        border-radius: 6px;
        border: 1px solid #dee2e6;
        min-height: 60px;
        line-height: 1.5;
        word-wrap: break-word;
    }

    .timestamp-details div {
        margin-bottom: 0.25rem;
    }

    .timestamp-details small {
        color: #6c757d;
        font-style: italic;
    }

    .related-info, .context-info {
        background: #fff;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 1rem;
    }

    .related-info h5, .context-info h5 {
        margin: 0 0 1rem 0;
        color: #495057;
        font-size: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .related-content p {
        margin: 0.5rem 0;
        color: #6c757d;
    }

    .context-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
    }

    .context-item {
        background: #f8f9fa;
        padding: 0.75rem;
        border-radius: 6px;
    }

    .context-item label {
        display: block;
        font-weight: 600;
        color: #495057;
        margin-bottom: 0.25rem;
        font-size: 0.85rem;
    }

    .context-item div {
        color: #212529;
        font-size: 0.9rem;
    }

    .no-data {
        color: #6c757d;
        font-style: italic;
    }

    .action-badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 12px;
        font-size: 0.8rem;
        font-weight: 600;
        background: #e9ecef;
        color: #495057;
    }

    .action-badge.login {
        background: #d4edda;
        color: #155724;
    }

    .action-badge.logout {
        background: #f8d7da;
        color: #721c24;
    }

    .action-badge.status-change {
        background: #fff3cd;
        color: #856404;
    }

    .action-badge.item-approved {
        background: #d4edda;
        color: #155724;
    }

    .action-badge.user-blocked {
        background: #f8d7da;
        color: #721c24;
    }

    .status-badge {
        padding: 0.25rem 0.5rem;
        border-radius: 12px;
        font-size: 0.8rem;
        font-weight: 600;
        background: #e9ecef;
        color: #495057;
    }

    .client-id {
        color: #007bff;
        font-weight: 600;
        font-family: 'Courier New', monospace;
    }

    .log-type {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        border-radius: 12px;
        font-size: 0.9rem;
        font-weight: 600;
    }

    .log-type.user {
        background: #d4edda;
        color: #155724;
    }

    .log-type.admin {
        background: #cce7ff;
        color: #004085;
    }

    .log-type.system {
        background: #e2e3e5;
        color: #495057;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .detail-grid {
            grid-template-columns: 1fr;
        }
        
        .detail-header {
            flex-direction: column;
            text-align: center;
        }
        
        .context-grid {
            grid-template-columns: 1fr;
        }
    }
</style>