@extends('admin.layout.app')
@section('title', 'hero page')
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
                                <a href="{{ route('topics.index') }}" class="btn btn-primary mt-3"> Back</a>
                            </div>
                            <h5 class="card-title">Add Title </h5>

                            <!-- General Form Elements -->
                            <form method="POST" action="{{ route('topics.store') }}">
                                @csrf
                                <div class="row mb-3">
                                    <label for="inputText" class="col-sm-2 col-form-label">Enter title of Course</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" name="title">
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="inputText" class="col-sm-2 col-form-label">Enter Content</label>
                                    <div class="col-sm-10">
                                        <textarea name="content" class="editor" style="height: 300px;"></textarea>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="inputText" class="col-sm-2 col-form-label">Select Course</label>
                                    <div class="col-sm-10">
                                        <select name="course_id">
                                            @foreach ($courses as $course)
                                                <option value="{{ $course->id }}">{{ $course->title }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <hr>

                                <h4> Sub Topics </h4>

                                <div id="subTopicWrapper"></div>

                                <button type="button" onclick="addSubTopic()" class="btn btn-success mt-2">
                                    Add Sub Topic
                                </button>

                                <br><br>

                                <div class="row mb-3">
                                    <label class="col-sm-2 col-form-label">Submit Button</label>
                                    <div class="col-sm-10">
                                        <button type="submit" class="btn btn-primary">Submit Form</button>
                                    </div>
                                </div>

                            </form><!-- End General Form Elements -->

                        </div>
                    </div>

                </div>
            </div>
        </section>

    </main><!-- End #main -->

    <script>
        let subTopicIndex = 0;

        function addSubTopic() {

            let html = `
        <div class="card p-3 mb-3">
            <input type="text" name="sub_topics[${subTopicIndex}][title]" 
                   placeholder="Sub Topic Title" class="form-control mb-2">

            <textarea name="sub_topics[${subTopicIndex}][content]" 
                      placeholder="Sub Topic Content" 
                      class="form-control mb-2 editor"></textarea>

            <button type="button" onclick="removeSubTopic(this)" 
                    class="btn btn-danger btn-sm">
                Remove
            </button>
        </div>
    `;

            document.getElementById('subTopicWrapper').insertAdjacentHTML('beforeend', html);

            subTopicIndex++;
            initEditors();
        }

        function removeSubTopic(button) {
            button.closest('.card').remove();
        }
    </script>

    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    {{-- ------------- rich text editor function ------------ --}}
    <script>
        function initEditors() {
            document.querySelectorAll('.editor').forEach((element) => {
                if (!element.classList.contains('editor-applied')) {
                    ClassicEditor
                        .create(element)
                        .then(editor => {
                            element.classList.add('editor-applied');
                        })
                        .catch(error => {
                            console.error(error);
                        });
                }
            });
        }

        // Page load par run kare
        document.addEventListener('DOMContentLoaded', function() {
            initEditors();
        });
    </script>


@endsection
