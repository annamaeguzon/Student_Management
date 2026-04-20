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

        .student-field-list {
            display: grid;
            gap: 18px;
        }

        .student-field {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .student-label {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #64748b;
        }

        .student-input {
            width: 100%;
            min-height: 46px;
            border: 1px solid #cfdcf2;
            border-radius: 12px;
            background: #ffffff;
            padding: 0 14px;
            font-size: 14px;
            color: #334155;
            outline: none;
            transition: 0.2s ease;
        }

        .student-input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.14);
        }

        .student-error {
            font-size: 12px;
            color: #dc2626;
        }

        .student-form-actions {
            display: flex;
            gap: 12px;
            padding: 0 28px 28px;
            flex-wrap: wrap;
        }

        .student-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            padding: 0 22px;
            border-radius: 12px;
            border: none;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.2s ease;
            cursor: pointer;
        }

        .student-btn-primary {
            background: #2563eb;
            color: #ffffff;
        }

        .student-btn-primary:hover {
            background: #1d4ed8;
            color: #ffffff;
            text-decoration: none;
        }

        .student-btn-cancel {
            background: #ffffff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
        }

        .student-btn-cancel:hover {
            background: #eff6ff;
            color: #1e40af;
            text-decoration: none;
        }

        @media (max-width: 768px) {
            .student-view-hero,
            .student-view-grid,
            .student-form-actions {
                padding: 20px;
            }

            .student-view-grid {
                grid-template-columns: 1fr;
            }

            .student-view-title {
                font-size: 24px;
            }
        }
    </style>

    <div class="student-view-shell">
        <div class="student-view-card">
            <div class="student-view-hero">
               

                <div class="student-view-profile">
                    <div class="student-view-avatar">
                        {{ strtoupper(substr($student->full_name, 0, 1)) }}
                    </div>

                    <div class="student-view-meta">
                        <span class="student-view-label">Edit Student</span>
                        <h1 class="student-view-title">{{ $student->full_name }}</h1>
                        <p class="student-view-subtitle">
                            Update the record for {{ $student->student_id }}.
                        </p>
                    </div>
                </div>
            </div>

            <form action="{{ route('students.update', $student) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="student-view-grid">
                    <div class="student-view-panel">
                        <h2 class="student-view-panel-title">Student Information</h2>

                        <div class="student-field-list">
                            <div class="student-field">
                                <label class="student-label" for="student_id">Student ID</label>
                                <input id="student_id" type="text" name="student_id" class="student-input" value="{{ old('student_id', $student->student_id) }}">
                                @error('student_id')
                                    <small class="student-error">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="student-field">
                                <label class="student-label" for="full_name">Full Name</label>
                                <input id="full_name" type="text" name="full_name" class="student-input" value="{{ old('full_name', $student->full_name) }}">
                                @error('full_name')
                                    <small class="student-error">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="student-field">
                                <label class="student-label" for="email_address">Email Address</label>
                                <input id="email_address" type="email" name="email_address" class="student-input" value="{{ old('email_address', $student->email_address) }}">
                                @error('email_address')
                                    <small class="student-error">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="student-view-panel">
                        <h2 class="student-view-panel-title">Academic Details</h2>

                        <div class="student-field-list">
                            <div class="student-field">
                                <label class="student-label" for="course">Course</label>
                                <input id="course" type="text" name="course" class="student-input" value="{{ old('course', $student->course) }}">
                                @error('course')
                                    <small class="student-error">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="student-field">
                                <label class="student-label" for="year_level">Year Level</label>
                                <select id="year_level" name="year_level" class="student-input">
                                    <option value="">Select Year Level</option>
                                    @for ($i = 1; $i <= 4; $i++)
                                        <option value="{{ $i }}" {{ old('year_level', $student->year_level) == $i ? 'selected' : '' }}>
                                            {{ $i }}
                                        </option>
                                    @endfor
                                </select>
                                @error('year_level')
                                    <small class="student-error">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="student-form-actions">
                    <button type="submit" class="student-btn student-btn-primary">Save Changes</button>
                    <a href="{{ route('dashboard', $student) }}" class="student-btn student-btn-cancel">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
