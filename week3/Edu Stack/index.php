<?php
// Reusable Functions
function formatDuration($weeks) {
	if ($weeks == 1) {
		return "1 week";
	}
	return $weeks . " weeks";
}

function getCoursesByLevel($courses, $level) {
	$result = [];
	foreach ($courses as $course) {
		if ($course['level'] == $level) {
			$result[] = $course;
		}
	}
	return $result;
}

function getCourseSummaries($courses) {
	$summaries = [];
	foreach ($courses as $course) {
		$summaries[] = $course['title'] . " (" . formatDuration($course['weeks']) . ")";
	}
	return $summaries;
}

function getTotalWeeks($courses) {
	$total = 0;
	foreach ($courses as $course) {
		$total = $total + $course['weeks'];
	}
	return $total;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<link rel="stylesheet" href="style.css">
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Edu Stack</title>
</head>
<body> 
	<header class="site-title">
		<nav>
			<a href="#dashboard"><img src="logo.png" alt="Edu Stack" id="logoimage"> Edu Stack</a>
			<ul>
				<li><a href="#dashboard">Dashboard</a></li>
				<li><a href="#resources">Resources</a></li>
				<li><a href="#notes">Notes</a></li>
			</ul>
		</nav>
	</header>

	<div class="videocontent"></div>

	<main>
		<section class="welcome-banner">
			<span id="hello-user">Hello User</span><br>
			<p>Let's learn something new today!</p>
		</section>

		<section class="audio-video">
			<audio controls>
				<source src="correct.mp3" type="audio/mpeg">
			</audio>
			<video width="400" height="250" controls>
				<source src="video.mp4" type="video/mp4">
				Your browser does not support video.
			</video>
		</section>

		<!-- SECTION 1: ALL COURSES -->
		<section class="your-courses">
			<h2>Your Courses</h2>

			<?php
			$courses = [
				[
					"class" => "course1",
					"name" => "Web Development",
					"image" => "web-dev-image.png",
					"alt" => "Web Development",
					"progress_id" => "web-dev-progress",
					"progress" => 70,
					"button" => "Download Certificate"
				],
				[
					"class" => "course2",
					"name" => "Starting With AI",
					"image" => "ai-course-image.jpg",
					"alt" => "Starting With AI",
					"progress_id" => "ai-progress",
					"progress" => 20,
					"button" => "Continue Learning"
				],
				[
					"class" => "course3",
					"name" => "Starting With AI V2",
					"image" => "ai-course-image.jpg",
					"alt" => "Starting With AI V2",
					"progress_id" => "ai-progress-v2",
					"progress" => 10, 
					"button" => "Continue Learning"
				]
			];

			foreach ($courses as $course) {
			?>
				<div class="<?php echo $course['class']; ?>">
					<h3><?php echo $course['name']; ?></h3>
					<img src="<?php echo $course['image']; ?>" alt="<?php echo $course['alt']; ?>">

					<div>
						<label for="<?php echo $course['progress_id']; ?>">Course Progress:</label>
						<progress id="<?php echo $course['progress_id']; ?>" max="100" value="<?php echo $course['progress']; ?>"></progress>
						<?php echo $course['progress']; ?>%
					</div>

					<button type="button">
						<?php echo $course['button']; ?>
					</button>
				</div>
			<?php
			}
			?>
		</section>

		<!-- SECTION 2: FILTERED COURSES (array_filter) -->
		<section class="filtered-courses">
			<h2>Courses Above 50% Progress</h2>

			<?php
			function checkProgress($item) {
				if ($item['progress'] > 50) {
					return true;
				}
				return false;
			}

			$filtered_array = array_filter($courses, 'checkProgress');

			foreach ($filtered_array as $course) {
			?>
				<div class="<?php echo $course['class']; ?>">
					<h3><?php echo $course['name']; ?></h3>
					<img src="<?php echo $course['image']; ?>" alt="<?php echo $course['alt']; ?>">

					<div>
						<label for="<?php echo $course['progress_id']; ?>">Course Progress:</label>
						<progress id="<?php echo $course['progress_id']; ?>" max="100" value="<?php echo $course['progress']; ?>"></progress>
						<?php echo $course['progress']; ?>%
					</div>

					<button type="button">
						<?php echo $course['button']; ?>
					</button>
				</div>
			<?php
			}
			?>
		</section>

		<!-- SECTION 3: MAPPED COURSES (array_map) -->
		<section class="mapped-courses">
			<h2>Study Courses (Using array_map)</h2>

			<?php 
			function addStudy($item) {
				$item['name'] = "Study " . $item['name'];
				return $item;
			}

			$mapped_array = array_map('addStudy', $courses);

			foreach ($mapped_array as $course) {
			?>
				<div class="<?php echo $course['class']; ?>">
					<h3><?php echo $course['name']; ?></h3>
					<img src="<?php echo $course['image']; ?>" alt="<?php echo $course['alt']; ?>">

					<div>
						<label for="<?php echo $course['progress_id']; ?>">Course Progress:</label>
						<progress id="<?php echo $course['progress_id']; ?>" max="100" value="<?php echo $course['progress']; ?>"></progress>
						<?php echo $course['progress']; ?>%
					</div>

					<button type="button">
						<?php echo $course['button']; ?>
					</button>
				</div>
			<?php
			}
			?>
		</section>

		<!-- SECTION 4: COURSE SUMMARY (array_reduce) -->
		<section class="course-summary">
			<h2>Overall Progress Summary (Using array_reduce)</h2>

			<?php
			function sumProgress($total, $item) {
				$total = $total + $item['progress'];
				return $total;
			}

			$total_progress = array_reduce($courses, 'sumProgress', 0);
			$average_progress = $total_progress / count($courses);
			?>

			<p>Total Enrolled Courses: <?php echo count($courses); ?></p>
			<p>Total Combined Progress: <?php echo $total_progress; ?>%</p>
			<p>Average Progress: <?php echo round($average_progress); ?>%</p>
		</section>

		<!-- SECTION 5: SUGGESTED COURSES (Using the 4 Reusable Functions) -->
		<section class="suggested-courses">
			<h2>Suggested Courses</h2>

			<?php
			$suggestedCourses = [
				[
					"class" => "suggested-course1",
					"title" => "Python for Data Science",
					"image" => "python-ds.png",
					"alt" => "Python for Data Science",
					"description" => "Master data analysis, Pandas, and visualization from scratch.",
					"weeks" => 6,
					"level" => "Beginner"
				],
				[
					"class" => "suggested-course2",
					"title" => "UI/UX Design Fundamentals",
					"image" => "ui-ux.png",
					"alt" => "UI/UX Design Fundamentals",
					"description" => "Learn wireframing, prototyping, and user-centered design principles.",
					"weeks" => 4,
					"level" => "Beginner"
				],
				[
					"class" => "suggested-course3",
					"title" => "Database Management & SQL",
					"image" => "sql-course.png",
					"alt" => "Database Management and SQL",
					"description" => "Build relational databases and write efficient queries for web apps.",
					"weeks" => 5,
					"level" => "Intermediate"
				]
			];

			foreach ($suggestedCourses as $item) {
			?>
				<div class="<?php echo $item['class']; ?>">
					<h3><?php echo $item['title']; ?></h3>
					<img src="<?php echo $item['image']; ?>" alt="<?php echo $item['alt']; ?>">
					<p><?php echo $item['description']; ?></p>
					<span>Duration: <?php echo formatDuration($item['weeks']); ?> | Level: <?php echo $item['level']; ?></span><br>
					<button type="button">Enroll Now</button>
				</div>
			<?php
			}
			?>

			<h3>Beginner Courses Only</h3>
			<?php
			$beginnerCourses = getCoursesByLevel($suggestedCourses, "Beginner");
			foreach ($beginnerCourses as $item) {
				echo "<p>" . $item['title'] . " - " . formatDuration($item['weeks']) . "</p>";
			}
			?>

			<h3>Course Summaries</h3>
			<ul>
				<?php
				$summaries = getCourseSummaries($suggestedCourses);
				foreach ($summaries as $line) {
					echo "<li>" . $line . "</li>";
				}
				?>
			</ul>

			<p>Total Learning Time: <?php echo formatDuration(getTotalWeeks($suggestedCourses)); ?></p>
		</section>
	</main>

	<footer>
		<p>&copy; 2026 Edu Stack. All rights reserved.</p>
	</footer>
</body>
</html>