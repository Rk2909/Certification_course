@extends('user.layout.app')
@section('title', 'html page')
@section('content')

    <div class="container-fluid">
        <div class="row">

            <!-- Left Sidebar -->
            <div class="col-md-2 d-none d-md-block bg-dark text-white p-4 min-vh-100">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <h4>
                            <a class="nav-link text-white" href="{{ route('user.dashboard') }}">Dashboard</a>
                        </h4>
                        <!-- Progress Bar -->
                        <div class="m-3" style="position: fixed;left:0;bottom:20px;width:200px;">
                            <label for="courseProgress">Course Progress</label>
                            <div class="progress">
                                <div class="progress-bar bg-success" role="progressbar" id="courseProgressBar"
                                    style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                                    0%
                                </div>
                            </div>
                        </div>

                    </li>
                    @foreach ($topics as $index => $topic)
                        <li class="nav-item">
                            <a class="nav-link text-white" href="javascript:void(0);"
                                onclick="selectTopic({{ $index }});">
                                {{ $topic['title'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>


            <div class="d-md-none" style="position: sticky; top: 0; z-index: 1030;">
                <button class="btn btn-dark mb-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar"
                    aria-controls="mobileSidebar">
                    &#9776; Topics
                </button>

                <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileSidebar"
                    aria-labelledby="mobileSidebarLabel">
                    <div class="offcanvas-header">
                        <h5 class="offcanvas-title" id="mobileSidebarLabel">Topics</h5>
                        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                            aria-label="Close"></button>
                    </div>
                    <div class="offcanvas-body bg-dark text-white">
                        <ul class="nav flex-column">
                            <li class="nav-item">
                                <a class="nav-link text-white" href="{{ route('user.dashboard') }}">Dashboard</a>
                            </li>
                            @foreach ($topics as $index => $topic)
                                <li class="nav-item">
                                    <a class="nav-link text-white" href="#"
                                        onclick="selectTopic({{ $index }})">{{ $topic['title'] }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Right Content -->
            <div class="col-md-10 col-12 p-4">
                <div>
                    <h3>{{ $course->title }}</h3>
                    <h6>{{ $course->description }}</h6>
                </div>
                <div class="mt-3 d-flex justify-content-between">
                    <button id="prevTopic" class="btn btn-primary">Previous</button>
                    <button id="nextTopic" class="btn btn-primary">Next</button>
                </div>
                <div id="topicContent" class="mt-3">
                </div>



            </div>

        </div>
    </div>


    <script>
        const topics = @json($topics);

        let currentIndex = 0;
        let showingQuiz = false;
        let quizPassed = false;
        let currentScore = 0;

        let completedTopics = 0;
        let completedTopicIndexes = [];
        let completedQuizHTML = {};

        const progressBar = document.getElementById('courseProgressBar');

        const topicContentDiv = document.getElementById('topicContent');
        const prevBtn = document.getElementById('prevTopic');
        const nextBtn = document.getElementById('nextTopic');

        function updateProgressBar() {

            let totalTopics = topics.length;

            let progressPercent = totalTopics === 0 ?
                0 :
                Math.round((completedTopics / totalTopics) * 100);

            progressBar.style.width = progressPercent + "%";
            progressBar.setAttribute("aria-valuenow", progressPercent);
            progressBar.innerText = progressPercent + "%";
        }

        function displayTopic(index, forceTopic = false) {
            prevBtn.disabled = index === 0;
            currentIndex = index;

            const topic = topics[index];

            if (completedQuizHTML[index] && !forceTopic) {

                topicContentDiv.innerHTML = completedQuizHTML[index];

                showingQuiz = true;
                quizPassed = true;

                prevBtn.disabled = index === 0;
                nextBtn.disabled = false;

                return;
            }

            showingQuiz = false;
            quizPassed = false;

            topicContentDiv.innerHTML = `
        <h3>${topic.title}</h3>
        <p>${topic.content}</p>
    `;

            prevBtn.disabled = index === 0;
            nextBtn.disabled = false;

        }
        displayTopic(currentIndex);

        nextBtn.addEventListener('click', () => {

            if (!showingQuiz) {

                if (completedTopicIndexes.includes(currentIndex)) {

                    if (currentIndex < topics.length - 1) {

                        currentIndex++;
                        displayTopic(currentIndex);

                    }

                } else {

                    loadQuiz(topics[currentIndex].id);

                }

            } else {

                if (quizPassed) {

                    if (currentIndex < topics.length - 1) {

                        currentIndex++;
                        displayTopic(currentIndex);

                    }

                } else {

                    alert("Please give correct answer");

                }

            }

        });
        prevBtn.addEventListener('click', () => {

            if (showingQuiz) {

                showingQuiz = true;
                quizPassed = true;

                const topic = topics[currentIndex];

                topicContentDiv.innerHTML = `
            <h3>${topic.title}</h3>
            <p>${topic.content}</p>
        `;
                nextBtn.disabled = false;
                prevBtn.disabled = currentIndex === 0;

                return;
            }

            if (showingQuiz) {

                displayTopic(currentIndex, true);
                return;

            }

            if (currentIndex > 0) {

                currentIndex--;
                displayTopic(currentIndex, true);

            }

        });
        function loadQuiz(topicId) {

            fetch(`/quiz/by-topic/${topicId}`)
                .then(res => res.json())
                .then(data => {

                    if (data.length === 0) {

                        Swal.fire({
                            title: "No Quiz Available",
                            text: "There is no quiz available for this topic.",
                            icon: "info",
                            confirmButtonText: "OK"
                        });

                        return;

                    }

                    showingQuiz = true;
                    nextBtn.disabled = true;
                    prevBtn.disabled = currentIndex === 0;

                    let quizHTML = '';

                    data.forEach((q) => {

                        quizHTML += `
            <div class="mb-3">

                <h5>${q.question}</h5>

                <button class="btn btn-outline-primary m-1"
                    onclick="checkAnswer('${q.correct_answer}', this)">
                    ${q.option1}
                </button>

                <button class="btn btn-outline-primary m-1"
                    onclick="checkAnswer('${q.correct_answer}', this)">
                    ${q.option2}
                </button>

                <button class="btn btn-outline-primary m-1"
                    onclick="checkAnswer('${q.correct_answer}', this)">
                    ${q.option3}
                </button>

                <button class="btn btn-outline-primary m-1"
                    onclick="checkAnswer('${q.correct_answer}', this)">
                    ${q.option4}
                </button>

            </div>
            <hr>
            `;

                    });

                    topicContentDiv.innerHTML = quizHTML;

                });

        }

        function checkAnswer(correctAnswer, element) {

            const questionDiv = element.parentElement;
            const buttons = questionDiv.querySelectorAll("button");

            if (completedTopicIndexes.includes(currentIndex)) {

                buttons.forEach(btn => btn.disabled = true);
                return;

            }

            if (element.innerText === correctAnswer) {

                currentScore++;

                buttons.forEach(btn => btn.disabled = true);

                element.classList.remove("btn-outline-primary");
                element.classList.add("btn-success");

                completedTopics++;
                completedTopicIndexes.push(currentIndex);

                completedQuizHTML[currentIndex] = topicContentDiv.innerHTML;

                updateProgressBar();

                Swal.fire({
                    title: "Correct Answer",
                    text: "Well done!",
                    icon: "success",
                    confirmButtonText: "Next"
                });

                quizPassed = true;
                showingQuiz = true;

                nextBtn.disabled = false;
                prevBtn.disabled = currentIndex === 0;

            } else {

                element.classList.add("btn-danger");

                Swal.fire({
                    title: "Wrong Answer",
                    text: "Try Again!",
                    icon: "error",
                    confirmButtonText: "OK"
                });

                quizPassed = false;
                nextBtn.disabled = true;

            }

        }

        function selectTopic(index) {

            currentIndex = index;

            displayTopic(currentIndex);

            const offcanvasEl = document.getElementById('mobileSidebar');

            const bsOffcanvas = bootstrap.Offcanvas.getInstance(offcanvasEl);

            if (bsOffcanvas) {

                bsOffcanvas.hide();

            }

        }
    </script>
    {{-- ------------- sweetalert 2 ----------------- --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection
