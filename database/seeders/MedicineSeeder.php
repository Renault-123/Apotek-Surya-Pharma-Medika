<?php

namespace Database\Seeders;

use App\Models\Batch;
use App\Models\Category;
use App\Models\Medicine;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MedicineSeeder extends Seeder
{
    public function run(): void
    {
        $cats = [
            'nyeri' => ['Pereda Demam & Nyeri', '🌡'], 'flu' => ['Flu & Batuk', '🤧'],
            'alergi' => ['Alergi & Gatal', '🌿'], 'maag' => ['Maag & Lambung', '🥛'],
            'antiseptik' => ['Antiseptik & P3K', '🩹'], 'vitamin' => ['Vitamin & Suplemen', '🍊'],
            'antibiotik' => ['Antibiotik', '💊'], 'saraf' => ['Penenang & Saraf', '🧠'],
        ];
        $catId = [];
        foreach ($cats as $slug => [$name, $icon]) {
            $catId[$slug] = Category::create(['name' => $name, 'slug' => $slug, 'icon' => $icon])->id;
        }

        $rows = [
            ['OBT-001', 'Paracetamol 500 mg (Generik)', 'nyeri', 'Paracetamol', 'bebas', 'Strip 10 Kaplet', 'strip', 2500, 20, null, [['PCT-2601', 400, 120]]],
            ['OBT-002', 'Sanmol 500 mg', 'nyeri', 'Paracetamol', 'bebas', 'Strip 10 Tablet', 'strip', 6000, 20, null, [['SNM-2601', 85, 0]]],
            ['OBT-003', 'Panadol Biru', 'nyeri', 'Paracetamol', 'bebas', 'Strip 10 Kaplet', 'strip', 11000, 20, null, [['PNB-2601', 21, 34]]],
            ['OBT-004', 'Amoxicillin 500 mg (Generik)', 'antibiotik', 'Amoxicillin', 'keras', 'Strip 10 Kapsul', 'strip', 4000, 15, null, [['AMX-2601', 300, 60]]],
            ['OBT-005', 'Amoxan 500 mg', 'antibiotik', 'Amoxicillin', 'keras', 'Strip 10 Kapsul', 'strip', 9000, 15, null, [['AMN-2601', 34, 0]]],
            ['OBT-006', 'Kimoxil 500 mg', 'antibiotik', 'Amoxicillin', 'keras', 'Strip 10 Kapsul', 'strip', 8200, 15, null, [['KMX-2601', 66, 18]]],
            ['OBT-007', 'Bodrex Extra', 'flu', 'Paracetamol + Kafein', 'bebas_terbatas', 'Strip 4 Tablet', 'strip', 3500, 20, null, [['BDX-2601', 12, 45]]],
            ['OBT-008', 'Decolgen', 'flu', 'Paracetamol + Fenilpropanolamin', 'bebas_terbatas', 'Strip 4 Tablet', 'strip', 3000, 10, null, [['DCG-2511', -7, 7], ['DCG-2603', 300, 7]]],
            ['OBT-009', 'Alprazolam 0,5 mg', 'saraf', 'Alprazolam', 'psikotropika', 'Strip 10 Tablet', 'strip', 3500, 10, null, [['ALP-2601', 200, 25]]],
            ['OBT-010', 'Omeprazole 20 mg (Generik)', 'maag', 'Omeprazole', 'keras', 'Strip 10 Kapsul', 'strip', 2800, 20, null, [['OMP-2601', 250, 80]]],
            ['OBT-011', 'Losec 20 mg', 'maag', 'Omeprazole', 'keras', 'Strip 7 Kapsul', 'strip', 19000, 10, null, [['LSC-2601', 180, 12]]],
            ['OBT-012', 'Vitamin C 500 mg', 'vitamin', 'Asam askorbat', 'bebas', 'Tablet satuan', 'tablet', 1500, 30, null, [['VTC-2601', 500, 200]]],
            ['OBT-013', 'Vitamin C 1000 mg', 'vitamin', 'Asam askorbat', 'bebas', 'Box 30 Tablet Effervescent', 'box', 28000, 10, null, [['VC1-2601', 420, 20]]],
            ['OBT-014', 'CTM 4 mg (Chlorpheniramine)', 'alergi', 'Chlorpheniramine maleate', 'bebas_terbatas', 'Strip 12 Tablet', 'strip', 3000, 15, 2, [['CTM-2601', 111, 48]]],
            ['OBT-015', 'Antasida DOEN Kunyah', 'maag', 'Aluminium hidroksida + Magnesium hidroksida', 'bebas', 'Strip 10 Tablet Kunyah', 'strip', 4000, 20, null, [['ATS-2601', 365, 60]]],
            ['OBT-016', 'Vitamin B12 50 mcg', 'vitamin', 'Sianokobalamin', 'bebas', 'Botol 60 Tablet Salut', 'botol', 15000, 10, null, [['VB1-2601', 400, 30]]],
            ['OBT-017', 'Vitamin E 400 IU', 'vitamin', 'Tokoferol', 'bebas', 'Botol 30 Kapsul Lunak (Softgel)', 'botol', 32000, 10, null, [['VTE-2601', 400, 25]]],
            ['OBT-018', 'Vitamin D3 1000 IU', 'vitamin', 'Kolekalsiferol', 'bebas', 'Botol 60 Kapsul Salut', 'botol', 45000, 10, null, [['VD3-2601', 400, 25]]],
            ['OBT-019', 'Zinc 20 mg Dispersible', 'vitamin', 'Zinc sulfat', 'bebas', 'Strip 10 Tablet Terlarut Cepat', 'strip', 24000, 10, null, [['ZNC-2601', 300, 0]]],
            ['OBT-020', 'OBH Combi', 'flu', 'Succus liquiritiae + Ammonium klorida', 'bebas_terbatas', 'Botol 100 ml', 'botol', 18000, 15, null, [['OBH-2601', 300, 40]]],
        ];

        foreach ($rows as [$code, $name, $cat, $ing, $class, $pack, $unit, $price, $min, $limit, $batches]) {
            $m = Medicine::create([
                'code' => $code, 'name' => $name, 'slug' => Str::slug($name), 'category_id' => $catId[$cat],
                'active_ingredient' => $ing, 'class' => $class, 'packaging' => $pack, 'unit' => $unit,
                'price' => $price, 'min_stock' => $min, 'weekly_limit' => $limit,
            ]);
            foreach ($batches as [$no, $days, $qty]) {
                Batch::create([
                    'medicine_id' => $m->id, 'batch_number' => $no, 'expiry_date' => today()->addDays($days),
                    'initial_qty' => max($qty, 100), 'qty' => $qty, 'received_at' => today()->subDays(30),
                    'status' => 'tersedia',
                ]);
            }
        }

        // Teks medis lengkap untuk obat contoh pada halaman Detail Obat
        Medicine::where('code', 'OBT-014')->update([
            'manufacturer' => 'PT PIM Pharmaceuticals',
            'bpom_number' => 'DTL7218906610A1',
            'indication' => 'Meredakan gejala alergi seperti rinitis alergi, bersin-bersin, hidung tersumbat, mata berair, urtikaria (biduran), dan gatal-gatal pada kulit.',
            'dosage' => 'Dewasa: 1 tablet, 3-4 kali sehari. Anak usia 6-12 tahun: 1/2 tablet, 3-4 kali sehari. Atau sesuai anjuran petunjuk dokter atau apoteker.',
            'contraindication' => 'Hipersensitif terhadap chlorpheniramine maleate. Pasien dengan glaukoma sudut tertutup, retensi urin karena hipertrofi prostat, dan serangan asma akut.',
            'special_warning' => 'Obat ini dapat menyebabkan kantuk. Tidak disarankan mengendarai kendaraan bermotor atau mengoperasikan mesin setelah konsumsi.',
        ]);
    }
}
