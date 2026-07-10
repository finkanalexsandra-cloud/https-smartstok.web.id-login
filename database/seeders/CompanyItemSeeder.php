<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CompanyItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            [
                'kode' => 'WA 001',
                'name_part' => 'Selendang Ban',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '23.25R',
                'name_part' => 'Ban Dalam',
                'brand'     => '-',
                'stok'      => -2,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => 'FS20124',
                'name_part' => 'Fuel/Water Sparator',
                'brand'     => '-',
                'stok'      => -3,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => 'FS20123',
                'name_part' => 'Fuel Filter',
                'brand'     => '-',
                'stok'      => -3,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => 'FF5866/FF5756',
                'name_part' => 'Fuel Filter',
                'brand'     => '-',
                'stok'      => -3,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => 'RD-260',
                'name_part' => 'Kawat Las RD 2,6 mm',
                'brand'     => 'Kobelco',
                'stok'      => 0,
                'satuan'    => 'Kg'
            ],
            [
                'kode' => 'LB-52U 2,6',
                'name_part' => 'Kawat Las LB 2,6 MM',
                'brand'     => 'Kobelco',
                'stok'      => 0,
                'satuan'    => 'Kg'
            ],
            [
                'kode' => 'RD-260 3,2',
                'name_part' => 'Kawat Las RD 3,2 MM',
                'brand'     => 'Kobelco',
                'stok'      => 0,
                'satuan'    => 'Kg'
            ],
            [
                'kode' => 'LB-52U 3,2',
                'name_part' => 'Kawat Las Lb 3,2 MM',
                'brand'     => 'Kobelco',
                'stok'      => 25,
                'satuan'    => 'Kg'
            ],
            [
                'kode' => 'Mata Gerinda Potong',
                'name_part' => 'mata Gerinda Potong',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => 'AE 46 Sany',
                'name_part' => 'Oil Hidroulik',
                'brand'     => 'Sany',
                'stok'      => -8688,
                'satuan'    => 'Liter'
            ],
            [
                'kode' => 'R1401-51352',
                'name_part' => 'Assy Fuel Pump',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => 'JFC-88029',
                'name_part' => 'Fuel Filter',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => 'FF42003',
                'name_part' => 'Fuel Filter',
                'brand'     => '-',
                'stok'      => 3,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '219150-35152',
                'name_part' => 'Oil Filter',
                'brand'     => 'Yanmar',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '119502-55800',
                'name_part' => 'Fuel Filter',
                'brand'     => 'Yanmar',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '119502-55710',
                'name_part' => 'Filter Elemen',
                'brand'     => 'Yanmar',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '1230A182',
                'name_part' => 'Oil Filter',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '1770A338',
                'name_part' => 'Fuel Filter',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '35nf',
                'name_part' => 'Capacitor',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '6126-0004-0355',
                'name_part' => 'Cylinder Head Gasket',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => 'HD90149426155',
                'name_part' => 'Double Universal Axle R/H',
                'brand'     => '-',
                'stok'      => -35,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => 'L9030337A0',
                'name_part' => 'Front Output Flange',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => 'Dot 3 Prestone',
                'name_part' => 'Minyak Rem',
                'brand'     => '-',
                'stok'      => 4,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '1000053557',
                'name_part' => 'Fuel Coorse Filter Element',
                'brand'     => '-',
                'stok'      => -130,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => 'H-1 24V 100 watt',
                'name_part' => 'Lamp',
                'brand'     => '-',
                'stok'      => -97,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => 'YK23358U',
                'name_part' => 'Air Filter',
                'brand'     => '-',
                'stok'      => -63,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '1000428205',
                'name_part' => 'Enggine Oil Filter',
                'brand'     => '-',
                'stok'      => -585,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '1000053558',
                'name_part' => 'Fuel Coorse Filter Element',
                'brand'     => '-',
                'stok'      => -732,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '1000053555',
                'name_part' => 'Fuel Fine Filter',
                'brand'     => '-',
                'stok'      => -205,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => 'HD90149426154',
                'name_part' => 'Double Universal Axle L/H',
                'brand'     => '-',
                'stok'      => -38,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '240915',
                'name_part' => 'Filter AC',
                'brand'     => '-',
                'stok'      => 3,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '1900-0307-8556',
                'name_part' => 'Packing Ring Shaf',
                'brand'     => '-',
                'stok'      => -128,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '61230010239',
                'name_part' => 'Oil Filter',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '1334',
                'name_part' => 'Fuel Filter',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => 'L903033A0',
                'name_part' => 'Flange',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => 'B5029010015/16-51',
                'name_part' => 'Center Bolt',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '8503-5130-0020',
                'name_part' => 'Brake Valve',
                'brand'     => '-',
                'stok'      => 6,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '335963-20',
                'name_part' => 'V-belt Fan Radiator',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '100 A',
                'name_part' => 'Batere',
                'brand'     => '-',
                'stok'      => -18,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => 'Komatsu SAE 10',
                'name_part' => 'Oil Hidrolik',
                'brand'     => 'Komatsu',
                'stok'      => 297,
                'satuan'    => 'Liter'
            ],
            [
                'kode' => 'B50513150104',
                'name_part' => 'Clam Hose Turbo',
                'brand'     => '-',
                'stok'      => 4,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '85035130020/w69000360520',
                'name_part' => 'Break Valve',
                'brand'     => '-',
                'stok'      => 6,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => 'D291145930001',
                'name_part' => 'Mounting Engine',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '17900570085FL',
                'name_part' => 'Acelelator Pedal',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '6126-0004-0114',
                'name_part' => 'Valve Steam Seal',
                'brand'     => '-',
                'stok'      => 12,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '6126-0005-0073',
                'name_part' => 'Intake Valve',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '6126-0005-0025',
                'name_part' => 'Exsaust Valve',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => 'HD90149426036',
                'name_part' => 'Stoping Disk',
                'brand'     => '-',
                'stok'      => -20,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '160X4D1N472',
                'name_part' => 'Sir Clip For Hole',
                'brand'     => '-',
                'stok'      => -24,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => 'DZ902342030',
                'name_part' => 'Adjuster Washer',
                'brand'     => '-',
                'stok'      => 16,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '85034060162',
                'name_part' => 'Hose Steering',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => 'HD90009321207',
                'name_part' => 'Differensial case assy',
                'brand'     => '-',
                'stok'      => -5,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => 'HD90149326000',
                'name_part' => 'Cross Axle',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '30124',
                'name_part' => 'Bearing',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '81.93021.0340',
                'name_part' => 'Isolating bush',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '6126-0009-1078',
                'name_part' => 'Starting Motor',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => 'B23013000284',
                'name_part' => 'Hose',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => 'B2301030002473',
                'name_part' => 'Hose Rubber/kelinci',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '6007-8309',
                'name_part' => 'Hose ARM',
                'brand'     => '-',
                'stok'      => 3,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '14431660',
                'name_part' => 'Reducer/Final Drive',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '12304182',
                'name_part' => 'Oil Filter',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '1770A338',
                'name_part' => 'Fuel Filter',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '1000424655A',
                'name_part' => 'Oil Filter Element',
                'brand'     => '-',
                'stok'      => -196,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '160603020060A',
                'name_part' => 'Fuel Water Sparator',
                'brand'     => '-',
                'stok'      => -100,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '1000442956A',
                'name_part' => 'Fine Fuel Filter',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '10004224916A',
                'name_part' => 'Fuel Filter',
                'brand'     => '-',
                'stok'      => -98,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '160602010122A001',
                'name_part' => 'Air Filter Primary',
                'brand'     => '-',
                'stok'      => -18,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '160602010122A002',
                'name_part' => 'Air Filter Safety',
                'brand'     => '-',
                'stok'      => -18,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => 'A222399000393',
                'name_part' => 'Filter Element Of Oil Tank',
                'brand'     => '-',
                'stok'      => -17,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '151399000090A001',
                'name_part' => 'Filter, Hyroulic Reservoir',
                'brand'     => '-',
                'stok'      => -16,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '152599000394A001',
                'name_part' => 'Filter Dryer',
                'brand'     => '-',
                'stok'      => -16,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '60275959',
                'name_part' => 'Oil Transmisi',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '60275961',
                'name_part' => 'Gear Oil Midle Axle',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '60275961',
                'name_part' => 'Gear Oil Rear Axle',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '60275961',
                'name_part' => 'Gear Oil Final Drive',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '20T Kart',
                'name_part' => 'Seal Tiger',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '707132',
                'name_part' => 'Bay-Pas',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '21707133',
                'name_part' => 'Oil Filter ( Long Life)',
                'brand'     => '-',
                'stok'      => -2,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '15126069',
                'name_part' => 'Fuel Filter',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '20998367',
                'name_part' => 'Water Sparator',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '21702911',
                'name_part' => 'Air Filter Insert',
                'brand'     => '-',
                'stok'      => -2,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '15198387',
                'name_part' => 'Oil Gear',
                'brand'     => '-',
                'stok'      => 22,
                'satuan'    => 'Liter'
            ],
            [
                'kode' => '15067404',
                'name_part' => 'Oil Enggine',
                'brand'     => '-',
                'stok'      => -834,
                'satuan'    => 'Liter'
            ],
            [
                'kode' => 'GLQ008464071',
                'name_part' => 'Fuel Fine Filter Core',
                'brand'     => 'Sany',
                'stok'      => -5,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '160603020043B',
                'name_part' => 'Fuel Strainer Element.',
                'brand'     => 'Sany',
                'stok'      => -5,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '4 Lubang',
                'name_part' => 'Stop Kontak',
                'brand'     => '-',
                'stok'      => 3,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '61009389',
                'name_part' => 'Oil Filter',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '60265683',
                'name_part' => 'Fuel Filter Core',
                'brand'     => '-',
                'stok'      => -26,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => 'B222100000365',
                'name_part' => 'Oil Water Sparator Filter Element',
                'brand'     => '-',
                'stok'      => -9,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '1302020053A',
                'name_part' => 'Transmision Filter',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '61001646',
                'name_part' => 'Pressure Oil Fil',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => 'A222100000044',
                'name_part' => 'Air Filter',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => 'B222100000640',
                'name_part' => 'Safety Catridge Of Air Cleaner',
                'brand'     => '-',
                'stok'      => -43,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => 'B222100000641',
                'name_part' => 'Main Cartidge Of Air Cleaner',
                'brand'     => '-',
                'stok'      => -45,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '141501000278A007',
                'name_part' => 'Filter Element AC',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '60263068',
                'name_part' => 'Oil Filter',
                'brand'     => '-',
                'stok'      => -14,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => 'B22210000766',
                'name_part' => 'Fuel Water Sparator Elemen',
                'brand'     => '-',
                'stok'      => -16,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '60265683',
                'name_part' => 'FUEL FILTER',
                'brand'     => '-',
                'stok'      => -26,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => 'B222100000766',
                'name_part' => 'FUEL WATER SPARATOR',
                'brand'     => '-',
                'stok'      => -14,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => 'B222100000365',
                'name_part' => 'OIL FILTER SPARATOR',
                'brand'     => '-',
                'stok'      => -9,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '60263488',
                'name_part' => 'OIL FILTER',
                'brand'     => '-',
                'stok'      => -8,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '61000359',
                'name_part' => 'Oil Filter',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '60365683',
                'name_part' => 'Fuel Filter Core',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '160603020053A',
                'name_part' => 'Fuel Water Sparator',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '381601244',
                'name_part' => 'Real Blade/Guide',
                'brand'     => '-',
                'stok'      => -23,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '380902714',
                'name_part' => 'Bolt Roda',
                'brand'     => '-',
                'stok'      => 4,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '380901054',
                'name_part' => 'Nut Roda',
                'brand'     => '-',
                'stok'      => 4,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '1314-8800-09954',
                'name_part' => 'Disk Break',
                'brand'     => '-',
                'stok'      => 4,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '131401020287B073',
                'name_part' => 'Slewing Bearing',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => 'GR-01',
                'name_part' => 'Carbon Brush',
                'brand'     => 'Gerinda',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '60043809',
                'name_part' => 'Oil Filter',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => 'B222100000243',
                'name_part' => 'Fuel Cleaner',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '60151839',
                'name_part' => 'Fuel Filter Sparator',
                'brand'     => '-',
                'stok'      => -323,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '60249072',
                'name_part' => 'Diesel Fuel Filter/Rakor',
                'brand'     => '-',
                'stok'      => -165,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '60282117',
                'name_part' => 'Diesel Fuel Cleaner',
                'brand'     => '-',
                'stok'      => -314,
                'satuan'    => 'Pcs'
            ],
            [
                'kode' => '60250800',
                'name_part' => 'Fuel Filter Tank',
                'brand'     => '-',
                'stok'      => -159,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'B222100000660K',
                'name_part' => 'Out FIlter Ac',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'GLQ008359502',
                'name_part' => 'In Filter Ac',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '13227207',
                'name_part' => 'Carrier Roller',
                'brand'     => '-',
                'stok'      => -6,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'A210110000272',
                'name_part' => 'Bolt',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'B222100000494',
                'name_part' => 'Oil Filter',
                'brand'     => 'Sany',
                'stok'      => -190,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '60201220',
                'name_part' => 'Fuel Strainer Element',
                'brand'     => '-',
                'stok'      => -21,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'B2222100000521',
                'name_part' => 'Fuel Fine Filter Core',
                'brand'     => '-',
                'stok'      => -18,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'B2222100000551',
                'name_part' => 'Oil Filter',
                'brand'     => '-',
                'stok'      => -31,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '60207264',
                'name_part' => 'Safety Cartridge Of Air Cleaner',
                'brand'     => '-',
                'stok'      => -9,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '60207265',
                'name_part' => 'Main Cartidge Of Air Cleaner',
                'brand'     => '-',
                'stok'      => -9,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'A222100000119',
                'name_part' => 'Pilot Filter Element',
                'brand'     => '-',
                'stok'      => -96,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '60200365',
                'name_part' => 'Oil Return Filter',
                'brand'     => '-',
                'stok'      => -8,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'B222100000711K',
                'name_part' => 'Inner Air Filter',
                'brand'     => '-',
                'stok'      => -50,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '60250669',
                'name_part' => 'Outer Air Filter',
                'brand'     => '-',
                'stok'      => -50,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'SAE 10/Tellus 68/TP',
                'name_part' => 'Oil Hidroulic',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '60200363',
                'name_part' => 'Oil Suction Filter',
                'brand'     => '-',
                'stok'      => -8,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '60265010',
                'name_part' => 'Altenator',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'B230106000115',
                'name_part' => 'Vbelt',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '11795851',
                'name_part' => 'Pin Shaft',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '11795852',
                'name_part' => 'Plate',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'A820202002008',
                'name_part' => 'Sleeve',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '24000515',
                'name_part' => 'Spring Washer',
                'brand'     => '-',
                'stok'      => 4,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'A210111000221',
                'name_part' => 'Bolt',
                'brand'     => '-',
                'stok'      => 4,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '11297643',
                'name_part' => 'Adjusting Shim',
                'brand'     => '-',
                'stok'      => 4,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '11297642',
                'name_part' => 'Adjusting Shim',
                'brand'     => '-',
                'stok'      => 4,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '11297641',
                'name_part' => 'Adjusting Shim',
                'brand'     => '-',
                'stok'      => 4,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'GLQ0008133648',
                'name_part' => 'Filter Hydroulic',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '13289079',
                'name_part' => 'Track Roller',
                'brand'     => '-',
                'stok'      => -10,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'A210110000307',
                'name_part' => 'Bolt',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'A210491000144',
                'name_part' => 'Washer',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '60305507',
                'name_part' => 'Exhaust Flexible  Hose Ac',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '60001239',
                'name_part' => 'Hose Ac',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'B220203000007',
                'name_part' => 'Compresor Ac',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'B22990005141',
                'name_part' => 'Liquid Reservoir',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '11751558',
                'name_part' => 'Bushing',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'A820202002972',
                'name_part' => 'Shaft Sleeve',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'B230101000623',
                'name_part' => 'DSI Dust Ring',
                'brand'     => '-',
                'stok'      => 4,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'A829192919381',
                'name_part' => 'Gasket',
                'brand'     => '-',
                'stok'      => 6,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'A820102010382',
                'name_part' => 'Gasket',
                'brand'     => '-',
                'stok'      => 6,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'A210609000324',
                'name_part' => 'O-ring',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'A810312110014',
                'name_part' => 'Pin',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '11696987',
                'name_part' => 'Pin',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'A820202002974',
                'name_part' => 'Shaft Sleeve',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'A820202002973',
                'name_part' => 'Shaft Sleeve',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'A210110000352',
                'name_part' => 'Bolt',
                'brand'     => '-',
                'stok'      => 4,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'A210307000029',
                'name_part' => 'Nut',
                'brand'     => '-',
                'stok'      => 12,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'A210110000300',
                'name_part' => 'Bolt',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'B230101000622',
                'name_part' => 'DSI Dust Ring',
                'brand'     => '-',
                'stok'      => 6,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '10167595',
                'name_part' => 'Gasket',
                'brand'     => '-',
                'stok'      => 8,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '60240844',
                'name_part' => 'Control Panel AC',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'B230103002701',
                'name_part' => 'Hose',
                'brand'     => 'Sany',
                'stok'      => 4,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '15051817',
                'name_part' => 'Hose',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '13960272',
                'name_part' => 'Base Of tooht/Adaptor',
                'brand'     => '-',
                'stok'      => 8,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'SSY005708474/2915776',
                'name_part' => 'Pin Adaptor',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '11912709',
                'name_part' => 'Bucket tooth/Kuku Bucket',
                'brand'     => '-',
                'stok'      => -5,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'SY005208583',
                'name_part' => 'Cirlip/Washer',
                'brand'     => '-',
                'stok'      => -3,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'A230106000321K',
                'name_part' => 'V-Belt Ac',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'LF9009/3401544',
                'name_part' => 'OIL FILTER',
                'brand'     => '-',
                'stok'      => -14,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '175-49-11580',
                'name_part' => 'FILTER SCREEN (STEERING & GEARSHIF\'S)',
                'brand'     => '-',
                'stok'      => -21,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'FS1212/3315843',
                'name_part' => 'FUEL FILTER',
                'brand'     => '-',
                'stok'      => -30,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '175-60-27380',
                'name_part' => 'FILTER ELEMENT (HIDROULIC)',
                'brand'     => '-',
                'stok'      => -2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '6127-81-7412T',
                'name_part' => 'AIR CLEANER',
                'brand'     => '-',
                'stok'      => -2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '195-30-13191',
                'name_part' => 'Cubricator/Adjus track',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '154-43-42130',
                'name_part' => 'Sling Steering',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '07102-20503',
                'name_part' => 'Hose Steering',
                'brand'     => 'lokal',
                'stok'      => 5,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '23Y-04-30000',
                'name_part' => 'Hose',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '23Y-04-20000',
                'name_part' => 'Hose',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '175-49-11221',
                'name_part' => 'Strainer',
                'brand'     => '-',
                'stok'      => -2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '217638-20',
                'name_part' => 'V-Belt Ribid',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '07013-10120',
                'name_part' => 'Seal Transmisi',
                'brand'     => '-',
                'stok'      => 4,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'SD22-Q60XG',
                'name_part' => 'O-Ring Kit',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '154-12-1124',
                'name_part' => 'Bearing',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '195-12-12420',
                'name_part' => 'Strainer',
                'brand'     => '-',
                'stok'      => -6,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '154-12-41000',
                'name_part' => 'Service Kit',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '175-11-1111',
                'name_part' => 'Pad',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '6004111151',
                'name_part' => 'Corrosion Resistor',
                'brand'     => '-',
                'stok'      => -15,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '6001814300',
                'name_part' => 'Air Cleaner Filter',
                'brand'     => '-',
                'stok'      => -12,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'EO 30 Komatsu',
                'name_part' => 'T/M & F/D Oil',
                'brand'     => '-',
                'stok'      => -1422,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'TO 10 Komatsu',
                'name_part' => 'Hydroulic Oil',
                'brand'     => '-',
                'stok'      => -4471,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '7066301100',
                'name_part' => 'Oil Filter',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '07000-02135',
                'name_part' => 'O-Ring',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '07063-01054',
                'name_part' => 'Oil Filter/element',
                'brand'     => '-',
                'stok'      => -63,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '07000-72100',
                'name_part' => 'O-Ring',
                'brand'     => '-',
                'stok'      => -63,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '07063-01054',
                'name_part' => 'Oil Filter',
                'brand'     => '-',
                'stok'      => -63,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '07000-12135',
                'name_part' => 'O-Ring',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'SAE 15W40 komatsu',
                'name_part' => 'Enggine Oil',
                'brand'     => 'Komatsu',
                'stok'      => -11885,
                'satuan'    => 'Liter'
            ],
            [
                'part_name' => '600-211-1231',
                'name_part' => 'Oil Filter/Cartridge',
                'brand'     => 'Komatsu',
                'stok'      => -63,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '600-311-8293',
                'name_part' => 'Fuel Filter/Cartridge',
                'brand'     => 'Komatsu',
                'stok'      => -74,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '23B-60-76810',
                'name_part' => 'Elemen',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '70020-3634',
                'name_part' => 'O-Ring',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '04121-22271',
                'name_part' => 'V Belt',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '6150-11-8810',
                'name_part' => 'Gasket',
                'brand'     => '-',
                'stok'      => 6,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '6150-11-8820',
                'name_part' => 'Rubber',
                'brand'     => '-',
                'stok'      => 24,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '14x-30-00143',
                'name_part' => 'Carrier Roller',
                'brand'     => '-',
                'stok'      => -8,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Putih',
                'name_part' => 'Majun',
                'brand'     => '-',
                'stok'      => 60,
                'satuan'    => 'Kg'
            ],
            [
                'part_name' => 'P 260',
                'name_part' => 'Amplas',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'P 400',
                'name_part' => 'Amplas',
                'brand'     => '-',
                'stok'      => 10,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'P 800',
                'name_part' => 'Amplas',
                'brand'     => '-',
                'stok'      => 10,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'P 1000',
                'name_part' => 'Amplas',
                'brand'     => '-',
                'stok'      => 10,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Loctite 271',
                'name_part' => 'Logtite 271',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Blt'
            ],
            [
                'part_name' => 'Dextone',
                'name_part' => 'Lem Dextone',
                'brand'     => '-',
                'stok'      => 10,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Seal Tape',
                'name_part' => 'Seat Tape Onda',
                'brand'     => '-',
                'stok'      => 20,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Rubber 3M',
                'name_part' => 'Isolasi Rubber',
                'brand'     => '-',
                'stok'      => 4,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Halus',
                'name_part' => 'Sikat Kawat',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Kasar',
                'name_part' => 'Sikat Kawat',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Kabel Ties 3,6 mm',
                'name_part' => 'Kabel Ties 3,6 mm',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pak'
            ],
            [
                'part_name' => 'Kabel ties 4,8 mm',
                'name_part' => 'Kabel ties 4,8 mm',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pak'
            ],
            [
                'part_name' => 'Rexco 18 Merah',
                'name_part' => 'Contac Cleaner',
                'brand'     => '-',
                'stok'      => 18,
                'satuan'    => 'Btl'
            ],
            [
                'part_name' => 'Rexco 50 Kuning',
                'name_part' => 'Lubricont',
                'brand'     => '-',
                'stok'      => 15,
                'satuan'    => 'Blt'
            ],
            [
                'part_name' => 'Unibel',
                'name_part' => 'Isolasi Kabel',
                'brand'     => '-',
                'stok'      => 4,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'H-3 24 Volt',
                'name_part' => 'Lampu LED',
                'brand'     => '-',
                'stok'      => -2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Kepala Batere Kecil',
                'name_part' => 'Kepala Batere',
                'brand'     => '-',
                'stok'      => 7,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Baut Gres M9',
                'name_part' => 'Baut Greas/Nepel',
                'brand'     => '-',
                'stok'      => 5,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Aido',
                'name_part' => 'Sarung Tangan Las',
                'brand'     => '-',
                'stok'      => 3,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'M10X1,5X50',
                'name_part' => 'Bolt Nut Washer',
                'brand'     => '-',
                'stok'      => 20,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'M12x1,7x80',
                'name_part' => 'Bolt Nut Washer',
                'brand'     => '-',
                'stok'      => 25,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'M14x2,0x70',
                'name_part' => 'Bolt Nut Washer',
                'brand'     => '-',
                'stok'      => 24,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'M16x2,0x50',
                'name_part' => 'Bolt Nut Washer',
                'brand'     => '-',
                'stok'      => 30,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'M12x1,7x30',
                'name_part' => 'Bolt Nut Washer',
                'brand'     => '-',
                'stok'      => 13,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'LB-52U 4\'\'',
                'name_part' => 'Kawat Las LB-52U 4\"',
                'brand'     => '-',
                'stok'      => 5,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Sealent',
                'name_part' => 'Silikon Kaca',
                'brand'     => '-',
                'stok'      => 4,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '25x25x6',
                'name_part' => 'Mata Tuner',
                'brand'     => '-',
                'stok'      => 3,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '25x70x6',
                'name_part' => 'Mata Tuner',
                'brand'     => '-',
                'stok'      => 5,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '25x25x6 Amplas',
                'name_part' => 'Mata Tuner Amplas',
                'brand'     => '-',
                'stok'      => 5,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Kawat Las Kuningan',
                'name_part' => 'Kawat Las Kuningan',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Sc 50-6',
                'name_part' => 'Skun kabel',
                'brand'     => '-',
                'stok'      => 10,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '1,5 Skun',
                'name_part' => 'Skun Y',
                'brand'     => '-',
                'stok'      => 10,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Skun Pipi',
                'name_part' => 'Skun Pipi Male Famale',
                'brand'     => '-',
                'stok'      => 10,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Rumah Relay',
                'name_part' => 'Rumahan Relay',
                'brand'     => '-',
                'stok'      => 5,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Dudukan Fuse',
                'name_part' => 'Dudukan Fuse',
                'brand'     => '-',
                'stok'      => 7,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Bintik Hitam',
                'name_part' => 'Sarung Tangan Bintik Hitam',
                'brand'     => '-',
                'stok'      => 46,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '100x6x16 mm',
                'name_part' => 'mata Gerinda',
                'brand'     => '-',
                'stok'      => 10,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '2\'\'',
                'name_part' => 'Kuas',
                'brand'     => '-',
                'stok'      => 6,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Clam Kecil',
                'name_part' => 'Clam Selang',
                'brand'     => '-',
                'stok'      => 9,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Clam Besar',
                'name_part' => 'Clam Selang',
                'brand'     => '-',
                'stok'      => 6,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'RD-260 2,6',
                'name_part' => 'Kawat Las RD-260 2,6',
                'brand'     => '-',
                'stok'      => 5,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Fuse Besi 001',
                'name_part' => 'Fuse',
                'brand'     => '-',
                'stok'      => 10,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Fuse Besi 002',
                'name_part' => 'Fuse',
                'brand'     => '-',
                'stok'      => 10,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'O-ring Pokka',
                'name_part' => 'O-Ring Pokka',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Tebal 4\"',
                'name_part' => 'Mata Gerinda',
                'brand'     => '-',
                'stok'      => 10,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Lem Durabel',
                'name_part' => 'Lem Epoxy Durabel',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '6\" mm',
                'name_part' => 'Selang Angin',
                'brand'     => '-',
                'stok'      => 3,
                'satuan'    => 'Meter'
            ],
            [
                'part_name' => '8\" mm',
                'name_part' => 'Selang Angin',
                'brand'     => '-',
                'stok'      => 10,
                'satuan'    => 'Meter'
            ],
            [
                'part_name' => '12\" mm',
                'name_part' => 'Selang Angin',
                'brand'     => '-',
                'stok'      => 10,
                'satuan'    => 'Meter'
            ],
            [
                'part_name' => '4mm',
                'name_part' => 'JPU/Pesto',
                'brand'     => '-',
                'stok'      => 15,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '6mm',
                'name_part' => 'JPU/Pesto',
                'brand'     => '-',
                'stok'      => 17,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '8mm',
                'name_part' => 'JPU/Pesto',
                'brand'     => '-',
                'stok'      => 12,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '10mm',
                'name_part' => 'JPU/Pesto',
                'brand'     => '-',
                'stok'      => 15,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '12mm',
                'name_part' => 'JPU/Pesto',
                'brand'     => '-',
                'stok'      => 15,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '16mm',
                'name_part' => 'JPU/Pesto',
                'brand'     => '-',
                'stok'      => 15,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'SP 10 Sanden',
                'name_part' => 'Oil Kompresor',
                'brand'     => '-',
                'stok'      => 5,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Abu-abu',
                'name_part' => 'Treebond',
                'brand'     => '-',
                'stok'      => 9,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Merah',
                'name_part' => 'Treebond',
                'brand'     => '-',
                'stok'      => 7,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '15 Ampere',
                'name_part' => 'Fuse',
                'brand'     => '-',
                'stok'      => 5,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Mata Gerinda Amplas',
                'name_part' => 'Mata Gerinda Amplas',
                'brand'     => '-',
                'stok'      => 8,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Lampu Tembak 50 watt',
                'name_part' => 'Lampu LED',
                'brand'     => '-',
                'stok'      => 7,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Mata Gerinda 4\"',
                'name_part' => 'Mata Gerinda',
                'brand'     => '-',
                'stok'      => 5,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '10\" mm',
                'name_part' => 'Selang Angin',
                'brand'     => '-',
                'stok'      => 10,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '15W40 Scania',
                'name_part' => 'Oil Enggine',
                'brand'     => '-',
                'stok'      => -6846,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'SEA 15W40 Sany',
                'name_part' => 'Oil Enggine',
                'brand'     => 'Sany',
                'stok'      => -15912,
                'satuan'    => 'Liter'
            ],
            [
                'part_name' => '200 A',
                'name_part' => 'Batere',
                'brand'     => '-',
                'stok'      => -3,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'SAE 90',
                'name_part' => 'Oil Gear/ Tandem/Final Drive',
                'brand'     => '-',
                'stok'      => -5792,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Ballmerol',
                'name_part' => 'Greasing',
                'brand'     => '-',
                'stok'      => -283,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '2420827',
                'name_part' => 'Relay',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Dudukan Fuse',
                'name_part' => 'Dudukan Fuse',
                'brand'     => '-',
                'stok'      => 7,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Dudukan Relay',
                'name_part' => 'Dudukan Relay',
                'brand'     => '-',
                'stok'      => 3,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Bulat',
                'name_part' => 'Skun Kabel',
                'brand'     => '-',
                'stok'      => 5,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '5 Ampere',
                'name_part' => 'Fuse',
                'brand'     => '-',
                'stok'      => 3,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '10 Ampere',
                'name_part' => 'Fuse',
                'brand'     => '-',
                'stok'      => 5,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '20 Ampere',
                'name_part' => 'Fuse',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '25 Ampere',
                'name_part' => 'Fuse',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'DC 12 Volt / DC 24 Volt',
                'name_part' => 'Lampu LED',
                'brand'     => '-',
                'stok'      => 4,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '14525753',
                'name_part' => 'Bolt',
                'brand'     => 'Volvo EC 700',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Apnack',
                'name_part' => 'Collant',
                'brand'     => '-',
                'stok'      => -7725,
                'satuan'    => 'Liter'
            ],
            [
                'part_name' => '32 P',
                'name_part' => 'Double Stud',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '32 B',
                'name_part' => 'Bolt',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '100x2x16',
                'name_part' => 'mata Gerinda Potong',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Alkon',
                'name_part' => 'Busi',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Meditran',
                'name_part' => 'Oil Meditran',
                'brand'     => '-',
                'stok'      => 36,
                'satuan'    => 'Liter'
            ],
            [
                'part_name' => 'ATF',
                'name_part' => 'Jumbo/Power Steering',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Botol'
            ],
            [
                'part_name' => 'Q151B242401F2',
                'name_part' => 'Bolt',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '171081-55910',
                'name_part' => 'Fuel Filter',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '119305-25151',
                'name_part' => 'Filter Oil',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '119810-55650',
                'name_part' => 'Fuel Filter',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '129150-35170',
                'name_part' => 'Oil Filter',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'GLQ009244827',
                'name_part' => 'Pilot filter Element',
                'brand'     => '-',
                'stok'      => 5,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'C-1501',
                'name_part' => 'Oil Filter',
                'brand'     => 'Sakura',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '60331163K',
                'name_part' => 'Seal Joistick',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '4915398',
                'name_part' => 'Water Pump',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'SG116340-73502P',
                'name_part' => 'Blower Motor',
                'brand'     => '-',
                'stok'      => -2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '32 A',
                'name_part' => 'MCB 1 Phasa',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '21186955',
                'name_part' => 'Air Filter',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '3 Lobang',
                'name_part' => 'Stop Kontak',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '60266514',
                'name_part' => 'Seal Kit Center Join',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Air Hujan',
                'name_part' => 'Air Batere',
                'brand'     => '-',
                'stok'      => 20,
                'satuan'    => 'Botol'
            ],
            [
                'part_name' => '160604020055B',
                'name_part' => 'Diesel Fuel Cleaner',
                'brand'     => '-',
                'stok'      => 22,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '40 Ampere',
                'name_part' => 'Batere',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'A82020500081',
                'name_part' => 'Internal Join Motor Travel',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '151008261308A',
                'name_part' => 'Rubber Hose',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '151008261307A',
                'name_part' => 'Rubber Hose',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '151008261113A',
                'name_part' => 'Rubber Hose',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '151008261306A',
                'name_part' => 'Rubber Hose',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '4914308',
                'name_part' => 'Injector',
                'brand'     => '-',
                'stok'      => -4,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Kabal Las',
                'name_part' => 'Kabal Las',
                'brand'     => '-',
                'stok'      => 10,
                'satuan'    => 'Meter'
            ],
            [
                'part_name' => '40 Ampere',
                'name_part' => 'Batere',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '95 Ampere',
                'name_part' => 'Batere',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '154-13-13360',
                'name_part' => 'Bearing',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '07000-72130',
                'name_part' => 'O-ring',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '6108454',
                'name_part' => 'Left Whell',
                'brand'     => '-',
                'stok'      => 4,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '61018455',
                'name_part' => 'Left lower Shaft',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '60071791',
                'name_part' => 'Wind Shield',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '1309-8800-0003',
                'name_part' => 'Scraper Rod',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '1309-8800-0004',
                'name_part' => 'Wiper',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '1309-8800-0002',
                'name_part' => 'Wiper Motor',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '60107883K',
                'name_part' => 'Kit D',
                'brand'     => '-',
                'stok'      => 4,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '60266514K',
                'name_part' => 'Kit Join Stick',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '60088110',
                'name_part' => 'Transmistan',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '60115291',
                'name_part' => 'Throttle Cable',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '2192478',
                'name_part' => 'Sealing ST/Karet',
                'brand'     => 'Scaania',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'LNF2416K',
                'name_part' => 'Extra Fan',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '154-70-1002',
                'name_part' => 'Universal Join',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '80W90 SANY',
                'name_part' => 'Oil Gear',
                'brand'     => '-',
                'stok'      => -2902,
                'satuan'    => 'Liter'
            ],
            [
                'part_name' => '14X-30-00088',
                'name_part' => 'Roller Track ( Single )',
                'brand'     => '-',
                'stok'      => -46,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '14X-30-00097',
                'name_part' => 'Roller Track ( Double )',
                'brand'     => '-',
                'stok'      => -20,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'AF25550',
                'name_part' => 'Air Filter',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'LF3536',
                'name_part' => 'Filter tube',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '16010204005',
                'name_part' => 'Fuel Strainer',
                'brand'     => '-',
                'stok'      => -2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '160102070182A001',
                'name_part' => 'Air Filter Element',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '16Y-60-17002',
                'name_part' => 'Oiling Cap',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'DZ9112340228',
                'name_part' => 'Packing Ring (R/H)',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '14X-27-15112',
                'name_part' => 'Teeht, Segmen, Spoket',
                'brand'     => '-',
                'stok'      => -12,
                'satuan'    => 'Set'
            ],
            [
                'part_name' => '8 mm Lurus',
                'name_part' => 'Fitting Greas',
                'brand'     => '-',
                'stok'      => 35,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '10 mm Lurus',
                'name_part' => 'Fitting Greas',
                'brand'     => '-',
                'stok'      => 20,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '11 mm Lurus',
                'name_part' => 'Fitting Greas',
                'brand'     => '-',
                'stok'      => 20,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '8 mm Bengkok',
                'name_part' => 'Fitting Greas',
                'brand'     => '-',
                'stok'      => 20,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Kaca las Hitam',
                'name_part' => 'Kaca las Hitam',
                'brand'     => '-',
                'stok'      => 12,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Kaca Las Putih',
                'name_part' => 'Kaca las Putih',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Catting tip no 2',
                'name_part' => 'Nozzele',
                'brand'     => '-',
                'stok'      => 3,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Morris',
                'name_part' => 'Presure Regulator',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Fakiro',
                'name_part' => 'Karet Tubles',
                'brand'     => '-',
                'stok'      => 3,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Gg Plastik',
                'name_part' => 'Alat Tambal Ban',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '(1\'\')',
                'name_part' => 'O-Ring Viton',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '(6\'\')',
                'name_part' => 'O-Ring Viton',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'DC 12 Volt / DC 24 Volt Kecil',
                'name_part' => 'Lampu LED',
                'brand'     => '-',
                'stok'      => 10,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Dekton',
                'name_part' => 'Plastik Steel',
                'brand'     => '-',
                'stok'      => 5,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '3\'\' Clam',
                'name_part' => 'Clam Selang',
                'brand'     => '-',
                'stok'      => 8,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Baut angin',
                'name_part' => 'Baut angin',
                'brand'     => '-',
                'stok'      => 20,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'M8x50mm',
                'name_part' => 'Bolt Nut Washer',
                'brand'     => '-',
                'stok'      => 30,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'M6x30mm',
                'name_part' => 'Bolt Nut Washer',
                'brand'     => '-',
                'stok'      => 30,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'm20x85mm',
                'name_part' => 'Bolt Nut Washer',
                'brand'     => '-',
                'stok'      => 30,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'm8x30mm',
                'name_part' => 'Bolt Nut Washer',
                'brand'     => '-',
                'stok'      => 30,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Wypall X60',
                'name_part' => 'Wipper Kimberly',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Box'
            ],
            [
                'part_name' => '4914636',
                'name_part' => 'Universal Join',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Kepala Greas',
                'name_part' => 'Kepala Greas',
                'brand'     => '-',
                'stok'      => 20,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '60251436',
                'name_part' => 'Oil Suction Filter',
                'brand'     => '-',
                'stok'      => -40,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Kepala Greas',
                'name_part' => 'Kepala Greas',
                'brand'     => '-',
                'stok'      => 20,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '60251436',
                'name_part' => 'Oil Suction Filter',
                'brand'     => '-',
                'stok'      => -40,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'FDH9014934603001',
                'name_part' => 'Whel Reduser Assembly',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'HD90149426034',
                'name_part' => 'O Stlye Packing ring',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'HD90149426031',
                'name_part' => 'Central Gear',
                'brand'     => '-',
                'stok'      => 7,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'DZ90149346002',
                'name_part' => 'Stoping Washer',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'DZ9112342023',
                'name_part' => 'Inside Gear Ring',
                'brand'     => '-',
                'stok'      => -2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '4056A199',
                'name_part' => 'Ling I Satabil R/H',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '4056A198',
                'name_part' => 'Ling I Stabil L/H',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '603200655',
                'name_part' => 'Gasket Injector',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '60126312',
                'name_part' => 'Shutdown Device',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '12168856',
                'name_part' => 'Carrier Roller',
                'brand'     => '-',
                'stok'      => -6,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Kepala Batere TW',
                'name_part' => 'Kepala Batere Tw',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '21168827',
                'name_part' => 'Housing Filter',
                'brand'     => 'Volvo',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'M12992374',
                'name_part' => 'Bearing Hub/ Nap Roda',
                'brand'     => 'Triton',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '4605A284',
                'name_part' => 'Kampas Rem Depan',
                'brand'     => 'Triton',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '4600A106',
                'name_part' => 'Kampas Rem Belakang',
                'brand'     => 'Triton',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '15142332',
                'name_part' => 'Collant Volvo',
                'brand'     => '-',
                'stok'      => 100,
                'satuan'    => 'Liter'
            ],
            [
                'part_name' => '16143028',
                'name_part' => 'Transmision Oil',
                'brand'     => '-',
                'stok'      => -1767,
                'satuan'    => 'Liter'
            ],
            [
                'part_name' => 'Tyre 23.5 R25',
                'name_part' => 'Tyre',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Oring Tyre',
                'name_part' => 'Oring Tyre',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '702-12-130001',
                'name_part' => 'Servo Valve',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '170-27-12520',
                'name_part' => 'O-Ring',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '198-30-16612',
                'name_part' => 'Floting Seal',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '170-27-12340',
                'name_part' => 'O-Ring',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Stop Kontak',
                'name_part' => 'Stop Kontak',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '154-27-12341',
                'name_part' => 'Bushing',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '04020-01024',
                'name_part' => 'Pin',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '154-30-128530',
                'name_part' => 'Bearing Cover',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '01011-52410',
                'name_part' => 'Bolt',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '01011-52450',
                'name_part' => 'Nut',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '154-27-12273A',
                'name_part' => 'Tooth Block',
                'brand'     => '-',
                'stok'      => -12,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '155-22-1218',
                'name_part' => 'Nut',
                'brand'     => '-',
                'stok'      => 50,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '01803-02228',
                'name_part' => 'Bolt',
                'brand'     => '-',
                'stok'      => 50,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '1515A295',
                'name_part' => 'Turbo Assy',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '5715360',
                'name_part' => 'Fuel Filter',
                'brand'     => 'BOMAG',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '5710640',
                'name_part' => 'V-Belt',
                'brand'     => 'BOMAG',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '6405A284',
                'name_part' => 'Pad Kit',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'DZ91149346000',
                'name_part' => 'Quil Roller Bearing',
                'brand'     => '-',
                'stok'      => -104,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'DZ9112342025',
                'name_part' => 'Stoping Washer',
                'brand'     => '-',
                'stok'      => 5,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'HD90149346030',
                'name_part' => 'Planet Shaft',
                'brand'     => '-',
                'stok'      => -8,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '5010010036',
                'name_part' => 'Planet Shaft',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'HD90149346014',
                'name_part' => 'Space Ring',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'DZ9112342041',
                'name_part' => 'Stoping Washer',
                'brand'     => '-',
                'stok'      => -10,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '85016020003',
                'name_part' => 'Cluth Servo',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '9179230013',
                'name_part' => 'Servo',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '11221884',
                'name_part' => 'Sproket',
                'brand'     => '-',
                'stok'      => -2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '60051464',
                'name_part' => 'Bolt',
                'brand'     => '-',
                'stok'      => -264,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '60110067',
                'name_part' => 'Nut',
                'brand'     => '-',
                'stok'      => -264,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '10029010003',
                'name_part' => 'U Bolt',
                'brand'     => '-',
                'stok'      => 3,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '16 X 260',
                'name_part' => 'Center Bolt',
                'brand'     => '-',
                'stok'      => 4,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Q363B20',
                'name_part' => 'Nut U Bolt',
                'brand'     => '-',
                'stok'      => 10,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'DZ911232027',
                'name_part' => 'Packing Seat',
                'brand'     => '-',
                'stok'      => 4,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '850110104',
                'name_part' => 'Fuel Tank Cap',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '17336824',
                'name_part' => 'Expansion Tank',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '614150004',
                'name_part' => 'Oil Pan Gasket',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '1000146436',
                'name_part' => 'Oil Pan Assembly',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '81560110187',
                'name_part' => 'Bolt T/M',
                'brand'     => '-',
                'stok'      => 15,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '90003813537',
                'name_part' => 'Bolt T/M',
                'brand'     => '-',
                'stok'      => 15,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'M22 Stud',
                'name_part' => 'Stud Bolt',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '60014121',
                'name_part' => 'Oil Return Filter',
                'brand'     => '-',
                'stok'      => -41,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'JS180-1601029-1',
                'name_part' => 'JS Proot Cover',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'JS180-1601030-2',
                'name_part' => 'Spacer',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '705180-1601021',
                'name_part' => 'Relase York',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Q43125',
                'name_part' => 'Snap Ring',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'JS180-1601030-3',
                'name_part' => 'Relase York Shaft',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '85016000006',
                'name_part' => 'Relase Bearing',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '164-040-02000',
                'name_part' => 'Cover Tangki',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '85012000200',
                'name_part' => 'Flexsible Hose',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '3\"',
                'name_part' => 'Clam',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '150-04-13260',
                'name_part' => 'Bearimg',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '07103-20612',
                'name_part' => 'Hose Hidroulic',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '3076811/3095738',
                'name_part' => 'Piston Engine',
                'brand'     => '-',
                'stok'      => -4,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '4089489',
                'name_part' => 'Set Ring Piston',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '214950',
                'name_part' => 'Bearing Rod',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '4058790',
                'name_part' => 'Gasket Cylinder Head',
                'brand'     => '-',
                'stok'      => 5,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '175755',
                'name_part' => 'Ring Retaining',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '191970',
                'name_part' => 'Pin Piston',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '3055099',
                'name_part' => 'Liner Cylinder',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '215090',
                'name_part' => 'Seal',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '35110073310',
                'name_part' => 'Air Drayer',
                'brand'     => '-',
                'stok'      => -4,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '79000570084',
                'name_part' => 'Asselelator',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'T2662',
                'name_part' => 'Hose',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '02760-05025',
                'name_part' => 'Hose',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '314R2',
                'name_part' => 'Hose',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '3067459',
                'name_part' => 'Gasket',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '07102-20404',
                'name_part' => 'Hose',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'SL-1674',
                'name_part' => 'Lower Mirror',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'SL-631',
                'name_part' => 'Rear View Mirror',
                'brand'     => '-',
                'stok'      => -2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'DZ9112340427',
                'name_part' => 'Quil Roller Bearing',
                'brand'     => '-',
                'stok'      => 16,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'NO 1',
                'name_part' => 'Spring',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'M14X2,5X26',
                'name_part' => 'Center Bolt',
                'brand'     => '-',
                'stok'      => 3,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '84035060330',
                'name_part' => 'Hose Chamber',
                'brand'     => '-',
                'stok'      => -46,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'SL-632',
                'name_part' => 'Wid Field Mirror',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '3/8\" R2P 660 cm',
                'name_part' => 'Hose',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '1/2\" R2P 32 cm',
                'name_part' => 'Hose',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '1/2\" R2P 37 cm',
                'name_part' => 'Hose',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '3/4\" R2P 12 cm',
                'name_part' => 'Hose',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '3/4\" R2P 39 cm',
                'name_part' => 'Hose',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'DZ9114320902',
                'name_part' => 'Axle Seal Ring',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'DZ9112320920',
                'name_part' => 'Grease Packing',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '8503400094',
                'name_part' => 'Pump Steering',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'LHD9000932120701',
                'name_part' => 'Cross Axle Assembly',
                'brand'     => '-',
                'stok'      => -20,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'B5022020016',
                'name_part' => 'Propeller Shaft Assy',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '1202-5030-3008',
                'name_part' => 'Relay kaki 4',
                'brand'     => '-',
                'stok'      => 5,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '5680-2205080',
                'name_part' => 'Universal Join (Gimbal)',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '6126-3003-0007',
                'name_part' => 'Sensor Speed',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '56245125LC',
                'name_part' => 'Tiping Valve',
                'brand'     => '-',
                'stok'      => -2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '85029010078',
                'name_part' => 'Washer',
                'brand'     => '-',
                'stok'      => 22,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '85029010075',
                'name_part' => 'Spring Pin',
                'brand'     => '-',
                'stok'      => 6,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Q151B16507F61',
                'name_part' => 'Hex Srew M16X75',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Q151C12757F61',
                'name_part' => 'HEX Bolt M12X1,5',
                'brand'     => '-',
                'stok'      => 5,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Q33412T13F61',
                'name_part' => 'Locking Nut M12X75',
                'brand'     => '-',
                'stok'      => 10,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '99000520078',
                'name_part' => 'Front Steel Bushing',
                'brand'     => '-',
                'stok'      => 10,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Q150B1655',
                'name_part' => 'Hex Screw',
                'brand'     => '-',
                'stok'      => 8,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '17,3-25',
                'name_part' => 'Tyre',
                'brand'     => '-',
                'stok'      => -7,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '85017030005',
                'name_part' => 'Bolt Join',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '154-70-11314',
                'name_part' => 'Blade',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '154-81-11191',
                'name_part' => 'Blade',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '81.35608.0020',
                'name_part' => 'Cross Axle',
                'brand'     => '-',
                'stok'      => -17,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '81.35108.0067',
                'name_part' => 'Planetary Gear',
                'brand'     => '-',
                'stok'      => -74,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'HD95129320104',
                'name_part' => 'Gasket',
                'brand'     => '-',
                'stok'      => -82,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'HD95129320101',
                'name_part' => 'Washer',
                'brand'     => '-',
                'stok'      => -41,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'FHD9014934603001',
                'name_part' => 'Final Drive Assembly',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '81365040002',
                'name_part' => 'Pin',
                'brand'     => '-',
                'stok'      => -5,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '35180011850',
                'name_part' => 'Relay Valve Belakang',
                'brand'     => '-',
                'stok'      => -14,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'DZ95259360102',
                'name_part' => 'Relay Valve Depan',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '81352040017',
                'name_part' => 'Stoping Washer',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '8503406002',
                'name_part' => 'Hose',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'HDP012P320020',
                'name_part' => 'Gear',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '65710640',
                'name_part' => 'Oil Filter',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '65716779',
                'name_part' => 'Fuel Filter',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '65825015',
                'name_part' => 'Water Sparator',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'HD95129320225',
                'name_part' => 'Washer',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'HD90149346096',
                'name_part' => 'Row Steep Roller Bearing',
                'brand'     => '-',
                'stok'      => -13,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'DZ90149326024',
                'name_part' => 'Insert Gear',
                'brand'     => '-',
                'stok'      => -31,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '30312',
                'name_part' => 'Bearing',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '60197801',
                'name_part' => 'Bolt',
                'brand'     => '-',
                'stok'      => 60,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '21001338',
                'name_part' => 'Washer',
                'brand'     => '-',
                'stok'      => 60,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '61002564P',
                'name_part' => 'Washer',
                'brand'     => '-',
                'stok'      => 10,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '61002633P',
                'name_part' => 'Clip',
                'brand'     => '-',
                'stok'      => -9,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '61011820',
                'name_part' => 'Pointed Bucket Tooth',
                'brand'     => '-',
                'stok'      => -11,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '61002588P',
                'name_part' => 'Tooth Pin',
                'brand'     => '-',
                'stok'      => -11,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '61002586K',
                'name_part' => 'Base Of Tooth',
                'brand'     => '-',
                'stok'      => 3,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '17,5-25',
                'name_part' => 'Tyre',
                'brand'     => '-',
                'stok'      => -3,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'X01182953',
                'name_part' => 'Fuel Insert',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '170-27-00021',
                'name_part' => 'Floating Seal Assy',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '170-22-1234',
                'name_part' => 'Floating Seal',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '5/8 R.2 P.153 CM',
                'name_part' => 'Hose Steering',
                'brand'     => '-',
                'stok'      => 5,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '3/8 P.386',
                'name_part' => 'Hose AC',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '5/8 P.295 CM',
                'name_part' => 'Hose AC',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '154-13-41160',
                'name_part' => 'Bearing',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '195-27-11260',
                'name_part' => 'Lock',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '1452557',
                'name_part' => 'Bold',
                'brand'     => '-',
                'stok'      => 5,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '134-03A-00009',
                'name_part' => 'Hose Collent',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '6126-0006-1747',
                'name_part' => 'V-Belt 10 PK',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '6126-0006-1752',
                'name_part' => 'V-Belt 8 PK',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '14171738',
                'name_part' => 'V-betl altenator',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '60336068',
                'name_part' => 'V-Belt',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'LT245/75 R16',
                'name_part' => 'Tyre',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Set'
            ],
            [
                'part_name' => 'DZ025030303008',
                'name_part' => 'Relay',
                'brand'     => '-',
                'stok'      => 5,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '07109-20411',
                'name_part' => 'Hose Telblide',
                'brand'     => '-',
                'stok'      => 4,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '154-30-11141',
                'name_part' => 'Oil Cylinder',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '61560010029',
                'name_part' => 'Bushing',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '81352040217',
                'name_part' => 'Washer Kuningan',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '07034060311-1',
                'name_part' => 'Hose Steering',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '612600-080275',
                'name_part' => 'O-Ring Beanjo 24MM',
                'brand'     => '-',
                'stok'      => 5,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '1B982-77',
                'name_part' => 'O-Ring Beanjo 26MM',
                'brand'     => '-',
                'stok'      => 5,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'DZ9112440531',
                'name_part' => 'Relase Spiring',
                'brand'     => '-',
                'stok'      => 3,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'DZ90149446001',
                'name_part' => 'Brake Assembly',
                'brand'     => '-',
                'stok'      => -8,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'DZ911244029',
                'name_part' => 'Repait Brake',
                'brand'     => '-',
                'stok'      => -200,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '07200-24132',
                'name_part' => 'Hose',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '1\" R1 P8M',
                'name_part' => 'Hose',
                'brand'     => '-',
                'stok'      => 8,
                'satuan'    => 'Meter'
            ],
            [
                'part_name' => '85029110055',
                'name_part' => 'Stoper',
                'brand'     => '-',
                'stok'      => 3,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '3/4 R2 P 1000 CM',
                'name_part' => 'Hose WT',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '3/4 P 44 CM',
                'name_part' => 'Hose Steering',
                'brand'     => '-',
                'stok'      => 3,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '160102040057A002',
                'name_part' => 'Filter Insert',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '81.36304.0002',
                'name_part' => 'Pin',
                'brand'     => '-',
                'stok'      => -2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'DZ91124101000',
                'name_part' => 'Washer',
                'brand'     => '-',
                'stok'      => 5,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '35130010060',
                'name_part' => 'Air Drayer',
                'brand'     => '-',
                'stok'      => -30,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '71907741K',
                'name_part' => 'Seal Kit',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '90003550946',
                'name_part' => 'Ebolow',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '160XN4N472',
                'name_part' => 'Snap Ring (B)',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '06.29010.0426',
                'name_part' => 'Snap Ring (K)',
                'brand'     => '-',
                'stok'      => 8,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'B7013150189',
                'name_part' => 'Hose Turbo',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '302094320',
                'name_part' => 'Gasket',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'A3067459',
                'name_part' => 'Gasket',
                'brand'     => '-',
                'stok'      => 3,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '154-03A-00009',
                'name_part' => 'Hose',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '4295802',
                'name_part' => 'Kit',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '4915302',
                'name_part' => 'Kit',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '154-02-11594',
                'name_part' => 'Hose Collent',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '195-03-11361',
                'name_part' => 'Gasket',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '07000-13045',
                'name_part' => 'O-Ring',
                'brand'     => '-',
                'stok'      => 4,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '07000-12070',
                'name_part' => 'O-Ring',
                'brand'     => '-',
                'stok'      => 4,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '3017750',
                'name_part' => 'Gasket',
                'brand'     => '-',
                'stok'      => 4,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '389-1085-1',
                'name_part' => 'Tranmision Filter',
                'brand'     => '-',
                'stok'      => -55,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '56245830',
                'name_part' => 'Hyd Return Filter',
                'brand'     => '-',
                'stok'      => -22,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '56246392',
                'name_part' => 'Hyd Element Filter',
                'brand'     => '-',
                'stok'      => -17,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '56246392',
                'name_part' => 'Hyd Air Catridge',
                'brand'     => '-',
                'stok'      => -17,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'YH-0620',
                'name_part' => 'High Presure Filter',
                'brand'     => '-',
                'stok'      => -27,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '150 A',
                'name_part' => 'Batere',
                'brand'     => '-',
                'stok'      => -2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '3076811(5476165)',
                'name_part' => 'Piston',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '380182610',
                'name_part' => 'Liner',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '215690',
                'name_part' => 'O-Ring Liner',
                'brand'     => '-',
                'stok'      => 3,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'SD22-QC0XQ',
                'name_part' => 'O-Ring',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '3801260-10',
                'name_part' => 'Metal Conrout',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '922030300011A',
                'name_part' => 'Feed Pump Assy',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '1/4 R1 P24 CM',
                'name_part' => 'Hose',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '1/4 R2 P 20 CM',
                'name_part' => 'Hose',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'VOE15142332',
                'name_part' => 'Collant Volvo',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '87039180005',
                'name_part' => 'Repair Kit',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '500013777',
                'name_part' => 'Srew',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'B00012561',
                'name_part' => 'Bearing',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '500012581',
                'name_part' => 'Air Compresor',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '500012584',
                'name_part' => 'Gear',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'D02A-118-0B',
                'name_part' => 'Glary',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '515019977',
                'name_part' => 'Oil Filter',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '07103-20613',
                'name_part' => 'Hose',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '60034226',
                'name_part' => 'Oil Filter',
                'brand'     => '-',
                'stok'      => -3,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '60242352',
                'name_part' => 'Diesel Fuel filter',
                'brand'     => '-',
                'stok'      => -4,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '60208878',
                'name_part' => 'Fuel Filter',
                'brand'     => '-',
                'stok'      => -4,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '60208879',
                'name_part' => 'Fuel Filter',
                'brand'     => '-',
                'stok'      => -3,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '60247816',
                'name_part' => 'Presure Oil',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'B230101000588',
                'name_part' => '0-Ring',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '60112246',
                'name_part' => 'O-Ring',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '07436-72202',
                'name_part' => 'Steering Pump',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '23Y-17B-0000',
                'name_part' => 'Steering Clucth',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '154-22-11230',
                'name_part' => 'Friction Disk',
                'brand'     => '-',
                'stok'      => 11,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '175-22-21160',
                'name_part' => 'Tooth',
                'brand'     => '-',
                'stok'      => 12,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '175-22-2114',
                'name_part' => 'Piston',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'DZ9112340227',
                'name_part' => 'Packing Ring',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'DZ9112440529',
                'name_part' => 'Bolt Rivet',
                'brand'     => '-',
                'stok'      => 100,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '759*160516',
                'name_part' => 'Kampas Rem',
                'brand'     => '-',
                'stok'      => 4,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '3076489',
                'name_part' => 'Thermostart',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '21MD.00038',
                'name_part' => 'Bolt & Nut',
                'brand'     => '-',
                'stok'      => 50,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'F81.35100.66020',
                'name_part' => 'Differential Assembly (With Bearing)',
                'brand'     => '-',
                'stok'      => -15,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'DZ90149326010',
                'name_part' => 'Grease Shaft',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'HD9512932010',
                'name_part' => 'Shaft Gear',
                'brand'     => '-',
                'stok'      => -6,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'DZ95129320091',
                'name_part' => 'Differential Case',
                'brand'     => '-',
                'stok'      => -6,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '81.35110.00465F',
                'name_part' => 'Cover Differential',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '154-20-10002',
                'name_part' => 'Join Universal',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '154-15-31000A',
                'name_part' => 'Seal Kit Transmision',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '595022',
                'name_part' => 'Liquid Contact',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '60329064',
                'name_part' => 'Electric Proportional',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '07102-206012',
                'name_part' => 'Hose',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '800345918',
                'name_part' => 'Chain Tandem XCMG',
                'brand'     => '-',
                'stok'      => -2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '154-33-13100',
                'name_part' => 'Brake Steering',
                'brand'     => '-',
                'stok'      => 2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '6691-11-4790',
                'name_part' => 'Hose Radiator',
                'brand'     => '-',
                'stok'      => -6,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '07102-20403',
                'name_part' => 'Hose',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '3/4\" P113 CM',
                'name_part' => 'Hose',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '3/4 R2 P130 CM',
                'name_part' => 'Hose',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '8PK1850',
                'name_part' => 'V-Belt',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'B75',
                'name_part' => 'V-Belt',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'DZ90149326026',
                'name_part' => 'Collect Oil Cap',
                'brand'     => '-',
                'stok'      => -5,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'DZ90149326025',
                'name_part' => 'Half Shaft Gear',
                'brand'     => '-',
                'stok'      => -9,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'P. 5/8 P4M',
                'name_part' => 'Hose AC',
                'brand'     => '-',
                'stok'      => 1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'DZ9112320275',
                'name_part' => 'Packing Block',
                'brand'     => '-',
                'stok'      => -2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '87016000002',
                'name_part' => 'Disc Clutch',
                'brand'     => '-',
                'stok'      => -19,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '1200R20',
                'name_part' => 'Tyre',
                'brand'     => '-',
                'stok'      => -17,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '23,5 R25',
                'name_part' => 'Tyre Depan',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '81.93020.0452',
                'name_part' => 'Bush',
                'brand'     => '-',
                'stok'      => -10,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'HD90129320020',
                'name_part' => 'Column Gear',
                'brand'     => '-',
                'stok'      => -12,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'DYXL-F160L-16N7-D',
                'name_part' => 'Priority Valve',
                'brand'     => '-',
                'stok'      => -2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '30214',
                'name_part' => 'Bearing',
                'brand'     => '-',
                'stok'      => -9,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '06.32609.0065',
                'name_part' => 'Row Steep Roller Bearing',
                'brand'     => '-',
                'stok'      => -8,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '85035060403',
                'name_part' => 'Hose Air',
                'brand'     => '-',
                'stok'      => -2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'HD95129320255',
                'name_part' => 'Washer Kuningan',
                'brand'     => '-',
                'stok'      => -14,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '81.35106.0040',
                'name_part' => 'Gear',
                'brand'     => '-',
                'stok'      => -10,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '155-30-00233-01',
                'name_part' => 'Carrier Roller',
                'brand'     => '-',
                'stok'      => -13,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '154-70-16270',
                'name_part' => 'Pin',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '60286578',
                'name_part' => 'Hydroulic Pump',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '154-27-12320',
                'name_part' => 'Bolt',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'DZ90149326030',
                'name_part' => 'Axle Shaft Gear',
                'brand'     => '-',
                'stok'      => -2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '3533400059',
                'name_part' => 'Oil Seal',
                'brand'     => '-',
                'stok'      => -13,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '14X-32-11130',
                'name_part' => 'Track Link',
                'brand'     => '-',
                'stok'      => -7,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '23Y-41-A01',
                'name_part' => 'Track Link Assy',
                'brand'     => '-',
                'stok'      => -4,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'HD90149366014',
                'name_part' => 'Brake Chamber',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'HD90149366056',
                'name_part' => 'Brake Chamber',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '3530-000-090-2',
                'name_part' => 'Karet Chamber',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '85022020017',
                'name_part' => 'Propeller Shaft Assy',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '20240827-001',
                'name_part' => 'Integral Balls',
                'brand'     => '-',
                'stok'      => -2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '84029110006-1',
                'name_part' => 'Integral Balls',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'A250100000174',
                'name_part' => 'Sight Glass',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '12670075',
                'name_part' => 'Track Assembly',
                'brand'     => '-',
                'stok'      => -2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'SSY009091682',
                'name_part' => 'Track Roller',
                'brand'     => '-',
                'stok'      => -12,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '155-30-25125',
                'name_part' => 'Track Roller Single',
                'brand'     => '-',
                'stok'      => -10,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '150-30-25115',
                'name_part' => 'Track Roller Double',
                'brand'     => '-',
                'stok'      => -4,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '3533400027',
                'name_part' => 'Oil Seal',
                'brand'     => '-',
                'stok'      => -8,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '3533400026',
                'name_part' => 'Oil Seal',
                'brand'     => '-',
                'stok'      => -7,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '3533400060',
                'name_part' => 'Oil Seal',
                'brand'     => '-',
                'stok'      => -11,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '60250665',
                'name_part' => 'Exhaust Rubber Hose',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '60250664',
                'name_part' => 'Suction Hose',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '23Y-40B-0X1',
                'name_part' => 'Front Idler',
                'brand'     => '-',
                'stok'      => -2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '14X-30-00116',
                'name_part' => 'Idler Assy',
                'brand'     => '-',
                'stok'      => -4,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '84029110041',
                'name_part' => 'Lower Thrust Rod Assembely (Toqrut)',
                'brand'     => '-',
                'stok'      => -2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '13051725',
                'name_part' => 'Ball Hinge',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '130907000499B',
                'name_part' => 'Wiper Arm And Blade Assembly',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'SSY007461494',
                'name_part' => 'Movable Window',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '131401020287B082',
                'name_part' => 'Brake Pad',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '131488000995A',
                'name_part' => 'Seal Repair Kit',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '3040292P',
                'name_part' => 'V-Belt Altenator',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '3325963-20',
                'name_part' => 'V-Belt Fun Enggine',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '154-30-11100',
                'name_part' => 'Service KIT',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '150-30-13442',
                'name_part' => 'Oil Seal',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '141501000152A001',
                'name_part' => 'Kcompresor Ac',
                'brand'     => '-',
                'stok'      => -5,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'SSY00784821',
                'name_part' => 'Loading Whell Assembly ( Idler)',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Repair',
                'name_part' => 'Radiator repair',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '141501000278A004',
                'name_part' => 'Compresor Ac',
                'brand'     => '-',
                'stok'      => -2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'SAE 140',
                'name_part' => 'Oil Gear',
                'brand'     => '-',
                'stok'      => -6162,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '81.35614.0003',
                'name_part' => 'Pluck Fork',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '81.35612.0019',
                'name_part' => 'Shift Sleve',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '61005716',
                'name_part' => 'Release Bearing',
                'brand'     => '-',
                'stok'      => -7,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '06129902A',
                'name_part' => 'Rubber Butter',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '85022020016',
                'name_part' => 'Propeller Shaft Midle Axle',
                'brand'     => '-',
                'stok'      => -2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '23,5-25',
                'name_part' => 'Tyre',
                'brand'     => '-',
                'stok'      => -3,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '0571-0640',
                'name_part' => 'Oil Filter',
                'brand'     => '-',
                'stok'      => -5,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '0571-6779',
                'name_part' => 'Fuel Filter',
                'brand'     => '-',
                'stok'      => -6,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '0582-5015',
                'name_part' => 'Water Sparator',
                'brand'     => '-',
                'stok'      => -6,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '0582-1150',
                'name_part' => 'Air Cleaner Inner',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '0582-1149',
                'name_part' => 'Air Cleaner Outer',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '603220117/095000-1550',
                'name_part' => 'Injector Assy',
                'brand'     => '-',
                'stok'      => -6,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '60320076',
                'name_part' => 'Pump Assembly',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'DY-7H15(87081040005)',
                'name_part' => 'Compresor Ac',
                'brand'     => '-',
                'stok'      => -9,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '1000750099',
                'name_part' => 'Altenator',
                'brand'     => '-',
                'stok'      => -3,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '131401021189A003',
                'name_part' => 'Roller Chain',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'DZ90149346075',
                'name_part' => 'Wheel Nut',
                'brand'     => '-',
                'stok'      => -12,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'H150A24133BGF2',
                'name_part' => 'Wheel Bolt',
                'brand'     => '-',
                'stok'      => -12,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'A8290101338908',
                'name_part' => 'Cover Plate',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '60196731',
                'name_part' => 'Oil Seal',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'A82020200335',
                'name_part' => 'Spacer',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'A210604000012',
                'name_part' => 'Roller Bearing',
                'brand'     => '-',
                'stok'      => -2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'A210412000136',
                'name_part' => 'Washer',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'A220700000028',
                'name_part' => 'Condeser',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '60278858',
                'name_part' => 'Fan Motor (Blower Ac)',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '141501000099A017',
                'name_part' => 'Speed Control',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '60153197',
                'name_part' => 'Expansion Valve',
                'brand'     => '-',
                'stok'      => -2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '141501000099A021',
                'name_part' => 'Anti Frost Sensor',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '141501000099A042',
                'name_part' => 'Internal Gas Sensor',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '5050104',
                'name_part' => 'Gas Spring',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '1000 Watt',
                'name_part' => 'Lampu Tower Lamp',
                'brand'     => '-',
                'stok'      => -4,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '1115822',
                'name_part' => 'Hose HYD Tang',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '4110-0014-48010',
                'name_part' => 'Center Bolt',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '0582-1150',
                'name_part' => 'Air Cleaner Inner',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '0582-1149',
                'name_part' => 'Air Cleaner Outer',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '0799-3014',
                'name_part' => 'Element',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '0622-0882',
                'name_part' => 'Loop Ring',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '4503-40601621',
                'name_part' => 'Hose Steering',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '750/25R',
                'name_part' => 'Tyre',
                'brand'     => '-',
                'stok'      => -5,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'VOE15058191',
                'name_part' => 'Hydroulic Oil',
                'brand'     => '-',
                'stok'      => -110,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '141501000466A004',
                'name_part' => 'V-Belt Ac',
                'brand'     => '-',
                'stok'      => -5,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '12.00 R24',
                'name_part' => 'Tyre',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '5623051110',
                'name_part' => 'Limit Place',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '5629000064',
                'name_part' => 'External Member',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '14X30-00116',
                'name_part' => 'Idler Assy',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'B222100000271',
                'name_part' => 'Transmision Filter',
                'brand'     => '-',
                'stok'      => -3,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '1\" R2T P. 56 CM',
                'name_part' => 'Hose Hydroulic',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '5/8\" R2T P 73 CM',
                'name_part' => 'Hose Hydroulic',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '60320116',
                'name_part' => 'Harnes Enggine',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '60320074',
                'name_part' => 'Common Rail Asembly',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'PDJ007910591',
                'name_part' => 'Blade Cutting',
                'brand'     => '-',
                'stok'      => -2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'PDJ007910587',
                'name_part' => 'Side Cutter',
                'brand'     => '-',
                'stok'      => -2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'PDJ007910588',
                'name_part' => 'Screw',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'A210315000005',
                'name_part' => 'nut',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '11088191',
                'name_part' => 'Wear Plate',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '11096718',
                'name_part' => 'Adjusting Pod',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '11096720',
                'name_part' => 'Baffle',
                'brand'     => '-',
                'stok'      => -6,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'A210111000203',
                'name_part' => 'Bolt',
                'brand'     => '-',
                'stok'      => -8,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '60306256',
                'name_part' => 'Grapite Cover Sleve',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '60334730',
                'name_part' => 'Lateral Tooth',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '60334731',
                'name_part' => 'Pin',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '14272924',
                'name_part' => 'Adjusting Spacer',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '23Y-4013-0X00',
                'name_part' => 'Idler Assy',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '8216-13A-00062',
                'name_part' => 'Bolt',
                'brand'     => '-',
                'stok'      => -412,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '8216-13A-00061',
                'name_part' => 'Nut',
                'brand'     => '-',
                'stok'      => -412,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '21492771',
                'name_part' => 'Fuel Filter',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '3831236',
                'name_part' => 'Oil filter',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '12233708',
                'name_part' => 'Chain Track Assembly',
                'brand'     => '-',
                'stok'      => -2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '141501000109A004',
                'name_part' => 'Evaporator',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'VOE15198387',
                'name_part' => 'Oil Super Gear',
                'brand'     => '-',
                'stok'      => -364,
                'satuan'    => 'Liter'
            ],
            [
                'part_name' => '11096720',
                'name_part' => 'Baffle',
                'brand'     => '-',
                'stok'      => -6,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'A210111000203',
                'name_part' => 'Bolt Baffle',
                'brand'     => '-',
                'stok'      => -8,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '87034060311-1',
                'name_part' => 'Hose Assembly',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'DZ9112342022',
                'name_part' => 'Planet Gear Axle',
                'brand'     => '-',
                'stok'      => -10,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'DZ9112342021',
                'name_part' => 'Planet Gear',
                'brand'     => '-',
                'stok'      => -10,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'B230106000058',
                'name_part' => 'V-Belt Ac',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '3530-000-090-2',
                'name_part' => 'Membran',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '87011090188',
                'name_part' => 'Variable Diameter Hose',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '1327207',
                'name_part' => 'Carrier Roller',
                'brand'     => '-',
                'stok'      => -4,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '60270722',
                'name_part' => 'injector Assy',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'Infalanting',
                'name_part' => 'Infalanting Tyre',
                'brand'     => '-',
                'stok'      => -3,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '60248304',
                'name_part' => 'Seal Cranhshaft',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '60314307',
                'name_part' => 'Chip Protective',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '60226228/0445120304-741',
                'name_part' => 'Injecktor Assy',
                'brand'     => '-',
                'stok'      => -4,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '1000946077',
                'name_part' => 'Injector Assy',
                'brand'     => '-',
                'stok'      => -12,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'H-7 24 Volt',
                'name_part' => 'Lampu',
                'brand'     => '-',
                'stok'      => -17,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'A.368.320.09.05-1',
                'name_part' => 'Spring No.1',
                'brand'     => '-',
                'stok'      => -10,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'A.368.320.09.05-2',
                'name_part' => 'Spring No.2',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'A.368.320.09.05-3',
                'name_part' => 'Spring No.3',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'A.368.320.09.05-4',
                'name_part' => 'Spring No.4',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'A.368.320.09.05-5',
                'name_part' => 'Spring No.5',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'A.368.320.09.05-6',
                'name_part' => 'Spring No.6',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'A.368.320.09.05-7',
                'name_part' => 'Spring No.7',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'A.368.320.09.05-8',
                'name_part' => 'Spring No.8',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'A.368.320.09.05-9',
                'name_part' => 'Spring No.9',
                'brand'     => '-',
                'stok'      => -2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'A.368.320.09.05-10',
                'name_part' => 'Spring No.10',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '84029110006-01_3',
                'name_part' => 'Overallball',
                'brand'     => '-',
                'stok'      => -7,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '8402911005_02',
                'name_part' => 'Overallball',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '88029010056_002',
                'name_part' => 'Overallball',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '1309-0600001513',
                'name_part' => 'Left Sive Glass',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '6126-30061046',
                'name_part' => 'V-Belt Altenanor',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '13660143',
                'name_part' => 'Fuel Pump ( Supply Pump )',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '4110002110',
                'name_part' => 'Air Filter Primary Element 1001041604 ( Donaldson )',
                'brand'     => '-',
                'stok'      => -11,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '4110002111',
                'name_part' => 'Donaldson Air Filter Safety Cartdge',
                'brand'     => '-',
                'stok'      => -11,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'VOE-53046978',
                'name_part' => 'Fuel Filter Kit',
                'brand'     => '-',
                'stok'      => -8,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'VOE-53046889',
                'name_part' => 'Fuel Filter Kit',
                'brand'     => '-',
                'stok'      => -8,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '600-211-1340',
                'name_part' => 'Engine Oil Filter',
                'brand'     => '-',
                'stok'      => -2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '600-319-4540',
                'name_part' => 'Fuel Pre Filter',
                'brand'     => '-',
                'stok'      => -2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '600-319-3841',
                'name_part' => 'main Fuel Filter',
                'brand'     => '-',
                'stok'      => -2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '424-16-11140',
                'name_part' => 'Transmision Filter',
                'brand'     => '-',
                'stok'      => -2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '07000-72105',
                'name_part' => 'O-ring Transmision',
                'brand'     => '-',
                'stok'      => -2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '424-16-11130',
                'name_part' => 'O-ring Transmision filter',
                'brand'     => '-',
                'stok'      => -2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '424-16-11630',
                'name_part' => 'O-ring Filter Transmision',
                'brand'     => '-',
                'stok'      => -2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '07002-11223',
                'name_part' => 'O-ring Transmision Filter',
                'brand'     => '-',
                'stok'      => -2,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'VOE-24792486',
                'name_part' => 'Oil Filter Long Life',
                'brand'     => '-',
                'stok'      => -8,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '4110002110',
                'name_part' => 'Air Filter Primary Element 1001041604 ( Donaldson )',
                'brand'     => '-',
                'stok'      => -11,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '4110002111',
                'name_part' => 'Donaldson Air Filter Safety Cartdge',
                'brand'     => '-',
                'stok'      => -11,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => '6156-0082762678',
                'name_part' => 'injector Assy',
                'brand'     => '-',
                'stok'      => -1,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'LNF2416X',
                'name_part' => 'Extra Fan Assy',
                'brand'     => '-',
                'stok'      => -4,
                'satuan'    => 'Pcs'
            ],
            [
                'part_name' => 'UNKNOWN-801',
                'name_part' => '',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => ''
            ],
            [
                'part_name' => 'UNKNOWN-802',
                'name_part' => '',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => ''
            ],
            [
                'part_name' => 'UNKNOWN-803',
                'name_part' => '',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => ''
            ],
            [
                'part_name' => 'UNKNOWN-804',
                'name_part' => '',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => ''
            ],
            [
                'part_name' => 'UNKNOWN-805',
                'name_part' => '',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => ''
            ],
            [
                'part_name' => 'UNKNOWN-806',
                'name_part' => '',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => ''
            ],
            [
                'part_name' => 'UNKNOWN-807',
                'name_part' => '',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => ''
            ],
            [
                'part_name' => 'UNKNOWN-808',
                'name_part' => '',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => ''
            ],
            [
                'part_name' => 'UNKNOWN-809',
                'name_part' => '',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => ''
            ],
            [
                'part_name' => 'UNKNOWN-810',
                'name_part' => '',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => ''
            ],
            [
                'part_name' => 'UNKNOWN-811',
                'name_part' => '',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => ''
            ],
            [
                'part_name' => 'UNKNOWN-812',
                'name_part' => '',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => ''
            ],
            [
                'part_name' => 'UNKNOWN-813',
                'name_part' => '',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => ''
            ],
            [
                'part_name' => 'UNKNOWN-814',
                'name_part' => '',
                'brand'     => '-',
                'stok'      => 0,
                'satuan'    => ''
            ]
        ];

        // Because part_name is unique, we use insertOrIgnore to avoid crashing if duplicated part_name appears
        DB::table('items')->insertOrIgnore($items);
    }
}
