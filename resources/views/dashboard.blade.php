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
 <form action="{{route('student.index')}}" method="get" class="ms-auto d-flex align-items-center gap-2">
        <!-- Search -->
        
        <input name="search"
            type="text" 
            class="form-control form-control-sm" 
            placeholder="Search students by name">

        <button type="submit" class="btn btn-outline-light btn-sm">
            Search
        </button></form>
<a href="{{route('student.create')}}">
        <!-- Add Student -->
        <button class="btn btn-success btn-sm fw-semibold">
            + Add Student
        </button>
    </a><a href="{{route('trash')}}">
        <!-- Trash / Soft Delete -->
        <button class="btn btn-outline-danger btn-sm">
            Trash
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
                        <form action="{{route('student.destroy',$student->id)}}" method="post" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Delete</button>
    </form>
                        @if($student->status==1)
                        <form action="{{route('student.update',$student->id)}}" method="post" style="display:inline;">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status" value="0">
                            <button type="submit" class="btn btn-warning btn-sm">Deactivate</button>
    </form>
                            @else
                             <form action="{{route('student.update',$student->id)}}" method="post" style="display:inline;">
                            @csrf
                            @method('PUT')
                        <input type="hidden" name="status" value="1">
                        <button type="submit" class="btn btn-success btn-sm">Active</button>
    </form>
                        @endif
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
