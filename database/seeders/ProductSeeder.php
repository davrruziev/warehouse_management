<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ProductSeeder extends Seeder
{

    public function run(): void
    {
        $pieceUnit = Unit::query()
            ->where('symbol', 'dona')
            ->firstOrFail();

        $meterUnit = Unit::query()
            ->where('symbol', 'm')
            ->firstOrFail();

        $admin = User::query()
            ->where('role', 'admin')
            ->firstOrFail();

        $productsByCategory = $this->products();

        DB::transaction(function () use (
            $productsByCategory,
            $pieceUnit,
            $meterUnit,
            $admin
        ): void {
            foreach ($productsByCategory as $categoryName => $products) {
                $category = Category::query()
                    ->where('name', $categoryName)
                    ->first();

                if (! $category) {
                    $this->command?->warn(
                        "{$categoryName} kategoriyasi topilmadi, o‘tkazib yuborildi."
                    );

                    continue;
                }

                foreach ($products as $productData) {
                    $unit = $categoryName === 'Cables'
                        ? $meterUnit
                        : $pieceUnit;

                    $product = Product::query()->updateOrCreate(
                        [
                            'code' => $productData['part_number'],
                        ],
                        [
                            'category_id' => $category->id,
                            'unit_id' => $unit->id,
                            'name' => $productData['name'],
                            'description' => $productData['description'] ?? null,
                            'quantity' => $productData['quantity'],
                            'minimum_quantity' => $productData['minimum_quantity'],
                            'is_active' => true,
                        ]
                    );

                    if ($product->wasRecentlyCreated && $product->quantity > 0) {
                        StockMovement::query()->create([
                            'product_id' => $product->id,
                            'user_id' => $admin->id,
                            'type' => 'in',
                            'quantity' => $product->quantity,
                            'quantity_before' => 0,
                            'quantity_after' => $product->quantity,
                            'description' => 'Boshlang‘ich qoldiq ProductSeeder orqali kiritildi.',
                        ]);
                    }
                }
            }
        });

        $this->command?->info(
            'Mahsulotlar va boshlang‘ich kirimlar muvaffaqiyatli yaratildi.'
        );
    }
    private function products(): array
    {
        return [
            'Cables' => [
                [
                    'part_number' => 'FC-UPC-FC-UPC-SM-035M',
                    'name' => 'FC/UPC-FC/UPC Simplex SM 9/125μm 0.35m',
                    'commodity_code' => '8544421000',
                    'quantity' => 3000,
                    'minimum_quantity' => 300,
                ],
                [
                    'part_number' => 'FC-UPC-FC-UPC-SM-10M',
                    'name' => 'FC/UPC-FC/UPC Simplex SM 9/125μm 1.0m',
                    'commodity_code' => '8544421000',
                    'quantity' => 250,
                    'minimum_quantity' => 30,
                ],
            ],

            'Chips' => [
                [
                    'part_number' => 'LM2854MH-1000-NOPB',
                    'name' => 'LM2854MH-1000/NOPB IC REG BUCK ADJ',
                    'commodity_code' => '8542319010',
                    'quantity' => 40,
                    'minimum_quantity' => 10,
                ],
                [
                    'part_number' => 'LM1117MP-25-NOPB',
                    'name' => 'LM1117MP-2.5/NOPB SOT223 2.5V',
                    'commodity_code' => '8542319010',
                    'quantity' => 80,
                    'minimum_quantity' => 10,
                ],
                [
                    'part_number' => 'LM1117MP-33-NOPB',
                    'name' => 'LM1117MP-3.3/NOPB SOT223 3.3V',
                    'commodity_code' => '8542319010',
                    'quantity' => 280,
                    'minimum_quantity' => 30,
                ],
                [
                    'part_number' => 'KSZ8863FLL',
                    'name' => 'KSZ8863FLL Microchip Technology',
                    'commodity_code' => '8542319010',
                    'quantity' => 80,
                    'minimum_quantity' => 10,
                ],
                [
                    'part_number' => 'S25FL032P0XMFI011',
                    'name' => 'S25FL032P0XMFI011 Flash Memory',
                    'commodity_code' => '8542319010',
                    'quantity' => 40,
                    'minimum_quantity' => 10,
                ],
                [
                    'part_number' => 'AT45DB321D-SU',
                    'name' => 'AT45DB321D-SU DataFlash Memory',
                    'commodity_code' => '8542319010',
                    'quantity' => 40,
                    'minimum_quantity' => 10,
                ],
                [
                    'part_number' => 'TLK2501IRCP',
                    'name' => 'TLK2501IRCP Transceiver',
                    'commodity_code' => '8542319010',
                    'quantity' => 80,
                    'minimum_quantity' => 10,
                ],
                [
                    'part_number' => 'PCA9555PW',
                    'name' => 'PCA9555PW I/O Expander',
                    'commodity_code' => '8542319010',
                    'quantity' => 80,
                    'minimum_quantity' => 10,
                ],
                [
                    'part_number' => 'XCZU2CG-2SBVA484I',
                    'name' => 'XCZU2CG-2SBVA484I FPGA',
                    'commodity_code' => '8542319010',
                    'quantity' => 10,
                    'minimum_quantity' => 3,
                ],
                [
                    'part_number' => 'STM32L552VET6',
                    'name' => 'STM32L552VET6 Microcontroller',
                    'commodity_code' => '8542319010',
                    'quantity' => 10,
                    'minimum_quantity' => 3,
                ],
                [
                    'part_number' => 'STM32F411RET6',
                    'name' => 'STM32F411RET6 Microcontroller',
                    'commodity_code' => '8542319010',
                    'quantity' => 10,
                    'minimum_quantity' => 3,
                ],
                [
                    'part_number' => '24AA025E48T-I-OT',
                    'name' => '24AA025E48T-I/OT EEPROM',
                    'commodity_code' => '8542319010',
                    'quantity' => 30,
                    'minimum_quantity' => 5,
                ],
                [
                    'part_number' => 'LTC3106EFE-PBF',
                    'name' => 'LTC3106EFE#PBF Power Management IC',
                    'commodity_code' => '8542319010',
                    'quantity' => 10,
                    'minimum_quantity' => 3,
                ],
                [
                    'part_number' => 'DS2780E',
                    'name' => 'DS2780E Battery Monitor',
                    'commodity_code' => '8542319010',
                    'quantity' => 10,
                    'minimum_quantity' => 3,
                ],
                [
                    'part_number' => 'TPS54618RTET',
                    'name' => 'TPS54618RTET Step-Down Converter',
                    'commodity_code' => '8542319010',
                    'quantity' => 10,
                    'minimum_quantity' => 3,
                ],
                [
                    'part_number' => 'TPS78511QWDRBRQ1',
                    'name' => 'TPS78511QWDRBRQ1 Voltage Regulator',
                    'commodity_code' => '8542319010',
                    'quantity' => 10,
                    'minimum_quantity' => 3,
                ],
                [
                    'part_number' => 'LM1117-SOT223',
                    'name' => 'LM1117 SOT223 Voltage Regulator',
                    'commodity_code' => '8542319010',
                    'quantity' => 30,
                    'minimum_quantity' => 5,
                ],
                [
                    'part_number' => 'MAX5026EUT-T',
                    'name' => 'MAX5026EUT+T Converter',
                    'commodity_code' => '8542319010',
                    'quantity' => 10,
                    'minimum_quantity' => 3,
                ],
                [
                    'part_number' => 'AD8338ACPZ-RL',
                    'name' => 'AD8338ACPZ-RL Amplifier',
                    'commodity_code' => '8542319010',
                    'quantity' => 10,
                    'minimum_quantity' => 3,
                ],
                [
                    'part_number' => 'MCP602-ESN',
                    'name' => 'MCP602-E/SN Operational Amplifier',
                    'commodity_code' => '8542319010',
                    'quantity' => 20,
                    'minimum_quantity' => 5,
                ],
                [
                    'part_number' => 'ISO7021D',
                    'name' => 'ISO7021D Digital Isolator',
                    'commodity_code' => '8542319010',
                    'quantity' => 10,
                    'minimum_quantity' => 3,
                ],
                [
                    'part_number' => 'STM32L4Q5RGT6',
                    'name' => 'STM32L4Q5RGT6 Microcontroller',
                    'commodity_code' => '8542319010',
                    'quantity' => 10,
                    'minimum_quantity' => 3,
                ],
            ],

            'Consumables' => [
                [
                    'part_number' => 'TPE-SHEET-1MM',
                    'name' => 'Thermoplastic Elastomer Sheet 1mm',
                    'commodity_code' => '3902100009',
                    'quantity' => 60,
                    'minimum_quantity' => 10,
                    'description' => 'Sheet size: 508mm × 252mm.',
                ],
                [
                    'part_number' => 'TPE-SHEET-05MM',
                    'name' => 'Thermoplastic Elastomer Sheet 0.5mm',
                    'commodity_code' => '3902100009',
                    'quantity' => 20,
                    'minimum_quantity' => 5,
                    'description' => 'Sheet size: 508mm × 252mm.',
                ],
                [
                    'part_number' => 'CLASP-LOCK',
                    'name' => 'Clasp Lock',
                    'commodity_code' => '7326909807',
                    'quantity' => 500,
                    'minimum_quantity' => 50,
                ],
                [
                    'part_number' => 'PROTECTIVE-LENS-D30-T5',
                    'name' => 'Protective Lens D30 × T5mm',
                    'commodity_code' => '9002900000',
                    'quantity' => 20,
                    'minimum_quantity' => 5,
                ],
            ],

            'Connectors' => [
                [
                    'part_number' => 'IDC-10',
                    'name' => 'IDC-10 Connector',
                    'commodity_code' => '8536901000',
                    'quantity' => 250,
                    'minimum_quantity' => 30,
                ],
                [
                    'part_number' => 'USBA-1J',
                    'name' => 'USB-A 1J Connector',
                    'commodity_code' => '8536901000',
                    'quantity' => 50,
                    'minimum_quantity' => 10,
                ],
                [
                    'part_number' => 'BLS-BLD-FEMALE-TERMINAL',
                    'name' => 'Metal Female Terminal for BLS/BLD Housing',
                    'commodity_code' => '8536901000',
                    'quantity' => 1000,
                    'minimum_quantity' => 100,
                ],
                [
                    'part_number' => 'CRIMP-TERMINAL-62MM',
                    'name' => '6.2mm O-Shape Wire Crimp Terminal',
                    'commodity_code' => '8536901000',
                    'quantity' => 100,
                    'minimum_quantity' => 20,
                ],
                [
                    'part_number' => 'CRIMP-TERMINAL-42MM',
                    'name' => '4.2mm O-Shape Wire Crimp Terminal',
                    'commodity_code' => '8536901000',
                    'quantity' => 100,
                    'minimum_quantity' => 20,
                ],
                [
                    'part_number' => 'FO-FC-11MM',
                    'name' => 'FO/FC 11mm Flange Round Adapter',
                    'commodity_code' => '8536901000',
                    'quantity' => 1800,
                    'minimum_quantity' => 200,
                ],
                [
                    'part_number' => 'PLS-40',
                    'name' => 'PLS-40 Pin Header',
                    'commodity_code' => '8536901000',
                    'quantity' => 200,
                    'minimum_quantity' => 30,
                ],
                [
                    'part_number' => 'PLS-40R',
                    'name' => 'PLS-40R Right-Angle Pin Header',
                    'commodity_code' => '8536901000',
                    'quantity' => 200,
                    'minimum_quantity' => 30,
                ],
                [
                    'part_number' => 'BLS-40',
                    'name' => 'BLS-40 Female Header',
                    'commodity_code' => '8536901000',
                    'quantity' => 200,
                    'minimum_quantity' => 30,
                ],
                [
                    'part_number' => 'USB2-TYPE-C-24P-SMD',
                    'name' => 'USB 2.0 Type-C 24P SMD RA',
                    'commodity_code' => '8536901000',
                    'quantity' => 5,
                    'minimum_quantity' => 2,
                ],
                [
                    'part_number' => 'IDC12-2X6',
                    'name' => 'IDC12 Connector 2×6',
                    'commodity_code' => '8536901000',
                    'quantity' => 10,
                    'minimum_quantity' => 3,
                ],
                [
                    'part_number' => 'USB-B-5788336-2-TE',
                    'name' => 'USB-B 5788336-2 TE Connector',
                    'commodity_code' => '8536901000',
                    'quantity' => 10,
                    'minimum_quantity' => 3,
                ],
            ],

            'Relays' => [
                [
                    'part_number' => 'TRA3-L-24VDC-S-2Z',
                    'name' => 'TRA3 L-24VDC-S-2Z Relay',
                    'commodity_code' => '8536411000',
                    'quantity' => 40,
                    'minimum_quantity' => 10,
                ],
                [
                    'part_number' => 'TX2-5V',
                    'name' => 'TX2-5V Relay',
                    'commodity_code' => '8536411000',
                    'quantity' => 30,
                    'minimum_quantity' => 5,
                ],
                [
                    'part_number' => 'TRA3-L-24VDC-S-2S',
                    'name' => 'TRA3 L-24VDC-S-2S Relay',
                    'commodity_code' => '8536411000',
                    'quantity' => 10,
                    'minimum_quantity' => 3,
                ],
            ],

            'Resistors' => [
                [
                    'part_number' => 'RC0603FR-0725K5L',
                    'name' => 'RC0603FR-0725K5L Resistor',
                    'commodity_code' => '8533100000',
                    'quantity' => 5000,
                    'minimum_quantity' => 500,
                ],
                [
                    'part_number' => 'ERJ-3GEYJ203V',
                    'name' => 'ERJ-3GEYJ203V Resistor',
                    'commodity_code' => '8533100000',
                    'quantity' => 100,
                    'minimum_quantity' => 20,
                ],
                [
                    'part_number' => 'ERJ-3GEYJ152V',
                    'name' => 'ERJ-3GEYJ152V Resistor',
                    'commodity_code' => '8533100000',
                    'quantity' => 100,
                    'minimum_quantity' => 20,
                ],
                [
                    'part_number' => 'ERJ-3EKF1001V',
                    'name' => 'ERJ-3EKF1001V Resistor',
                    'commodity_code' => '8533100000',
                    'quantity' => 100,
                    'minimum_quantity' => 20,
                ],
                [
                    'part_number' => 'CRCW0603511KFKEA',
                    'name' => 'CRCW0603511KFKEA Resistor',
                    'commodity_code' => '8533100000',
                    'quantity' => 100,
                    'minimum_quantity' => 20,
                ],
                [
                    'part_number' => 'CRCW060391K0JNEA',
                    'name' => 'CRCW060391K0JNEA Resistor',
                    'commodity_code' => '8533100000',
                    'quantity' => 100,
                    'minimum_quantity' => 20,
                ],
            ],

            'Inductors' => [
                [
                    'part_number' => 'PLY10AN1521R6R2',
                    'name' => 'PLY10AN1521R6R2 Inductor',
                    'commodity_code' => '8504502000',
                    'quantity' => 200,
                    'minimum_quantity' => 30,
                ],
                [
                    'part_number' => 'PLT09HN2003R0P1B',
                    'name' => 'PLT09HN2003R0P1B Inductor',
                    'commodity_code' => '8504502000',
                    'quantity' => 300,
                    'minimum_quantity' => 30,
                ],
                [
                    'part_number' => 'BLM31PG500SN1L',
                    'name' => 'BLM31PG500SN1L Ferrite Bead',
                    'commodity_code' => '8504502000',
                    'quantity' => 5000,
                    'minimum_quantity' => 500,
                ],
                [
                    'part_number' => 'BL01RN1A1D2B',
                    'name' => 'BL01RN1A1D2B Ferrite Bead',
                    'commodity_code' => '8504502000',
                    'quantity' => 200,
                    'minimum_quantity' => 30,
                ],
                [
                    'part_number' => 'H1102NL',
                    'name' => 'H1102NL Transformer',
                    'commodity_code' => '8504502000',
                    'quantity' => 20,
                    'minimum_quantity' => 5,
                ],
                [
                    'part_number' => 'LQH32PN100MN0L',
                    'name' => 'LQH32PN100MN0L Inductor',
                    'commodity_code' => '8504502000',
                    'quantity' => 50,
                    'minimum_quantity' => 10,
                ],
            ],

            'Transistors' => [
                [
                    'part_number' => 'TIP31C',
                    'name' => 'TIP31C NPN Transistor',
                    'commodity_code' => '8541210000',
                    'quantity' => 40,
                    'minimum_quantity' => 10,
                ],
                [
                    'part_number' => 'BC847C',
                    'name' => 'BC847C NPN Transistor',
                    'commodity_code' => '8541210000',
                    'quantity' => 50,
                    'minimum_quantity' => 10,
                ],
                [
                    'part_number' => 'BC857C',
                    'name' => 'BC857C PNP Transistor',
                    'commodity_code' => '8541210000',
                    'quantity' => 10,
                    'minimum_quantity' => 3,
                ],
                [
                    'part_number' => 'DMN3032LE-13',
                    'name' => 'DMN3032LE-13 MOSFET',
                    'commodity_code' => '8541210000',
                    'quantity' => 10,
                    'minimum_quantity' => 3,
                ],
                [
                    'part_number' => 'MJD31C',
                    'name' => 'MJD31C Transistor',
                    'commodity_code' => '8541210000',
                    'quantity' => 50,
                    'minimum_quantity' => 10,
                ],
                [
                    'part_number' => 'BSS138LT1G',
                    'name' => 'BSS138LT1G MOSFET',
                    'commodity_code' => '8541210000',
                    'quantity' => 20,
                    'minimum_quantity' => 5,
                ],
                [
                    'part_number' => 'IRLML6402TRPBF',
                    'name' => 'IRLML6402TRPBF MOSFET',
                    'commodity_code' => '8541210000',
                    'quantity' => 10,
                    'minimum_quantity' => 3,
                ],
            ],

            'Diodes' => [
                [
                    'part_number' => 'FR304',
                    'name' => 'FR304 Fast Recovery Diode',
                    'commodity_code' => '8541100009',
                    'quantity' => 80,
                    'minimum_quantity' => 10,
                ],
                [
                    'part_number' => '1N4007',
                    'name' => '1N4007 Rectifier Diode',
                    'commodity_code' => '8541100009',
                    'quantity' => 40,
                    'minimum_quantity' => 10,
                ],
                [
                    'part_number' => 'ZEN27-22V',
                    'name' => 'ZEN27 22V Zener Diode',
                    'commodity_code' => '8541100009',
                    'quantity' => 40,
                    'minimum_quantity' => 10,
                ],
                [
                    'part_number' => 'DL4148',
                    'name' => 'DL4148 Switching Diode',
                    'commodity_code' => '8541100009',
                    'quantity' => 40,
                    'minimum_quantity' => 10,
                ],
                [
                    'part_number' => 'SS310',
                    'name' => 'SS310 Schottky Diode',
                    'commodity_code' => '8541100009',
                    'quantity' => 40,
                    'minimum_quantity' => 10,
                ],
                [
                    'part_number' => 'KG401',
                    'name' => 'KG401 Diode',
                    'commodity_code' => '8541100009',
                    'quantity' => 500,
                    'minimum_quantity' => 50,
                ],
                [
                    'part_number' => 'SMAZ5V1-13-F',
                    'name' => 'SMAZ5V1-13-F Zener Diode',
                    'commodity_code' => '8541100009',
                    'quantity' => 30,
                    'minimum_quantity' => 5,
                ],
                [
                    'part_number' => 'SMAC20-FDICT-ND',
                    'name' => 'SMAC20-FDICT-ND TVS Diode',
                    'commodity_code' => '8541100009',
                    'quantity' => 10,
                    'minimum_quantity' => 3,
                ],
            ],

            'DC-DC Inverters' => [
                [
                    'part_number' => 'URB4803YMD-10WR3',
                    'name' => 'URB4803YMD-10WR3 Mornsun',
                    'commodity_code' => '8504403008',
                    'quantity' => 40,
                    'minimum_quantity' => 10,
                ],
                [
                    'part_number' => 'URB4805YMD-10WR3',
                    'name' => 'URB4805YMD-10WR3 Mornsun',
                    'commodity_code' => '8504403008',
                    'quantity' => 120,
                    'minimum_quantity' => 20,
                ],
                [
                    'part_number' => 'LH25-10B24',
                    'name' => 'LH25-10B24 Mornsun',
                    'commodity_code' => '8504403008',
                    'quantity' => 40,
                    'minimum_quantity' => 10,
                ],
                [
                    'part_number' => 'VRB1205YMD-20WR3',
                    'name' => 'VRB1205YMD-20WR3',
                    'commodity_code' => '8504403008',
                    'quantity' => 20,
                    'minimum_quantity' => 5,
                ],
                [
                    'part_number' => 'F0505XT-2WR3',
                    'name' => 'F0505XT-2WR3 DC-DC Converter',
                    'commodity_code' => '8504403008',
                    'quantity' => 10,
                    'minimum_quantity' => 3,
                ],
                [
                    'part_number' => 'LD30-23B24R2',
                    'name' => 'LD30-23B24R2 DC-DC Converter',
                    'commodity_code' => '8504403008',
                    'quantity' => 10,
                    'minimum_quantity' => 3,
                ],
            ],

            'Capacitors' => [
                [
                    'part_number' => 'MEX-TENTA-MKP-X2-01UF',
                    'name' => 'MEX/TENTA MKP X2 0.1μF 275VAC',
                    'commodity_code' => '8532230000',
                    'quantity' => 3000,
                    'minimum_quantity' => 300,
                ],
                [
                    'part_number' => 'VY2103M59Y5VS63V0',
                    'name' => 'Ceramic Disc Capacitor X1/Y2 0.01μF',
                    'commodity_code' => '8532230000',
                    'quantity' => 3000,
                    'minimum_quantity' => 300,
                ],
                [
                    'part_number' => 'EHR-100V-22UF',
                    'name' => 'EHR 100V 22μF 8×12mm 105C',
                    'commodity_code' => '8532230000',
                    'quantity' => 400,
                    'minimum_quantity' => 50,
                ],
                [
                    'part_number' => 'R15-Y105-Z1E-H5',
                    'name' => 'R15 Y105 Z1E H5 0.1μF 50V',
                    'commodity_code' => '8532230000',
                    'quantity' => 50,
                    'minimum_quantity' => 10,
                ],
                [
                    'part_number' => 'TAJE337K010RNJ',
                    'name' => 'TAJE337K010RNJ Tantalum Capacitor 330μF',
                    'commodity_code' => '8532230000',
                    'quantity' => 800,
                    'minimum_quantity' => 100,
                ],
                [
                    'part_number' => 'B72205S0271K101',
                    'name' => 'B72205S0271K101 EPCOS Varistor',
                    'commodity_code' => '8532230000',
                    'quantity' => 80,
                    'minimum_quantity' => 10,
                ],
                [
                    'part_number' => 'LCA-L8060-013A',
                    'name' => 'LCA L8060-013A Feed Through Capacitor',
                    'commodity_code' => '8532230000',
                    'quantity' => 1000,
                    'minimum_quantity' => 100,
                ],
                [
                    'part_number' => 'GRM32ER71A476ME15L',
                    'name' => 'GRM32ER71A476ME15L 47μF Capacitor',
                    'commodity_code' => '8532230000',
                    'quantity' => 500,
                    'minimum_quantity' => 50,
                ],
                [
                    'part_number' => '100ZLJ100M',
                    'name' => '100ZLJ100M 100ZLJ100M 10×20',
                    'commodity_code' => '8532230000',
                    'quantity' => 50,
                    'minimum_quantity' => 10,
                ],
            ],

            'Switches' => [
                [
                    'part_number' => 'R19-BBT-RED',
                    'name' => 'R19-BBT Red Switch with 200V Lamp',
                    'commodity_code' => '8536501100',
                    'quantity' => 50,
                    'minimum_quantity' => 10,
                ],
                [
                    'part_number' => 'R19-BBT-BLACK',
                    'name' => 'R19-BBT Black Switch',
                    'commodity_code' => '8536501100',
                    'quantity' => 50,
                    'minimum_quantity' => 10,
                ],
                [
                    'part_number' => 'B3W-4155',
                    'name' => 'B3W-4155 Tactile Switch',
                    'commodity_code' => '8536501100',
                    'quantity' => 50,
                    'minimum_quantity' => 10,
                ],
                [
                    'part_number' => 'SM3-04N-40S-C5',
                    'name' => 'Microswitch with Long Lever',
                    'commodity_code' => '8536501100',
                    'quantity' => 70,
                    'minimum_quantity' => 10,
                ],
                [
                    'part_number' => '12MM-ROUND-RED',
                    'name' => '12mm Switch Key Top Round Red',
                    'commodity_code' => '8536501100',
                    'quantity' => 100,
                    'minimum_quantity' => 20,
                ],
                [
                    'part_number' => '12MM-ROUND-GREY',
                    'name' => '12mm Switch Key Top Round Grey',
                    'commodity_code' => '8536501100',
                    'quantity' => 40,
                    'minimum_quantity' => 10,
                ],
                [
                    'part_number' => 'SM3-04D-40G',
                    'name' => 'SM3-04D-40G Microswitch',
                    'commodity_code' => '8536501100',
                    'quantity' => 240,
                    'minimum_quantity' => 30,
                ],
                [
                    'part_number' => 'CHS-06TA',
                    'name' => 'CHS-06TA DIP Switch',
                    'commodity_code' => '8536501100',
                    'quantity' => 10,
                    'minimum_quantity' => 3,
                ],
                [
                    'part_number' => '61082-061400LE',
                    'name' => '61082-061400LE Switch',
                    'commodity_code' => '8536501100',
                    'quantity' => 60,
                    'minimum_quantity' => 10,
                ],
                [
                    'part_number' => 'KCD1-104-RED',
                    'name' => 'KCD1-104 Red Switch',
                    'commodity_code' => '8536501100',
                    'quantity' => 100,
                    'minimum_quantity' => 20,
                ],
                [
                    'part_number' => 'KCD1-104-BLACK',
                    'name' => 'KCD1-104 Black Switch',
                    'commodity_code' => '8536501100',
                    'quantity' => 20,
                    'minimum_quantity' => 5,
                ],
            ],

            'Media Converters' => [
                [
                    'part_number' => 'TP-LINK-MC220L',
                    'name' => 'TP-Link MC220L Media Converter',
                    'commodity_code' => '8517699000',
                    'quantity' => 20,
                    'minimum_quantity' => 5,
                ],
            ],

            'Optical Modules' => [
                [
                    'part_number' => 'OP-MA635F1S3-25G',
                    'name' => 'OP-MA635F1S3 1×9 Module 2.5G SM Single Fiber',
                    'commodity_code' => '8517620002',
                    'quantity' => 500,
                    'minimum_quantity' => 50,
                ],
                [
                    'part_number' => 'OP-MA135F1S3-155M',
                    'name' => 'OP-MA135F1S3 1×9 Module 155M SM Single Fiber',
                    'commodity_code' => '8517620002',
                    'quantity' => 250,
                    'minimum_quantity' => 30,
                ],
                [
                    'part_number' => 'OPT1250-31203FTR',
                    'name' => 'OPT1250-31203FTR Optical Module',
                    'commodity_code' => '8517620002',
                    'quantity' => 20,
                    'minimum_quantity' => 5,
                ],
                [
                    'part_number' => 'SFP1G-LX-31',
                    'name' => 'SFP1G-LX-31 100BASE-LX/LH SFP 1310nm 20km',
                    'commodity_code' => '8517620002',
                    'quantity' => 50,
                    'minimum_quantity' => 10,
                ],
            ],

            'Fuses' => [
                [
                    'part_number' => 'TR5-UL-2A',
                    'name' => '382 Series TR5/UL 2A Fuse',
                    'commodity_code' => '8536101000',
                    'quantity' => 200,
                    'minimum_quantity' => 30,
                ],
                [
                    'part_number' => 'SF-2410FP300W-2',
                    'name' => 'SF-2410FP300W-2 Fuse',
                    'commodity_code' => '8536101000',
                    'quantity' => 20,
                    'minimum_quantity' => 5,
                ],
                [
                    'part_number' => 'SF-2410FP100W-2',
                    'name' => 'SF-2410FP100W-2 Fuse',
                    'commodity_code' => '8536101000',
                    'quantity' => 10,
                    'minimum_quantity' => 3,
                ],
                [
                    'part_number' => 'TR5',
                    'name' => 'TR5 Fuse',
                    'commodity_code' => '8536101000',
                    'quantity' => 40,
                    'minimum_quantity' => 10,
                ],
            ],

            'Metal Modules' => [
                [
                    'part_number' => 'EL-155-30-02',
                    'name' => 'EL 155.30.02 Metal Module',
                    'commodity_code' => '7326909807',
                    'quantity' => 1000,
                    'minimum_quantity' => 100,
                ],
            ],

            'LCD' => [
                [
                    'part_number' => 'WEA025664AWAP3N',
                    'name' => 'WEA025664AWAP3N LCD Display',
                    'commodity_code' => '8531209500',
                    'quantity' => 10,
                    'minimum_quantity' => 3,
                ],
            ],

            'Oscillators' => [
                [
                    'part_number' => 'KXO-V99-100MHZ',
                    'name' => 'KXO-V99 100 MHz Oscillator 3.2×5mm 3.3V',
                    'commodity_code' => '8541600000',
                    'quantity' => 100,
                    'minimum_quantity' => 20,
                ],
                [
                    'part_number' => 'KX-13-25MHZ',
                    'name' => 'KX-13 25 MHz Oscillator',
                    'commodity_code' => '8541600000',
                    'quantity' => 100,
                    'minimum_quantity' => 20,
                ],
                [
                    'part_number' => 'CX5032GB',
                    'name' => 'CX5032GB Oscillator',
                    'commodity_code' => '8541600000',
                    'quantity' => 20,
                    'minimum_quantity' => 5,
                ],
                [
                    'part_number' => 'KX-327NHT',
                    'name' => 'KX-327NHT Oscillator',
                    'commodity_code' => '8541600000',
                    'quantity' => 10,
                    'minimum_quantity' => 3,
                ],
                [
                    'part_number' => 'KXO-V99-33333MHZ',
                    'name' => 'KXO-V99 33.333 MHz Oscillator',
                    'commodity_code' => '8541600000',
                    'quantity' => 10,
                    'minimum_quantity' => 3,
                ],
                [
                    'part_number' => 'KXO-V99-125MHZ',
                    'name' => 'KXO-V99 125 MHz Oscillator',
                    'commodity_code' => '8541600000',
                    'quantity' => 10,
                    'minimum_quantity' => 3,
                ],
                [
                    'part_number' => 'ABM12W-25MHZ',
                    'name' => 'ABM12W 25.0000 MHz Oscillator',
                    'commodity_code' => '8541600000',
                    'quantity' => 10,
                    'minimum_quantity' => 3,
                ],
            ],

            'LED' => [
                [
                    'part_number' => 'LED0805-RED',
                    'name' => 'LED0805 Red White Diffused',
                    'commodity_code' => '8541410001',
                    'quantity' => 500,
                    'minimum_quantity' => 50,
                ],
                [
                    'part_number' => 'LED0805-GREEN',
                    'name' => 'LED0805 Green',
                    'commodity_code' => '8541410001',
                    'quantity' => 5000,
                    'minimum_quantity' => 500,
                ],
                [
                    'part_number' => 'APTD2012LCGCK',
                    'name' => 'APTD2012LCGCK Green LED',
                    'commodity_code' => '8541410001',
                    'quantity' => 5000,
                    'minimum_quantity' => 500,
                ],
                [
                    'part_number' => 'APTD2012LSURCK',
                    'name' => 'APTD2012LSURCK Red LED',
                    'commodity_code' => '8541410001',
                    'quantity' => 150,
                    'minimum_quantity' => 20,
                ],
                [
                    'part_number' => 'L-3VEGW',
                    'name' => 'L-3VEGW LED',
                    'commodity_code' => '8541410001',
                    'quantity' => 20,
                    'minimum_quantity' => 5,
                ],
                [
                    'part_number' => 'L-934GD',
                    'name' => 'L-934GD Green LED',
                    'commodity_code' => '8541410001',
                    'quantity' => 20,
                    'minimum_quantity' => 5,
                ],
                [
                    'part_number' => 'SML-LX0603SIW-TR',
                    'name' => 'SML-LX0603SIW-TR SMD Red LED',
                    'commodity_code' => '8541410001',
                    'quantity' => 50,
                    'minimum_quantity' => 10,
                ],
                [
                    'part_number' => '16MM-RGB-LED-INDICATOR',
                    'name' => '16mm Vandal Proof RGB LED Metal Indicator',
                    'commodity_code' => '8541410001',
                    'quantity' => 30,
                    'minimum_quantity' => 5,
                ],
            ],
        ];
    }
}
