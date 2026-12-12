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
 * Divisions, services, compliance standards and the 4-step methodology.
 */
class CompanyStructureSeeder extends Seeder
{
    public function run(): void
    {
        $this->workflow();
        $this->compliance();

        $electrical = Division::updateOrCreate(['slug' => 'marine-electrical-automation'], [
            'code' => '01',
            'name' => 'Marine Electricals & Automation',
            'tagline' => 'Vessels in service and newbuild projects — from troubleshooting and retrofit to design and commissioning.',
            'summary' => 'Shipboard electrical and automation work across the wheel house, engine room and cargo control room — switchboards, VAMS, fire detection, tank gauging, ODME, ICCP and MGPS — plus newbuild electrical & automation design, supply, installation and commissioning for shipyards and owners.',
            'page_slug' => 'electrical-automation',
            'sort_order' => 1,
        ]);

        $inspection = Division::updateOrCreate(['slug' => 'vessel-inspection-survey'], [
            'code' => '02',
            'name' => 'Vessel Inspection & Survey',
            'tagline' => 'Pre-AMSA, Pre-USCG and ISM readiness before the port state inspector boards.',
            'summary' => 'Pre-inspection preparation for AMSA and USCG port state control, safety and ISM survey inspection reports, and individual machinery troubleshooting with written findings.',
            'page_slug' => 'vessel-inspection',
            'sort_order' => 2,
        ]);

        $supply = Division::updateOrCreate(['slug' => 'marine-spare-parts-ship-stores'], [
            'code' => '03',
            'name' => 'Marine Spare Parts & Ship Stores',
            'tagline' => 'Engine, electrical, navigation and safety spares with just-in-time port delivery.',
            'summary' => 'Supply of engine, electrical, navigation and safety spares together with provisions, bonded, deck, engine and cabin stores — delivered to the vessel with customs clearance handled.',
            'page_slug' => 'spare-parts-stores',
            'sort_order' => 3,
        ]);

        $this->services($electrical, [
            ['Wheel House Systems', 'Wheel House', 'Fault-finding and repair of bridge electrical and automation systems, consoles, alarm panels and associated wiring.', ['Bridge console power supplies and distribution', 'Alarm and indication panels', 'Bridge equipment interfacing and wiring faults'], [], true],
            ['Navigation Equipment', 'Wheel House', 'Troubleshooting and repair support for bridge navigation equipment ahead of sailing and inspection.', ['Radar, GPS and AIS fault diagnosis', 'Gyro and sensor interfacing', 'Power supply and signal checks'], ['SOLAS Ch. V'], false],
            ['Engine Room Electrical & Automation', 'Engine Room', 'Electrical and control faults in the engine room — motors, starters, control circuits and automation loops.', ['Motor and starter troubleshooting', 'Control circuit and interlock faults', 'Automation loop checks'], [], true],
            ['Vessel Alarm Monitoring System (VAMS)', 'Engine Room', 'Testing, fault-finding and channel verification on vessel alarm monitoring systems.', ['Channel-by-channel alarm verification', 'Sensor and I/O module faults', 'Extension alarm panel checks'], [], true],
            ['Fuel Management Systems', 'Engine Room', 'Service and troubleshooting of fuel management system instrumentation and controls.', ['Flow and level instrumentation checks', 'Control and display faults'], [], false],
            ['Pressure & Temperature Transmitter Calibration', 'Instrumentation', 'Calibration of pressure and temperature transmitters with recorded as-found / as-left results.', ['Pressure transmitter calibration', 'Temperature sensor and transmitter calibration', 'Calibration records for class and PSC review'], [], false],
            ['Cargo Control Room Systems', 'Cargo Control Room', 'Electrical and automation work on cargo control room consoles, mimic panels and associated control systems.', ['Console and mimic panel faults', 'Cargo pump and valve control interfaces'], [], false],
            ['Remote Valve Control', 'Cargo Control Room', 'Troubleshooting of remote valve control systems, position indication and control panels.', ['Valve position indication faults', 'Control panel and solenoid checks'], [], false],
            ['WBT & Cargo Tank Level Gauging', 'Cargo Control Room', 'Water ballast tank and cargo tank level gauging — sensor checks, calibration and display faults.', ['Level sensor checks and calibration', 'Gauging display and alarm faults'], [], false],
            ['ODME (MEPC 108)', 'Cargo Control Room', 'Oil Discharge Monitoring Equipment testing and troubleshooting to MEPC.108(49) requirements.', ['ODME functional testing', 'Sensor, flow meter and recorder faults', 'Pre-inspection readiness checks'], ['MEPC.108(49)', 'MARPOL Annex I'], true],
            ['Conventional & Addressable Fire Detection', 'Safety Systems', 'Testing and fault-finding on conventional and addressable fire detection systems.', ['Detector and loop testing', 'Panel fault diagnosis', 'Zone and address verification'], ['SOLAS Ch. II-2', 'FSS Code'], true],
            ['FFE / LFA Equipment', 'Safety Systems', 'Fire-fighting equipment and life-saving appliance electrical checks and support ahead of surveys.', ['Electrical checks on FFE / LFA equipment', 'Pre-survey readiness support'], ['SOLAS Ch. II-2', 'SOLAS Ch. III'], false],
            ['Main & Emergency Switchboard Testing, Modification & Retrofit', 'Switchboards & Power', 'Testing, modification and retrofit of main and emergency switchboards, breakers and protection devices.', ['Breaker and protection relay testing', 'Insulation resistance checks', 'Switchboard modification and retrofit works'], [], true],
            ['ICCP Hull Protection', 'Hull & Antifouling', 'Impressed Current Cathodic Protection system testing, troubleshooting and reference electrode checks.', ['Controller and power unit faults', 'Anode and reference electrode checks', 'Output and protection level verification'], [], true],
            ['MGPS Antifouling', 'Hull & Antifouling', 'Marine Growth Prevention System checks, controller faults and anode current verification.', ['Controller fault diagnosis', 'Anode current verification'], [], false],
        ]);

        $this->newbuild($electrical);

        $this->services($inspection, [
            ['Pre-AMSA Preparation Assistance', 'Port State Readiness', 'Onboard pre-inspection to prepare vessels for Australian Maritime Safety Authority port state control before arrival in Australian ports.', ['Walk-through against common AMSA deficiency areas', 'Written findings with rectification list', 'Close-out support before arrival'], ['AMSA', 'PSC'], true],
            ['Pre-USCG Preparation Assistance', 'Port State Readiness', 'Onboard pre-inspection to prepare vessels for United States Coast Guard port state control examinations.', ['Walk-through against USCG examination focus areas', 'Written findings with rectification list', 'Close-out support before arrival'], ['USCG', 'PSC'], true],
            ['Safety & ISM Survey Inspection Reports', 'Safety Management', 'Safety and ISM survey inspections with formal reports for owners, managers and superintendents.', ['Safety equipment and documentation review', 'ISM / SMS implementation checks', 'Formal inspection report'], ['ISM Code', 'SOLAS Ch. IX'], true],
            ['Individual Machinery Troubleshooting & Reporting', 'Machinery Diagnostics', 'Diagnosis of individual machinery faults with a written troubleshooting report and recommended repairs.', ['On-site fault diagnosis', 'Root cause findings', 'Repair recommendations and report'], [], false],
        ]);

        $this->services($supply, [
            ['Engine Spare Parts Supply', 'Spare Parts', 'Spares for main engines, auxiliary engines and generators against maker part numbers.', ['Main engine spares', 'Auxiliary engine spares', 'Generator spares'], [], false],
            ['Electrical Spare Parts Supply', 'Spare Parts', 'Marine batteries, circuit breakers and marine cables supplied against requisition.', ['Batteries', 'Breakers', 'Marine cables'], [], false],
            ['Navigation & Safety Equipment Supply', 'Spare Parts', 'Radar, GPS, AIS, life rafts and PPE supplied to the vessel.', ['Radar, GPS, AIS', 'Life rafts', 'PPE'], [], false],
            ['Ship Stores & Provisions', 'Ship Stores', 'Provisions, bonded stores, deck and engine stores, and cabin stores.', ['Provisions', 'Bonded stores', 'Deck & engine stores', 'Cabin stores'], [], false],
            ['Just-in-Time Port Delivery & Customs Clearance', 'Logistics', 'Worldwide just-in-time delivery to the vessel at port, with customs clearance handled.', ['Delivery timed to vessel ETA', 'Customs clearance'], [], true],
        ]);
    }

    /**
     * Newbuild electrical & automation — content from HMX_Marine_Shipbuilding_Brochure_Updated.pdf.
     */
    private function newbuild(Division $electrical): void
    {
        $rows = [
            ['Newbuild Engineering & Design', 'Design the vessel as one system.', 'Engineering & Design',
                'Set the electrical and automation design basis early so the shipyard and equipment makers can engineer to the same interfaces.', [
                    ['Power studies', 'Electrical load balance for normal and emergency operation, short-circuit calculations, voltage drop, and protection coordination.'],
                    ['Automation engineering', 'Control narratives, network architecture, instrument index, I/O and alarm lists, and cause-and-effect matrices.'],
                    ['Drawings and schedules', 'Single-line diagrams, cable routes and schedules, equipment layouts, termination drawings, and material take-offs.'],
                    ['Class and yard coordination', 'Submission register, vendor drawing review, responsibility matrix, and tracking of comments through approval.'],
                ], true],
            ['Electrical Power & Distribution', 'Power for every operating mode.', 'Power & Distribution',
                'Engineer and integrate the power systems that serve propulsion, machinery, accommodation, and emergency loads.', [
                    ['Generation and distribution', 'Main and emergency generator interfaces, main and emergency switchboards, transformers, distribution boards, and shore connection.'],
                    ['Protection and control power', 'Protection settings, metering, earth-fault and insulation monitoring, UPS, battery chargers, and DC supplies.'],
                    ['Motor feeders and drives', 'Motor control centres, starters, VFDs, and local controls for pumps, fans, compressors, winches, and other auxiliaries.'],
                    ['Lighting and small power', 'Normal, emergency, deck, and navigation lighting, sockets, and their distribution and monitoring.'],
                ], false],
            ['Integrated Automation (IAS, AMS & PMS)', 'Control, alarms and power management.', 'Integrated Automation',
                'Bring machinery signals, alarms, and power management into the ship’s operating stations, with interfaces defined for each OEM package.', [
                    ['IAS, AMS and SCADA', 'PLC and remote I/O, engine control room and bridge HMIs, alarm history, event logging, trends, and engineer call where specified.'],
                    ['Power Management System', 'Generator sequencing, synchronization, load sharing, load shedding, and blackout recovery, coordinated with OEM controls.'],
                    ['Propulsion and steering', 'Interfaces for main engine control, CPP, thrusters, steering gear, rudder angle, and local and remote stations.'],
                    ['Machinery auxiliaries', 'Control and monitoring for pumps, boilers, compressors, HVAC, refrigeration, freshwater, and waste treatment packages.'],
                ], true],
            ['Instrumentation & Fluid Systems', 'Measure the tank. Confirm the valve.', 'Instrumentation',
                'Give operators a clear view of levels, flow paths, pump status, and valve position from the relevant local and remote stations.', [
                    ['Tank gauging', 'Level, pressure, and temperature instrumentation, tank volume indication, and high-level or overfill alarm interfaces as specified.'],
                    ['Valve remote control', 'Actuator and solenoid interfaces, open and closed feedback, local and remote selection, and pump and valve interlocks.'],
                    ['Bilge, ballast and cargo', 'Pump and valve sequencing, bilge alarm points, ballast water treatment interfaces, and vessel-specific cargo monitoring.'],
                    ['Calibration and loop records', 'Instrument range and scaling, loop checks, and documented verification from the field device to the operator display.'],
                ], false],
            ['Bridge, Safety & Vessel Networks', 'Connect the bridge and engine room.', 'Bridge & Networks',
                'Coordinate equipment power, cabling, and data interfaces with the shipyard and specialist system makers.', [
                    ['Navigation and communications', 'Radar, ECDIS, AIS, GMDSS, VDR, navigation sensors, autopilot, PA and general alarm, talkback, and CCTV interfaces.'],
                    ['Safety system interfaces', 'Fire and gas detection, fixed firefighting status, emergency stops, ventilation shutdowns, and cargo ESD where applicable. Preserve required safety independence.'],
                    ['Vessel-specific engineering', 'Hazardous-area equipment for tankers, redundant power and control for DP vessels, or battery and propulsion interfaces for hybrid vessels.'],
                    ['Operational technology networks', 'Network segregation, controlled access, backup and recovery planning, and class cyber requirements where applicable.'],
                ], false],
            ['Procurement & Onboard Installation', 'From equipment selection to fit-out.', 'Procurement & Installation',
                'Coordinate fabrication, material deliveries, and onboard access with the vessel’s build sequence.', [
                    ['Equipment and panel supply', 'Vendor specifications, certificate review where required, panel fabrication, labelling, and factory acceptance testing.'],
                    ['Cable infrastructure', 'Cable trays and ladders, supports, glands, junction boxes, and transits. Coordinate penetrations and segregation with the yard.'],
                    ['Installation and termination', 'Equipment mounting, cable pulling and dressing, power and instrument terminations, fibre, earthing, and bonding.'],
                    ['Inspection records', 'Track cable and equipment IDs, inspections, drawing revisions, and outstanding work before energization.'],
                ], false],
            ['Commissioning & Handover', 'Prove the systems before delivery.', 'Commissioning',
                'Verify individual equipment first, then test the integrated vessel functions against agreed procedures with the yard and OEMs.', [
                    ['Pre-commissioning', 'Continuity, insulation resistance, point-to-point and loop checks, instrument calibration, and protection setting verification.'],
                    ['Dock and sea trials', 'Synchronizing and load sharing, emergency power transfer, blackout recovery, alarm and shutdown tests, and applicable redundancy checks.'],
                    ['Class and owner witnessing', 'Coordinate witness points and record results against approved procedures. Track punch-list items and retests.'],
                    ['Handover and support', 'As-built drawings, test records, software backups and licences, operating manuals, spares lists, and crew familiarization.'],
                ], true],
            ['AI-Powered CCTV Fire Monitoring', 'Optional newbuild package.', 'Optional Package',
                'Monitor selected onboard camera views for visible signs of smoke or flame and prompt the crew to investigate. Supplementary monitoring alongside the vessel’s required fire detection and alarm system.', [
                    ['Video analysis', 'The onboard AI server analyses supported live camera streams from the network video recorder (NVR) or directly from compatible cameras.'],
                    ['Crew alerts', 'A visual alert identifies the camera and monitored area so the crew can review the live view. An audible alert can be provided at agreed locations.'],
                    ['Coverage planning', 'Candidate areas include machinery spaces, pump rooms and workshops. Camera selection and placement depend on lighting, field of view and area classification.'],
                    ['Testing and integration', 'Verify supported streams, detection performance and alert routing onboard. Assess steam, glare and obstructions that can affect video detection.'],
                ], false],
        ];

        foreach ($rows as $i => [$name, $headline, $group, $summary, $scope, $featured]) {
            Service::updateOrCreate(['slug' => Str::slug($name)], [
                'division_id' => $electrical->id,
                'track' => 'newbuild',
                'name' => $name,
                'headline' => $headline,
                'system_group' => $group,
                'summary' => $summary,
                'scope' => array_map(fn (array $s) => ['title' => $s[0], 'text' => $s[1]], $scope),
                'standards' => [],
                'is_featured' => $featured,
                'is_active' => true,
                'sort_order' => 100 + $i + 1,
                'meta_title' => Str::limit($name.' — Newbuild | HMX Marine', 70, ''),
                'meta_description' => Str::limit($summary, 165),
            ]);
        }
    }

    /**
     * @param  list<array{0: string, 1: string, 2: string, 3: list<string>, 4: list<string>, 5: bool}>  $rows
     */
    private function services(Division $division, array $rows): void
    {
        foreach ($rows as $i => [$name, $group, $summary, $scope, $standards, $featured]) {
            Service::updateOrCreate(['slug' => Str::slug($name)], [
                'division_id' => $division->id,
                'track' => 'in_service',
                'name' => $name,
                'system_group' => $group,
                'summary' => $summary,
                'scope' => array_map(fn (string $s) => ['title' => $s, 'text' => null], $scope),
                'standards' => $standards,
                'is_featured' => $featured,
                'is_active' => true,
                'sort_order' => $i + 1,
                'meta_title' => Str::limit($name.' | HMX Marine', 70, ''),
                'meta_description' => Str::limit($summary, 165),
            ]);
        }
    }

    private function workflow(): void
    {
        $steps = [
            ['01', 'Assessment', 'Engineer attends onboard or reviews the requisition to establish the fault, scope and class / PSC requirements.'],
            ['02', 'Planning', 'Scope, spares, manpower and attendance are planned around the vessel’s port stay and ETA.'],
            ['03', 'Repairing', 'Repairs, modifications or supply are executed onboard by qualified marine engineers.'],
            ['04', 'Testing', 'Systems are function-tested and results recorded before handover to the Chief Engineer.'],
        ];

        foreach ($steps as $i => [$number, $title, $description]) {
            WorkflowStep::updateOrCreate(['number' => $number], [
                'title' => $title, 'description' => $description, 'sort_order' => $i + 1,
            ]);
        }
    }

    private function compliance(): void
    {
        $standards = [
            ['AMSA', 'Australian Maritime Safety Authority', 'Port state control inspections for foreign-flagged vessels calling at Australian ports.'],
            ['USCG', 'United States Coast Guard', 'Port state control examinations for foreign vessels operating in US waters.'],
            ['PARIS-MOU', 'Paris MoU on Port State Control', 'Harmonised port state control regime covering European and North Atlantic ports.'],
            ['PSC', 'Port State Control', 'Inspection of foreign ships in national ports to verify compliance with SOLAS, MARPOL, STCW and MLC.'],
            ['ISM', 'International Safety Management Code', 'SOLAS Chapter IX standard for the safe management and operation of ships.'],
            ['MEPC-108', 'MEPC.108(49) — ODME', 'IMO guidelines and specifications for oil discharge monitoring and control systems on oil tankers.'],
        ];

        foreach ($standards as $i => [$code, $name, $description]) {
            ComplianceStandard::updateOrCreate(['code' => $code], [
                'name' => $name, 'description' => $description, 'sort_order' => $i + 1,
            ]);
        }
    }
}
