<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class SchemaMarkup extends Component
{
    public array $schemas;

    public function __construct(array $schemas = [])
    {
        $this->schemas = $schemas;
    }

    public function render(): View
    {
        return view('components.schema-markup');
    }
}
