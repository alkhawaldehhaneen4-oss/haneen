<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
   

    public function graduation()
    {
        return view('graduation.index');
    }

    public function projectData()
    {
        return view('graduation.project-data');
    }

    public function projectAgreement()
    {
        return view('graduation.project-agreement');
    }

    public function projectMeeting()
    {
        return view('graduation.project-meeting');
    }

    public function projectProposal()
    {
        return view('graduation.project-proposal');
    }

    

    public function storeProjectProposal(Request $request)
    {
        DB::table('project_proposals')->insert([
            'student_id'           => auth()->id(),
            'project_title'        => $request->title,
            'project_description'  => $request->description,
            'project_objectives'   => $request->objectives,
            'project_requirements' => $request->requirements,
            'created_at'           => now(),
        ]);

        return back()->with('success', 'تم حفظ مقترح المشروع بنجاح');
    }

    

    public function storeProjectData(Request $request)
    {
        $projectId = DB::table('graduation_projects')->insertGetId([
            'project_title'        => $request->project_name,
            'project_description'  => $request->project_description,
            'project_objectives'   => $request->project_objectives,
            'project_requirements' => $request->project_requirements,
            'created_at'           => now(),
        ]);

        
        for ($i = 1; $i <= 3; $i++) {
            if ($request->{"student{$i}_name"}) {
                DB::table('graduation_project_students')->insert([
                    'project_id'    => $projectId,
                    'student_name'  => $request->{"student{$i}_name"},
                    'student_email' => $request->{"student{$i}_email"},
                    'student_order' => $i,
                    'created_at'    => now(),
                ]);
            }
        }

        
        DB::table('graduation_project_supervisors')->insert([
            'project_id'       => $projectId,
            'supervisor_name'  => $request->supervisor_name,
            'supervisor_email' => $request->supervisor_email,
            'created_at'       => now(),
        ]);

        return back()->with('success', 'تم حفظ بيانات مشروع التخرج');
    }

    

    public function storeProjectAgreement(Request $request)
    {
        $agreementId = DB::table('project_agreements')->insertGetId([
            'project_title'    => $request->project_title,
            'supervisor_name'  => $request->supervisor,
            'supervisor_email' => $request->supervisor_email,
            'meeting_time'     => $request->meeting_time,
            'meeting_day'      => $request->meeting_day,
            'created_at'       => now(),
        ]);

        for ($i = 1; $i <= 3; $i++) {
            if ($request->{"s{$i}_name"}) {
                DB::table('project_agreement_students')->insert([
                    'agreement_id'    => $agreementId,
                    'student_name'    => $request->{"s{$i}_name"},
                    'student_faculty' => $request->{"s{$i}_faculty"},
                    'student_major'   => $request->{"s{$i}_major"},
                    'student_email'   => $request->{"s{$i}_email"},
                    'student_order'   => $i,
                    'created_at'      => now(),
                ]);
            }
        }

        return back()->with('success', 'تم حفظ اتفاقية المشروع');
    }

 

    public function storeProjectMeeting(Request $request)
    {
        $meetingId = DB::table('project_meetings')->insertGetId([
            'project_title'            => $request->project_title,
            'meeting_number'          => $request->meeting_number,
            'meeting_date'            => $request->meeting_date,
            'tasks_completed_percent' => $request->tasks_percent,
            'supervisor'              => $request->supervisor,
            'head_of_department'      => $request->head_of_department,
            'created_at'              => now(),
        ]);

        for ($i = 1; $i <= 4; $i++) {
            if ($request->{"completed_$i"}) {
                DB::table('meeting_accomplished_tasks')->insert([
                    'meeting_id'       => $meetingId,
                    'task_description' => $request->{"completed_$i"},
                    'task_order'       => $i,
                    'created_at'       => now(),
                ]);
            }
        }

        for ($i = 1; $i <= 4; $i++) {
            if ($request->{"next_$i"}) {
                DB::table('meeting_expected_tasks')->insert([
                    'meeting_id'       => $meetingId,
                    'task_description' => $request->{"next_$i"},
                    'task_order'       => $i,
                    'created_at'       => now(),
                ]);
            }
        }

        return back()->with('success', 'تم حفظ محضر الاجتماع');
    }

   

    public function training()
    {
        return view('training.index');
    }

    public function trainingPlan()
    {
        return view('training.plan');
    }

    public function weeklyReport()
    {
        return view('training.weekly-report');
    }

    public function storeWeeklyReport(Request $request)
    {
        $reportId = DB::table('weekly_reports')->insertGetId([
            'student_id'            => auth()->id(),
            'student_name'          => $request->student_name,
            'student_number'        => $request->student_number,
            'training_organization' => $request->training_organization,
            'report_number'         => $request->report_number,
            'report_date'           => $request->report_date,
            'supervisor'            => $request->supervisor,
            'head_of_department'    => $request->head_of_department,
            'created_at'            => now(),
        ]);

        for ($i = 1; $i <= 7; $i++) {
            if ($request->{"task_$i"}) {
                DB::table('training_tasks')->insert([
                    'report_id'        => $reportId,
                    'task_description' => $request->{"task_$i"},
                    'task_order'       => $i,
                    'created_at'       => now(),
                ]);
            }
        }

        return back()->with('success', 'تم حفظ التقرير الأسبوعي');
    }

    

    public function absence()
    {
        return view('lectures.absence');
    }

    public function freeCourse()
    {
        return view('lectures.free-course');
    }

    public function gradeReview()
    {
        return view('lectures.grade-review');
    }

   

    public function storeAbsence(Request $request)
    {
        $path = null;

        if ($request->hasFile('attachment')) {
            $path = $request->file('attachment')->store('absences', 'public');
        }

        DB::table('absences')->insert([
            'student_id'  => auth()->id(),
            'day'         => $request->day,
            'date'        => $request->date,
            'reason'      => $request->reason,
            'doctor_name' => $request->doctor_name,
            'attachment'  => $path,
            'created_at'  => now(),
        ]);

        return back()->with('success', 'تم إرسال طلب الاعتذار');
    }

   

    public function storeFreeCourse(Request $request)
    {
        DB::table('free_courses')->insert([
            'student_id'        => auth()->id(),
            'student_name'      => $request->student_name,
            'student_number'    => $request->student_number,
            'college'           => $request->college,
            'major'             => $request->major,
            'course_name'       => $request->course_name,
            'course_number'     => $request->course_number,
            'section_number'    => $request->section_number,
            'course_weight'     => $request->course_weight,
            'date'              => $request->date,
            'advisor_name'      => $request->advisor_name,
            'head_of_department'=> $request->head_of_department,
            'created_at'        => now(),
        ]);

        return back()->with('success', 'تم إرسال طلب المادة الحرة');
    }

 
    public function storeGradeReview(Request $request)
    {
        DB::table('grade_reviews')->insert([
            'student_id'     => auth()->id(),
            'semester'       => $request->semester,
            'academic_year'  => $request->academic_year,
            'course_name'    => $request->course_name,
            'course_no'      => $request->course_no,
            'section_no'     => $request->section_no,
            'before_mark'    => $request->before_mark,
            'before_details' => json_encode($request->only([
                'b_first','b_second','b_participation','b_final','b_total_num','b_total_text'
            ])),
            'after_details'  => json_encode($request->only([
                'a_first','a_second','a_participation','a_final','a_total_num','a_total_text'
            ])),
            'reason'         => $request->reason,
            'teacher_name'   => $request->teacher_name,
            'created_at'     => now(),
        ]);

        return back()->with('success', 'تم إرسال طلب مراجعة العلامة');
    }
}
