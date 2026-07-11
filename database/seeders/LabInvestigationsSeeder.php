<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LabInvestigationsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Truncate existing tables to prevent duplicate key constraint crashes on re-runs
        // Disable foreign keys temporarily to clear records cleanly
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('lab_investigations')->truncate();
        DB::table('lab_categories')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $schema = [
            'hematology' => [
                'title' => 'HEMATOLOGY',
                'icon' => 'fas fa-tint',
                'theme' => 'text-primary',
                'items' => [
                    'ABO & RH', 'CBC (HB, HCT, WBC)', 'CBC & Differential', 'CBC & Indices',
                    'Clotting Time', 'Differential', 'Eosinophil Count', 'Erythrocyte Sed. Rate (ESR)',
                    'Film', 'HbA1C (Glycosylated HB)', 'HB', 'Platelet Count', 'PT & INR',
                    'PTT', 'Fibrinogen', 'D-Dimer', 'Reticulocyte Count', 'Sickle Cell', 'TBF (Malaria)'
                ]
            ],
            'panels' => [
                'title' => 'PANELS',
                'icon' => 'fas fa-layer-group',
                'theme' => 'text-info',
                'items' => [
                    ['text' => 'Prenatal Panel', 'desc' => 'CBC & Diff, Grp, Sickle, Glucose, RPR, U/A'],
                    ['text' => 'Chem 6 Panel', 'desc' => 'FBS, BUN, Creat, Uric, Chol, Trig'],
                    ['text' => 'Chem 10 Panel', 'desc' => 'Chem 6 plus Na, K, GOT, GPT'],
                    ['text' => 'Electrolyte Panel', 'desc' => 'K, Na, Cl, CO₂'],
                    ['text' => 'Lipid Profile', 'desc' => 'Chol, HDL, LDL, Trig'],
                    ['text' => 'Liver Function', 'desc' => 'SGOT, SGPT, Bilirubin Total/Direct, Alk Phos'],
                    ['text' => 'Comprehensive Liver Test', 'desc' => 'Liver plus Albumin, Protein, GGT'],
                    ['text' => 'Metabolic Panel (BASIC) - BMP', 'desc' => 'Na, K, Cl, CO₂, Glucose, BUN, Creat, Ca'],
                    ['text' => 'Metabolic Panel (COMP) - CMP', 'desc' => 'BMP plus protein, Alb, Alk Phos, Bil, SGOT, SGPT']
                ]
            ],
            'immunoassay' => [
                'title' => 'IMMUNOASSAY',
                'icon' => 'fas fa-microscope',
                'theme' => 'text-warning',
                'items' => [
                    'Estradiol', 'Ferritin', 'Folic Acid', 'FSH', 'HCG Quantitative (blood)',
                    'LH', 'Progesterone', 'Prolactin', 'Testosterone', 'TFT (T3, T4, T7)',
                    'TSH', 'Vitamin B12'
                ]
            ],
            'oncology' => [
                'title' => 'ONCOLOGY',
                'icon' => 'fas fa-ribbon',
                'theme' => 'text-danger',
                'items' => [
                    'CA 125 (Ovarian Cancer)', 'CA 19-9 (Pancreatic)', 'CA 15-3 (Breast Cancer)',
                    'PSA Total', 'PSA Free'
                ]
            ],
            'chemistry' => [
                'title' => 'CHEMISTRY',
                'icon' => 'fas fa-flask',
                'theme' => 'text-success',
                'items' => [
                    'Acid Phosphatase', 'Albumin', 'Albumin / Globulin Ratio', 'Alkaline Phosphatase',
                    'Alpha HBDH', 'Amylase', 'Arterial Blood Gases', 'Bilirubin, Total',
                    'Bilirubin, Direct', 'Blood Urea Nitrogen', 'Calcium', 'Carbon Dioxide', 'Chloride',
                    'Cholesterol, Total', 'Cholesterol, HDL & LDL', 'CK, Total', 'CK-MB', 'Creatinine',
                    'Creatinine Clearance', 'GGT', 'Glucose (FBS, RBS, 2hr.pp)', 'Glucose Tolerance Test',
                    'Glucose O\'Sullivan Test', 'Iron', 'Iron Binding Capacity', 'LDH', 'Lithium',
                    'Lipase', 'Magnesium', 'Microalbumin (urine)', 'Phosphorous', 'Potassium/Sodium',
                    'Protein', 'SGOT', 'SGPT', 'Triglycerides', 'Troponin Quantitative', 'Uric Acid'
                ]
            ],
            'serology' => [
                'title' => 'SEROLOGY',
                'icon' => 'fas fa-shield-virus',
                'theme' => 'text-secondary',
                'items' => [
                    'H. pylori (blood/stool)', 'HIV Screen', 'LE Cells', 'Leptospira IgM',
                    'MONO Test', 'Rheumatoid Factor', 'RPR / VDRL', 'Febrile Antigens (WIDAL)',
                    'ASTO', 'Troponin Qualitative', 'Tuberculosis Screen', 'Chikungunya IgM',
                    'Chlamydia Ag.', 'Coombs, Direct', 'Coombs, Indirect', 'C-Reactive Protein',
                    'Dengue IgG & IgM', 'Hepatitis A', 'Hepatitis B Surface Ag.', 'Hepatitis C Abs',
                    'Dengue NS1 Antigen',
                    ['text' => 'Cross Match', 'desc' => 'Specify required units directly', 'type' => 'checkbox_with_text']
                ]
            ],
            'other' => [
                'title' => 'OTHER',
                'icon' => 'fas fa-folder-plus',
                'theme' => 'text-dark',
                'items' => [
                    'Acid Fast Smear', 'Alcohol', 'Drug Screen 2 (Cocaine, Cannabinoids)',
                    'Drug Screen 10 *', 'HCG Qualitative (urine pregnancy test)', 'KOH',
                    'Gram Stain', 'Nasal WBC & Differential', 'Stool WBC & Differential',
                    'Occult Blood', 'Ova & Parasites', 'Pap Smear', 'Pinworm Slide',
                    'Semen Analysis', 'Urinalysis', 'Urine Dipstick', 'Wet Prep', 'Paternity Testing'
                ]
            ]
        ];

        $categoryOrder = 1;

        foreach ($schema as $slugKey => $config) {
            // 1. Insert the structural parent section card properties
            $categoryId = DB::table('lab_categories')->insertGetId([
                'name'          => $config['title'],
                'slug'          => $slugKey,
                'icon'          => $config['icon'],
                'theme_color'   => $config['theme'],
                'display_order' => $categoryOrder++,
                'created_at'    => now(),
                'updated_at'    => now(),
            ]);

            // 2. Loop through individual row choices
            foreach ($config['items'] as $index => $item) {
                $isArr = is_array($item);
                $name  = $isArr ? $item['text'] : $item;
                $desc  = $isArr ? $item['desc'] : null;
                $type  = $isArr && isset($item['type']) ? $item['type'] : 'checkbox';

                // Matches your string replacement filter logic cleanly: lowercased with underscores
                // e.g. "ABO & RH" -> "abo_rh", "CBC & Indices" -> "cbc_indices"
                $itemSlug = Str::slug($name, '_');

                // Handle complex cases where characters get dropped or customized
                if ($name === "Glucose O'Sullivan Test") {
                    $itemSlug = "glucose_o_sullivan_test";
                }

                DB::table('lab_investigations')->insert([
                    'category_id'   => $categoryId,
                    'name'          => $name,
                    'slug'          => $itemSlug,
                    'description'   => $desc,
                    'input_type'    => $type,
                    'display_order' => $index,
                    'is_active'     => true,
                    'created_at'    => now(),
                    'updated_at'    => now(),
                ]);
            }
        }
    }
}