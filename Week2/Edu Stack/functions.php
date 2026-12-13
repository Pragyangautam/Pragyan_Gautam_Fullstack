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