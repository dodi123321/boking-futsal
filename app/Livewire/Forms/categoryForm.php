<?php

namespace App\Livewire\Forms;

use App\Models\Category;
use Livewire\Form;
use Livewire\Attributes\Validate;

class CategoryForm extends Form
{
    public ?Category $category = null;

    #[Validate('required|min:3')]
    public $name = '';

    #[Validate('nullable')]
    public $description = '';

    public function store()
    {
        $this->validate();

        Category::create([
            'name' => $this->name,
            'description' => $this->description,
        ]);

        $this->reset();
    }
}