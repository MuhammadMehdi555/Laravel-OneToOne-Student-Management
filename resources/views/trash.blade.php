<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
        }
        .action-btns button {
            margin-right: 4px;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4">
    <span class="navbar-brand fw-semibold">Student Dashboard</span>

    <div class="ms-auto d-flex align-items-center gap-2">
<a href="{{route('student.index')}}">
        <button class="btn btn-outline-success btn-sm">
            Dashboard
        </button>
    </a>
    </div>
</nav>


<!-- Dashboard Content -->
<div class="container mt-4">

    <div class="card shadow">
        <div class="card-header bg-white">
            <h5 class="mb-0">Students List</h5>
        </div>

        <div class="card-body p-0">
            <table class="table table-bordered table-hover mb-0">
                <thead class="table-dark">
                     <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Gender</th>
                        <th>Status</th>
                        <th>dob</th>
                        <th>Number</th>
                        <th>Address</th>
                        <th>City</th>
                        <th>Country</th>
                        <th width="220">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($students as $student)
                    <tr>
                        <td>{{$student->id}}</td>
                        <td>{{$student->name}}</td>
                        <td>{{$student->email}}</td>
                        <td>{{$student->gender}}</td>
                        @if($student->status==0)
                        <td><span class="badge bg-warning">Closed</span></td>
                        @else
                        <td><span class="badge bg-success">Active</span></td>
                        @endif
                        <td>{{$student->dob}}</td>
                        <td>{{$student->contact->number ?? 'No Record'}}</td>
                        <td>{{$student->contact->address ?? 'No Record'}}</td>
                        <td>{{$student->contact->city ?? 'No Record'}}</td>
                        <td>{{$student->contact->country ?? 'No Record'}}</td>
                        <td class="action-btns">
                        <form action="{{route('student-delete',$student->id)}}" method="post" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Delete</button>
    </form>
                        <a href="{{route('student-restore',$student->id)}}">
                        <button class="btn btn-success btn-sm">Restore</button>
    </a>
                        </td>
                    </tr>
@endforeach

                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>
