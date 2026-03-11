@extends('admin.layout.app')
@section('title','hero page')
@section('content')

<main id="main" class="main">

    <div class="pagetitle">
      <h1>Form Elements</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.html">Home</a></li>
          <li class="breadcrumb-item">Forms</li>
          <li class="breadcrumb-item active">Elements</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-md-12">

          <div class="card">
            <div class="card-body">
              <div class="d-flex justify-content-end">
              <a href="{{route('topics.index')}}" class="btn btn-primary mt-3"> Back</a>
              </div>
              <h5 class="card-title">Edit Topic </h5>

              <!-- General Form Elements -->
              <form method="POST" action="{{route('topics.update',$topic->id)}}" enctype="multipart/form-data">
                @csrf
                <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">heading</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="title" value="{{old('head',$topic->title ?? '')}}">
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">description</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="content" value="{{old('para',$topic->content ?? '')}}" >
                  </div>
                </div>
                
                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label">Update button</label>
                  <div class="col-sm-10">
                    <button type="submit" class="btn btn-primary">Update data</button>
                  </div>
                </div>

              </form><!-- End General Form Elements -->

            </div>
          </div>

        </div>
      </div>
    </section>

  </main><!-- End #main -->

@endsection