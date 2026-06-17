<?php

namespace App\Providers;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->registerCustomValidators();
    }

    /**
     * Register custom validation rules.
     */
    protected function registerCustomValidators(): void
    {
        // Alpha and spaces only
        Validator::extend('alpha_spaces', function ($attribute, $value) {
            return preg_match('/^[\pL\s]+$/u', $value);
        });

        // Alpha, dashes, and underscores only
        Validator::extend('alpha_dash_only', function ($attribute, $value) {
            return preg_match('/^[\pL\-_]+$/u', $value);
        });

        // Alpha, spaces, and specified symbols (? . , ! & (){}[]:; "" '' / - = +)
        Validator::extend('alpha_specified_symbols', function ($attribute, $value) {
            return preg_match('/^[\pL\s?.,!&(){}[\]:;""\'\/\-+=]+$/u', $value);
        });

        // Alpha, numeric, and spaces only
        Validator::extend('alpha_num_spaces', function ($attribute, $value) {
            return preg_match('/^[\pL\pN\s]+$/u', $value);
        });

        // Must have at least one alphabet
        Validator::extend('alpha_num_spaces_with_alphabet', function ($attribute, $value) {
            return preg_match('/^.*[a-zA-Z].*$/', $value);
        });

        // Must have at least one number
        Validator::extend('alpha_num_spaces_with_number', function ($attribute, $value) {
            return preg_match('/^.*\d.*$/', $value);
        });

        // Must have at least one alphabet (with symbols allowed)
        Validator::extend('alpha_num_spaces_with_alphabet_and_symbol', function ($attribute, $value) {
            return preg_match('/^.*[a-zA-Z].*$/', $value);
        });

        // Number without minus sign
        Validator::extend('number_no_minus', function ($attribute, $value) {
            return preg_match('/^\d+$/', $value);
        });

        // HTML content with at least one alphabet
        Validator::extend('alpha_num_spaces_with_alphabet_and_symbol_html', function ($attribute, $value) {
            try {
                $text = strip_tags($value);
                return preg_match('/^.*[a-zA-Z].*$/', $text);
            } catch (\Exception $e) {
                return false;
            }
        });

        // Alpha, spaces, comma, and dot only
        Validator::extend('alpha_space_comma_dot', function ($attribute, $value) {
            return preg_match('/^[\pL\s.,]+$/u', $value);
        });

        // Alpha, numeric, spaces, comma, and dot only
        Validator::extend('alpha_num_space_comma_dot', function ($attribute, $value) {
            return preg_match('/^[\pL\pN\s.,]+$/u', $value);
        });

        // Custom validation messages
        Validator::replacer('alpha_spaces', function ($message, $attribute, $rule, $parameters) {
            return str_replace(':attribute', $attribute, 'The :attribute field may only contain letters and spaces.');
        });

        Validator::replacer('alpha_dash_only', function ($message, $attribute, $rule, $parameters) {
            return str_replace(':attribute', $attribute, 'The :attribute field may only contain letters, dashes, and underscores.');
        });

        Validator::replacer('alpha_specified_symbols', function ($message, $attribute, $rule, $parameters) {
            return str_replace(':attribute', $attribute, 'The :attribute field contains invalid characters.');
        });

        Validator::replacer('alpha_num_spaces', function ($message, $attribute, $rule, $parameters) {
            return str_replace(':attribute', $attribute, 'The :attribute field may only contain letters, numbers, and spaces.');
        });

        Validator::replacer('alpha_num_spaces_with_alphabet', function ($message, $attribute, $rule, $parameters) {
            return str_replace(':attribute', $attribute, 'The :attribute field must contain at least one letter.');
        });

        Validator::replacer('alpha_num_spaces_with_number', function ($message, $attribute, $rule, $parameters) {
            return str_replace(':attribute', $attribute, 'The :attribute field must contain at least one number.');
        });

        Validator::replacer('number_no_minus', function ($message, $attribute, $rule, $parameters) {
            return str_replace(':attribute', $attribute, 'The :attribute field must be a positive number.');
        });

        Validator::replacer('alpha_space_comma_dot', function ($message, $attribute, $rule, $parameters) {
            return str_replace(':attribute', $attribute, 'The :attribute field may only contain letters, spaces, commas, and dots.');
        });

        Validator::replacer('alpha_num_space_comma_dot', function ($message, $attribute, $rule, $parameters) {
            return str_replace(':attribute', $attribute, 'The :attribute field may only contain letters, numbers, spaces, commas, and dots.');
        });
    }
}
