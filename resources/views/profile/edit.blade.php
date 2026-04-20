@extends('layouts.app')

@section('content')
    <style>
        .profile-page {
            max-width: 1080px;
            margin: 0 auto;
        }

        .profile-hero {
            padding: 28px 28px 22px;
            border: 1px solid #dbe7ff;
            border-radius: 20px;
            background:
                radial-gradient(circle at top right, rgba(96, 165, 250, 0.22), transparent 34%),
                linear-gradient(135deg, #eff6ff 0%, #ffffff 58%, #f8fbff 100%);
            box-shadow: 0 14px 36px rgba(37, 99, 235, 0.08);
            margin-bottom: 22px;
        }

        .profile-hero-shell {
            display: flex;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
        }

        .profile-topbar {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }

        .profile-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 14px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.86);
            border: 1px solid #d9e8ff;
            color: #1d4ed8;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: 0.2s ease;
        }

        .profile-back:hover {
            background: #ffffff;
            color: #1e40af;
            text-decoration: none;
        }

        .profile-avatar {
            width: 84px;
            height: 84px;
            border-radius: 24px;
            background: linear-gradient(135deg, #2563eb 0%, #60a5fa 100%);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            font-weight: 800;
            letter-spacing: 0.04em;
            box-shadow: 0 12px 30px rgba(37, 99, 235, 0.22);
        }

        .profile-meta {
            flex: 1;
            min-width: 240px;
        }

        .profile-badge {
            display: inline-flex;
            align-items: center;
            padding: 6px 12px;
            border-radius: 999px;
            background: #dbeafe;
            color: #1d4ed8;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .profile-title {
            margin: 12px 0 6px;
            font-size: 30px;
            line-height: 1.15;
            font-weight: 700;
            color: #16325c;
        }

        .profile-subtitle {
            margin: 0;
            font-size: 14px;
            color: #64748b;
        }

        .profile-grid {
            display: grid;
            grid-template-columns: 320px minmax(0, 1fr);
            gap: 20px;
            align-items: start;
        }

        .profile-card {
            background: #ffffff;
            border: 1px solid #dbe7ff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 14px 36px rgba(37, 99, 235, 0.08);
        }

        .profile-card-head {
            padding: 22px 22px 16px;
            border-bottom: 1px solid #e5efff;
            background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
        }

        .profile-card-title {
            margin: 0;
            font-size: 18px;
            font-weight: 700;
            color: #1f3a68;
        }

        .profile-card-subtitle {
            margin: 6px 0 0;
            font-size: 13px;
            color: #6b7a90;
            line-height: 1.6;
        }

        .profile-summary-body {
            padding: 22px;
            display: grid;
            gap: 16px;
        }

        .profile-info-row {
            display: grid;
            gap: 6px;
            padding-bottom: 14px;
            border-bottom: 1px solid #eef4ff;
        }

        .profile-info-row:last-child {
            padding-bottom: 0;
            border-bottom: none;
        }

        .profile-info-label {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #64748b;
        }

        .profile-info-value {
            font-size: 15px;
            font-weight: 600;
            color: #1e293b;
            word-break: break-word;
        }

        .profile-sections {
            display: grid;
            gap: 20px;
        }

        .profile-section-body {
            padding: 22px;
        }

        @media (max-width: 960px) {
            .profile-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .profile-hero,
            .profile-card-head,
            .profile-summary-body,
            .profile-section-body {
                padding: 20px;
            }

            .profile-title {
                font-size: 24px;
            }
        }
    </style>

    <div class="profile-page">
        <div class="profile-topbar">
            <a href="{{ route('dashboard') }}" class="profile-back">< Back to dashboard</a>
        </div>

        <div class="profile-hero">
            <div class="profile-hero-shell">
                <div class="profile-avatar">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

                <div class="profile-meta">
                    <span class="profile-badge">My Profile</span>
                    <h1 class="profile-title">{{ $user->name }}</h1>
                    <p class="profile-subtitle">{{ $user->email }}</p>
                </div>
            </div>
        </div>

        <div class="profile-grid">
            <div class="profile-card">
                <div class="profile-card-head">
                    <h2 class="profile-card-title">User Information</h2>
                    <p class="profile-card-subtitle">This section shows the current account details of the logged-in user.</p>
                </div>

                <div class="profile-summary-body">
                    <div class="profile-info-row">
                        <span class="profile-info-label">Name</span>
                        <span class="profile-info-value">{{ $user->name }}</span>
                    </div>

                    <div class="profile-info-row">
                        <span class="profile-info-label">Email</span>
                        <span class="profile-info-value">{{ $user->email }}</span>
                    </div>

                    <div class="profile-info-row">
                        <span class="profile-info-label">Email Status</span>
                        <span class="profile-info-value">
                            {{ $user->email_verified_at ? 'Verified' : 'Not Verified' }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="profile-sections">
                <div class="profile-card">
                    <div class="profile-card-head">
                        <h2 class="profile-card-title">Profile Information</h2>
                        <p class="profile-card-subtitle">Update your account name and email address.</p>
                    </div>

                    <div class="profile-section-body">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>

                <div class="profile-card">
                    <div class="profile-card-head">
                        <h2 class="profile-card-title">Update Password</h2>
                        <p class="profile-card-subtitle">Change your password to keep your account secure.</p>
                    </div>

                    <div class="profile-section-body">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>

                <div class="profile-card">
                    <div class="profile-card-head">
                        <h2 class="profile-card-title">Delete Account</h2>
                        <p class="profile-card-subtitle">Permanently remove your account if you no longer need it.</p>
                    </div>

                    <div class="profile-section-body">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
