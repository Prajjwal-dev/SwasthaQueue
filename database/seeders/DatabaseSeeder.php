<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Department;
use App\Models\User;
use App\Models\Doctor;
use App\Models\Schedule;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            ['name' => 'Cardiology',                'icon' => '❤️',    'description' => 'Heart and cardiovascular system care'],
            ['name' => 'Neurology',                 'icon' => '🧠',    'description' => 'Brain, spine and nervous system disorders'],
            ['name' => 'Orthopedics',               'icon' => '🦴',    'description' => 'Bones, joints, fractures and musculoskeletal system'],
            ['name' => 'General Medicine',          'icon' => '🩺',    'description' => 'Primary diagnosis and non-surgical treatment'],
            ['name' => 'General Surgery',           'icon' => '🔪',    'description' => 'Surgical procedures and operations'],
            ['name' => 'Pediatrics',                'icon' => '👶',    'description' => 'Medical care for infants, children and adolescents'],
            ['name' => 'Gynecology & Obstetrics',   'icon' => '🤱',    'description' => 'Women\'s reproductive health and pregnancy care'],
            ['name' => 'Dermatology',               'icon' => '🧴',    'description' => 'Skin, hair and nail disorders'],
            ['name' => 'ENT (Otolaryngology)',       'icon' => '👂',    'description' => 'Ear, nose, throat and head-neck conditions'],
            ['name' => 'Psychiatry',                'icon' => '🧘',    'description' => 'Mental health and behavioral disorders'],
            ['name' => 'Radiology',                 'icon' => '🩻',    'description' => 'Medical imaging and diagnostics (X-ray, MRI, CT scan)'],
            ['name' => 'Oncology',                  'icon' => '🎗️',   'description' => 'Cancer diagnosis and treatment'],
            ['name' => 'Urology',                   'icon' => '🚻',    'description' => 'Urinary tract and male reproductive system'],
            ['name' => 'Gastroenterology',          'icon' => '🍽️',   'description' => 'Digestive system (stomach, liver, intestines)'],
            ['name' => 'Pulmonology',               'icon' => '🫁',    'description' => 'Lungs and respiratory system diseases'],
            ['name' => 'Nephrology',                'icon' => '🫘',    'description' => 'Kidney-related disorders and treatment'],
            ['name' => 'Endocrinology',             'icon' => '🧬',    'description' => 'Hormones, diabetes and metabolic disorders'],
            ['name' => 'Emergency Medicine',        'icon' => '🚑',    'description' => 'Critical and life-threatening emergency care'],
            ['name' => 'Dentistry',                 'icon' => '🦷',    'description' => 'Oral and dental health care'],
            ['name' => 'Ophthalmology',             'icon' => '👁️',   'description' => 'Eye care and vision treatment'],
            ['name' => 'Anesthesiology',            'icon' => '💉',    'description' => 'Pain control and anesthesia during surgery'],
            ['name' => 'Pathology',                 'icon' => '🔬',    'description' => 'Disease diagnosis through lab testing'],
            ['name' => 'Physiotherapy',             'icon' => '🏃',    'description' => 'Rehabilitation and physical recovery'],
            ['name' => 'ICU (Intensive Care Unit)', 'icon' => '🛏️',   'description' => 'Critical care for severe patients'],
            ['name' => 'NICU',                      'icon' => '🍼',    'description' => 'Intensive care for newborn babies'],
            ['name' => 'Cardiac Surgery',           'icon' => '❤️‍🩹', 'description' => 'Heart surgeries and operations'],
        ];

        $deptModels = [];
        foreach ($departments as $dept) {
            $deptModels[$dept['name']] = Department::create($dept);
        }

        // Admin
        User::create([
            'name'     => 'Admin User',
            'email'    => 'admin@gmail.com',
            'phone'    => '9800000000',
            'password' => Hash::make('password123'),
            'role'     => 'admin',
        ]);

        // Patient
        User::create([
            'name'     => 'Ram Bahadur Thapa',
            'email'    => 'patient@gmail.com',
            'phone'    => '9841234567',
            'password' => Hash::make('password123'),
            'role'     => 'patient',
        ]);

        // Doctors — 2 per department, all @gmail.com
        $doctorsByDept = [
            'Cardiology' => [
                ['Dr. Ramesh Sharma',        'ramesh.sharma@gmail.com',        'Senior Cardiologist'],
                ['Dr. Binita Rajbhandari',   'binita.rajbhandari@gmail.com',   'Interventional Cardiologist'],
            ],
            'Neurology' => [
                ['Dr. Suresh Bhattarai',     'suresh.bhattarai@gmail.com',     'Senior Neurologist'],
                ['Dr. Sushila Thapa',        'sushila.thapa@gmail.com',        'Neurology Specialist'],
            ],
            'Orthopedics' => [
                ['Dr. Bikash Karki',         'bikash.karki@gmail.com',         'Orthopedic Surgeon'],
                ['Dr. Nabin Pradhan',        'nabin.pradhan@gmail.com',        'Joint Replacement Specialist'],
            ],
            'General Medicine' => [
                ['Dr. Dinesh Koirala',       'dinesh.koirala@gmail.com',       'General Physician'],
                ['Dr. Puja Shrestha',        'puja.shrestha@gmail.com',        'Internal Medicine Specialist'],
            ],
            'General Surgery' => [
                ['Dr. Arun Joshi',           'arun.joshi@gmail.com',           'General Surgeon'],
                ['Dr. Deepak Adhikari',      'deepak.adhikari@gmail.com',      'Laparoscopic Surgeon'],
            ],
            'Pediatrics' => [
                ['Dr. Anita Rai',            'anita.rai@gmail.com',            'Senior Pediatrician'],
                ['Dr. Roshan Gurung',        'roshan.gurung@gmail.com',        'Child Health Specialist'],
            ],
            'Gynecology & Obstetrics' => [
                ['Dr. Sunita Maharjan',      'sunita.maharjan@gmail.com',      'Senior Gynecologist'],
                ['Dr. Sabina Magar',         'sabina.magar@gmail.com',         'Obstetrics Specialist'],
            ],
            'Dermatology' => [
                ['Dr. Prakash Pandey',       'prakash.pandey@gmail.com',       'Dermatologist'],
                ['Dr. Rupa Lama',            'rupa.lama@gmail.com',            'Cosmetic Dermatologist'],
            ],
            'ENT (Otolaryngology)' => [
                ['Dr. Rajesh Basnet',        'rajesh.basnet@gmail.com',        'ENT Specialist'],
                ['Dr. Kamala Tamang',        'kamala.tamang@gmail.com',        'Head & Neck Surgeon'],
            ],
            'Psychiatry' => [
                ['Dr. Sanjay Manandhar',     'sanjay.manandhar@gmail.com',     'Senior Psychiatrist'],
                ['Dr. Asha Limbu',           'asha.limbu@gmail.com',           'Mental Health Specialist'],
            ],
            'Radiology' => [
                ['Dr. Manoj Poudel',         'manoj.poudel@gmail.com',         'Radiologist'],
                ['Dr. Gita Bhandari',        'gita.bhandari@gmail.com',        'Diagnostic Imaging Specialist'],
            ],
            'Oncology' => [
                ['Dr. Nabin Shrestha',       'nabin.shrestha@gmail.com',       'Medical Oncologist'],
                ['Dr. Priya Khanal',         'priya.khanal@gmail.com',         'Radiation Oncologist'],
            ],
            'Urology' => [
                ['Dr. Santosh Oli',          'santosh.oli@gmail.com',          'Urologist'],
                ['Dr. Bibek Chaudhary',      'bibek.chaudhary@gmail.com',      'Uro-Oncology Specialist'],
            ],
            'Gastroenterology' => [
                ['Dr. Niroj Regmi',          'niroj.regmi@gmail.com',          'Gastroenterologist'],
                ['Dr. Sarita Dhakal',        'sarita.dhakal@gmail.com',        'Hepatology Specialist'],
            ],
            'Pulmonology' => [
                ['Dr. Prabin Kc',            'prabin.kc@gmail.com',            'Pulmonologist'],
                ['Dr. Mina Pokhrel',         'mina.pokhrel@gmail.com',         'Respiratory Medicine Specialist'],
            ],
            'Nephrology' => [
                ['Dr. Binita Lama',          'binita.lama@gmail.com',          'Nephrologist'],
                ['Dr. Santosh Tiwari',       'santosh.tiwari@gmail.com',       'Kidney Transplant Specialist'],
            ],
            'Endocrinology' => [
                ['Dr. Rajani Ghimire',       'rajani.ghimire@gmail.com',       'Endocrinologist'],
                ['Dr. Sujan Acharya',        'sujan.acharya@gmail.com',        'Diabetes & Metabolism Specialist'],
            ],
            'Emergency Medicine' => [
                ['Dr. Priya Maharjan',       'priya.maharjan@gmail.com',       'Emergency Medicine Physician'],
                ['Dr. Dipesh Hamal',         'dipesh.hamal@gmail.com',         'Trauma & Emergency Specialist'],
            ],
            'Dentistry' => [
                ['Dr. Niroj Pandey',         'niroj.pandey@gmail.com',         'General Dentist'],
                ['Dr. Sita Gautam',          'sita.gautam@gmail.com',          'Orthodontist'],
            ],
            'Ophthalmology' => [
                ['Dr. Mina Poudel',          'mina.poudel@gmail.com',          'Ophthalmologist'],
                ['Dr. Sandesh Dahal',        'sandesh.dahal@gmail.com',        'Retina Specialist'],
            ],
            'Anesthesiology' => [
                ['Dr. Kamal Thapa',          'kamal.thapa@gmail.com',          'Senior Anesthesiologist'],
                ['Dr. Nisha Upreti',         'nisha.upreti@gmail.com',         'Pain Management Specialist'],
            ],
            'Pathology' => [
                ['Dr. Sabina Karmacharya',   'sabina.karmacharya@gmail.com',   'Clinical Pathologist'],
                ['Dr. Bishnu Aryal',         'bishnu.aryal@gmail.com',         'Histopathology Specialist'],
            ],
            'Physiotherapy' => [
                ['Dr. Suman Rana',           'suman.rana@gmail.com',           'Senior Physiotherapist'],
                ['Dr. Kabita Bista',         'kabita.bista@gmail.com',         'Sports Rehabilitation Specialist'],
            ],
            'ICU (Intensive Care Unit)' => [
                ['Dr. Ashok Subedi',         'ashok.subedi@gmail.com',         'Intensivist / Critical Care'],
                ['Dr. Nirmala KC',           'nirmala.kc@gmail.com',           'ICU Specialist'],
            ],
            'NICU' => [
                ['Dr. Laxmi Shrestha',       'laxmi.shrestha@gmail.com',       'Neonatologist'],
                ['Dr. Puspa Adhikari',       'puspa.adhikari@gmail.com',       'NICU Specialist'],
            ],
            'Cardiac Surgery' => [
                ['Dr. Govinda Panta',        'govinda.panta@gmail.com',        'Cardiac Surgeon'],
                ['Dr. Renuka Bajracharya',   'renuka.bajracharya@gmail.com',   'Cardiothoracic Surgeon'],
            ],
        ];

        $days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];

        foreach ($deptModels as $deptName => $department) {
            $doctors = $doctorsByDept[$deptName] ?? [];

            foreach ($doctors as [$name, $email, $specialization]) {
                $user = User::create([
                    'name'     => $name,
                    'email'    => $email,
                    'phone'    => '98' . rand(10000000, 99999999),
                    'password' => Hash::make('password123'),
                    'role'     => 'doctor',
                ]);

                $doctor = Doctor::create([
                    'user_id'              => $user->id,
                    'department_id'        => $department->id,
                    'specialization'       => $specialization,
                    'consultation_minutes' => [10, 15, 20][array_rand([10, 15, 20])],
                ]);

                foreach ($days as $day) {
                    Schedule::create([
                        'doctor_id'  => $doctor->id,
                        'day'        => $day,
                        'start_time' => '09:00:00',
                        'end_time'   => '17:00:00',
                        'is_active'  => true,
                    ]);
                }
            }
        }
    }
}