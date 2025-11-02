<?php

namespace App\Livewire;

use App\Models\FormField;
use Livewire\Component;

class CustomForm extends Component
{
    public $fields = [];
    public $newField = [
        'field_name' => '',
        'field_label' => '',
        'field_type' => 'text',
        'options' => '',
        'is_required' => false,
    ];

    public function mount()
    {
        $this->loadFields();
    }

    public function loadFields()
    {
        $this->fields = FormField::orderBy('order')->get()->toArray();
    }

    public function addField()
    {
        $this->validate([
            'newField.field_name' => 'required|alpha_dash|unique:form_fields,field_name',
            'newField.field_label' => 'required|string',
            'newField.field_type' => 'required|string',
        ]);

        $options = [];
        if ($this->newField['field_type'] === 'select' && !empty($this->newField['options'])) {
            $options = array_filter(array_map('trim', explode(',', $this->newField['options'])));
        }

        FormField::create(array_merge($this->newField, [
            'options' => $options,
            'order' => FormField::max('order') + 1,
        ]));

        $this->reset('newField');
        $this->loadFields();
    }

    public function deleteField($id)
    {
        FormField::find($id)?->delete();
        $this->loadFields();
    }

    public function render()
    {
        return view('livewire.custom-form')->layout('layouts.app');
    }
}
