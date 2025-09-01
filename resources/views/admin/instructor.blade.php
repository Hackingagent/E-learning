@extends('admin.includes.layout')


@section('content')


<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800">Instructors</h1>

<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        {{-- <h6 class="m-0 font-weight-bold text-primary">DataTables Example</h6> --}}
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#coursesAdd">
            Add New Instructor
        </button>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error )
                       <li>{{$error}}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(session()->has('success'))
            <div class="alert alert-success">
                <p>{{session()->get('success') }}</p>
            </div>

        @endif
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Telephone</th>
                        <th>isActive</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Telephone</th>
                        <th>Action</th>
                    </tr>
                </tfoot>
                <tbody>
                    @foreach ($instructors as $instructor)
                        <tr>
                            <td>{{$loop->index + 1}}</td>
                            <td>{{$instructor->first_name}} {{$instructor->second_name}}</td>
                            <td>{{$instructor->email}}</td>
                            <td>{{$instructor->tell}}</td>
                            <td>{{$instructor->isActive}}</td>
                            <td>

                                @if ($instructor->isActive)
                                    <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#suspend{{ $instructor->id }}">
                                        Suspend
                                    </button>
                                @else
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#suspend{{ $instructor->id }}">
                                        Restore
                                    </button>
                                @endif

                            </td>
                        </tr>
                    @endforeach


                </tbody>
            </table>
        </div>
    </div>

</div>




<!-- Create Instructor Modal modal -->
<div class="modal fade " id="coursesAdd" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin.register.instructor') }}">
                @csrf
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Add Instructor</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="max-height: 60vh; overflow-y: auto" >
                    <div class="mb-3">
                        <label for="first-name" class="col-form-label">First Name</label>
                        <input type="text" name="first_name" class="form-control" id="first-name" required>
                    </div>
                    <div class="mb-3">
                        <label for="second-name" class="col-form-label">Second Name</label>
                        <input type="text" name="second_name" class="form-control" id="second-name" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="col-form-label">Email</label>
                        <input type="email" name="email" class="form-control" id="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="tell" class="col-form-label">Phone Number</label>
                        <input type="number" name="tell" class="form-control" id="tell" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="col-form-label">Password</label>
                        <input type="password" name="password" class="form-control" id="password" required>
                    </div>
                    <div class="mb-3">
                        <label for="recipient-name" class="col-form-label">Confirm Password</label>
                        <input type="password" name="password_confirmation" class="form-control" id="recipient-name" required>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Create</button>
                </div>
            </form>

        </div>
    </div>
</div>


@foreach ($instructors as $instructor )
    <div class="modal fade" id="suspend{{ $instructor->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">

        @if ($instructor->isActive)
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Suspend Confirmation</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                Are you sure you want to Suspend this Instructor ({{ $instructor->first_name }})
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <form action="{{ route('admin.instructor.suspend', $instructor->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <button type="submit" class="btn btn-warning">Suspend</button>

                    </form>
                </div>
            </div>
        @else
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Restoration Confirmation</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                Are you sure you want to Restore this Instructor ({{ $instructor->first_name }})
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <form action="{{ route('admin.instructor.restore', $instructor->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <button type="submit" class="btn btn-primary">Restore</button>

                    </form>
                </div>
            </div>
        @endif


        </div>
    </div>
@endforeach



{{-- @foreach ($courses as $course) --}}
    {{-- Edit Course Modal --}}
    {{-- <div class="modal fade " id="edit{{ $course->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
            <form method="POST" action="{{ route('instructor.edit.course', $course->id) }}">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Update Course</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="recipient-name" class="col-form-label">Title</label>
                        <input type="text" name="title" class="form-control" id="recipient-name" value="{{ $course->title }}">
                    </div>
                    <div class="mb-3">
                        <label for="message-text" class="col-form-label">Description</label>
                        <textarea class="form-control" name="description" id="message-text">{{$course->description}}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>

            </div>
        </div>
    </div> --}}


     <!--Delete Course Modal -->
    {{-- <div class="modal fade" id="delete{{ $course->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Delete Confirmation</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            Are you sure you want to delete this course ({{ $course->title }})
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <form action="{{ route('instructor.delete.course', $course->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
        </div>
    </div> --}}
{{-- @endforeach --}}








@endsection