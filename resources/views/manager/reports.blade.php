<x-app-layout>
    <div style="display:flex; min-height:100vh; background:#f9fafb;">
        <x-sidebar />
        <div style="flex:1; padding:24px;">

            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
                <h1 style="font-size:20px; font-weight:600; color:#1f2937; margin:0;">Reports</h1>
                <div style="display:flex; align-items:center; gap:10px;">
                    <span style="font-size:13px; color:#6b7280;">{{ auth()->user()->name }}</span>
                    <div style="width:32px; height:32px; background:#4f46e5; border-radius:50%; display:flex; align-items:center; justify-content:center; color:white; font-size:12px; font-weight:700;">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                </div>
            </div>

            <div style="display:flex; gap:16px; margin-bottom:24px;">
                <div style="flex:1; background:white; border:1px solid #e5e7eb; border-radius:12px; padding:16px;">
                    <p style="font-size:11px; color:#9ca3af; margin:0 0 4px;">Total reports</p>
                    <p style="font-size:24px; font-weight:600; color:#1f2937; margin:0 0 4px;">0</p>
                    <span style="font-size:11px; background:#eff6ff; color:#1d4ed8; padding:2px 8px; border-radius:20px;">This month</span>
                </div>
                <div style="flex:1; background:white; border:1px solid #e5e7eb; border-radius:12px; padding:16px;">
                    <p style="font-size:11px; color:#9ca3af; margin:0 0 4px;">Pending</p>
                    <p style="font-size:24px; font-weight:600; color:#1f2937; margin:0 0 4px;">0</p>
                    <span style="font-size:11px; background:#fffbeb; color:#b45309; padding:2px 8px; border-radius:20px;">In review</span>
                </div>
                <div style="flex:1; background:white; border:1px solid #e5e7eb; border-radius:12px; padding:16px;">
                    <p style="font-size:11px; color:#9ca3af; margin:0 0 4px;">Approved</p>
                    <p style="font-size:24px; font-weight:600; color:#1f2937; margin:0 0 4px;">0</p>
                    <span style="font-size:11px; background:#f0fdf4; color:#15803d; padding:2px 8px; border-radius:20px;">Completed</span>
                </div>
                <div style="flex:1; background:white; border:1px solid #e5e7eb; border-radius:12px; padding:16px;">
                    <p style="font-size:11px; color:#9ca3af; margin:0 0 4px;">Rejected</p>
                    <p style="font-size:24px; font-weight:600; color:#1f2937; margin:0 0 4px;">0</p>
                    <span style="font-size:11px; background:#fef2f2; color:#dc2626; padding:2px 8px; border-radius:20px;">Declined</span>
                </div>
            </div>
            <div style="background:white; border:1px solid #e5e7eb; border-radius:12px; overflow:hidden;">
                <div style="padding:12px 16px; border-bottom:1px solid #e5e7eb; display:flex; justify-content:space-between; align-items:center;">
                    <h2 style="font-size:13px; font-weight:600; color:#374151; margin:0;">All reports</h2>
                    <button style="font-size:12px; background:#4f46e5; color:white; padding:6px 12px; border-radius:8px; border:none; cursor:pointer;">+ New report</button>
                </div>
                <div style="padding:32px; text-align:center; color:#9ca3af; font-size:13px;">
                    No reports yet. Click "New report" to create one.
                </div>
            </div>
        </div>
    </div>
</x-app-layout>