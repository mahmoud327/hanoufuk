<?php
namespace App\Http\Requests\Api\Auth;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class RegisterRequest extends FormRequest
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
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'fullname'   => ['required', 'min:3', 'max:100', 'unique:users,fullname'],
            'phone'      => ['nullable', 'unique:users,phone'],
            'email'      => ['required', 'unique:users,email'],
            'phone_code' => ['nullable'],
            'password'   => ['required', 'string'],
        ];
    }

    public function messages()
    {
        return [
            'required' => __('validation.required'),
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $errors = [];
        foreach ($validator->errors()->messages() as $key => $message) {
            $errors[$key] = $message[0];
        }
        throw new HttpResponseException(
            response()->json(
                [
                    'status'  => false,
                    'message' => $errors,
                ],
                422// أنسب كود لأخطاء الفاليديشن
            )
        );

    }

    protected function failedAuthorization()
    {
        throw new HttpResponseException(
            response()->json(
                [
                    'status'  => false,
                    'message' => "Error: you are not authorized or do not have the permission",
                ],
            )
        );
    }

}
