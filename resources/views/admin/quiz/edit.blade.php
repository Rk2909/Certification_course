@extends('admin.layout.app')
@section('title','quiz page')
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
              <h5 class="card-title">Edit quiz </h5>

              <!-- General Form Elements -->
              <form method="POST" action="{{route('quiz.store')}}" enctype="multipart/form-data">
                @csrf
                <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">Enter question : </label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="question" value="{{quiz->question}}">
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">Enter first option</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="option1" value="{{quiz->option1}}">
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">Enter second option</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="option2" value="{{quiz->option2}}">
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">Enter third option</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="option3" value="{{quiz->option3}}">
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">Enter fourth option</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="option4" value="{{quiz->option4}}">
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">correct answer: </label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="correct_answer" value="{{quiz->correct_answer}}">
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">topic Id </label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="topic_id" value="{{$topic->id}}" readonly>
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">Topic Name </label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="topic_name" value="{{$topic->title}}" readonly>
                  </div>
                </div>

                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label">Submit Button</label>
                  <div class="col-sm-10">
                    <button type="submit" class="btn btn-primary">add question</button>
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