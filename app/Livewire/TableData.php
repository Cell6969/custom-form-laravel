<?php

namespace App\Livewire;

use App\Models\FormData;
use App\Models\FormField;
use Livewire\Component;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TableData extends Component
{
    public $formDatas = [];

    public function mount()
    {
        $this->loadData();
    }

    public function exportDocx($id)
    {
        $data = FormData::findOrFail($id);

        $phpWord = new PhpWord();
        $section = $phpWord->addSection();

        $section->addText("Form Submission ID: {$data->id}");
        $section->addText("Submitted At: {$data->created_at->format('Y-m-d H:i')}");
        $section->addTextBreak(1);

        // Buat table
        $tableStyle = [
            'borderSize' => 6,
            'borderColor' => '999999',
            'cellMargin' => 80,
        ];
        $phpWord->addTableStyle('PayloadTable', $tableStyle);
        $table = $section->addTable('PayloadTable');

        // Header
        $table->addRow();
        $table->addCell(3000)->addText('Field', ['bold' => true]);
        $table->addCell(9000)->addText('Value', ['bold' => true]);

        foreach ($data->payload as $key => $value) {
            $table->addRow();
            $table->addCell(3000)->addText($key);
            $table->addCell(9000)->addText($value);
        }

        $fileName = "form-data-{$data->id}.docx";
        $tempFile = tempnam(sys_get_temp_dir(), $fileName);

        $writer = IOFactory::createWriter($phpWord, 'Word2007');
        $writer->save($tempFile);

        return response()->download($tempFile, $fileName)->deleteFileAfterSend(true);
    }

    public function deleteData($id)
    {
        FormData::find($id)?->delete();
        $this->formDatas = FormData::orderBy('created_at', 'desc')->get();
    }


    public function loadData()
    {
        $this->formDatas = FormData::orderBy('created_at', 'asc')->get();
    }

    public function render()
    {
        return view('livewire.table-data');
    }
}
