<x-app-layout>
    <div style="display: flex; min-height: 100vh; background: #f9fafb;">
        <x-sidebar />
        <div style="flex: 1; padding: 24px;">

            {{-- Top Bar --}}
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                <h1 style="font-size: 20px; font-weight: 600; color: #1f2937;">Dashboard</h1>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <span style="font-size: 13px; color: #6b7280;">{{ auth()->user()->name }}</span>
                    <div style="width: 32px; height: 32px; background: #4f46e5; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 12px; font-weight: 700;">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                </div>
            </div>

            {{-- Admin Stats --}}
            @role('admin')
            <div style="display: flex; gap: 16px; margin-bottom: 24px;">
                <div style="flex: 1; background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 16px;">
                    <p style="font-size: 11px; color: #9ca3af; margin-bottom: 4px;">Total users</p>
                    <p style="font-size: 24px; font-weight: 600; color: #1f2937;">{{ \App\Models\User::count() }}</p>
                    <span style="font-size: 11px; background: #eef2ff; color: #4f46e5; padding: 2px 8px; border-radius: 20px;">All roles</span>
                </div>
                <div style="flex: 1; background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 16px;">
                    <p style="font-size: 11px; color: #9ca3af; margin-bottom: 4px;">Admins</p>
                    <p style="font-size: 24px; font-weight: 600; color: #1f2937;">{{ \App\Models\User::where('role','admin')->count() }}</p>
                    <span style="font-size: 11px; background: #eff6ff; color: #1d4ed8; padding: 2px 8px; border-radius: 20px;">Full access</span>
                </div>
                <div style="flex: 1; background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 16px;">
                    <p style="font-size: 11px; color: #9ca3af; margin-bottom: 4px;">Managers</p>
                    <p style="font-size: 24px; font-weight: 600; color: #1f2937;">{{ \App\Models\User::where('role','manager')->count() }}</p>
                    <span style="font-size: 11px; background: #f0fdf4; color: #15803d; padding: 2px 8px; border-radius: 20px;">Reports</span>
                </div>
                <div style="flex: 1; background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 16px;">
                    <p style="font-size: 11px; color: #9ca3af; margin-bottom: 4px;">Users</p>
                    <p style="font-size: 24px; font-weight: 600; color: #1f2937;">{{ \App\Models\User::where('role','user')->count() }}</p>
                    <span style="font-size: 11px; background: #fffbeb; color: #b45309; padding: 2px 8px; border-radius: 20px;">Basic</span>
                </div>
            </div>

            {{-- Users Table --}}
            <div style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; overflow: hidden; margin-bottom: 24px;">
                <div style="padding: 12px 16px; border-bottom: 1px solid #e5e7eb; display: flex; justify-content: space-between; align-items: center;">
                    <h2 style="font-size: 13px; font-weight: 600; color: #374151;">All users</h2>
                </div>
            <div style="display: flex; gap: 16px; padding: 16px;">

    {{-- Bar Chart Card --}}
                    <div style="flex: 1; background: white; border: 5px solid #e5e7eb; border-radius: 2px; padding: 10px;">
                    <p style="font-size: 12px; font-weight: 600; color: #374151; margin-bottom: 4px;">Users by role</p>
                    <p style="font-size: 11px; color: #9ca3af; margin-bottom: 12px;">Count per role</p>
                    <canvas id="usersByRoleBar" height="100px;"></canvas>
                </div>

                    {{-- Donut Chart Card --}}
                <div style="flex: 1; background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 16px; display: flex; flex-direction: column; align-items: center;">
                    <p style="font-size: 12px; font-weight: 600; color: #374151; margin-bottom: 4px; align-self: flex-start;">Role distribution</p>
                    <p style="font-size: 11px; color: #9ca3af; margin-bottom: 12px; align-self: flex-start;">Proportional breakdown</p>
                <div style="width: 300px; height: 300px;">
                    <canvas id="usersByRoleDonut"></canvas>
                </div>
                </div>

                </div>

                <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                <script>
                    const roles  = ['Admin', 'Manager', 'User'];
                    const counts = [
                        {{ \App\Models\User::where('role', 'admin')->count() }},
                        {{ \App\Models\User::where('role', 'manager')->count() }},
                        {{ \App\Models\User::where('role', 'user')->count() }}
                    ];
                    const colors = ['#cac9da', '#87888b', '#cec0a8'];

                    // Bar chart
                    new Chart(document.getElementById('usersByRoleBar').getContext('2d'), {
                        type: 'bar',
                        data: {
                            labels: roles,
                            datasets: [{
                                label: 'Users',
                                data: counts,
                                backgroundColor: colors,
                                borderRadius: 6,
                                borderSkipped: false,
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: { legend: { display: false } },
                            scales: {
                                y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: '#f3f4f6' } },
                                x: { grid: { display: false } }
                            }
                        }
                    });

                    // Donut chart
                    new Chart(document.getElementById('usersByRoleDonut').getContext('2d'), {
                        type: 'doughnut',
                        data: {
                            labels: roles,
                            datasets: [{
                                data: counts,
                                backgroundColor: colors,
                                borderWidth: 2,
                                borderColor: '#ffffff',
                                hoverOffset: 6
                            }]
                        },
                        options: {
                            responsive: true,
                            cutout: '65%',
                            plugins: {
                                legend: {
                                    position: 'bottom',
                                    labels: { font: { size: 11 }, padding: 12 }
                                }
                            }
                        }
                    });
                </script>
            </div>
            @endrole

            {{-- Manager View --}}
            @role('manager')
            <div style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 24px; margin-bottom: 16px;">
                <h2 style="font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 8px;">Manager panel</h2>
                <p style="font-size: 13px; color: #6b7280;">Welcome, {{ auth()->user()->name }}. You have access to reports and team management.</p>
                <a href="/manager/reports" style="display: inline-block; margin-top: 12px; font-size: 13px; background: #2563eb; color: white; padding: 8px 16px; border-radius: 8px; text-decoration: none;">View reports</a>
            </div>
            @endrole

            {{-- My Account --}}
            <div style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 24px;">
                <h2 style="font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 12px;">My account</h2>
                <div style="display: flex; flex-direction: column; gap: 8px; font-size: 13px;">
                    <div style="display: flex; gap: 8px;"><span style="color: #9ca3af; width: 60px;">Name</span><span style="color: #1f2937;">{{ auth()->user()->name }}</span></div>
                    <div style="display: flex; gap: 8px;"><span style="color: #9ca3af; width: 60px;">Email</span><span style="color: #1f2937;">{{ auth()->user()->email }}</span></div>
                    <div style="display: flex; gap: 8px;"><span style="color: #9ca3af; width: 60px;">Role</span><span style="color: #1f2937; text-transform: capitalize;">{{ auth()->user()->role }}</span></div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>