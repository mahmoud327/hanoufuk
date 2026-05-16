<?php
namespace App\Imports;

use App\Models\Translation;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class TranslationsImport implements ToCollection, WithHeadingRow
{
    public array $values = [];

    public function collection(Collection $rows)
    {
        // هات كل السجلات من قاعدة البيانات بالترتيب نفسه
        $dbTranslations = Translation::where('language_id', 2)
            ->orderBy('id') // أو keyword_name لو تحب
            ->get();

        $index = 0;

        foreach ($rows->where('language_name', 'Arabic (Egypt)') as $row) {
            // احصل على السجل المقابل في نفس الترتيب
            if (isset($dbTranslations[$index])) {
                $dbTranslations[$index]->update([
                    'keyword_value' => $row['keyword_value'],
                    // زوّد أي أعمدة تانية لو حابب
                ]);
            }

            $index++;
        }
    }

    public function getCsvSettings(): array
    {
        return [
            'input_encoding' => 'UTF-8',
        ];
    }
}
