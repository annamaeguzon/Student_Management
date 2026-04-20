@extends('layouts.app')

@section('content')
    <style>
        .student-form-shell {
            max-width: 860px;
            margin: 0 auto;
        }

        .student-form-card {
            background: #ffffff;
            border: 1px solid #dbe7ff;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(37, 99, 235, 0.08);
        }

        .student-form-header {
            padding: 24px 24px 16px;
            border-bottom: 1px solid #e9f0ff;
            background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
        }

        .student-form-title {
            margin: 0;
            font-size: 26px;
            font-weight: 700;
            color: #1f3a68;
        }

        .student-form-subtitle {
            margin: 6px 0 0;
            font-size: 13px;
            color: #6b7a90;
        }

        .student-form-body {
            padding: 24px;
        }

        .student-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .student-field {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .student-field.full-width {
            grid-column: 1 / -1;
        }

        .student-label {
            font-size: 14px;
            font-weight: 600;
            color: #1f365c;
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
            margin-top: 24px;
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
            background: #dc2626;
            color: #ffffff;
        }

        .student-btn-cancel:hover {
            background: #b91c1c;
            color: #ffffff;
            text-decoration: none;
        }

        @media (max-width: 768px) {
            .student-form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="student-form-shell">
        <div class="student-form-card">
            <div class="student-form-header">
                <h1 class="student-form-title">Add Student</h1>
                <p class="student-form-subtitle">Create a new student record using the same dashboard style.</p>
            </div>

            <div class="student-form-body">
                <form action="{{ route('students.store') }}" method="POST">
                    @csrf

                    <div class="student-form-grid">
                        <div class="student-field">
                            <label class="student-label" for="student_id">Student ID</label>
                            <input id="student_id" type="text" name="student_id" class="student-input" value="{{ old('student_id') }}">
                            @error('student_id')
                                <small class="student-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="student-field">
                            <label class="student-label" for="full_name">Full Name</label>
                            <input id="full_name" type="text" name="full_name" class="student-input" value="{{ old('full_name') }}">
                            @error('full_name')
                                <small class="student-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="student-field">
                            <label class="student-label" for="course">Course</label>
                            <input id="course" type="text" name="course" class="student-input" value="{{ old('course') }}">
                            @error('course')
                                <small class="student-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="student-field">
                            <label class="student-label" for="year_level">Year Level</label>
                            <select id="year_level" name="year_level" class="student-input">
                                <option value="">Select Year Level</option>
                                @for ($i = 1; $i <= 4; $i++)
                                    <option value="{{ $i }}" {{ old('year_level') == $i ? 'selected' : '' }}>
                                        {{ $i }}
                                    </option>
                                @endfor
                            </select>
                            @error('year_level')
                                <small class="student-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="student-field full-width">
                            <label class="student-label" for="email_address">Email Address</label>
                            <input id="email_address" type="email" name="email_address" class="student-input" value="{{ old('email_address') }}">
                            @error('email_address')
                                <small class="student-error">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="student-form-actions">
                        <button type="submit" class="student-btn student-btn-primary">Save</button>
                        <a href="{{ route('dashboard') }}" class="student-btn student-btn-cancel">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
