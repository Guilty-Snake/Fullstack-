<?php
require_once 'functions.php';
require_once 'functions.php'; // test: no "already defined" error; remove after testing

$featuredCourses = [
	[
		"title" => "Cybersecurity Fundamentals",
		"description" => "Start here: core security terms, threats, and basic defences explained step by step.",
		"image" => "https://www.paubox.com/hubfs/What%20is%20cybersecurity%20architecture.jpg",
		"alt" => "Cybersecurity fundamentals illustration",
		"category" => ["Level" => "Beginner", "Length" => "4 weeks"]
	],
	[
		"title" => "Cybersecurity Architecture",
		"description" => "This course is designed for anyone interested in gaining a solid understanding of cybersecurity. It covers fundamental topics such as the five security principles, the CIA triad, Identity and Access Management (IAM), endpoint security, and key security domains.",
		"image" => "https://www.paubox.com/hubfs/What%20is%20cybersecurity%20architecture.jpg",
		"alt" => "Diagram of cybersecurity architecture",
		"category" => ["Level" => "Advanced", "Length" => "8 weeks"]
	],
	[
		"title" => "Computer Networking",
		"description" => "A full overview of computer networking, from the fundamentals of modern protocols to the cloud, practical applications and network troubleshooting.",
		"image" => "https://miro.medium.com/1*Ol-yNPJzAYh7Kyh-Xubwxg.jpeg",
		"alt" => "Computer networking illustration",
		"category" => ["Level" => "Intermediate", "Length" => "6 weeks"]
	],
	[
		"title" => "Fullstack Development",
		"description" => "Learn the essentials of modern web development, starting with interactive frontend pages using HTML, CSS, and JavaScript.",
		"image" => "https://media.geeksforgeeks.org/wp-content/cdn-uploads/20190626123927/untitlsssssed.png",
		"alt" => "Fullstack development illustration",
		"category" => ["Level" => "Advanced", "Length" => "10 weeks"]
	]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks      = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Guilty Snake</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
	<header class="header">
		<h1>Guilty Snake</h1>
		<nav>
			<ul>
				<li><a href="#courses">Courses</a></li>
				<li><a href="#resources">Resources</a></li>
				<li><a href="#about">About</a></li>
				<li><a href="#contacts">Contacts</a></li>
			</ul>
		</nav>
	</header>
	<section class="hero">
		<h2>Learn at your own pace</h2>
		<p>Free learning modules with walkthrough video and audio related to cybersecurity.</p>
		<a class="button" href="#courses">Browse Courses</a>
	</section>
	<main>
		<div class="content">

			<section id="courses">
				<h2>Featured Courses</h2>
				<div class="course-grid">
					<?php foreach ($featuredCourses as $course): ?>
					<article class="card">
						<img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
						<h3><?= $course["title"] ?></h3>
						<p><?= $course["description"] ?></p>
						<span class="category"><?= $course["category"]["Level"] ?></span>
					</article>
					<?php endforeach; ?>
				</div>
			</section>

			<section id="beginner">
				<h2>Beginner Courses</h2>
				<div class="course-grid">
					<?php foreach ($beginnerCourses as $course): ?>
					<article class="card">
						<img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
						<h3><?= $course["title"] ?></h3>
						<p><?= $course["description"] ?></p>
						<span class="category"><?= $course["category"]["Level"] ?></span>
					</article>
					<?php endforeach; ?>
				</div>
			</section>

			<section id="glance">
				<h2>Course at a glance</h2>
				<ul>
					<?php foreach ($courseSummaries as $summary): ?>
					<li><?= $summary ?></li>
					<?php endforeach; ?>
				</ul>
				<p>Total study time: <?= formatDuration($totalWeeks) ?></p>
			</section>

			<section id="resources">
				<h2>Multimedia Resources</h2>
				<div class="media">
					<figure>
						<img src="https://www.getastra.com/cdn-cgi/image/quality=80,format=auto,onerror=redirect,metadata=none/https://cdn-blog.getastra.com/2026/03/086a4025-image.png" alt="Cybercrime statistics">
						<figcaption>Cybercrime statistics 2026</figcaption>
					</figure>
					<article>
						<h3>Video Lesson</h3>
						<p>Watch a short introduction to the topic.</p>
						<video controls>
							<source src="./videoplayback.mp4" type="video/mp4">
						</video>
					</article>
					<article>
						<h3>Audio Notes</h3>
						<p>Listen to a summary while you study.</p>
						<audio controls>
							<source src="./audio.mp3" type="audio/mpeg">
						</audio>
					</article>
				</div>
			</section>

		</div>

		<aside id="notice">
			<h3>Notice Board 📢</h3>
			<p>New learning module Cybersecurity Fundamentals has been added along with step by step tutorial videos.</p>
		</aside>
	</main>

	<footer>
		<section id="about">
			<h3>About</h3>
			<p>Guilty Snake provides free learning resources including videos on related topics to cybersecurity fundamentals.</p>
		</section>
		<section id="contacts">
			<h3>Contacts</h3>
			<p>Email: guiltysnake0@gmail.com</p>
		</section>
	</footer>
</body>
</html>