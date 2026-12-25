
<?php

require_once __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

$stmt = $pdo->prepare(
    "SELECT CourseID, CourseName, Description, Level,
            DurationWeeks, CategoryLabel, ImageURL, AltText
     FROM Courses
     ORDER BY CourseID DESC"
);

$stmt->execute();
$featuredCourses = $stmt->fetchAll();

$stmt = $pdo->prepare(
    "SELECT CourseID, CourseName, Description, Level,
            DurationWeeks, CategoryLabel, ImageURL, AltText
     FROM Courses
     WHERE Level = :level
     ORDER BY CourseID DESC"
);

$stmt->execute(['level' => 'Beginner']);
$beginnerCourses = $stmt->fetchAll();

$courseSummaries = [];
$totalWeeks = 0;

foreach ($featuredCourses as $course) {
    $courseSummaries[] = $course['CourseName'] . ' (' .
        formatDuration((int) $course['DurationWeeks']) . ')';

    $totalWeeks += (int) $course['DurationWeeks'];
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="EduNest is a student learning resource hub with courses, study materials and tutorials.">

    <title>EduNest | Student Learning Hub</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header class="site-header">

    <div class="container nav-wrap">

        <a class="brand" href="#home" aria-label="EduNest home">

            <span class="brand-mark">E</span>

            <span>
                Edu<span class="brand-accent">Nest</span>
                <small>STUDENT LEARNING HUB</small>
            </span>

        </a>

        <nav class="main-nav" aria-label="Main navigation">

            <a href="#home">Home</a>
            <a href="#courses">Courses</a>
            <a href="#resources">Resources</a>
            <a href="#tutorials">Tutorials</a>
            <a href="add.php">Add Course</a>
            <a href="#about">About</a>


        </nav>

        <a class="nav-cta" href="#resources">
            Explore resources <span aria-hidden="true">↗</span>
        </a>

    </div>

</header>

<main>

    <section class="hero" id="home">

        <div class="container hero-grid">

            <div class="hero-copy">

                <p class="eyebrow">
                    <span class="eyebrow-dot"></span>
                    YOUR SPACE TO GROW
                </p>

                <h1>
                    Learn something<br>
                    <span>great</span> every day.
                </h1>

                <p class="hero-text">
                    A friendly place for curious students.
                    Find study notes, explore new skills and
                    learn at your own pace.
                </p>

                <div class="hero-actions">

                    <a class="button button-primary" href="#courses">
                        Explore learning <span aria-hidden="true">→</span>
                    </a>

                    <a class="text-link" href="#about">
                        Discover EduNest
                    </a>

                </div>

                <div class="hero-proof">

                    <div class="avatar-stack" aria-hidden="true">
                        <span>S</span>
                        <span>A</span>
                        <span>R</span>
                    </div>

                    <p>
                        <strong>Keep learning, keep growing.</strong>
                        <br>
                        <small>Small steps make big progress.</small>
                    </p>

                </div>

            </div>

            <figure class="hero-visual">

                <img
                    src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1100&q=85"
                    alt="Students studying and working together around a table"
                >

                <figcaption>
                    <span class="play-dot">✦</span>
                    A brighter way to study
                </figcaption>

                <div class="floating-note">

                    <span class="note-icon">✎</span>

                    <span>
                        <strong>Make progress</strong>
                        <small>One lesson at a time</small>
                    </span>

                </div>

            </figure>

        </div>

    </section>

    <section class="quick-stats container" aria-label="Platform highlights">

        <div>
            <strong>01</strong>
            <span>Learn at your pace</span>
        </div>

        <div>
            <strong>02</strong>
            <span>Explore useful topics</span>
        </div>

        <div>
            <strong>03</strong>
            <span>Build better habits</span>
        </div>

        <div>
            <strong>04</strong>
            <span>Keep your curiosity</span>
        </div>

    </section>

    <!-- Featured Courses from Database -->

    <section class="section container" id="courses">

        <div class="section-heading">

            <div>
                <p class="eyebrow">PICK UP A NEW SKILL</p>
                <h2>Featured learning paths</h2>
            </div>

            <a class="text-link" href="#resources">
                View all resources <span aria-hidden="true">→</span>
            </a>

        </div>

        <div class="course-grid">

            <?php if (!$featuredCourses): ?>

                <p>No records found.</p>

            <?php endif; ?>

            <?php foreach ($featuredCourses as $course): ?>

                <article class="course-card">

                    <?php if (!empty($course['ImageURL'])): ?>

                        <img
                            src="<?php echo htmlspecialchars($course['ImageURL'], ENT_QUOTES, 'UTF-8'); ?>"
                            alt="<?php echo htmlspecialchars($course['AltText'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                        >

                    <?php endif; ?>

                    <div class="card-body">

                        <span class="tag">

                            <?php echo htmlspecialchars($course['CategoryLabel'], ENT_QUOTES, 'UTF-8'); ?>

                        </span>

                        <h3>

                            <?php echo htmlspecialchars($course['CourseName'], ENT_QUOTES, 'UTF-8'); ?>

                        </h3>

                        <p>

                            <?php echo htmlspecialchars($course['Description'] ?? '', ENT_QUOTES, 'UTF-8'); ?>

                        </p>

                        <p>

                            Level:
                            <?php echo htmlspecialchars($course['Level'], ENT_QUOTES, 'UTF-8'); ?>

                        </p>

                        <p>

                            Duration:
                            <?php echo (int) $course['DurationWeeks']; ?> weeks

                        </p>

                        <a href="#resources" class="card-link">
                            Explore materials <span>→</span>
                        </a>
                        <div class="course-actions">

                <a href="edit.php?id=<?php echo (int) $course['CourseID']; ?>">
                    Edit
                </a>

                <a href="delete.php?id=<?php echo (int) $course['CourseID']; ?>">
                    Delete
                </a>

            </div>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    </section>

    <!-- Beginner Courses from Database -->

    <section class="section container" id="beginner-courses">

        <div class="section-heading">

            <div>
                <p class="eyebrow">START HERE</p>
                <h2>Beginner Courses</h2>
            </div>

        </div>

        <div class="course-grid">

            <?php if (!$beginnerCourses): ?>

                <p>No records found.</p>

            <?php endif; ?>

            <?php foreach ($beginnerCourses as $course): ?>

                <article class="course-card">

                    <?php if (!empty($course['ImageURL'])): ?>

                        <img
                            src="<?php echo htmlspecialchars($course['ImageURL'], ENT_QUOTES, 'UTF-8'); ?>"
                            alt="<?php echo htmlspecialchars($course['AltText'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                        >

                    <?php endif; ?>

                    <div class="card-body">

                        <span class="tag">

                            <?php echo htmlspecialchars($course['CategoryLabel'], ENT_QUOTES, 'UTF-8'); ?>

                        </span>

                        <h3>

                            <?php echo htmlspecialchars($course['CourseName'], ENT_QUOTES, 'UTF-8'); ?>

                        </h3>

                        <p>

                            <?php echo htmlspecialchars($course['Description'] ?? '', ENT_QUOTES, 'UTF-8'); ?>

                        </p>

                        <p>

                            Duration:
                            <?php echo (int) $course['DurationWeeks']; ?> weeks

                        </p>

                        <a href="#resources" class="card-link">
                            Explore materials <span>→</span>
                        </a>
                        <div class="course-actions">

                          <a href="edit.php?id=<?php echo (int) $course['CourseID']; ?>">
                              Edit
                          </a>

                          <a href="delete.php?id=<?php echo (int) $course['CourseID']; ?>">
                              Delete
                        </a>

                     </div>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    </section>

    <!-- Course Summary -->

    <section class="section container" id="course-glance">

        <div class="section-heading">

            <div>
                <p class="eyebrow">PLAN YOUR LEARNING</p>
                <h2>Course at a Glance</h2>
            </div>

        </div>

        <ul>

            <?php foreach ($courseSummaries as $summary): ?>

                <li>
                    <?php echo htmlspecialchars($summary, ENT_QUOTES, 'UTF-8'); ?>
                </li>

            <?php endforeach; ?>

        </ul>

        <p>
            <strong>
                Total study time:
                <?php echo formatDuration($totalWeeks); ?>
            </strong>
        </p>

    </section>

    <!-- Resources -->

    <section class="section resource-section" id="resources">

        <div class="container">

            <div class="section-heading">

                <div>
                    <p class="eyebrow">YOUR STUDY TOOLKIT</p>
                    <h2>Resources for every learner</h2>
                </div>

                <p class="heading-note">
                    Helpful starting points for your next study session.
                </p>

            </div>

            <div class="resource-layout">

                <div class="resource-grid">

                    <article class="resource-card">

                        <span class="resource-icon purple">▤</span>

                        <h3>Lecture notes</h3>

                        <p>
                            Organized notes and summaries to review important concepts.
                        </p>

                        <a href="https://www.khanacademy.org/" target="_blank" rel="noopener">
                            Browse learning lessons ↗
                        </a>

                    </article>

                    <article class="resource-card">

                        <span class="resource-icon yellow">⌘</span>

                        <h3>Practice &amp; quizzes</h3>

                        <p>
                            Test your understanding and identify topics to revise.
                        </p>

                        <a href="https://www.open.edu/openlearn/" target="_blank" rel="noopener">
                            Explore free courses ↗
                        </a>

                    </article>

                    <article class="resource-card">

                        <span class="resource-icon mint">▧</span>

                        <h3>Research library</h3>

                        <p>
                            Find reliable information and develop good research habits.
                        </p>

                        <a href="https://scholar.google.com/" target="_blank" rel="noopener">
                            Visit Google Scholar ↗
                        </a>

                    </article>

                    <article class="resource-card">

                        <span class="resource-icon pink">◎</span>

                        <h3>Creative learning</h3>

                        <p>
                            Use visual explanations and creative projects to learn by doing.
                        </p>

                        <a href="https://www.youtube.com/education" target="_blank" rel="noopener">
                            Watch educational videos ↗
                        </a>

                    </article>

                </div>

                <aside class="sidebar">

                    <div class="side-panel">

                        <p class="eyebrow">STUDENT NOTICEBOARD</p>

                        <h3>What's happening?</h3>

                        <div class="notice">

                            <span class="notice-date">01 DEC</span>

                            <p>
                                <strong>Weekly study plan</strong>
                                <br>
                                <small>Set one achievable goal for this week.</small>
                            </p>

                        </div>

                        <div class="notice">

                            <span class="notice-date">05 DEC</span>

                            <p>
                                <strong>Revision reminder</strong>
                                <br>
                                <small>Review your notes before starting a new topic.</small>
                            </p>

                        </div>

                        <div class="notice">

                            <span class="notice-date">10 DEC</span>

                            <p>
                                <strong>Digital skills focus</strong>
                                <br>
                                <small>Explore a new tool and practise using it.</small>
                            </p>

                        </div>

                    </div>

                    <div class="quote-panel">

                        <span>“</span>

                        <p>
                            Education is not the filling of a pail,
                            but the lighting of a fire.
                        </p>

                        <small>— William Butler Yeats</small>

                    </div>

                </aside>

            </div>

        </div>

    </section>

    <!-- Multimedia -->

    <section class="section container" id="tutorials">

        <div class="section-heading">

            <div>
                <p class="eyebrow">WATCH, LISTEN, LEARN</p>
                <h2>Multimedia learning corner</h2>
            </div>

            <p class="heading-note">
                Use the controls to play the sample media.
            </p>

        </div>

        <div class="media-grid">

            <article class="media-card video-card">

                <div class="media-title">

                    <span class="media-symbol">▶</span>

                    <div>
                        <h3>Video learning</h3>
                        <p>A short nature video sample</p>
                    </div>

                </div>

                <video
                    controls
                    preload="metadata"
                    poster="https://images.unsplash.com/photo-1470770841072-f978cf4d019e?auto=format&fit=crop&w=1000&q=80"
                >

                    <source
                        src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4"
                        type="video/mp4"
                    >

                    Your browser does not support the video element.

                </video>

                <p class="media-caption">
                    Replace this sample with a lesson video relevant to your subject.
                </p>

            </article>

            <article class="media-card audio-card">

                <div class="media-title">

                    <span class="media-symbol audio-symbol">♫</span>

                    <div>
                        <h3>Audio learning</h3>
                        <p>Listen to the sample audio</p>
                    </div>

                </div>

                <div class="audio-art">

                    <span>♫</span>

                    <div>
                        <strong>Learning break</strong>
                        <small>Audio sample · Use the player below</small>
                    </div>

                </div>

                <audio controls preload="metadata">

                    <source
                        src="https://www.w3schools.com/html/horse.mp3"
                        type="audio/mpeg"
                    >

                    Your browser does not support the audio element.

                </audio>

                <p class="media-caption">
                    You can replace this sample with a recorded lecture or language practice audio.
                </p>

            </article>

        </div>

    </section>

    <!-- About -->

    <section class="study-banner" id="about">

        <div class="container banner-inner">

            <div>

                <p class="eyebrow">A LITTLE PROGRESS ADDS UP</p>

                <h2>Make today a good day to learn.</h2>

                <p>
                    Stay curious, ask questions and celebrate every new thing you understand.
                </p>

            </div>

            <a class="button button-light" href="#home">
                Back to top ↑
            </a>

        </div>

    </section>

</main>

<!-- Footer -->

<footer class="site-footer">

    <div class="container footer-grid">

        <div>

            <a class="brand footer-brand" href="#home">

                <span class="brand-mark">E</span>

                <span>
                    Edu<span class="brand-accent">Nest</span>
                    <small>STUDENT LEARNING HUB</small>
                </span>

            </a>

            <p class="footer-description">
                A welcoming space to discover, practise and grow.
            </p>

        </div>

        <div>

            <h3>Explore</h3>

            <a href="#courses">Learning paths</a>
            <a href="#resources">Study resources</a>
            <a href="#tutorials">Multimedia</a>

        </div>

        <div>

            <h3>Useful links</h3>

            <a href="https://www.khanacademy.org/" target="_blank" rel="noopener">
                Khan Academy
            </a>

            <a href="https://scholar.google.com/" target="_blank" rel="noopener">
                Google Scholar
            </a>

            <a href="https://www.open.edu/openlearn/" target="_blank" rel="noopener">
                OpenLearn
            </a>

        </div>

        <div>

            <h3>Keep in touch</h3>

            <p class="footer-small">
                Keep exploring and make learning a daily habit.
            </p>

            <a href="mailto:hello@example.com">
                hello@example.com
            </a>

        </div>

    </div>

    <div class="container footer-bottom">

        <span>© 2026 EduNest Student Learning Hub</span>

        <span>Made for curious minds ✦</span>

    </div>

</footer>

</body>
</html>
