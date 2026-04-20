@extends('layouts.app')

@section('content')
    <style>
        .students-page {
            max-width: 1280px;
            margin: 0 auto;
        }

        .students-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 18px;
            flex-wrap: wrap;
        }

        .students-search-box {
            position: relative;
            width: 100%;
            max-width: 420px;
        }

        .students-search-input {
            width: 100%;
            height: 50px;
            border: 1px solid #cfdcf2;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.92);
            padding: 0 46px 0 44px;
            font-size: 14px;
            color: #334155;
            outline: none;
            transition: 0.2s ease;
            box-shadow: 0 8px 20px rgba(148, 163, 184, 0.08);
        }

        .students-search-input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.12);
        }

        .students-search-input::placeholder {
            color: #94a3b8;
        }

        .students-search-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            display: flex;
            align-items: center;
            color: #94a3b8;
            pointer-events: none;
        }

        .students-clear-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            display: flex;
            align-items: center;
            justify-content: center;
            width: 24px;
            height: 24px;
            border-radius: 999px;
            cursor: pointer;
            color: #94a3b8;
            font-size: 16px;
            line-height: 1;
            transition: 0.2s ease;
        }

        .students-clear-icon:hover {
            background: #eff6ff;
            color: #1d4ed8;
        }

        .students-add-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            min-height: 50px;
            padding: 0 22px;
            border-radius: 14px;
            background: #2563eb;
            color: #ffffff;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            border: none;
            transition: 0.2s ease;
            box-shadow: 0 14px 28px rgba(37, 99, 235, 0.20);
        }

        .students-add-btn:hover {
            background: #1d4ed8;
            color: #ffffff;
            text-decoration: none;
            transform: translateY(-1px);
        }

        .students-card {
            background: rgba(255, 255, 255, 0.96);
            border: 1px solid #dbe7ff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 18px 44px rgba(37, 99, 235, 0.08);
        }

        .students-card-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            padding: 24px 24px 18px;
            border-bottom: 1px solid #e5efff;
            background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
            flex-wrap: wrap;
        }

        .students-card-title {
            margin: 0;
            font-size: 24px;
            font-weight: 800;
            color: #1f3a68;
        }

        .students-card-subtitle {
            margin: 6px 0 0;
            font-size: 13px;
            color: #6b7a90;
        }

        .students-count-pill {
            display: inline-flex;
            align-items: center;
            min-height: 38px;
            padding: 0 14px;
            border-radius: 999px;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 13px;
            font-weight: 700;
            border: 1px solid #dbeafe;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        .students-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin: 0;
        }

        .students-table thead th {
            background: #f8fbff;
            color: #64748b;
            font-size: 12px;
            font-weight: 700;
            text-align: center;
            padding: 16px 24px;
            border-bottom: 1px solid #e5efff;
            white-space: nowrap;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .students-table tbody td {
            padding: 18px 24px;
            font-size: 14px;
            color: #475569;
            border-bottom: 1px solid #eef4ff;
            vertical-align: middle;
            white-space: nowrap;
            background: #ffffff;
            text-align: center;
        }

        .students-table tbody tr {
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        .students-table tbody tr:hover td {
            background: #f8fbff;
        }

        .students-table tbody tr:last-child td {
            border-bottom: none;
        }

        .student-id {
            display: inline-flex;
            align-items: center;
            padding: 7px 12px;
            border-radius: 999px;
            background: #eff6ff;
            color: #1d4ed8;
            font-weight: 700;
            font-size: 13px;
        }

        .student-name {
            display: inline-block;
            font-weight: 700;
            color: #1e293b;
        }

        .student-course-pill {
            display: inline-flex;
            align-items: center;
            padding: 7px 12px;
            border-radius: 999px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            color: #334155;
            font-size: 13px;
            font-weight: 600;
        }

        .student-year-pill {
            display: inline-flex;
            align-items: center;
            padding: 7px 12px;
            border-radius: 999px;
            background: #eff6ff;
            border: 1px solid #dbeafe;
            color: #1d4ed8;
            font-size: 13px;
            font-weight: 700;
        }

        .student-actions {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .student-action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 40px;
            padding: 0 14px;
            height: 40px;
            border: 1px solid #dbe7ff;
            border-radius: 14px;
            background: #ffffff;
            color: #475467;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: 0.2s ease;
            box-shadow: 0 8px 18px rgba(148, 163, 184, 0.08);
        }

        .student-action-btn:hover {
            background: #eff6ff;
            color: #1d4ed8;
            border-color: #bfdbfe;
            text-decoration: none;
            transform: translateY(-1px);
        }

        .student-action-delete {
            cursor: pointer;
        }

        .student-action-delete:hover {
            background: #fef2f2;
            color: #dc2626;
            border-color: #fecaca;
        }

        .students-empty {
            padding: 56px 24px;
            text-align: center;
            color: #6b7a90;
            font-size: 14px;
        }

        .students-empty-title {
            margin: 0 0 8px;
            font-size: 20px;
            font-weight: 800;
            color: #1f3a68;
        }

        .students-empty-text {
            margin: 0;
            line-height: 1.7;
        }

        @media (max-width: 991px) {
            .students-toolbar {
                flex-direction: column;
                align-items: stretch;
            }

            .students-search-box {
                max-width: 100%;
            }
        }

        @media (max-width: 768px) {
            .students-card-head {
                padding: 20px;
            }

            .students-table thead th,
            .students-table tbody td {
                padding: 14px 16px;
            }
        }
    </style>

    <div class="students-page">
        <div class="students-toolbar">
            <div class="students-search-box">
                <span class="students-search-icon">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M21 21L16.65 16.65M18 10.5C18 14.6421 14.6421 18 10.5 18C6.35786 18 3 14.6421 3 10.5C3 6.35786 6.35786 3 10.5 3C14.6421 3 18 6.35786 18 10.5Z" stroke="#94A3B8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <input
                    type="text"
                    id="search-bar"
                    class="students-search-input"
                    placeholder="Search students by name, ID, or email..."
                >
                <span class="students-clear-icon" id="clear-search">&#10005;</span>
            </div>

            <a href="{{ route('students.create') }}" class="students-add-btn">
                <span>+</span>
                <span>Add Student</span>
            </a>
        </div>

        <div class="students-card">
            <div class="students-card-head">
                <div>
                    <h2 class="students-card-title">Student Records</h2>
                    <p class="students-card-subtitle">Review, update, or remove records from the main student list.</p>
                </div>

                <span class="students-count-pill">{{ $students->count() }} total</span>
            </div>

            @if ($students->isEmpty())
                <div class="students-empty">
                    <h3 class="students-empty-title">No students found</h3>
                    <p class="students-empty-text">There are no student records yet. Add your first student to populate the dashboard.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="students-table">
                        <thead>
                            <tr>
                                <th>Student ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Course</th>
                                <th>Year</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="students-table-body">
                            @foreach ($students as $student)
                                <tr>
                                    <td>
                                        <span class="student-id">{{ $student->student_id }}</span>
                                    </td>
                                    <td>
                                        <span class="student-name">{{ $student->full_name }}</span>
                                    </td>
                                    <td>{{ $student->email_address }}</td>
                                    <td>
                                        <span class="student-course-pill">{{ $student->course }}</span>
                                    </td>
                                    <td>
                                        <span class="student-year-pill">{{ $student->year_level }}</span>
                                    </td>
                                    <td>
                                        <div class="student-actions">
                                            <a href="{{ route('students.show', $student) }}" class="student-action-btn" title="View">
                                                View
                                            </a>
                                            <a href="{{ route('students.edit', $student) }}" class="student-action-btn" title="Edit">
                                                Edit
                                            </a>
                                            <form method="POST" action="{{ route('students.destroy', $student) }}" class="student-action-form">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="student-action-btn student-action-delete" onclick="return confirm('Delete this student?')" title="Delete">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <script>
        const searchBar = document.getElementById('search-bar');
        const clearSearchIcon = document.getElementById('clear-search');
        const tableBody = document.getElementById('students-table-body');

        if (searchBar && clearSearchIcon && tableBody) {
            clearSearchIcon.addEventListener('click', function () {
                searchBar.value = '';
                filterStudents('');
            });

            searchBar.addEventListener('input', function () {
                filterStudents(this.value);
            });
        }

        function filterStudents(searchValue) {
            const value = searchValue.toLowerCase().trim();
            const rows = tableBody.querySelectorAll('tr');

            rows.forEach(row => {
                const rowText = row.textContent.toLowerCase();
                row.style.display = rowText.includes(value) ? '' : 'none';
            });
        }
    </script>
@endsection
