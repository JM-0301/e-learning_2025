<?php

namespace App\Models;

enum CourseUserRole: string
{
    case LECTURER = 'lecturer';
    case STUDENT = 'student';
}
