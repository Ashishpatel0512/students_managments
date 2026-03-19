<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\Grade;
use App\Models\Attendance;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $students = [
            ['Aarav','Shah','2024-001','12-A','2007-03-14','Male','aarav@school.edu','Ravi Shah','+91 9876543210','Active',
             ['Mathematics'=>92,'Science'=>88,'English'=>85,'History'=>79,'Computer Science'=>94], 94],
            ['Priya','Patel','2024-002','12-A','2007-07-22','Female','priya@school.edu','Meena Patel','+91 9876543211','Active',
             ['Mathematics'=>78,'Science'=>82,'English'=>91,'History'=>88,'Computer Science'=>85], 98],
            ['Arjun','Mehta','2024-003','11-A','2008-01-08','Male','arjun@school.edu','Kiran Mehta','+91 9876543212','Active',
             ['Mathematics'=>65,'Science'=>70,'English'=>72,'History'=>68,'Computer Science'=>60], 75],
            ['Sneha','Desai','2024-004','11-B','2008-05-16','Female','sneha@school.edu','Anjali Desai','+91 9876543213','Active',
             ['Mathematics'=>88,'Science'=>91,'English'=>87,'History'=>93,'Computer Science'=>90], 99],
            ['Rahul','Joshi','2024-005','10-A','2009-09-30','Male','rahul@school.edu','Suresh Joshi','+91 9876543214','On Leave',
             ['Mathematics'=>55,'Science'=>60,'English'=>58,'History'=>62,'Computer Science'=>50], 60],
            ['Kavya','Nair','2024-006','10-B','2009-11-02','Female','kavya@school.edu','Leela Nair','+91 9876543215','Active',
             ['Mathematics'=>95,'Science'=>97,'English'=>90,'History'=>92,'Computer Science'=>96], 97],
            ['Vikram','Singh','2024-007','10-A','2009-04-18','Male','vikram@school.edu','Harpreet Singh','+91 9876543216','Active',
             ['Mathematics'=>73,'Science'=>68,'English'=>80,'History'=>77,'Computer Science'=>74], 85],
            ['Ananya','Gupta','2024-008','11-A','2008-08-25','Female','ananya@school.edu','Rohit Gupta','+91 9876543217','Inactive',
             ['Mathematics'=>42,'Science'=>48,'English'=>50,'History'=>44,'Computer Science'=>40], 45],
            ['Dev','Shah','2024-009','12-A','2007-06-10','Male','dev@school.edu','Amit Shah','+91 9876543218','Active',
             ['Mathematics'=>84,'Science'=>80,'English'=>76,'History'=>83,'Computer Science'=>88], 91],
            ['Ishaan','Verma','2024-010','11-B','2008-03-20','Male','ishaan@school.edu','Sunil Verma','+91 9876543219','Active',
             ['Mathematics'=>70,'Science'=>75,'English'=>68,'History'=>72,'Computer Science'=>65], 80],
        ];

        foreach ($students as $data) {
            [$firstName,$lastName,$roll,$cls,$dob,$gender,$email,$parent,$contact,$status,$grades,$attPct] = $data;

            $student = Student::create([
                'first_name'  => $firstName,
                'last_name'   => $lastName,
                'roll_number' => $roll,
                'class'       => $cls,
                'dob'         => $dob,
                'gender'      => $gender,
                'email'       => $email,
                'parent_name' => $parent,
                'contact'     => $contact,
                'status'      => $status,
            ]);

            // Grades — Term 1
            foreach ($grades as $subject => $score) {
                Grade::create([
                    'student_id' => $student->id,
                    'subject'    => $subject,
                    'score'      => $score,
                    'term'       => 'Term 1',
                    'academic_year' => '2025-2026',
                ]);
                // Term 2 with slight variation
                Grade::create([
                    'student_id' => $student->id,
                    'subject'    => $subject,
                    'score'      => max(0, min(100, $score + rand(-5, 8))),
                    'term'       => 'Term 2',
                    'academic_year' => '2025-2026',
                ]);
            }

            // Attendance — last 60 days
            $date = Carbon::today()->subDays(60);
            while ($date <= Carbon::today()) {
                if (!$date->isWeekend()) {
                    $rand = rand(1, 100);
                    $attStatus = $rand <= $attPct ? 'Present' : ($rand <= $attPct + 5 ? 'Late' : 'Absent');
                    Attendance::create([
                        'student_id' => $student->id,
                        'date'       => $date->toDateString(),
                        'status'     => $attStatus,
                    ]);
                }
                $date->addDay();
            }
        }
    }
}
