<?php

namespace Database\Seeders;

use App\Models\FactoryInfo;
use App\Models\FactoryTour;
use Illuminate\Database\Seeder;

class FactoryTourSeeder extends Seeder
{
    public function run(): void
    {
        // Factory Info
        FactoryInfo::create([
            'production_capacity' => '10,000+ units/month',
            'workers' => '150+',
            'experience_years' => '12+',
            'certifications' => 'ISO 9001:2015, CE Certified, BIS Approved',
        ]);

        // Factory Tour Steps
        $steps = [
            [
                'step_name' => 'Raw Material Inspection',
                'description' => 'High-grade stainless steel and food-safe components are inspected for quality before production begins. Every material meets ISO 9001 standards.',
                'extra_info' => 'We source only premium 304-grade stainless steel from certified suppliers.',
                'step_order' => 1,
                'hotspots' => json_encode([
                    ['x' => 25, 'y' => 40, 'label' => 'Steel Quality', 'info' => '304 Food-Grade Stainless Steel'],
                    ['x' => 70, 'y' => 60, 'label' => 'Inspection', 'info' => 'ISO Certified Materials Check'],
                ]),
            ],
            [
                'step_name' => 'Precision Cutting',
                'description' => 'CNC machines cut metal sheets with 0.1mm accuracy for perfect component fitting. Laser-guided cutting ensures precision.',
                'extra_info' => 'Our CNC machines operate at 5000 RPM for smooth cuts.',
                'step_order' => 2,
                'hotspots' => json_encode([
                    ['x' => 50, 'y' => 50, 'label' => 'CNC Machine', 'info' => 'Computer Controlled Precision Cutting'],
                ]),
            ],
            [
                'step_name' => 'Assembly Line',
                'description' => 'Skilled technicians assemble each machine with calibrated tools and torque specifications. Each component is fitted by experts.',
                'extra_info' => 'Each assembly undergoes 20 quality checks during the process.',
                'step_order' => 3,
                'hotspots' => json_encode([
                    ['x' => 30, 'y' => 70, 'label' => 'Technician', 'info' => 'Certified Assembly Experts'],
                    ['x' => 65, 'y' => 40, 'label' => 'Quality', 'info' => 'Torque Calibration'],
                ]),
            ],
            [
                'step_name' => 'Quality Testing',
                'description' => 'Every machine runs 50 test cycles to ensure consistent output and durability. Stress testing under extreme conditions.',
                'extra_info' => 'All machines tested for 48 hours continuously before approval.',
                'step_order' => 4,
                'hotspots' => json_encode([
                    ['x' => 60, 'y' => 40, 'label' => 'Testing', 'info' => '50 Cycle Stress Test'],
                    ['x' => 35, 'y' => 65, 'label' => 'Quality', 'info' => 'Durability Check'],
                ]),
            ],
            [
                'step_name' => 'Packaging',
                'description' => 'Machines are wrapped in protective foam and packed in reinforced wooden crates for safe delivery.',
                'extra_info' => 'Export-grade packaging with moisture protection.',
                'step_order' => 5,
                'hotspots' => json_encode([
                    ['x' => 40, 'y' => 60, 'label' => 'Packaging', 'info' => 'Export-Grade Protection'],
                ]),
            ],
            [
                'step_name' => 'Shipping',
                'description' => 'Finished products are loaded onto trucks with GPS tracking for safe delivery across India.',
                'extra_info' => 'Real-time tracking available for all shipments.',
                'step_order' => 6,
                'hotspots' => json_encode([
                    ['x' => 50, 'y' => 50, 'label' => 'Logistics', 'info' => 'Pan-India Delivery with GPS'],
                ]),
            ],
        ];

        foreach ($steps as $step) {
            FactoryTour::create($step);
        }
    }
}
