<?php

namespace App\View\Components\Field;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\View\Component;

class Number extends Component
{
    public string $name;

    public string $errorKey;

    public null|string $value;

    public string $id;
    
    public null|int $min;

    public null|int $max;

    /**
     * Create a new component instance.
     */
    public function __construct(string $name, null|string $min = null, null|string $max = null, null|string $errorKey = null, null|string $value = null, null|string $id = null)
    {
        $this->name = $name;
        $this->id = $id ?? Str::uuid();
        $this->value = $value;
        $this->errorKey = $errorKey ?? $name;
        $this->min = $min;
        $this->max = $max;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.field.number');
    }
}
