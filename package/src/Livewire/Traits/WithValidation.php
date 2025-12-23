<?php

namespace LaraOps\Livewire\Traits;

trait WithValidation
{
    protected array $validationRules = [];
    protected array $validationMessages = [];
    protected array $validationAttributes = [];

    protected function initializeWithValidation(): void
    {
        $this->validationMessages = array_merge(
            $this->getDefaultValidationMessages(),
            $this->validationMessages
        );

        $this->validationAttributes = array_merge(
            $this->getDefaultValidationAttributes(),
            $this->validationAttributes
        );
    }

    protected function getDefaultValidationMessages(): array
    {
        return [
            'required' => __('laraops::validation.required'),
            'string' => __('laraops::validation.string'),
            'max' => __('laraops::validation.max'),
            'min' => __('laraops::validation.min'),
            'email' => __('laraops::validation.email'),
            'numeric' => __('laraops::validation.numeric'),
            'boolean' => __('laraops::validation.boolean'),
        ];
    }

    protected function getDefaultValidationAttributes(): array
    {
        return [
            'name' => __('laraops::validation.attributes.name'),
            'email' => __('laraops::validation.attributes.email'),
            'password' => __('laraops::validation.attributes.password'),
        ];
    }

    protected function validateData(array $data, array $rules = []): array
    {
        $rules = empty($rules) ? $this->validationRules : $rules;
        
        $validator = validator(
            $data,
            $rules,
            $this->validationMessages,
            $this->validationAttributes
        );

        if ($validator->fails()) {
            $this->dispatch('validation-errors', $validator->errors()->toArray());
            throw new \Illuminate\Validation\ValidationException($validator);
        }

        return $validator->validated();
    }

    public function clearValidation(): void
    {
        $this->resetErrorBag();
        $this->dispatch('validation-cleared');
    }
}