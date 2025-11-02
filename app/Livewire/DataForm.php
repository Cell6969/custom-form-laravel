<?php

namespace App\Livewire;

use App\Models\FormData;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use App\Models\FormField;

class DataForm extends Component
{
    public $fields = [];
    public $formData = [];

    public function mount()
    {
        // Ambil semua field dari database
        $this->fields = FormField::orderBy('order')->get();

        // Inisialisasi formData sesuai field_name
        foreach ($this->fields as $field) {
            $this->formData[$field->field_name] = $field->field_type === 'select' ? null : '';
        }
    }

    public function submit()
    {
        // Contoh validasi dinamis
        $rules = [];
        foreach ($this->fields as $field) {
            if ($field->is_required) {
                $rules["formData.{$field->field_name}"] = 'required';
            }
        }

        $this->validate($rules);

        FormData::create([
            'payload' => $this->formData,
        ]);

        session()->flash('message', 'Form submitted successfully!');

        return redirect()->route('form.call-report');
    }

    public function render()
    {
        return view('livewire.data-form')->layout('layouts.app');
    }
}
