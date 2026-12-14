
<?php
require_once 'functions.php';

// Each course is its own array. "category" holds Subject, Level and Length (in weeks).
$featuredCourses = [
    [
        "title"       => "Getting Started with Web Development",
        "description" => "Understand how HTML, CSS and JavaScript work together to build a website.",
        "image"       => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=800&q=85",
        "alt"         => "Laptop displaying a programming workspace",
        "category"    => ["Subject" => "Computer Science", "Level" => "Beginner", "Length" => 6],
        "link"        => "https://developer.mozilla.org/en-US/docs/Learn",
        "linkText"    => "Open Learning Guide"
    ],
    [
        "title"       => "Make Your Study Sessions Count",
        "description" => "Learn a simple approach to planning tasks, taking breaks and reviewing notes.",
        "image"       => "https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=800&q=85",
        "alt"         => "Study notes and notebook arranged on a desk",
        "category"    => ["Subject" => "Study Skills", "Level" => "Beginner", "Length" => 2],
        "link"        => "https://www.learningscientists.org/",
        "linkText"    => "Explore Study Tips"
    ],
    [
        "title"       => "Break a Difficult Topic into Steps",
        "description" => "Start with the basics, follow a worked example and practise at your pace.",
        "image"       => "https://images.unsplash.com/photo-1509228468518-180dd4864904?auto=format&fit=crop&w=800&q=85",
        "alt"         => "Mathematical equations written on a chalkboard",
        "category"    => ["Subject" => "Mathematics", "Level" => "Intermediate", "Length" => 5],
        "link"        => "https://www.khanacademy.org/math",
        "linkText"    => "Visit Khan Academy"
    ],
    [
        "title"       => "Write Clearly and Confidently",
        "description" => "Plan, draft and polish essays with simple structure and style guides.",
        "image"       => "https://images.unsplash.com/photo-1488190211105-8b0e65b80b4e?auto=format&fit=crop&w=800&q=85",
        "alt"         => "Laptop and notebook on a writing desk",
        "category"    => ["Subject" => "Writing", "Level" => "Beginner", "Length" => 4],
        "link"        => "https://owl.purdue.edu/",
        "linkText"    => "Open Writing Lab"
    ],
    [
        "title"       => "Think in Algorithms",
        "description" => "Learn how to break problems down and design step-by-step solutions.",
        "image"       => "https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=800&q=85",
        "alt"         => "Code on a laptop screen",
        "category"    => ["Subject" => "Computer Science", "Level" => "Intermediate", "Length" => 6],
        "link"        => "https://www.khanacademy.org/computing/computer-science/algorithms",
        "linkText"    => "Start Algorithms"
    ],
    [
        "title"       => "Learning How to Learn",
        "description" => "Memory, focus and practice techniques that make revision stick.",
        "image"       => "https://images.unsplash.com/photo-1457369804613-52c61a468e7d?auto=format&fit=crop&w=800&q=85",
        "alt"         => "Stack of books on a shelf",
        "category"    => ["Subject" => "Study Skills", "Level" => "Advanced", "Length" => 3],
        "link"        => "https://www.coursera.org/learn/learning-how-to-learn",
        "linkText"    => "View Course"
    ]
];

// Task 3 / 4: built-in array functions wrapped in our own functions
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks      = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chapter | Your Space to Learn</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- HEADER -->
    <header class="site-header" id="home">
        <div class="header-inner">

            <a class="brand" href="#home">
                <span class="brand-mark">c.</span>
                <span>chapter</span>
            </a>

            <nav class="main-nav">
                <a href="#resources">Resources</a>
                <a href="#subjects">Subjects</a>
                <a href="#study-room">Study Room</a>
                <a href="#about">About</a>
            </nav>

            <a class="header-link" href="#resources">Start Learning ↗</a>

        </div>
    </header>


    <main>

        <!-- HERO SECTION -->
        <section class="hero page-width">

            <div class="hero-copy">
                <p class="eyebrow">A little space for big ideas</p>

                <h1>Make room for<br>
                    <span>what's next.</span>
                </h1>

                <p class="hero-text">
                    Good notes, useful lessons and resources worth
                    keeping — all in one place. Pick a topic and take
                    it one page at a time.
                </p>

                <div class="hero-actions">
                    <a class="button button-dark" href="#resources">
                        Explore Resources →
                    </a>

                    <a class="text-link" href="#subjects">
                        Browse Subjects
                    </a>
                </div>

                <div class="hero-note">
                    <span class="note-dot"></span>
                    Learn at your own pace. Come back whenever you need.
                </div>
            </div>

            <figure class="hero-image">
                <img
                    src="https://images.unsplash.com/photo-1455390582262-044cdead277a?auto=format&fit=crop&w=1100&q=85"
                    alt="Open notebook and pen on a study desk">

                <figcaption>
                    <span>01 / YOUR LEARNING SPACE</span>
                    <span>Take the next step</span>
                </figcaption>
            </figure>

        </section>


        <!-- INTRODUCTION -->
        <section class="intro-strip" id="about">

            <div class="page-width intro-inner">

                <p class="eyebrow">Welcome to Chapter</p>

                <p class="intro-statement">
                    Learning doesn't have to feel overwhelming.
                    Find what you need, keep your notes close
                    and make steady progress.
                </p>

                <span class="intro-symbol">✳</span>

            </div>

        </section>


        <!-- SUBJECTS -->
        <section class="page-width section-block" id="subjects">

            <div class="section-heading">
                <div>
                    <p class="eyebrow">Find your starting point</p>
                    <h2>Explore Subjects</h2>
                </div>

                <a class="text-link" href="#resources">
                    See All Resources →
                </a>
            </div>


            <div class="subject-grid">

                <a href="#resources" class="subject-card subject-blue">
                    <span class="subject-number">01</span>
                    <span class="subject-icon">⌘</span>
                    <span class="subject-name">Computer Science</span>
                    <span class="subject-description">
                        Code, concepts and the web
                    </span>
                    <span class="card-arrow">↗</span>
                </a>

                <a href="#resources" class="subject-card subject-peach">
                    <span class="subject-number">02</span>
                    <span class="subject-icon">∑</span>
                    <span class="subject-name">Mathematics</span>
                    <span class="subject-description">
                        Work through the numbers
                    </span>
                    <span class="card-arrow">↗</span>
                </a>

                <a href="#resources" class="subject-card subject-green">
                    <span class="subject-number">03</span>
                    <span class="subject-icon">◷</span>
                    <span class="subject-name">Study Skills</span>
                    <span class="subject-description">
                        Build better study habits
                    </span>
                    <span class="card-arrow">↗</span>
                </a>

                <a href="#resources" class="subject-card subject-lilac">
                    <span class="subject-number">04</span>
                    <span class="subject-icon">✎</span>
                    <span class="subject-name">Writing</span>
                    <span class="subject-description">
                        Ideas, words and expression
                    </span>
                    <span class="card-arrow">↗</span>
                </a>

            </div>

        </section>


        <!-- LEARNING RESOURCES -->
        <section class="resources-section" id="resources">

            <div class="page-width">

                <div class="section-heading">
                    <div>
                        <p class="eyebrow">A good place to begin</p>
                        <h2>Picked for Your Progress</h2>
                    </div>

                    <p class="heading-note">
                        A few useful reads and lessons to get you moving.
                    </p>
                </div>


                <div class="resource-grid">

                    <?php foreach ($featuredCourses as $course): ?>
                    <article class="resource-card">

                        <img src="<?= htmlspecialchars($course["image"]) ?>"
                             alt="<?= htmlspecialchars($course["alt"]) ?>">

                        <div class="resource-info">

                            <div class="resource-meta">
                                <span><?= htmlspecialchars(strtoupper($course["category"]["Subject"])) ?></span>
                                <span><?= htmlspecialchars(strtoupper($course["category"]["Level"] . " · " . formatDuration($course["category"]["Length"]))) ?></span>
                            </div>

                            <h3><?= htmlspecialchars($course["title"]) ?></h3>

                            <p><?= htmlspecialchars($course["description"]) ?></p>

                            <a href="<?= htmlspecialchars($course["link"]) ?>" target="_blank">
                                <?= htmlspecialchars($course["linkText"]) ?> →
                            </a>

                        </div>

                    </article>
                    <?php endforeach; ?>

                </div>

            </div>

        </section>


        <!-- BEGINNER COURSES (array_filter) -->
        <section class="page-width beginner-section" id="beginner">

            <div class="section-heading">
                <div>
                    <p class="eyebrow">No experience needed</p>
                    <h2>Beginner Courses</h2>
                </div>

                <p class="heading-note">
                    Easy starting points, picked from the list above.
                </p>
            </div>

            <div class="resource-grid">

                    <?php foreach ($beginnerCourses as $course): ?>
                    <article class="resource-card">

                        <img src="<?= htmlspecialchars($course["image"]) ?>"
                             alt="<?= htmlspecialchars($course["alt"]) ?>">

                        <div class="resource-info">

                            <div class="resource-meta">
                                <span><?= htmlspecialchars(strtoupper($course["category"]["Subject"])) ?></span>
                                <span><?= htmlspecialchars(strtoupper($course["category"]["Level"] . " · " . formatDuration($course["category"]["Length"]))) ?></span>
                            </div>

                            <h3><?= htmlspecialchars($course["title"]) ?></h3>

                            <p><?= htmlspecialchars($course["description"]) ?></p>

                            <a href="<?= htmlspecialchars($course["link"]) ?>" target="_blank">
                                <?= htmlspecialchars($course["linkText"]) ?> →
                            </a>

                        </div>

                    </article>
                    <?php endforeach; ?>

            </div>

        </section>


        <!-- COURSE AT A GLANCE (array_map + array_reduce) -->
        <section class="glance-section" id="glance">

            <div class="page-width glance-inner">

                <div>
                    <p class="eyebrow">Quick overview</p>
                    <h2>Course at a Glance</h2>

                    <ul class="glance-list">
                        <?php foreach ($courseSummaries as $summary): ?>
                        <li><?= htmlspecialchars($summary) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="glance-total">
                    <p class="eyebrow">All courses together</p>
                    <p class="total-text">Total study time: <?= formatDuration($totalWeeks) ?></p>
                </div>

            </div>

        </section>


        <!-- STUDY ROOM -->
        <section class="page-width study-layout" id="study-room">

            <div class="study-main">

                <p class="eyebrow">From the study room</p>

                <h2>Take a Short Learning Break.</h2>

                <p class="study-description">
                    A quiet corner for useful media. Watch a short
                    clip or explore an audio resource.
                </p>


                <!-- VIDEO -->
                <div class="media-card">

                    <div class="media-heading">
                        <div>
                            <span class="media-label">WATCH</span>
                            <h3>A Moment to Observe</h3>
                        </div>

                        <span class="media-index">01</span>
                    </div>

                    <video controls preload="metadata"
                        poster="https://images.unsplash.com/photo-1470252649378-9c29740c9fa8?auto=format&fit=crop&w=1000&q=85">

                        <source
                            src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4"
                            type="video/mp4">

                        Your browser does not support video.

                    </video>

                    <p class="media-caption">
                        A short sample video. You can replace it
                        with an educational video.
                    </p>

                </div>

            </div>


            <!-- SIDEBAR -->
            <aside class="study-sidebar">

                <div class="quote-card">

                    <span class="quote-mark">“</span>

                    <blockquote>
                        Small steps every day add up to something bigger.
                    </blockquote>

                    <p>A NOTE TO KEEP</p>

                </div>


                <!-- AUDIO RESOURCE -->
                <div class="audio-card">

                    <span class="media-label">AUDIO RESOURCE</span>

                    <h3>Listen and Learn</h3>

                    <p>
                        Listen to an audio sample or replace it
                        with an educational recording.
                    </p>

                    <audio controls preload="none">

                        <source
                            src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3"
                            type="audio/mpeg">

                        Your browser does not support audio.

                    </audio>

                    <span class="audio-note">
                        Sample audio resource
                    </span>

                </div>


                <!-- STUDY TIP -->
                <div class="tip-card">

                    <span class="tip-icon">✦</span>

                    <div>
                        <h3>Study Tip</h3>

                        <p>
                            After reading a topic, close your notes
                            and write down what you remember.
                            Then check what you missed.
                        </p>
                    </div>

                </div>

            </aside>

        </section>


        <!-- CLOSING SECTION -->
        <section class="closing-section">

            <div class="page-width closing-inner">

                <div>
                    <p class="eyebrow">One page at a time</p>

                    <h2>
                        Your Next Chapter<br>
                        Starts Here.
                    </h2>
                </div>

                <a class="button button-light" href="#home">
                    Back to Top ↑
                </a>

            </div>

        </section>

    </main>


    <!-- FOOTER -->
    <footer class="site-footer">

        <div class="page-width footer-inner">

            <a class="brand footer-brand" href="#home">
                <span class="brand-mark">c.</span>
                <span>chapter</span>
            </a>

            <p>A space to learn, explore and grow.</p>

            <span class="copyright">© 2026 Chapter</span>

        </div>

    </footer>

</body>
</html>
