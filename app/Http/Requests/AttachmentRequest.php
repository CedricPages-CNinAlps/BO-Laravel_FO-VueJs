<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AttachmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    public function expectsJson()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'attachable_id'   => 'required|int',
            // C8 : liste blanche, sinon le contrôleur charge n'importe quelle classe nommée dans la requête.
            'attachable_type' => ['required', Rule::in([
                \App\Models\Activity::class, \App\Models\Brand::class, \App\Models\Content::class,
                \App\Models\Pillar::class, \App\Models\Post::class, \App\Models\Product::class,
            ])],
            'image'           => 'required|image',
        ];
    }
}
