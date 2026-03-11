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

                    <a href="{{ route('topics.create') }}" class="btn btn-primary col-1.5 mb-2">add data </a>

                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Topic Index Page </h5>

                            <!-- Default Table -->
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col"> Topic title </th>
                                        <th scope="col">Topic Content </th>
                                        <th scope="col">Course Id </th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($topics as $topic)
                                        <tr>
                                            <th scope="row">{{ $topic->id }}</th>
                                            <td>{{ $topic->title }}</td>
                                            <td>{{!! $topic->content !!}}</td>
                                            {{-- <td>{{strip_tags($topic->content)}}</td> --}}
                                            <td>{{ $topic->course_id }}</td>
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
                                                <form action="{{route('topics.edit',$topic->id)}}" method="GET" style="display: inline;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-primary">Edit</button>
                                                </form>
                                                <form action="{{route('topics.destroy',$topic->id)}}" method="POST" style="display: inline;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-danger">Delete</button>
                                                </form>
                                                <button style="margin-top:10px;">
                                                    <a style="color: black;" href="{{route('quiz.edit',$topic->id)}}">add quiz</a>
                                                </button>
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
