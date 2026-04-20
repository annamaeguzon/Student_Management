@extends('layouts.app')

@section('content')
    <style>
        .students-shell {
            max-width: 1280px;
            margin: 0 auto;
        }

        .students-toolbar-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 14px;
            flex-wrap: wrap;
        }

        .students-search-box {
            position: relative;
            width: 100%;
            max-width: 330px;
        }

        .students-search-input {
            width: 100%;
            height: 42px;
            border: 1px solid #d9e1ec;
            border-radius: 10px;
            background: #ffffff;
            padding: 0 14px 0 38px;
            font-size: 13px;
            color: #4b5565;
            outline: none;
        }

        .students-search-input:focus {
            border-color: #3f6df6;
            box-shadow: 0 0 0 3px rgba(63, 109, 246, 0.10);
        }

        .students-search-input::placeholder {
            color: #98a2b3;
        }

        .students-search-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            display: flex;
            align-items: center;
            color: #98a2b3;
            pointer-events: none;
        }

        .students-clear-icon {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            display: flex;
            align-items: center;
            cursor: pointer;
            color: #98a2b3;
        }

        .students-add-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 42px;
            padding: 0 18px;
            border-radius: 10px;
            background: #2563eb;
            color: #ffffff;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            border: none;
            transition: 0.2s ease;
        }

        .students-add-btn:hover {
            background: #1d4ed8;
            color: #ffffff;
            text-decoration: none;
        }

        .students-card {
            background: #ffffff;
            border: 1px solid #dbe7ff;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(37, 99, 235, 0.08);
        }

        .students-card-head {
            padding: 22px 20px 12px;
            border-bottom: 1px solid #e9f0ff;
            background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
        }

        .students-title {
            margin: 0;
            font-size: 26px;
            line-height: 1.2;
            font-weight: 700;
            color: #1f3a68;
        }

        .students-subtitle {
            margin: 6px 0 0;
            font-size: 13px;
            color: #6b7a90;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        .students-table {
            width: 100%;
            border-collapse: collapse;
            margin: 0;
        }

        .students-table thead th {
            background: #f7faff;
            color: #344054;
            font-size: 12px;
            font-weight: 700;
            text-align: left;
            padding: 14px 16px;
            border-bottom: 1px solid #e8edf5;
            white-space: nowrap;
        }

        .students-table tbody td {
            padding: 14px 16px;
            font-size: 13px;
            color: #475467;
            border-bottom: 1px solid #eef2f7;
            vertical-align: middle;
            white-space: nowrap;
        }

        .students-table tbody tr:last-child td {
            border-bottom: none;
        }

        .student-name {
            font-weight: 600;
            color: #1f2937;
        }

        .student-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .student-action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-width: 38px;
            height: 38px;
            padding: 0 12px;
            border: 1px solid #d9e1ec;
            border-radius: 999px;
            background: #ffffff;
            color: #475467;
            font-size: 14px;
            text-decoration: none;
            transition: 0.2s ease;
        }

        .student-action-btn:hover {
            background: #f8fbff;
            color: #2f5fe3;
            border-color: #cdd8ea;
            text-decoration: none;
        }

        .student-action-btn.delete-btn {
            color: #dc2626;
        }

        .student-action-btn.delete-btn:hover {
            background: #fef2f2;
            border-color: #fecaca;
            color: #b91c1c;
        }

        .students-empty {
            padding: 40px 20px;
            text-align: center;
            color: #7a8699;
        }

        @media (max-width: 991px) {
            .students-toolbar-row {
                flex-direction: column;
                align-items: stretch;
            }

            .students-search-box {
                max-width: 100%;
            }
        }
    </style>

    <div class="students-shell">
        <div class="students-toolbar-row">
            <div class="students-search-box">
                <span class="students-search-icon">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M21 21L16.65 16.65M18 10.5C18 14.6421 14.6421 18 10.5 18C6.35786 18 3 14.6421 3 10.5C3 6.35786 6.35786 3 10.5 3C14.6421 3 18 6.35786 18 10.5Z" stroke="#98A2B3" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <input type="text" id="search-bar" class="students-search-input" placeholder="Search students by name, ID, or email...">
                <span class="students-clear-icon" id="clear-search">&#10005;</span>
            </div>

            <a href="{{ route('students.create') }}" class="students-add-btn">
                <span>+</span>
                <span>Add Student</span>
            </a>
        </div>

        <div class="students-card">
            <div class="students-card-head">
                <h1 class="students-title">All Students</h1>
                <p class="students-subtitle">Manage and view all student records.</p>
            </div>

            @if ($students->isEmpty())
                <div class="students-empty">
                    No students found.
                </div>
            @else
                <div class="table-responsive">
                    <table class="students-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Course</th>
                                <th>Year Level</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="students-table-body">
                            @foreach ($students as $student)
                                <tr>
                                    <td>{{ $student->student_id }}</td>
                                    <td class="student-name">{{ $student->full_name }}</td>
                                    <td>{{ $student->email_address }}</td>
                                    <td>{{ $student->course }}</td>
                                    <td>{{ $student->year_level }}</td>
                                    <td>
                                        <div class="student-actions">
                                            <a href="{{ route('students.show', $student) }}" class="student-action-btn" title="View">
                                                View
                                            </a>
                                            <a href="{{ route('students.edit', $student) }}" class="student-action-btn" title="Edit">
                                                Edit
                                            </a>
                                            <form method="POST" action="{{ route('students.destroy', $student) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="student-action-btn delete-btn" onclick="return confirm('Delete this student?')" title="Delete">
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
