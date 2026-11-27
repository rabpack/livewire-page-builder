<?php

namespace Elearnac\PageBuilder\Services;

use Illuminate\Support\Facades\Schema;

final class ConditionEvaluator
{
    public function courseEnrolled(int $courseId, int $userId): bool
    {
        if ($courseId < 1 || $userId < 1) {
            return false;
        }

        $model = config('page-builder.conditions.enrollment_model');
        if (! is_string($model) || ! class_exists($model)) {
            return false;
        }

        $query = $model::query();
        $userKey = (string) config('page-builder.conditions.user_key', 'user_id');
        $courseKey = (string) config('page-builder.conditions.course_key', 'course_id');

        if (! Schema::hasColumn($query->getModel()->getTable(), $userKey)
            || ! Schema::hasColumn($query->getModel()->getTable(), $courseKey)) {
            return false;
        }

        return $query->where($userKey, $userId)->where($courseKey, $courseId)->exists();
    }

    public function dateBetween(string $from, string $to): bool
    {
        $now = now();

        if ($from !== '') {
            $start = $this->parse($from);
            if ($start === null || $now->lt($start)) {
                return false;
            }
        }

        if ($to !== '') {
            $end = $this->parse($to);
            if ($end === null || $now->gt($end)) {
                return false;
            }
        }

        return true;
    }

    private function parse(string $value): ?\Carbon\CarbonInterface
    {
        try {
            if (class_exists(\Verta::class)) {
                return \Verta::parse(trim($value))->toCarbon();
            }

            return \Carbon\Carbon::parse(trim($value));
        } catch (\Throwable) {
            return null;
        }
    }
}
