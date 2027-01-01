<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\ComplianceStandard;
use App\Models\Division;
use App\Models\Service;
use App\Models\WorkflowStep;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Replaces all divisions, services, compliance standards and workflow steps
 * strictly with the content from hmx-content.pdf.
 */
class CompanyStructureSeeder extends Seeder
{
    public function run(): void
    {
        // Remove all legacy content not in hmx-content.pdf.
        Service::query()->delete();
        Division::query()->delete();
        ComplianceStandard::query()->delete();
        WorkflowStep::query()->delete();

        $this->workflow();

        $automation = Division::create([
            'slug' => 'marine-industrial-automation',
            'code' => '01',
            'name' => 'Marine & Industrial Automation',
            'tagline' => 'PLC, HMI, and SCADA programming and integration, alarm monitoring, power management, and instrumentation.',
            'summary' => 'PLC, HMI, and SCADA programming and integration, alarm monitoring, power management, and instrumentation for new installations and retrofits worldwide.',
            'page_slug' => 'services#marine-industrial-automation',
            'sort_order' => 1,
        ]);

        $electrical = Division::create([
            'slug' => 'electrical-engineering-project-execution',
            'code' => '02',
            'name' => 'Electrical Engineering & Project Execution',
            'tagline' => 'Design, drawings, approval coordination, installation, testing, and commissioning.',
            'summary' => 'Electrical and control system design, technical drawings and documentation, approval coordination, cable routing and layout, installation, testing, and commissioning.',
            'page_slug' => 'services#electrical-engineering-project-execution',
            'sort_order' => 2,
        ]);

        $troubleshooting = Division::create([
            'slug' => 'troubleshooting-technical-support',
            'code' => '03',
            'name' => 'Troubleshooting & Technical Support',
            'tagline' => 'Onboard, on-site, and remote fault diagnosis and engineering support.',
            'summary' => 'Onboard, on-site, and remote support for electrical, instrumentation, and automation faults.',
            'page_slug' => 'services#troubleshooting-technical-support',
            'sort_order' => 3,
        ]);

        $ai = Division::create([
            'slug' => 'ai-solutions-marine-industrial',
            'code' => '04',
            'name' => 'AI Solutions for Marine & Industrial Operations',
            'tagline' => 'In-house AI applications using CCTV feeds, alarms, and equipment data.',
            'summary' => 'In-house AI development for energy efficiency monitoring, CCTV-based fire and smoke detection with PPE compliance monitoring, and Electrical automated fault diagnosis.',
            'page_slug' => 'services#ai-solutions-marine-industrial',
            'sort_order' => 4,
        ]);

        $logistics = Division::create([
            'slug' => 'logistics-transportation-uae',
            'code' => '05',
            'name' => 'Road Transportation',
            'tagline' => 'Worldwide marine spare parts supply and UAE road transportation.',
            'summary' => 'Road transportation and delivery coordination for container industrial equipment, and project materials across the UAE.',
            'page_slug' => 'services#logistics-transportation-uae',
            'sort_order' => 5,
        ]);

        // 01: Marine & Industrial Automation (6 services)
        $this->seedServices($automation, 'in_service', [
            [
                'Marine & Industrial Automation Projects',
                'Automation Systems',
                'We design, program, and integrate automation systems for new installations and retrofits. Our scope includes PLC programming, HMI and SCADA development, instrumentation integration, alarm monitoring, and control system upgrades. We assess the existing equipment and interfaces, develop the required control logic and operator displays, and verify system operation during testing and commissioning.',
                ['PLC programming', 'HMI and SCADA development', 'Instrumentation integration', 'Alarm monitoring and control system upgrades', 'Control logic, operator displays, testing and commissioning'],
                false,
                false,
            ],
            [
                'Alarm Monitoring Systems (AMS)',
                'Automation Systems',
                'We integrate machinery alarms, equipment status signals, and event records into a central monitoring system. Operators can see which equipment or area generated an alarm and review the event history when investigating a fault. Our scope can cover field-signal integration, PLC configuration, HMI graphics, alarm annunciation, and functional testing.',
                ['Field-signal integration', 'PLC configuration', 'HMI graphics', 'Alarm annunciation', 'Functional testing and event history'],
                true,
            ],
            [
                'Main Engine Performance Monitoring',
                'Automation Systems',
                'We bring available main engine operating measurements into a monitoring interface so engineering teams can review current conditions and historical trends. Depending on the available instruments and engine interfaces, readings may include engine speed, load, temperatures, and pressures. Comparing readings under similar operating conditions helps crews investigate changes in performance and plan follow-up checks.',
                ['Engine speed and load monitoring', 'Temperatures and pressures tracking', 'Current conditions and historical trends'],
                false,
            ],
            [
                'Tank Gauging Systems',
                'Instrumentation',
                'We provide remote level monitoring for onboard tanks, including fuel, freshwater, ballast, and service tanks. We integrate level transmitters with PLCs, operator displays, and alarm systems so crews can view tank levels from designated stations. The project scope can include instrumentation selection, cable and signal integration, calibration, and high-level alarm testing where required.',
                ['Fuel, freshwater, ballast, and service tanks', 'Instrumentation selection', 'Cable and signal integration', 'Calibration and high-level alarm testing'],
                false,
            ],
            [
                'Bilge Alarm Systems',
                'Instrumentation',
                'We integrate bilge level switches and sensors with local indicators and central alarm systems. Alarm displays can identify the compartment or bilge well that requires attention. During commissioning, we verify the signals from each monitored location and check that visual and audible indications reach the required operator stations.',
                ['Bilge level switches and sensors', 'Local indicators and central alarm systems', 'Visual and audible indication verification'],
                false,
                false,
            ],
            [
                'Other Automation & Instrumentation Projects',
                'Automation & Instrumentation',
                'We support power management systems, remote valve control, machinery monitoring, PLC and SCADA retrofits, and instrumentation upgrades. For retrofit projects, we assess the existing panel, field devices, cabling, and communication interfaces to determine which components can be retained and where upgrades are required. We also integrate level, pressure, temperature, and other process instrumentation into new or existing control systems.',
                ['Power management systems', 'Remote valve control and machinery monitoring', 'PLC and SCADA retrofits', 'Level, pressure, temperature, and process instrumentation'],
                false,
            ],
        ]);

        // 02: Electrical Engineering & Project Execution
        $this->seedServices($electrical, 'in_service', [
            [
                'Electrical Engineering & Project Execution',
                'Electrical Engineering',
                'We deliver electrical and control engineering services for vessels, shipyards, and industrial facilities. Our scope covers design, drawings, technical documentation, approval coordination, cable routing and layout, panel and field installation, testing, and commissioning. We coordinate the work from the initial survey through installation and functional verification so the completed system can be handed over with the relevant documentation.',
                ['Design, drawings, and technical documentation', 'Approval coordination', 'Cable routing and layout', 'Panel and field installation', 'Testing, commissioning, and handover documentation'],
                true,
            ],
        ]);

        // 03: Troubleshooting & Technical Support
        $this->seedServices($troubleshooting, 'in_service', [
            [
                'Troubleshooting & Technical Support',
                'Technical Support',
                'We provide onboard, on-site, and remote support for electrical, automation, and instrumentation faults. Our engineers trace the problem from field instruments, wiring, and power supplies through PLC inputs and outputs, communication links, and operator interfaces. Where remote access is available, we can review alarms, trends, and system status to help the crew narrow down the fault and plan the next checks.',
                ['Onboard, on-site, and remote fault support', 'Field instruments, wiring, and power supplies tracing', 'PLC inputs/outputs, communication links, and operator interfaces', 'Remote alarm, trend, and system status review'],
                true,
            ],
        ]);

        // 04: AI Solutions for Marine & Industrial Operations (3 services)
        $this->seedServices($ai, 'ai', [
            [
                'CCTV-Based Fire, Smoke & PPE Monitoring',
                'AI Solutions',
                'Our computer vision applications analyze camera feeds for visible signs of fire or smoke and can alert operators when a monitored condition is detected. The same approach can flag visible gaps in required personal protective equipment, such as missing helmets or eye protection in designated work areas. Camera coverage, lighting, monitored areas, and alert routing are assessed for each installation.',
                ['Fire and smoke visual detection alerts', 'PPE compliance monitoring (helmets, eye protection)', 'Camera coverage, lighting, and alert routing assessment'],
                true,
            ],
            [
                'Energy Efficiency Monitoring',
                'AI Solutions',
                'We use available energy and equipment operating data to show how consumption changes over time and under different operating conditions. Operators can review higher-than-expected usage, compare performance across operating periods, and identify equipment or processes that warrant closer investigation.',
                ['Energy and equipment operating data analysis', 'Performance comparison across operating periods', 'Identification of higher-than-expected usage'],
                true,
            ],
            [
                'Automated Electrical & Automation Fault Diagnosis',
                'AI Solutions',
                'We use alarm histories, equipment readings, and operating trends to identify abnormal patterns and help technical teams narrow down likely fault areas. The findings can support onboard inspections and remote troubleshooting by giving engineers a clearer view of what happened before, during, and after a fault.',
                ['Alarm histories, equipment readings, and operating trends', 'Abnormal pattern identification', 'Pre-fault, during-fault, and post-fault visibility'],
                false,
            ],
        ]);

        // 05: Marine Spare Parts Supply & Road Transportation in the UAE (2 services)
        $this->seedServices($logistics, 'logistics', [
            [
                'Marine Spare Parts Supply',
                'Spare Parts & Logistics',
                'We source and supply marine electrical, automation, and instrumentation spares worldwide. Typical requirements include PLC modules, relays, sensors, transmitters, and related control components. We review available part numbers, equipment details, and specifications to help identify suitable replacements for routine maintenance, system repairs, and retrofit work.',
                ['PLC modules, relays, sensors, and transmitters', 'Worldwide sourcing and supply', 'Part number and specification review for maintenance, repairs, and retrofits'],
                true,
            ],
            [
                'Road Transportation in the UAE',
                'Spare Parts & Logistics',
                'We coordinate road transportation across the UAE for containers, marine spare parts, industrial equipment, and project materials. The service covers pickup and delivery coordination with suppliers, warehouses, and receiving teams. Each movement is planned around the cargo dimensions, collection point, destination, site access, and delivery schedule.',
                ['Containers, marine spare parts, industrial equipment, and project materials', 'Pickup and delivery coordination with suppliers, warehouses, and receiving teams', 'Planned around cargo dimensions, site access, and delivery schedule'],
                false,
            ],
        ]);
    }

    /**
     * @param  list<array{0: string, 1: string, 2: string, 3: list<string>, 4: bool, 5?: bool}>  $rows
     */
    private function seedServices(Division $division, string $track, array $rows): void
    {
        foreach ($rows as $i => $row) {
            [$name, $group, $summary, $scope, $featured] = $row;
            $active = $row[5] ?? true;

            Service::create([
                'division_id' => $division->id,
                'track' => $track,
                'slug' => Str::slug($name),
                'name' => $name,
                'system_group' => $group,
                'summary' => $summary,
                'scope' => array_map(fn (string $s) => ['title' => $s, 'text' => null], $scope),
                'standards' => [],
                'is_featured' => $featured,
                'is_active' => $active,
                'sort_order' => ($division->sort_order * 10) + $i + 1,
                'meta_title' => Str::limit($name.' | HMX Marine', 70, ''),
                'meta_description' => Str::limit($summary, 165),
            ]);
        }
    }

    private function workflow(): void
    {
        $steps = [
            ['01', 'Assessment & Design', 'Initial survey, assessment of existing equipment and interfaces, electrical and control system design, drawings, and technical documentation.'],
            ['02', 'Approval & Planning', 'Approval coordination, cable routing and layout, instrumentation selection, and execution planning around vessel or facility schedules.'],
            ['03', 'Installation & Integration', 'Panel and field installation, cabling and termination, field instrument installation and calibration, PLC and SCADA integration.'],
            ['04', 'Testing & Handover', 'Loop checks, functional verification, testing, commissioning, and handover with complete technical documentation.'],
        ];

        foreach ($steps as $i => [$number, $title, $description]) {
            WorkflowStep::create([
                'number' => $number,
                'title' => $title,
                'description' => $description,
                'sort_order' => $i + 1,
            ]);
        }
    }
}
