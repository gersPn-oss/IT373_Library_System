<?php

namespace App\Http\Requests;

use App\Models\Book;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBookRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $isbnRule = Rule::unique('books', 'isbn');
        $book = $this->route('book');

        if ($book instanceof Book) {
            $isbnRule->ignore($book);
        }

        return [
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'year' => 'nullable|integer|min:1000',
            'category_id' => 'nullable|exists:categories,id',
            'isbn' => ['nullable', 'string', 'max:32', $isbnRule],
            'description' => 'nullable|string|max:4000',
            'total_copies' => 'required|integer|min:1|max:10000',
            'available_copies' => 'required|integer|min:0|lte:total_copies',
            'shelf_location' => 'nullable|string|max:32',
            'condition' => 'required|in:new,good,damaged,lost',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];
    }
}
