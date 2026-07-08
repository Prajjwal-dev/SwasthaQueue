<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Appointment;
use App\Models\QueuePrediction;
use App\Models\Doctor;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;

class AppointmentHistorySeeder extends Seeder
{
    public function run()
    {
        $this->command->info('🌱 Seeding appointments...');

        /*
        |----------------------------------------------------------
        | Patients
        |----------------------------------------------------------
        */
        $patientData = [
            ['Hari Prasad Koirala',   'hariprasad@gmail.com',     '9841100001'],
            ['Sita Devi Sharma',      'sitadevi@gmail.com',       '9841100002'],
            ['Bikash Adhikari',       'bikashadhikari@gmail.com', '9841100003'],
            ['Sunita Tamang',         'sunitatamang@gmail.com',   '9841100004'],
            ['Deepak Shrestha',       'deepakshrestha@gmail.com', '9841100005'],
            ['Anita Gurung',          'anitagurung@gmail.com',    '9841100006'],
            ['Rajesh Karki',          'rajeshkarki@gmail.com',    '9841100007'],
            ['Mina Poudel',           'minapoudel@gmail.com',     '9841100008'],
            ['Nabin Maharjan',        'nabinmaharjan@gmail.com',  '9841100009'],
            ['Kamala Basnet',         'kamalabasnet@gmail.com',   '9841100010'],
            ['Suresh Bhandari',       'sureshbhandari@gmail.com', '9841100011'],
            ['Puja Manandhar',        'pujamanandhar@gmail.com',  '9841100012'],
            ['Binod Chaudhary',       'binodchaudhary@gmail.com', '9841100013'],
            ['Sarita Limbu',          'saritalimbu@gmail.com',    '9841100014'],
            ['Manoj Pandey',          'manojpandey@gmail.com',    '9841100015'],
            ['Rupa Thapa',            'rupathapa@gmail.com',      '9841100016'],
            ['Santosh Rai',           'santoshrai@gmail.com',     '9841100017'],
            ['Gita Magar',            'gitamagar@gmail.com',      '9841100018'],
            ['Prabin Bhattarai',      'prabinbhattarai@gmail.com','9841100019'],
            ['Asha Lama',             'ashalama@gmail.com',       '9841100020'],
        ];

        $patients = [];
        foreach ($patientData as [$name, $email, $phone]) {
            $user = User::firstOrCreate(
                ['email' => $email],
                [
                    'name'     => $name,
                    'phone'    => $phone,
                    'password' => Hash::make('password123'),
                    'role'     => 'patient',
                ]
            );
            $patients[] = $user;
        }

        $this->command->info('✅ ' . count($patients) . ' patients ready');

        /*
        |----------------------------------------------------------
        | Doctors
        |----------------------------------------------------------
        */
        $doctors = Doctor::with(['user', 'department'])->get();

        if ($doctors->isEmpty()) {
            $this->command->error('❌ No doctors found. Run DatabaseSeeder first.');
            return;
        }

        $this->command->info('✅ ' . $doctors->count() . ' doctors found');

        /*
        |----------------------------------------------------------
        | Nepal day load (Sat = closed)
        |----------------------------------------------------------
        */
        $dayLoad = [
            'Sunday'    => 'High',
            'Monday'    => 'High',
            'Tuesday'   => 'Medium',
            'Wednesday' => 'Low',
            'Thursday'  => 'Medium',
            'Friday'    => 'Low',
            'Saturday'  => null,
        ];

        /*
        |----------------------------------------------------------
        | ALL 26 departments — notes + best suggested slot
        |----------------------------------------------------------
        */
        $deptConfig = [
            'Cardiology' => [
                'notes' => [
                    'Chest pain since 2 days',
                    'Shortness of breath on exertion',
                    'High blood pressure follow-up',
                    'Irregular heartbeat (palpitations)',
                    'Post-cardiac surgery checkup',
                ],
                'quiet_slot'  => '9:00 AM',
                'quiet_reason'=> 'Early morning slots in Cardiology have 40% shorter wait times.',
                'busy_slot'   => '4:00 PM',
                'busy_reason' => 'Late afternoon slots in Cardiology are less crowded than midday.',
            ],
            'Neurology' => [
                'notes' => [
                    'Severe migraine lasting 3 days',
                    'Numbness and tingling in hands',
                    'Epilepsy medication follow-up',
                    'Dizziness and vertigo episodes',
                    'Memory loss and confusion',
                ],
                'quiet_slot'  => '9:00 AM',
                'quiet_reason'=> 'Neurology mornings before 10 AM are consistently the quietest.',
                'busy_slot'   => '3:30 PM',
                'busy_reason' => 'Afternoon slots after 3 PM see significantly fewer patients.',
            ],
            'Orthopedics' => [
                'notes' => [
                    'Knee pain and swelling after fall',
                    'Lower back pain since last week',
                    'Shoulder injury from accident',
                    'Hip joint pain while walking',
                    'Post-fracture follow-up visit',
                ],
                'quiet_slot'  => '9:00 AM',
                'quiet_reason'=> 'First slots of the day in Orthopedics have minimal wait.',
                'busy_slot'   => '4:00 PM',
                'busy_reason' => 'End-of-day slots in Orthopedics are less crowded.',
            ],
            'General Medicine' => [
                'notes' => [
                    'Fever and cough for 3 days',
                    'General weakness and fatigue',
                    'Headache and dizziness',
                    'Stomach ache and loose motions',
                    'Routine annual checkup',
                ],
                'quiet_slot'  => '8:30 AM',
                'quiet_reason'=> 'General Medicine is least crowded before 9 AM.',
                'busy_slot'   => '4:30 PM',
                'busy_reason' => 'Late afternoon has 60% fewer patients in General Medicine.',
            ],
            'General Surgery' => [
                'notes' => [
                    'Appendix pain evaluation',
                    'Hernia discomfort follow-up',
                    'Post-operation wound check',
                    'Lump in abdomen concern',
                    'Gallbladder stone consultation',
                ],
                'quiet_slot'  => '9:00 AM',
                'quiet_reason'=> 'Morning slots in Surgery are available and quick.',
                'busy_slot'   => '3:00 PM',
                'busy_reason' => 'Mid-afternoon is quieter in Surgery after morning rush clears.',
            ],
            'Pediatrics' => [
                'notes' => [
                    'Child vaccination (DPT booster)',
                    'Fever in 4-year-old child',
                    'Growth and weight checkup',
                    'Child persistent cough and cold',
                    'Nutrition and diet consultation',
                ],
                'quiet_slot'  => '9:00 AM',
                'quiet_reason'=> 'Early Pediatrics slots avoid the mid-morning vaccination rush.',
                'busy_slot'   => '4:00 PM',
                'busy_reason' => 'Late afternoon is quieter — most families visit in the morning.',
            ],
            'Gynecology & Obstetrics' => [
                'notes' => [
                    'Antenatal checkup (28 weeks)',
                    'Irregular menstrual cycle',
                    'Pregnancy confirmation visit',
                    'Post-delivery follow-up',
                    'PCOD/PCOS consultation',
                ],
                'quiet_slot'  => '9:00 AM',
                'quiet_reason'=> 'Morning slots in Gynecology are less crowded and more private.',
                'busy_slot'   => '3:30 PM',
                'busy_reason' => 'Afternoon slots after 3:30 PM are significantly less busy.',
            ],
            'Dermatology' => [
                'notes' => [
                    'Skin rash and itching for 1 week',
                    'Acne and pimple treatment',
                    'Hair fall and scalp infection',
                    'Fungal infection on feet',
                    'Allergic skin reaction checkup',
                ],
                'quiet_slot'  => '9:00 AM',
                'quiet_reason'=> 'Dermatology mornings are quiet — ideal for quick consultations.',
                'busy_slot'   => '4:00 PM',
                'busy_reason' => 'End of day in Dermatology has shorter queues.',
            ],
            'ENT (Otolaryngology)' => [
                'notes' => [
                    'Ear pain and reduced hearing',
                    'Chronic nasal congestion',
                    'Sore throat persisting 2 weeks',
                    'Tonsillitis follow-up',
                    'Nose bleed evaluation',
                ],
                'quiet_slot'  => '9:00 AM',
                'quiet_reason'=> 'ENT mornings before 10 AM have the shortest wait times.',
                'busy_slot'   => '4:00 PM',
                'busy_reason' => 'Late afternoon ENT slots are less crowded than midday.',
            ],
            'Psychiatry' => [
                'notes' => [
                    'Anxiety and panic attack management',
                    'Depression follow-up consultation',
                    'Sleep disorder (insomnia)',
                    'Stress and burnout counseling',
                    'Behavioral concern in teenager',
                ],
                'quiet_slot'  => '9:00 AM',
                'quiet_reason'=> 'Morning Psychiatry slots offer more privacy and less wait.',
                'busy_slot'   => '4:30 PM',
                'busy_reason' => 'Late afternoon Psychiatry slots are quiet and unhurried.',
            ],
            'Radiology' => [
                'notes' => [
                    'Chest X-ray for TB screening',
                    'Abdominal ultrasound referral',
                    'MRI brain scan follow-up',
                    'CT scan for injury assessment',
                    'Bone density scan (DEXA)',
                ],
                'quiet_slot'  => '9:00 AM',
                'quiet_reason'=> 'Radiology machines are free and wait-free before 9:30 AM.',
                'busy_slot'   => '3:00 PM',
                'busy_reason' => 'Post-lunch Radiology slots clear up significantly by 3 PM.',
            ],
            'Oncology' => [
                'notes' => [
                    'Chemotherapy follow-up session',
                    'Tumor marker blood test review',
                    'Biopsy result consultation',
                    'Radiation therapy planning',
                    'Post-cancer surveillance checkup',
                ],
                'quiet_slot'  => '9:00 AM',
                'quiet_reason'=> 'Oncology morning slots are calm and allow more consultation time.',
                'busy_slot'   => '3:30 PM',
                'busy_reason' => 'Afternoon Oncology slots after 3:30 PM are quieter.',
            ],
            'Urology' => [
                'notes' => [
                    'Urinary tract infection follow-up',
                    'Kidney stone pain evaluation',
                    'Prostate checkup (PSA test)',
                    'Frequent urination concern',
                    'Bladder infection treatment',
                ],
                'quiet_slot'  => '9:00 AM',
                'quiet_reason'=> 'First Urology slots of the day have zero queue.',
                'busy_slot'   => '4:00 PM',
                'busy_reason' => 'Late afternoon Urology has 50% fewer patients than midday.',
            ],
            'Gastroenterology' => [
                'notes' => [
                    'Chronic acidity and heartburn',
                    'Liver function test review',
                    'Endoscopy result consultation',
                    'Irritable bowel syndrome follow-up',
                    'Jaundice and yellow skin concern',
                ],
                'quiet_slot'  => '9:00 AM',
                'quiet_reason'=> 'Gastroenterology is quietest before 10 AM.',
                'busy_slot'   => '4:00 PM',
                'busy_reason' => 'End of day has significantly shorter queues in Gastroenterology.',
            ],
            'Pulmonology' => [
                'notes' => [
                    'Asthma inhaler review',
                    'Chronic cough for 3 months',
                    'Shortness of breath at rest',
                    'TB follow-up and sputum test',
                    'Breathing difficulty at night',
                ],
                'quiet_slot'  => '9:00 AM',
                'quiet_reason'=> 'Pulmonology mornings are calm before respiratory patients peak.',
                'busy_slot'   => '4:00 PM',
                'busy_reason' => 'Late afternoon Pulmonology sees reduced patient footfall.',
            ],
            'Nephrology' => [
                'notes' => [
                    'Chronic kidney disease follow-up',
                    'Dialysis schedule consultation',
                    'Creatinine level review',
                    'Protein in urine evaluation',
                    'Kidney transplant post-care',
                ],
                'quiet_slot'  => '9:00 AM',
                'quiet_reason'=> 'Morning Nephrology slots before 10 AM are rarely crowded.',
                'busy_slot'   => '3:30 PM',
                'busy_reason' => 'Post-dialysis hours are quieter for general Nephrology visits.',
            ],
            'Endocrinology' => [
                'notes' => [
                    'Diabetes (Type 2) follow-up',
                    'Thyroid hormone level review',
                    'HbA1c blood sugar control check',
                    'Weight gain and hormonal imbalance',
                    'Insulin dosage adjustment',
                ],
                'quiet_slot'  => '9:00 AM',
                'quiet_reason'=> 'Endocrinology morning slots have the shortest historical wait.',
                'busy_slot'   => '4:00 PM',
                'busy_reason' => 'Afternoon Endocrinology slots after 4 PM are calm.',
            ],
            'Emergency Medicine' => [
                'notes' => [
                    'Acute chest pain — walk-in',
                    'Road accident injury assessment',
                    'High fever with convulsions',
                    'Suspected poisoning evaluation',
                    'Severe allergic reaction (anaphylaxis)',
                ],
                'quiet_slot'  => '2:00 PM',
                'quiet_reason'=> 'Early afternoon is the quietest period in Emergency — most rush is morning.',
                'busy_slot'   => '2:00 PM',
                'busy_reason' => 'Midday is relatively quieter in Emergency compared to morning/evening.',
            ],
            'Dentistry' => [
                'notes' => [
                    'Tooth pain and cavity filling',
                    'Gum bleeding and gingivitis',
                    'Tooth extraction request',
                    'Dental braces consultation',
                    'Root canal treatment follow-up',
                ],
                'quiet_slot'  => '9:00 AM',
                'quiet_reason'=> 'Dentistry is nearly empty before 9:30 AM.',
                'busy_slot'   => '4:30 PM',
                'busy_reason' => 'Late afternoon dental slots have minimal waiting.',
            ],
            'Ophthalmology' => [
                'notes' => [
                    'Blurry vision and eye strain',
                    'Spectacle prescription update',
                    'Cataract evaluation',
                    'Eye redness and discharge',
                    'Post-LASIK checkup',
                ],
                'quiet_slot'  => '9:00 AM',
                'quiet_reason'=> 'Ophthalmology mornings before 10 AM have very short queues.',
                'busy_slot'   => '4:00 PM',
                'busy_reason' => 'End of day Ophthalmology slots are calm and unhurried.',
            ],
            'Anesthesiology' => [
                'notes' => [
                    'Pre-operative anesthesia assessment',
                    'Post-surgery pain management',
                    'Chronic pain block procedure',
                    'Anesthesia allergy history review',
                    'Epidural consultation for delivery',
                ],
                'quiet_slot'  => '9:00 AM',
                'quiet_reason'=> 'Pre-op assessments are best done first thing in the morning.',
                'busy_slot'   => '3:00 PM',
                'busy_reason' => 'Post-operative hours see fewer new consultations in Anesthesiology.',
            ],
            'Pathology' => [
                'notes' => [
                    'Blood test CBC report review',
                    'Urine culture result consultation',
                    'Biopsy tissue analysis follow-up',
                    'Liver enzyme test interpretation',
                    'Thyroid function test review',
                ],
                'quiet_slot'  => '9:00 AM',
                'quiet_reason'=> 'Lab results are freshest and wait times shortest in the morning.',
                'busy_slot'   => '3:00 PM',
                'busy_reason' => 'Afternoon Pathology slots after 3 PM are less congested.',
            ],
            'Physiotherapy' => [
                'notes' => [
                    'Post-fracture rehab session',
                    'Sports injury recovery program',
                    'Stroke rehabilitation exercise',
                    'Lower back physiotherapy',
                    'Cervical spondylosis treatment',
                ],
                'quiet_slot'  => '9:00 AM',
                'quiet_reason'=> 'Morning Physiotherapy sessions are less rushed.',
                'busy_slot'   => '4:00 PM',
                'busy_reason' => 'Late afternoon Physiotherapy slots are available and quiet.',
            ],
            'ICU (Intensive Care Unit)' => [
                'notes' => [
                    'Critical care post-surgery monitoring',
                    'Ventilator weaning consultation',
                    'Multi-organ failure management',
                    'ICU discharge planning review',
                    'Sepsis treatment follow-up',
                ],
                'quiet_slot'  => '10:00 AM',
                'quiet_reason'=> 'ICU consultation slots at 10 AM are less hectic than early morning.',
                'busy_slot'   => '3:00 PM',
                'busy_reason' => 'Afternoon ICU review slots are available after morning rounds.',
            ],
            'NICU' => [
                'notes' => [
                    'Premature baby (32 weeks) monitoring',
                    'Newborn jaundice phototherapy',
                    'Low birth weight care plan',
                    'Neonatal infection follow-up',
                    'NICU discharge weight checkup',
                ],
                'quiet_slot'  => '10:00 AM',
                'quiet_reason'=> 'NICU consultations are calmest mid-morning after rounds.',
                'busy_slot'   => '3:00 PM',
                'busy_reason' => 'Post-noon NICU slots are quieter for parent consultations.',
            ],
            'Cardiac Surgery' => [
                'notes' => [
                    'Pre-operative cardiac surgery review',
                    'Post bypass surgery follow-up',
                    'Heart valve repair consultation',
                    'Pacemaker insertion assessment',
                    'Stent placement follow-up care',
                ],
                'quiet_slot'  => '9:00 AM',
                'quiet_reason'=> 'Cardiac Surgery mornings before 10 AM are calm for consultations.',
                'busy_slot'   => '3:30 PM',
                'busy_reason' => 'Post-surgical reviews in the afternoon are less crowded.',
            ],
        ];

        $fallbackConfig = [
            'notes' => [
                'General consultation and checkup',
                'Follow-up after previous treatment',
                'Referred by general physician',
                'Routine monitoring visit',
                'New complaint evaluation',
            ],
            'quiet_slot'  => '9:00 AM',
            'quiet_reason'=> 'Morning slots are consistently the least crowded.',
            'busy_slot'   => '4:00 PM',
            'busy_reason' => 'Late afternoon slots have significantly shorter queues.',
        ];

        $totalCreated = 0;
        $hardLimit    = 260;

        /*
        |----------------------------------------------------------
        | Past 30 days
        |----------------------------------------------------------
        */
        for ($daysAgo = 30; $daysAgo >= 1; $daysAgo--) {
            if ($totalCreated >= $hardLimit) break;

            $date    = Carbon::today()->subDays($daysAgo);
            $dayName = $date->format('l');
            if ($dayName === 'Saturday') continue;

            $load = $dayLoad[$dayName];

            foreach ($doctors as $doctor) {
                if ($totalCreated >= $hardLimit) break;

                $count = match($load) {
                    'High'   => 2,
                    'Medium' => rand(1, 2),
                    default  => 1,
                };

                $slots      = $this->pickSlots($date, $count, $doctor->consultation_minutes);
                $deptName   = $doctor->department->name ?? 'General Medicine';
                $config     = $deptConfig[$deptName] ?? $fallbackConfig;
                $queueNumber = 1;

                foreach ($slots as $time) {
                    if ($totalCreated >= $hardLimit) break;

                    $patient    = $patients[array_rand($patients)];
                    $waitMins   = ($queueNumber - 1) * $doctor->consultation_minutes;
                    $crowdLevel = match($load) {
                        'High'   => 'High',
                        'Medium' => 'Medium',
                        default  => 'Low',
                    };

                    // Suggested slot — varies by crowd level and time of day
                    $hour = (int) Carbon::parse($time)->format('H');
                    [$suggestedSlot, $suggestedReason] = $this->getSuggestedSlot(
                        $crowdLevel, $hour, $config
                    );

                    $appointment = Appointment::create([
                        'patient_id'       => $patient->id,
                        'doctor_id'        => $doctor->id,
                        'department_id'    => $doctor->department_id,
                        'appointment_date' => $date->toDateString(),
                        'appointment_time' => $time,
                        'queue_number'     => $queueNumber,
                        'status'           => 'completed',
                        'notes'            => $config['notes'][array_rand($config['notes'])],
                    ]);

                    QueuePrediction::create([
                        'appointment_id'          => $appointment->id,
                        'estimated_wait_minutes'  => $waitMins,
                        'queue_position'          => $queueNumber,
                        'crowd_level'             => $crowdLevel,
                        'suggested_slot'          => $suggestedSlot,
                        'suggested_reason'        => $suggestedReason,
                        'ai_insight'              => $this->insight($deptName, $dayName, $crowdLevel),
                        'ai_recommendation'       => $this->recommendation($crowdLevel, $waitMins),
                        'confidence_score'        => rand(70, 94),
                        'risk_factors'            => json_encode($this->riskFactors($crowdLevel, $dayName)),
                        'department_load_percent' => match($load) {
                            'High'   => rand(65, 88),
                            'Medium' => rand(40, 65),
                            default  => rand(20, 40),
                        },
                    ]);

                    $queueNumber++;
                    $totalCreated++;
                }
            }
        }

        $this->command->info("✅ Past: {$totalCreated} appointments");

        /*
        |----------------------------------------------------------
        | TODAY — max 20 total, mix of completed + pending
        |----------------------------------------------------------
        */
        $todayCreated = 0;
        $today        = Carbon::today();
        $todayName    = $today->format('l');
        $now          = Carbon::now()->format('H:i:s');
        $todayLoad    = $dayLoad[$todayName] ?? 'Low';

        if ($todayName !== 'Saturday') {
            foreach ($doctors as $doctor) {
                if ($todayCreated >= 25) break;

                $slots      = $this->pickSlots($today, 2, $doctor->consultation_minutes);
                $deptName   = $doctor->department->name ?? 'General Medicine';
                $config     = $deptConfig[$deptName] ?? $fallbackConfig;
                $queueNumber = 1;

                foreach ($slots as $time) {
                    if ($todayCreated >= 25) break;

                    $patient    = $patients[array_rand($patients)];
                    $status     = $time < $now ? 'completed' : 'pending';
                    $waitMins   = ($queueNumber - 1) * $doctor->consultation_minutes;
                    $crowdLevel = match($todayLoad) {
                        'High'   => 'High',
                        'Medium' => 'Medium',
                        default  => 'Low',
                    };

                    $hour = (int) Carbon::parse($time)->format('H');
                    [$suggestedSlot, $suggestedReason] = $this->getSuggestedSlot(
                        $crowdLevel, $hour, $config
                    );

                    $appointment = Appointment::create([
                        'patient_id'       => $patient->id,
                        'doctor_id'        => $doctor->id,
                        'department_id'    => $doctor->department_id,
                        'appointment_date' => $today->toDateString(),
                        'appointment_time' => $time,
                        'queue_number'     => $queueNumber,
                        'status'           => $status,
                        'notes'            => $config['notes'][array_rand($config['notes'])],
                    ]);

                    QueuePrediction::create([
                        'appointment_id'          => $appointment->id,
                        'estimated_wait_minutes'  => $waitMins,
                        'queue_position'          => $queueNumber,
                        'crowd_level'             => $crowdLevel,
                        'suggested_slot'          => $suggestedSlot,
                        'suggested_reason'        => $suggestedReason,
                        'ai_insight'              => $this->insight($deptName, $todayName, $crowdLevel),
                        'ai_recommendation'       => $this->recommendation($crowdLevel, $waitMins),
                        'confidence_score'        => rand(72, 94),
                        'risk_factors'            => json_encode($this->riskFactors($crowdLevel, $todayName)),
                        'department_load_percent' => match($todayLoad) {
                            'High'   => rand(60, 85),
                            'Medium' => rand(35, 60),
                            default  => rand(20, 40),
                        },
                    ]);

                    $queueNumber++;
                    $todayCreated++;
                }
            }
        }

        $this->command->info("✅ Today: {$todayCreated} appointments");

        /*
        |----------------------------------------------------------
        | Future 7 days — max 25 total
        |----------------------------------------------------------
        */
        $futureCreated = 0;

        for ($daysAhead = 1; $daysAhead <= 7; $daysAhead++) {
            if ($futureCreated >= 25) break;

            $date    = Carbon::today()->addDays($daysAhead);
            $dayName = $date->format('l');
            if ($dayName === 'Saturday') continue;

            $load = $dayLoad[$dayName] ?? 'Low';

            foreach ($doctors as $doctor) {
                if ($futureCreated >= 25) break;

                $slots      = $this->pickSlots($date, 1, $doctor->consultation_minutes);
                $deptName   = $doctor->department->name ?? 'General Medicine';
                $config     = $deptConfig[$deptName] ?? $fallbackConfig;
                $queueNumber = 1;

                foreach ($slots as $time) {
                    if ($futureCreated >= 25) break;

                    $patient    = $patients[array_rand($patients)];
                    $waitMins   = ($queueNumber - 1) * $doctor->consultation_minutes;
                    $crowdLevel = match($load) {
                        'High'   => 'High',
                        'Medium' => 'Medium',
                        default  => 'Low',
                    };

                    $hour = (int) Carbon::parse($time)->format('H');
                    [$suggestedSlot, $suggestedReason] = $this->getSuggestedSlot(
                        $crowdLevel, $hour, $config
                    );

                    $appointment = Appointment::create([
                        'patient_id'       => $patient->id,
                        'doctor_id'        => $doctor->id,
                        'department_id'    => $doctor->department_id,
                        'appointment_date' => $date->toDateString(),
                        'appointment_time' => $time,
                        'queue_number'     => $queueNumber,
                        'status'           => 'pending',
                        'notes'            => $config['notes'][array_rand($config['notes'])],
                    ]);

                    QueuePrediction::create([
                        'appointment_id'          => $appointment->id,
                        'estimated_wait_minutes'  => $waitMins,
                        'queue_position'          => $queueNumber,
                        'crowd_level'             => $crowdLevel,
                        'suggested_slot'          => $suggestedSlot,
                        'suggested_reason'        => $suggestedReason,
                        'ai_insight'              => $this->insight($deptName, $dayName, $crowdLevel),
                        'ai_recommendation'       => $this->recommendation($crowdLevel, $waitMins),
                        'confidence_score'        => rand(65, 90),
                        'risk_factors'            => json_encode($this->riskFactors($crowdLevel, $dayName)),
                        'department_load_percent' => match($load) {
                            'High'   => rand(55, 80),
                            'Medium' => rand(30, 55),
                            default  => rand(15, 35),
                        },
                    ]);

                    $queueNumber++;
                    $futureCreated++;
                }
            }
        }

        $this->command->info("✅ Future: {$futureCreated} appointments");

        $total = $totalCreated + $todayCreated + $futureCreated;

        $this->command->info('');
        $this->command->info('🎉 Done!');
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->command->info('  Patients  : ' . count($patients));
        $this->command->info('  Doctors   : ' . $doctors->count());
        $this->command->info('  Past      : ' . $totalCreated);
        $this->command->info('  Today     : ' . $todayCreated);
        $this->command->info('  Future    : ' . $futureCreated);
        $this->command->info('  ──────────────────────');
        $this->command->info('  TOTAL     : ' . $total);
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━');
    }

    /*
    |----------------------------------------------------------
    | Suggested slot — varies by crowd + time of appointment
    | Low crowd  → no suggestion needed
    | Medium     → suggest quiet_slot
    | High       → suggest busy_slot (alternate time)
    | Peak hours → always suggest better time
    |----------------------------------------------------------
    */
    private function getSuggestedSlot(string $crowdLevel, int $hour, array $config): array
    {
        $isPeakHour = in_array($hour, [10, 11, 14, 15]);

        if ($crowdLevel === 'Low' && !$isPeakHour) {
            return [null, null]; // no suggestion needed for quiet slots
        }

        if ($crowdLevel === 'High') {
            return [$config['busy_slot'], $config['busy_reason']];
        }

        if ($crowdLevel === 'Medium' || $isPeakHour) {
            return [$config['quiet_slot'], $config['quiet_reason']];
        }

        return [null, null];
    }

    /*
    |----------------------------------------------------------
    | Pick N unique time slots, skip lunch hour
    |----------------------------------------------------------
    */
    private function pickSlots(Carbon $date, int $count, int $consultMins = 15): array
    {
        $slots   = [];
        $current = Carbon::parse($date->toDateString())->setHour(9)->setMinute(0);
        $end     = Carbon::parse($date->toDateString())->setHour(17)->setMinute(0);

        while ($current < $end) {
            $hour = (int) $current->format('H');
            if ($hour !== 13) {
                $slots[] = $current->format('H:i:s');
            }
            $current->addMinutes($consultMins);
        }

        shuffle($slots);
        return array_slice(array_unique($slots), 0, $count);
    }

    private function insight(string $dept, string $day, string $crowd): string
    {
        if ($crowd === 'High' && in_array($day, ['Sunday', 'Monday'])) {
            return "$day mornings in $dept are historically the most crowded — consider booking earlier.";
        }
        if ($crowd === 'High') {
            return "$dept is at high capacity today — an earlier or later slot would reduce your wait.";
        }
        if ($crowd === 'Medium') {
            return "$dept has moderate load on $day — expect some waiting time.";
        }
        return "This is a quiet slot in $dept — minimal waiting time expected.";
    }

    private function recommendation(string $crowd, int $wait): string
    {
        if ($crowd === 'High' || $wait > 40) {
            return 'Arrive 15 minutes early and bring all previous medical reports.';
        }
        if ($crowd === 'Medium' || $wait > 20) {
            return 'Arrive 10 minutes early and carry your previous prescriptions.';
        }
        return 'Arrive 5 minutes before your slot. This looks like a smooth appointment.';
    }

    private function riskFactors(string $crowd, string $day): array
    {
        $risks = [];
        if ($crowd === 'High')                      $risks[] = 'High patient volume expected';
        if ($crowd === 'Medium')                    $risks[] = 'Moderate patient load today';
        if (in_array($day, ['Sunday', 'Monday']))   $risks[] = 'Start of week — high demand';
        if ($crowd === 'High' && $day === 'Sunday') $risks[] = 'Post-weekend rush';
        if ($day === 'Friday')                      $risks[] = 'Pre-weekend — some delays possible';
        if (empty($risks))                          $risks[] = 'Normal appointment conditions';
        return array_slice($risks, 0, 2);
    }
}
