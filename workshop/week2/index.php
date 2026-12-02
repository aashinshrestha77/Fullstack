
<?php
require_once 'functions.php';

$featuredCourses = [
    [
        "title" => "Web Development",
        "description" => "Learn how to create websites using HTML and CSS.",
        "image" => "web.jpg",
        "alt" => "Web development learning",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],
    [
        "title" => "Cybersecurity",
        "description" => "Learn about online security and cyber threats.",
        "image" => "cyber.jpg",
        "alt" => "Cybersecurity learning",
        "category" => [
            "Level" => "Beginner",
            "Length" => "8 weeks"
        ]
    ],
    [
        "title" => "Programming",
        "description" => "Develop programming skills and learn coding basics.",
        "image" => "programming.jpg",
        "alt" => "Programming learning",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "7 weeks"
        ]
    ]
];

// Filter beginner courses
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

// Create course summaries
$courseSummaries = getCourseSummaries($featuredCourses);

// Calculate total study time
$totalWeeks = getTotalWeeks($featuredCourses);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learn With Ash</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <nav>
        <a href="#home" class="logo">Learn With Ash</a>

        <ul class="nav-links">
            <li><a href="#courses">Courses</a></li>
            <li><a href="#resources">Resources</a></li>
            <li><a href="#media">Media</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
    </nav>
</header>

<main>

    <div class="content">

        <!-- Welcome Section -->
        <section id="home" class="hero">
            <div class="hero-text">
                <p>Learning platform made by student for student</p>
                <h1>Learn With Ash</h1>
                <p>Learn through practical knowledge and get useful educational resources.</p>
                <a href="#courses" class="button">Explore Courses</a>
            </div>

            <figure>
                <img src="image.jpg" alt="Learning through practical examples">
                <figcaption>Learning through practical examples</figcaption>
            </figure>
        </section>

        <!-- Courses -->
        <section id="courses">
            <h2>Available Courses</h2>

            <div class="courses">

                <?php foreach ($featuredCourses as $course): ?>

                    <article>
                        <img src="<?= $course["image"] ?>"
                             alt="<?= $course["alt"] ?>">

                        <h3><?= $course["title"] ?></h3>

                        <p><?= $course["description"] ?></p>

                        <p>Level: <?= $course["category"]["Level"] ?></p>

                        <p>Length: <?= $course["category"]["Length"] ?></p>
                    </article>

                <?php endforeach; ?>

            </div>
        </section>

        <!-- Beginner Courses -->
        <section id="beginner">
            <h2>Beginner Courses</h2>

            <div class="courses">

                <?php foreach ($beginnerCourses as $course): ?>

                    <article>
                        <h3><?= $course["title"] ?></h3>
                        <p><?= $course["description"] ?></p>
                        <p>Level: <?= $course["category"]["Level"] ?></p>
                        <p>Length: <?= $course["category"]["Length"] ?></p>
                    </article>

                <?php endforeach; ?>

            </div>
        </section>

        <!-- Course at a Glance -->
        <section id="course-glance">
            <h2>Course at a Glance</h2>

            <ul>
                <?php foreach ($courseSummaries as $summary): ?>
                    <li><?= $summary ?></li>
                <?php endforeach; ?>
            </ul>

            <p>Total study time: <?= $totalWeeks ?> weeks</p>
        </section>

        <!-- Resources -->
        <section id="resources">
            <h2>Study Resources</h2>

            <ul>
                <li>
                    <a href="https://www.w3schools.com/python/">Python Tutorials</a>
                </li>
                <li>
                    <a href="https://www.w3schools.com/cybersecurity/">Cybersecurity Tutorials</a>
                </li>
                <li>
                    <a href="https://www.w3schools.com/">Study Materials</a>
                </li>
            </ul>

            <img src="images.jpg" alt="Study resources">
        </section>

        <!-- Multimedia -->
        <section id="media">
            <h2>Learning Media</h2>

            <h3>Video Tutorial</h3>
            <video controls>
                <source src="video.mp4" type="video/mp4">
            </video>

            <h3>Audio Tutorial</h3>
            <audio controls>
                <source src="audio.mp3" type="audio/mpeg">
            </audio>
        </section>

    </div>

    <!-- Sidebar -->
    <aside>
        <h2>About</h2>
        <p>Learn With Ash provides useful learning materials and environment for students.</p>

        <h3>Study Group</h3>
        <p>We also provide study groups to students who are interested in learning with others.</p>

        <p>How to enter a study group?</p>

        <ul>
            <li>Fix your timing and which course you want to take.</li>
            <li>Mail us at learnwithash@gmail.com</li>
            <li>After we receive your mail, we will get in touch with you.</li>
            <li>Lastly, we will confirm your schedule.</li>
        </ul>

        <h3>Announcements</h3>
        <p>There will be monthly quizzes for all the enrolled students.</p>
        <p>Any new information or notice will be posted on the website itself.</p>
    </aside>

</main>

<footer id="contact">
    Learn With Ash | 2603726 | Week 2 Workshop
</footer>

</body>
</html>
