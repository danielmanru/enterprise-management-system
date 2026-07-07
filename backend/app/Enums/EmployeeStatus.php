<?php

namespace App\Enums;

enum EmployeeStatus: string
{
    case PERMANENT = 'permanent';
    case CONTRACT = 'contract';
    case INTERN = 'intern';
}
