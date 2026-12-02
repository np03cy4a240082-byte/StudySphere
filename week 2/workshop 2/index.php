<?php
require_once __DIR__ . '/function.php';

$featuredCourses = [
    [
        "title" => "Web Development",
        "description" => "Learn HTML, CSS and PHP to create modern websites.",
        "image" => "images/web-development.jpg",
        "alt" => "Laptop displaying a website design",
        "category" => [
            "Name" => "Technology",
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],
    [
        "title" => "Python Programming",
        "description" => "Learn programming fundamentals using Python.",
        "image" => "images/python.jpg",
        "alt" => "Python programming code on a computer",
        "category" => [
            "Name" => "Programming",
            "Level" => "Beginner",
            "Length" => "7 weeks"
        ]
    ],
    [
        "title" => "Study Skills",
        "description" => "Improve your focus and time management skills.",
        "image" => "images/study-skills.jpg",
        "alt" => "Notebook and stationery on a study desk",
        "category" => [
            "Name" => "Productivity",
            "Level" => "Intermediate",
            "Length" => "6 weeks"
        ]
    ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

$courseSummaries = getCourseSummaries($featuredCourses);

$totalWeeks = getTotalWeeks($featuredCourses);

$learningResources = [
    [
        "title" => "MDN Web Docs",
        "description" => "Documentation and examples for HTML, CSS and JavaScript.",
        "url" => "https://developer.mozilla.org/",
        "category" => "Documentation"
    ],
    [
        "title" => "W3Schools",
        "description" => "Beginner-friendly web development tutorials.",
        "url" => "https://www.w3schools.com/",
        "category" => "Learning Guide"
    ],
    [
        "title" => "Purdue OWL",
        "description" => "Writing and referencing support for students.",
        "url" => "https://owl.purdue.edu/",
        "category" => "Study Support"
    ]
];

$studyTips = [
    "Set a clear goal before starting your study session.",
    "Take short breaks to improve concentration.",
    "Practise regularly by creating small projects.",
    "Review your notes after every lesson."
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>StudySphere | Student Learning Platform</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<!-- HEADER -->
<header class="site-header">
    <div class="header-inner">

        <a href="#home" class="logo">StudySphere</a>

        <nav class="navigation">
            <a href="#home">Home</a>
            <a href="#courses">Courses</a>
            <a href="#resources">Resources</a>
            <a href="#about">About</a>
        </nav>


          <a href="#courses" class="header-button">
            Start Learning
        </a>

    </div>
</header>


<main>

<section class="hero" id="home">

    <div class="hero-content">

        <p class="eyebrow">LEARN • PRACTISE • GROW</p>

        <h1>Make learning a part of your everyday life.</h1>

        <p>
            Discover useful courses, explore learning materials
            and develop new skills with StudySphere.
        </p>

        <div class="hero-buttons">
            <a href="#courses" class="primary-button">
                Explore Courses
            </a>

            <a href="#resources" class="secondary-button">
                View Resources
            </a>
        </div>

        <div class="stats">
            <div>
                <strong><?= count($featuredCourses) ?>+</strong>
                <span>Courses</span>
            </div>

            <div>
                <strong><?= count($learningResources) ?>+</strong>
                <span>Resources</span>
            </div>

            <div>
                <strong><?= $totalWeeks ?></strong>
                <span>Study Weeks</span>
            </div>
        </div>

    </div>

    <div class="hero-image">
    <img src="./images/hero-study.jpg"
         alt="Student studying at a desk">
</div>

</section>

<section class="courses" id="courses">

    <div class="section-heading">
        <p class="eyebrow">CHOOSE YOUR PATH</p>
        <h2>Featured Courses</h2>
        <p>Explore subjects and discover something new to learn.</p>
    </div>

    <div class="course-grid">

        <?php foreach ($featuredCourses as $course): ?>

            <article class="course-card">

                <img src="<?= htmlspecialchars($course["image"]) ?>"
                     alt="<?= htmlspecialchars($course["alt"]) ?>">

                <div class="course-content">

                    <span class="course-tag">
                        <?= htmlspecialchars($course["category"]["Name"]) ?>
                    </span>

                    <h3>
                        <?= htmlspecialchars($course["title"]) ?>
                    </h3>

                    <p>
                        <?= htmlspecialchars($course["description"]) ?>
                    </p>

                    <p class="course-meta">
                        <?= htmlspecialchars($course["category"]["Level"]) ?>
                        ·
                        <?= formatDuration((int) $course["category"]["Length"]) ?>
                    </p>

                </div>

            </article>

        <?php endforeach; ?>

    </div>

</section>

<section class="courses">

    <div class="section-heading">
        <p class="eyebrow">START HERE</p>
        <h2>Beginner Courses</h2>
        <p>Courses selected for students who are just getting started.</p>
    </div>

    <div class="course-grid">

        <?php foreach ($beginnerCourses as $course): ?>

            <article class="course-card">

                <img src="<?= htmlspecialchars($course["image"]) ?>"
                     alt="<?= htmlspecialchars($course["alt"]) ?>">

                <div class="course-content">

                    <span class="course-tag">
                        <?= htmlspecialchars($course["category"]["Level"]) ?>
                    </span>

                    <h3>
                        <?= htmlspecialchars($course["title"]) ?>
                    </h3>

                    <p>
                        <?= htmlspecialchars($course["description"]) ?>
                    </p>

                    <p class="course-meta">
                        <?= formatDuration((int) $course["category"]["Length"]) ?>
                    </p>

                </div>

            </article>

        <?php endforeach; ?>

    </div>

</section>

<section class="resources" id="resources">

    <div class="section-heading">
        <p class="eyebrow">USEFUL MATERIALS</p>
        <h2>Learning Resources</h2>
        <p>Find helpful websites to support your studies.</p>
    </div>

    <div class="content-layout">

        <div class="resource-list">

            <?php foreach ($learningResources as $resource): ?>

                <article class="resource-card">

                    <div class="resource-icon">↗</div>

                    <div>

                        <span class="course-tag">
                            <?= htmlspecialchars($resource["category"]) ?>
                        </span>

                        <h3>
                            <?= htmlspecialchars($resource["title"]) ?>
                        </h3>

                        <p>
                            <?= htmlspecialchars($resource["description"]) ?>
                        </p>

                        <a href="<?= htmlspecialchars($resource["url"]) ?>"
                           target="_blank"
                           rel="noopener noreferrer">
                            Visit Resource
                        </a>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

        <aside class="sidebar">

            <h3>Study Tips</h3>

            <ul>

                <?php foreach ($studyTips as $tip): ?>

                    <li><?= htmlspecialchars($tip) ?></li>

                <?php endforeach; ?>

            </ul>

        </aside>

    </div>

</section>

<section class="media-section">

    <div class="section-heading">
        <p class="eyebrow">LEARN DIFFERENTLY</p>
        <h2>Explore and Practise</h2>
        <p>Build knowledge through different learning activities.</p>
    </div>

    <div class="media-grid">

        <article class="media-card">
            <div class="resource-icon">▶</div>
            <h3>Watch and Learn</h3>
            <p>Follow video lessons to understand new topics.</p>
        </article>

        <article class="media-card">
            <div class="resource-icon">✎</div>
            <h3>Make Notes</h3>
            <p>Organise important information for future revision.</p>
        </article>

        <article class="media-card">
            <div class="resource-icon">⌘</div>
            <h3>Build Projects</h3>
            <p>Practise your skills by creating small projects.</p>
        </article>

    </div>

</section>

<section class="courses">

    <div class="section-heading">
        <p class="eyebrow">YOUR LEARNING PLAN</p>
        <h2>Course at a Glance</h2>
    </div>

    <ul class="summary-list">

        <?php foreach ($courseSummaries as $summary): ?>

            <li><?= htmlspecialchars($summary) ?></li>

        <?php endforeach; ?>

    </ul>

    <p class="total-study-time">
        Total study time: <?= $totalWeeks ?> weeks
    </p>

</section>

<section class="about" id="about">

    <div class="about-content">

        <p class="eyebrow">ABOUT STUDYSPHERE</p>

        <h2>A simple space for curious learners.</h2>

        <p>
            StudySphere is a student learning platform that brings
            courses and helpful learning resources together.
            Our goal is to make learning simple, organised and enjoyable.
        </p>

        <a href="#courses" class="primary-button">
            Find a Course
        </a>

    </div>

</section>

</main>

<footer class="site-footer">

    <div class="footer-inner">

        <a href="#home" class="footer-logo">
            StudySphere
        </a>
        <div class="footer-links">
            <a href="#home">Home</a>
            <a href="#courses">Courses</a>
            <a href="#resources">Resources</a>
        </div>

        <p class="copyright">
            &copy; <?= date("Y") ?> StudySphere. Keep learning and growing.
        </p>

    </div>

</footer>

</body>
</html>

