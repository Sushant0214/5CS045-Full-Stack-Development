<?php

function formatDuration(int $weeks): string
{
    return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

function getCoursesByLevel(array $courses, string $level): array
{
    return array_values(array_filter(
        $courses,
        fn($course) => ($course["level"] ?? "") === $level
    ));
}

function getCourseSummaries(array $courses): array
{
    return array_map(
        function ($course) {
            $title = $course["title"] ?? "";
            $weeks = (int) ($course["length"] ?? 0);
            $duration = formatDuration($weeks);
            return "{$title} ({$duration})";
        },
        $courses
    );
}

function getTotalWeeks(array $courses): int
{
    return array_reduce(
        $courses,
        fn($total, $course) => $total + (int) ($course["length"] ?? 0),
        0
    );
}