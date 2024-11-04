<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AbnExists implements Rule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    protected $apiKey;

    public function __construct()
    {
        // Add your ABR API key here or load it from .env
        $this->apiKey = env('ABR_API_KEY');
    }
    public function passes($attribute, $value)
    {
        // Remove any spaces from the input
        $value = str_replace(' ', '', $value);

        // Check if ABN is 11 digits
        if (!preg_match('/^\d{11}$/', $value)) {
            return false;
        }

        try {
            // Send the request to the ABR API
            $response = Http::get("https://abr.business.gov.au/json/AbnDetails.aspx", [
                'abn' => $value,
                'guid' => $this->apiKey,
            ]);

            // Log the entire response for debugging purposes
            Log::info('ABN API response:', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            // Ensure the request was successful
            if ($response->failed()) {
                return false;
            }

            $data = $response->json();

            // Check if we have a valid data structure
            if (is_null($data) || !isset($data['Abn']) || !isset($data['EntityStatus']['EntityStatusCode'])) {
                Log::warning("Invalid ABN response data", ['data' => $data]);
                return false;
            }

            // Check if the ABN status is "Active"
            return $data['EntityStatus']['EntityStatusCode'] === 'Active';

        } catch (\Exception $e) {
            // Log the exception for troubleshooting
            Log::error("Error during ABN validation: " . $e->getMessage());
            return false;
        }
    }

    public function message()
    {
        return 'The :attribute does not exist or is inactive.';
    }
}
