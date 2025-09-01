@extends('instructor.includes.layout')


@section('content')

<!-- Begin Page Content -->
<div class="container-fluid">
    @if(session()->has('success'))
        <div class="alert alert-success">
            <p>{{session()->get('success') }}</p>
        </div>

    @endif

    <!-- Page Heading -->
    <h1 class="h3 mb-2 text-gray-800">{{$course->title}}</h1>
    {{-- <p class="mb-4">Chart.js is a third party plugin that is used to generate the charts in this theme.
        The charts below have been customized - for further customization options, please visit the <a
            target="_blank" href="https://www.chartjs.org/docs/latest/">official Chart.js
            documentation</a>.</p> --}}

    <!-- Content Row -->
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#courseMaterialAdd">Upload New Material</button>
    <br><br>
    <div class="row">

        @foreach ($course->materials as $material )
            <div class="col col-md-4">
                <div class="card" style="width: 18rem;">
                    <video src="{{ asset('storage/'.$material->file) }}" controls></video>
                    <div class="card-body">
                    <h5 class="card-title">{{ $material->title }}</h5>
                    <p class="card-text">{{ $material->description }}</p>
                    {{-- <a href="#" class="btn btn-primary">Go somewhere</a> --}}
                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#delete{{ $material->id }}">
                        Delete
                    </button>
                    {{-- <button class="btn btn-primary">View</button> --}}
                    </div>
                </div>
            </div>
        @endforeach





    </div>

</div>


<!-- Add Course Material Modal modal -->
<div class="modal fade " id="courseMaterialAdd" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
        <form method="POST" action="{{ route('instructor.material.upload', $course->id) }}" enctype="multipart/form-data">
            @csrf
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Add Course Material</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="recipient-name" class="col-form-label">Title</label>
                    <input type="text" name="title" class="form-control" id="recipient-name" required>
                </div>
                <div class="mb-3">
                    <label for="recipient-file" class="col-form-label">File (Videos)</label>
                    <input type="file" name="file" class="form-control" id="recipient-file" required>
                </div>
                <div class="mb-3">
                    <label for="message-text" class="col-form-label">Description</label>
                    <textarea class="form-control" name="description" id="message-text"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Add</button>
            </div>
        </form>

        </div>
    </div>
</div>


@foreach ($course->materials as $material )
        <!--Delete Course Modal -->
    <div class="modal fade" id="delete{{ $material->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Delete Confirmation</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            Are you sure you want to delete this Material ({{ $material->title }})
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <form action="{{ route('instructor.material.delete', $material->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
        </div>
    </div>

@endforeach


@endsection