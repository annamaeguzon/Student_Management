@extends('layouts.app')

@section('content')
    <style>
        .student-view-shell {
            max-width: 980px;
            margin: 0 auto;
            padding: 8px 0 24px;
        }

        .student-view-card {
            background: #ffffff;
            border: 1px solid #dbe7ff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 14px 36px rgba(37, 99, 235, 0.08);
        }

        .student-view-hero {
            padding: 28px 28px 22px;
            background:
                radial-gradient(circle at top right, rgba(96, 165, 250, 0.22), transparent 34%),
                linear-gradient(135deg, #eff6ff 0%, #ffffff 58%, #f8fbff 100%);
            border-bottom: 1px solid #e5efff;
        }

        .student-view-topbar {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }

        .student-view-back {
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

        .student-view-back:hover {
            background: #ffffff;
            color: #1e40af;
            text-decoration: none;
        }

        .student-view-profile {
            display: flex;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
        }

        .student-view-avatar {
            width: 84px;
            height: 84px;
            border-radius: 24px;
            background: linear-gradient(135deg, #2563eb 0%, #60a5fa 100%);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            font-weight: 700;
            letter-spacing: 0.04em;
            box-shadow: 0 12px 30px rgba(37, 99, 235, 0.22);
        }

        .student-view-meta {
            flex: 1;
            min-width: 240px;
        }

        .student-view-label {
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

        .student-view-title {
            margin: 12px 0 6px;
            font-size: 30px;
            line-height: 1.15;
            font-weight: 700;
            color: #16325c;
        }

        .student-view-subtitle {
            margin: 0;
            font-size: 14px;
            color: #64748b;
        }

        .student-view-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
            padding: 28px;
        }

        .student-view-panel {
            background: #f8fbff;
            border: 1px solid #e4eefc;
            border-radius: 18px;
            padding: 22px;
        }

        .student-view-panel-title {
            margin: 0 0 18px;
            font-size: 18px;
            font-weight: 700;
            color: #1f3a68;
        }

        .student-view-info-list {
            display: grid;
            gap: 16px;
        }

        .student-view-info-item {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            padding-bottom: 14px;
            border-bottom: 1px solid #e6eefb;
        }

        .student-view-info-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .student-view-info-key {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #64748b;
        }

        .student-view-info-value {
            text-align: right;
            font-size: 15px;
            font-weight: 600;
            color: #1e293b;
            word-break: break-word;
        }

        @media (max-width: 768px) {
            .student-view-hero,
            .student-view-grid {
                padding: 20px;
            }

            .student-view-grid {
                grid-template-columns: 1fr;
            }

            .student-view-info-item {
                flex-direction: column;
            }

            .student-view-info-value {
                text-align: left;
            }

            .student-view-title {
                font-size: 24px;
            }
        }
    </style>

    <div class="student-view-shell">
        <div class="student-view-card">
            <div class="student-view-hero">
                <div class="student-view-topbar">
                    <a href="{{ route('dashboard') }}" class="student-view-back">< Back to dashboard</a>
                </div>

                <div class="student-view-profile">
                    <div class="student-view-avatar">
                        {{ strtoupper(substr($student->full_name, 0, 1)) }}
                    </div>

                    <div class="student-view-meta">
                        <span class="student-view-label">Student Profile</span>
                        <h1 class="student-view-title">{{ $student->full_name }}</h1>
                        <p class="student-view-subtitle">
                            {{ $student->student_id }} | {{ $student->course }} | Year {{ $student->year_level }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="student-view-grid">
                <div class="student-view-panel">
                    <h2 class="student-view-panel-title">Student Information</h2>

                    <div class="student-view-info-list">
                        <div class="student-view-info-item">
                            <span class="student-view-info-key">Student ID</span>
                            <span class="student-view-info-value">{{ $student->student_id }}</span>
                        </div>

                        <div class="student-view-info-item">
                            <span class="student-view-info-key">Full Name</span>
                            <span class="student-view-info-value">{{ $student->full_name }}</span>
                        </div>

                        <div class="student-view-info-item">
                            <span class="student-view-info-key">Email Address</span>
                            <span class="student-view-info-value">{{ $student->email_address }}</span>
                        </div>
                    </div>
                </div>

                <div class="student-view-panel">
                    <h2 class="student-view-panel-title">Academic Details</h2>

                    <div class="student-view-info-list">
                        <div class="student-view-info-item">
                            <span class="student-view-info-key">Course</span>
                            <span class="student-view-info-value">{{ $student->course }}</span>
                        </div>

                        <div class="student-view-info-item">
                            <span class="student-view-info-key">Year Level</span>
                            <span class="student-view-info-value"> {{ $student->year_level }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
