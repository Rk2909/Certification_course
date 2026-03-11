@extends('admin.layout.app')
@section('title', 'hero page')
@section('content')

    <main id="main" class="main">

        <div class="pagetitle">
            <h1>General Tables</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                    <li class="breadcrumb-item">Tables</li>
                    <li class="breadcrumb-item active">General</li>
                </ol>
            </nav>
        </div><!-- End Page Title ------------------------>

        <section class="section">
            <div class="row">
                <div class="col-lg-12">

                    <a href="{{route('courses.create')}}" class="btn btn-primary col-1.5 mb-2">add data </a>

                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Course index</h5>

                            <!-- Default Table -->
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Course title </th>
                                        <th scope="col">Course Description </th>
                                        <th scope="col">edit</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($courses as $course)
                                        <tr>
                                            <th scope="row">{{ $course->id }}</th>
                                            <td>{{ $course->title }}</td>
                                            <td>{{ $course->description }}</td>
                                            {{-- <td style="width: 160px;">
                                                <form action="{{ route('aboutus.edit', $about->id) }}" method="get"
                                                    style="display:inline;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-success mx-1">Edit</button>
                                                </form>
                                                <form action="{{ route('aboutus.destroy', $about->id) }}" method="POST"
                                                    style="display:inline;"
                                                    onsubmit="return confirm('Are you sure want to delete data ? ')">
                                                    @csrf
                                                    <button type="submit" class="btn btn-danger ">Delete</button>
                                                </form>

                                            </td> --}}
                                            <td style="width: 160px;">
                                                <form action="{{route('courses.edit',$course->id)}}" method="GET" style="display: inline;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-primary">Edit</button>
                                                </form>
                                                <form action="{{route('courses.destroy',$course->id)}}" method="POST" style="display: inline;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-danger">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <!-- End Default Table Example -->
                        </div>
                    </div>
                </div>
        </section>

    </main><!-- End #main -->

@endsection
