<?php

// Function 1: Format a duration correctly.
function formatDuration($weeks) {
    return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

// Function 2: Return courses matching a particular level.
function getCoursesByLevel($courses, $level) {
    return array_filter(
        $courses,
        fn($course) => $course["category"]["Level"] === $level
    );
}

// Function 3: Build a list of course titles and durations.
function getCourseSummaries($courses) {
    return array_map(
        fn($course) => $course["title"] . " (" .
            formatDuration((int) $course["category"]["Length"]) . ")",
        $courses
    );
}

// Function 4: Add the duration of all courses.
function getTotalWeeks($courses) {
    return array_reduce(
        $courses,
        fn($total, $course) =>
            $total + (int) $course["category"]["Length"],
        0
    );
}
