<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WeeklyReport extends Model
{
    use HasFactory;

    protected $table = 'weekly_reports';

    protected $primaryKey = 'report_id';

    public $timestamps = false; 

    protected $fillable = [
        'student_id',
        'student_name',
        'student_number',
        'training_organization',
        'report_number',
        'report_date',
        'supervisor',
        'head_of_department',
    ];
}
