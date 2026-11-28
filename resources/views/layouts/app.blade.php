<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Laravel') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="font-sans antialiased" style="display: flex; flex-direction: column; min-height: 100vh; margin: 0;">
        <x-banner />

        <div style="flex: 1; background: #f3f4f6;">
            @livewire('navigation-menu')
            @auth
                <x-role-nav />
            @endauth
            @if (isset($header))
                <header style="background: white; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                    <div style="max-width: 1280px; margin: 0 auto; padding: 24px 16px;">
                        {{ $header }}
                    </div>
                </header>
            @endif
            <main>
                {{ $slot }}
            </main>
        </div>

        {{-- Footer --}}
        <footer style="background-color: #111827; color: white;">
            <div style="max-width: 1280px; margin: 0 auto; padding: 48px 24px;">
                <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 32px; margin-bottom: 32px;">

                    {{-- Logo --}}
                    <div>
                        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 16px;">
                            <div style="width: 36px; height: 36px; background: white; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                <span style="color: #4f46e5; font-weight: 700; font-size: 14px;">S</span>
                            </div>
                            <span style="font-weight: 700; font-size: 18px;">Super Login</span>
                        </div>
                        <p style="color: #9ca3af; font-size: 13px; line-height: 1.6; margin: 0;">
                            A powerful multi-level login system built with Laravel and Jetstream.
                        </p>
                    </div>

                    {{-- Quick Links --}}
                    <div>
                        <h3 style="font-weight: 600; font-size: 14px; margin-bottom: 16px; margin-top: 0;">Quick Links</h3>
                        <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 8px;">
                            <li><a href="/dashboard" style="color: #9ca3af; font-size: 13px; text-decoration: none;">Dashboard</a></li>
                            @auth
                                @role('admin,manager')
                                <li><a href="/manager/reports" style="color: #9ca3af; font-size: 13px; text-decoration: none;">Reports</a></li>
                                @endrole
                                @role('admin')
                                <li><a href="/admin/users" style="color: #9ca3af; font-size: 13px; text-decoration: none;">Manage Users</a></li>
                                @endrole
                                <li><a href="{{ route('profile.show') }}" style="color: #9ca3af; font-size: 13px; text-decoration: none;">My Profile</a></li>
                            @endauth
                        </ul>
                    </div>

                    {{-- Support --}}
                    <div>
                        <h3 style="font-weight: 600; font-size: 14px; margin-bottom: 16px; margin-top: 0;">Support</h3>
                        <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 8px;">
                            <li><a href="#" style="color: #9ca3af; font-size: 13px; text-decoration: none;">Help Center</a></li>
                            <li><a href="#" style="color: #9ca3af; font-size: 13px; text-decoration: none;">Privacy Policy</a></li>
                            <li><a href="#" style="color: #9ca3af; font-size: 13px; text-decoration: none;">Terms of Service</a></li>
                            <li><a href="#" style="color: #9ca3af; font-size: 13px; text-decoration: none;">Contact Us</a></li>
                        </ul>
                    </div>

                    {{-- Social + Newsletter --}}
                    <div>
                        <h3 style="font-weight: 600; font-size: 14px; margin-bottom: 16px; margin-top: 0;">Follow Us</h3>
                        <div style="display: flex; gap: 10px; margin-bottom: 16px;">
                            <a href="#" style="width: 36px; height: 36px; background: #1f2937; border-radius: 8px; display: flex; align-items: center; justify-content: center; text-decoration: none;">
                                <svg style="width: 16px; height: 16px; fill: white;" viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>
                            </a>
                            <a href="#" style="width: 36px; height: 36px; background: #1f2937; border-radius: 8px; display: flex; align-items: center; justify-content: center; text-decoration: none;">
                                <svg style="width: 16px; height: 16px; fill: white;" viewBox="0 0 24 24"><path d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2c9 5 20 0 20-11.5a4.5 4.5 0 00-.08-.83A7.72 7.72 0 0023 3z"/></svg>
                            </a>
                            <a href="#" style="width: 36px; height: 36px; background: #1f2937; border-radius: 8px; display: flex; align-items: center; justify-content: center; text-decoration: none;">
                                <svg style="width: 16px; height: 16px; fill: none; stroke: white; stroke-width: 2;" viewBox="0 0 24 24"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                            </a>
                            <a href="#" style="width: 36px; height: 36px; background: #1f2937; border-radius: 8px; display: flex; align-items: center; justify-content: center; text-decoration: none;">
                                <svg style="width: 16px; height: 16px; fill: white;" viewBox="0 0 24 24"><path d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6zM2 9h4v12H2z"/><circle cx="4" cy="4" r="2"/></svg>
                            </a>
                        </div>
                        <p style="color: #9ca3af; font-size: 13px; margin-bottom: 8px;">Subscribe to newsletter</p>
                        <div style="display: flex; gap: 8px;">
                            <input type="email" placeholder="your@email.com"
                                style="flex: 1; background: #1f2937; border: 1px solid #374151; color: white; font-size: 12px; border-radius: 8px; padding: 6px 10px; outline: none;" />
                            <button style="background: white; color: #4f46e5; font-size: 12px; font-weight: 600; padding: 6px 12px; border-radius: 8px; border: none; cursor: pointer;">
                                Subscribe
                            </button>
                        </div>
                    </div>

                </div>

                {{-- Divider + Copyright --}}
                <div style="border-top: 1px solid #1f2937; padding-top: 24px; display: flex; justify-content: space-between; align-items: center;">
                    <p style="color: #6b7280; font-size: 13px; margin: 0;">© {{ date('Y') }} Super Login. All rights reserved.</p>
                    <p style="color: #4b5563; font-size: 12px; margin: 0;">Built with Laravel 13 & Jetstream</p>
                </div>

            </div>
        </footer>

        @stack('modals')
        @livewireScripts
    </body>
</html>